<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Issue;

class CommentController extends Controller
{
    /**
     * AJAX: paginated comments for an issue (loaded on the issue detail page).
     */
    public function index(Issue $issue)
    {
        $comments = $issue->comments()->paginate(5);

        return view('issues.partials.comments', compact('comments'))->render();
    }

    /**
     * AJAX: store a new comment, validate author_name and body.
     */
    public function store(StoreCommentRequest $request, Issue $issue)
    {
        $comment = $issue->comments()->create($request->validated());

        return response()->json([
            'comment' => [
                'id' => $comment->id,
                'author_name' => $comment->author_name,
                'body' => $comment->body,
                'created_at' => $comment->created_at->format('d.m.Y H:i'),
            ],
        ], 201);
    }
}
