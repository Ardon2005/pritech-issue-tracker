@extends('layouts.app')

@section('title', 'New Project')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-brand-600 transition-colors mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back
            </a>
            <h1 class="text-2xl font-bold text-slate-900">New Project</h1>
        </div>

        <div class="card p-6">
            <form action="{{ route('projects.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="form-label">Project name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-input @error('name') border-red-400 ring-1 ring-red-400 @enderror"
                           placeholder="e.g. E-Commerce Platform">
                    @error('name')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3"
                              class="form-input @error('description') border-red-400 ring-1 ring-red-400 @enderror"
                              placeholder="Brief description of the project...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Start date</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}"
                               class="form-input @error('start_date') border-red-400 @enderror">
                        @error('start_date')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" value="{{ old('deadline') }}"
                               class="form-input @error('deadline') border-red-400 @enderror">
                        @error('deadline')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn-primary">Create Project</button>
                    <a href="{{ route('projects.index') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
