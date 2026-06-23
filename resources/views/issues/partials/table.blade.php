@if ($issues->isEmpty())
    <div class="card p-12 text-center">
        <div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <p class="text-slate-500 font-medium text-sm">No issues match your filters</p>
        <p class="text-slate-400 text-xs mt-1">Try adjusting your search or filters.</p>
    </div>
@else
    <div class="card divide-y divide-slate-100 overflow-hidden">
        @foreach ($issues as $issue)
            <div class="px-5 py-4 flex items-start justify-between gap-4 hover:bg-slate-50 transition-colors">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1">
                        <a href="{{ route('issues.show', $issue) }}"
                           class="font-medium text-slate-900 hover:text-brand-700 transition-colors truncate">
                            {{ $issue->title }}
                        </a>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="badge-{{ $issue->status }} text-xs font-medium px-2 py-0.5 rounded-full">
                            {{ str_replace('_', ' ', $issue->status) }}
                        </span>
                        <span class="badge-{{ $issue->priority }} text-xs font-medium px-2 py-0.5 rounded-full">
                            {{ $issue->priority }}
                        </span>
                        <span class="text-xs text-slate-400">·</span>
                        <a href="{{ route('projects.show', $issue->project) }}"
                           class="text-xs text-slate-500 hover:text-brand-600 transition-colors">
                            {{ $issue->project->name }}
                        </a>
                        @foreach ($issue->tags as $tag)
                            <span class="text-xs font-medium px-2 py-0.5 rounded-full text-white"
                                  style="background-color: {{ $tag->color ?? '#6366f1' }}">
                                {{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
                <div class="flex items-center gap-3 flex-shrink-0 text-xs text-slate-400">
                    @if ($issue->due_date)
                        <span class="{{ $issue->due_date->isPast() && $issue->status !== 'closed' ? 'text-red-500 font-medium' : '' }}">
                            {{ $issue->due_date->format('d M') }}
                        </span>
                    @endif
                    <span class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        {{ $issue->comments_count }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    @if ($issues->hasPages())
        <div class="mt-4">
            {{ $issues->appends(request()->query())->links() }}
        </div>
    @endif
@endif
