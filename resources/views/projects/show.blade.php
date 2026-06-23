@extends('layouts.app')

@section('title', $project->name)

@section('content')
    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-brand-600 transition-colors mb-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            All Projects
        </a>
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">{{ $project->name }}</h1>
                @if ($project->description)
                    <p class="text-slate-500 mt-1">{{ $project->description }}</p>
                @endif
                @if ($project->start_date || $project->deadline)
                    <div class="flex items-center gap-4 mt-2 text-sm text-slate-400">
                        @if ($project->start_date)
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Start: {{ $project->start_date->format('d M Y') }}
                            </span>
                        @endif
                        @if ($project->deadline)
                            <span class="flex items-center gap-1 {{ $project->deadline->isPast() ? 'text-red-500 font-medium' : '' }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Deadline: {{ $project->deadline->format('d M Y') }}
                            </span>
                        @endif
                    </div>
                @endif
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('projects.edit', $project) }}" class="btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <form action="{{ route('projects.destroy', $project) }}" method="POST"
                      onsubmit="return confirm('Delete this project and all its issues?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-danger">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Delete
                    </button>
                </form>
                <a href="{{ route('issues.create', ['project_id' => $project->id]) }}" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Issue
                </a>
            </div>
        </div>
    </div>

    {{-- Issues --}}
    <div class="card">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Issues
                <span class="ml-2 text-xs font-medium text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">
                    {{ $project->issues->count() }}
                </span>
            </h2>
        </div>

        @if ($project->issues->isEmpty())
            <div class="p-12 text-center">
                <p class="text-slate-400 text-sm">No issues yet.</p>
                <a href="{{ route('issues.create', ['project_id' => $project->id]) }}" class="btn-primary mt-3 inline-flex">
                    Create first issue
                </a>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach ($project->issues as $issue)
                    <div class="px-5 py-4 flex items-start justify-between hover:bg-slate-50 transition-colors">
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('issues.show', $issue) }}"
                               class="font-medium text-slate-900 hover:text-brand-700 transition-colors">
                                {{ $issue->title }}
                            </a>
                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                <span class="badge-{{ $issue->status }} text-xs font-medium px-2 py-0.5 rounded-full">
                                    {{ str_replace('_', ' ', $issue->status) }}
                                </span>
                                <span class="badge-{{ $issue->priority }} text-xs font-medium px-2 py-0.5 rounded-full">
                                    {{ $issue->priority }}
                                </span>
                                @foreach ($issue->tags as $tag)
                                    <span class="text-xs font-medium px-2 py-0.5 rounded-full text-white"
                                          style="background-color: {{ $tag->color ?? '#6366f1' }}">
                                        {{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div class="flex items-center gap-3 ml-4 flex-shrink-0">
                            @if ($issue->due_date)
                                <span class="text-xs text-slate-400">
                                    {{ $issue->due_date->format('d M') }}
                                </span>
                            @endif
                            <span class="text-xs text-slate-400 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                {{ $issue->comments_count }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
