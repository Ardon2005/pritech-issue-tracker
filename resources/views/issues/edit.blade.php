@extends('layouts.app')

@section('title', 'Edit — ' . $issue->title)

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('issues.show', $issue) }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-brand-600 transition-colors mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to issue
            </a>
            <h1 class="text-2xl font-bold text-slate-900">Edit Issue</h1>
        </div>

        <div class="card p-6">
            <form action="{{ route('issues.update', $issue) }}" method="POST" class="space-y-5">
                @csrf @method('PUT')
                <div>
                    <label class="form-label">Project <span class="text-red-500">*</span></label>
                    <select name="project_id" class="form-input @error('project_id') border-red-400 @enderror">
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}"
                                {{ old('project_id', $issue->project_id) == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('project_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="form-label">Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $issue->title) }}"
                           class="form-input @error('title') border-red-400 @enderror">
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4"
                              class="form-input @error('description') border-red-400 @enderror">{{ old('description', $issue->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Status</label>
                        <select name="status" class="form-input">
                            <option value="open"        {{ old('status', $issue->status) === 'open'        ? 'selected' : '' }}>Open</option>
                            <option value="in_progress" {{ old('status', $issue->status) === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="closed"      {{ old('status', $issue->status) === 'closed'      ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-input">
                            <option value="low"    {{ old('priority', $issue->priority) === 'low'    ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ old('priority', $issue->priority) === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high"   {{ old('priority', $issue->priority) === 'high'   ? 'selected' : '' }}>High</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="form-label">Due date</label>
                    <input type="date" name="due_date"
                           value="{{ old('due_date', $issue->due_date?->format('Y-m-d')) }}"
                           class="form-input @error('due_date') border-red-400 @enderror">
                    @error('due_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="form-label">Tags</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($tags as $tag)
                            <label class="flex items-center gap-1.5 cursor-pointer">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                       {{ in_array($tag->id, old('tags', $issue->tags->pluck('id')->toArray())) ? 'checked' : '' }}
                                       class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full text-white"
                                      style="background-color: {{ $tag->color ?? '#6366f1' }}">
                                    {{ $tag->name }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                    <button type="submit" class="btn-primary">Save changes</button>
                    <a href="{{ route('issues.show', $issue) }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
