@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Projects</h1>
            <p class="text-slate-500 text-sm mt-1">{{ $projects->total() }} project{{ $projects->total() !== 1 ? 's' : '' }} total</p>
        </div>
        <a href="{{ route('projects.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Project
        </a>
    </div>

    @if ($projects->isEmpty())
        <div class="card p-16 text-center">
            <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <p class="text-slate-500 font-medium">No projects yet</p>
            <p class="text-slate-400 text-sm mt-1">Create your first project to get started.</p>
            <a href="{{ route('projects.create') }}" class="btn-primary mt-4 inline-flex">New Project</a>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                <a href="{{ route('projects.show', $project) }}"
                   class="card p-5 hover:shadow-md hover:border-brand-200 transition-all duration-150 group block">
                    <div class="flex items-start justify-between mb-3">
                        <div class="w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <span class="text-xs font-medium text-slate-400 bg-slate-50 px-2 py-1 rounded-md">
                            {{ $project->issues_count }} issue{{ $project->issues_count !== 1 ? 's' : '' }}
                        </span>
                    </div>
                    <h2 class="font-semibold text-slate-900 group-hover:text-brand-700 transition-colors leading-snug">
                        {{ $project->name }}
                    </h2>
                    @if ($project->description)
                        <p class="text-slate-500 text-sm mt-1.5 line-clamp-2">{{ $project->description }}</p>
                    @endif
                    @if ($project->start_date || $project->deadline)
                        <div class="flex items-center gap-3 mt-3 pt-3 border-t border-slate-100 text-xs text-slate-400">
                            @if ($project->start_date)
                                <span>Start: {{ $project->start_date->format('d M Y') }}</span>
                            @endif
                            @if ($project->deadline)
                                <span class="{{ $project->deadline->isPast() ? 'text-red-500 font-medium' : '' }}">
                                    Due: {{ $project->deadline->format('d M Y') }}
                                </span>
                            @endif
                        </div>
                    @endif
                </a>
            @endforeach
        </div>

        @if ($projects->hasPages())
            <div class="mt-6">
                {{ $projects->links() }}
            </div>
        @endif
    @endif
@endsection
