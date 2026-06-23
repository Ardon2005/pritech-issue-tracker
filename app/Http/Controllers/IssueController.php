<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    public function index(Request $request)
    {
        $query = Issue::with(['project', 'tags'])->withCount('comments');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('tags.id', $request->tag);
            });
        }

        // Bonus: text search on title/description (used by AJAX debounce search too)
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $issues = $query->latest()->paginate(10)->withQueryString();
        $tags = Tag::orderBy('name')->get();

        if ($request->ajax()) {
            return view('issues.partials.table', compact('issues'))->render();
        }

        return view('issues.index', compact('issues', 'tags'));
    }

    public function create(Request $request)
    {
        $projects = Project::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $selectedProjectId = $request->query('project_id');

        return view('issues.create', compact('projects', 'tags', 'selectedProjectId'));
    }

    public function store(StoreIssueRequest $request)
    {
        $validated = $request->validated();
        $tagIds = $validated['tags'] ?? [];
        unset($validated['tags']);

        $issue = Issue::create($validated);
        $issue->tags()->sync($tagIds);

        return redirect()
            ->route('issues.show', $issue)
            ->with('success', 'Issue u krijua me sukses.');
    }

    public function show(Issue $issue)
{
    $issue->load(['project', 'tags', 'members']);
    $allTags = Tag::orderBy('name')->get();
    $allUsers = \App\Models\User::orderBy('name')->get();

    return view('issues.show', compact('issue', 'allTags', 'allUsers'));
}

    public function edit(Issue $issue)
    {
        $projects = Project::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $issue->load('tags');

        return view('issues.edit', compact('issue', 'projects', 'tags'));
    }

    public function update(UpdateIssueRequest $request, Issue $issue)
    {
        $issue->update($request->validated());

        return redirect()
            ->route('issues.show', $issue)
            ->with('success', 'Issue u përditësua.');
    }

    public function destroy(Issue $issue)
    {
        $projectId = $issue->project_id;
        $issue->delete();

        return redirect()
            ->route('projects.show', $projectId)
            ->with('success', 'Issue u fshi.');
    }

    /**
     * AJAX: attach a tag to an issue (no full page reload).
     */
    public function attachTag(Request $request, Issue $issue)
    {
        $request->validate([
            'tag_id' => ['required', 'exists:tags,id'],
        ]);

        $issue->tags()->syncWithoutDetaching([$request->tag_id]);

        return response()->json([
            'tags' => $issue->tags()->get(['tags.id', 'tags.name', 'tags.color']),
        ]);
    }

    /**
     * AJAX: detach a tag from an issue (no full page reload).
     */
    public function detachTag(Issue $issue, Tag $tag)
    {
        $issue->tags()->detach($tag->id);

        return response()->json([
            'tags' => $issue->tags()->get(['tags.id', 'tags.name', 'tags.color']),
        ]);
    }

    /**
     * Bonus AJAX: attach a member (user) to an issue.
     */
    public function attachMember(Request $request, Issue $issue)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $issue->members()->syncWithoutDetaching([$request->user_id]);

        return response()->json([
            'members' => $issue->members()->get(['users.id', 'users.name']),
        ]);
    }

    /**
     * Bonus AJAX: detach a member (user) from an issue.
     */
    public function detachMember(Issue $issue, $userId)
    {
        $issue->members()->detach($userId);

        return response()->json([
            'members' => $issue->members()->get(['users.id', 'users.name']),
        ]);
    }
}
