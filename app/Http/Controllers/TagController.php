<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTagRequest;
use App\Models\Tag;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount('issues')->orderBy('name')->get();

        return view('tags.index', compact('tags'));
    }

    public function store(StoreTagRequest $request)
    {
        $tag = Tag::create($request->validated());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['tag' => $tag], 201);
        }

        return redirect()
            ->route('tags.index')
            ->with('success', 'Tag-u u krijua me sukses.');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();

        return redirect()
            ->route('tags.index')
            ->with('success', 'Tag-u u fshi.');
    }
}
