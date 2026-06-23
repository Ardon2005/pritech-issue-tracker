@extends('layouts.app')

@section('title', 'Tags')

@section('content')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Tags</h1>
            <p class="text-slate-500 text-sm mt-1">{{ $tags->count() }} tag{{ $tags->count() !== 1 ? 's' : '' }} total</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Create tag form --}}
        <div class="card p-5">
            <h2 class="font-semibold text-slate-900 mb-4 text-sm">Create new tag</h2>
            <form action="{{ route('tags.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="form-label">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-input @error('name') border-red-400 @enderror"
                           placeholder="e.g. Frontend, Bug, Urgent">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="form-label">Color</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="color" value="{{ old('color', '#6366f1') }}"
                               class="w-10 h-10 rounded-lg border border-slate-200 cursor-pointer p-0.5">
                        <span class="text-xs text-slate-400">Pick a color for this tag</span>
                    </div>
                    @error('color')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="btn-primary w-full justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Create Tag
                </button>
            </form>
        </div>

        {{-- Tags list --}}
        <div class="lg:col-span-2">
            @if ($tags->isEmpty())
                <div class="card p-12 text-center">
                    <p class="text-slate-400 text-sm">No tags yet. Create your first one.</p>
                </div>
            @else
                <div class="card divide-y divide-slate-100 overflow-hidden">
                    @foreach ($tags as $tag)
                        <div class="flex items-center justify-between px-5 py-3 hover:bg-slate-50 transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="w-3 h-3 rounded-full flex-shrink-0"
                                      style="background-color: {{ $tag->color ?? '#6366f1' }}"></span>
                                <span class="text-sm font-medium px-2.5 py-0.5 rounded-full text-white"
                                      style="background-color: {{ $tag->color ?? '#6366f1' }}">
                                    {{ $tag->name }}
                                </span>
                                <span class="text-xs text-slate-400">{{ $tag->issues_count ?? 0 }} issues</span>
                            </div>
                            <form action="{{ route('tags.destroy', $tag) }}" method="POST"
                                  onsubmit="return confirm('Delete tag \'{{ $tag->name }}\'?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="text-slate-300 hover:text-red-500 transition-colors p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
@endsection
