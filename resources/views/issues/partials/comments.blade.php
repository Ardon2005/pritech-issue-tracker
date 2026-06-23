@if ($comments->isEmpty())
    <p class="text-sm text-slate-400 text-center py-4" id="no-comments-msg">No comments yet. Be the first to comment.</p>
@endif

<div id="comments-list" class="divide-y divide-slate-100">
    @foreach ($comments as $comment)
        <div class="flex gap-3 py-3">
            <div class="w-7 h-7 rounded-full bg-slate-200 text-slate-600 text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">
                {{ strtoupper(substr($comment->author_name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-baseline gap-2 mb-1">
                    <span class="text-sm font-semibold text-slate-800">{{ $comment->author_name }}</span>
                    <span class="text-xs text-slate-400">{{ $comment->created_at->format('d M Y, H:i') }}</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $comment->body }}</p>
            </div>
        </div>
    @endforeach
</div>

<div id="comments-pagination">
    @if ($comments->hasPages())
        <div class="mt-4 flex items-center gap-2 text-sm">
            @if ($comments->onFirstPage())
                <span class="text-slate-300 px-3 py-1.5 rounded-lg border border-slate-200">← Prev</span>
            @else
                <a href="#" data-comment-page="{{ $comments->currentPage() - 1 }}"
                   class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors">
                    ← Prev
                </a>
            @endif
            <span class="text-slate-400 text-xs">Page {{ $comments->currentPage() }} of {{ $comments->lastPage() }}</span>
            @if ($comments->hasMorePages())
                <a href="#" data-comment-page="{{ $comments->currentPage() + 1 }}"
                   class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors">
                    Next →
                </a>
            @else
                <span class="text-slate-300 px-3 py-1.5 rounded-lg border border-slate-200">Next →</span>
            @endif
        </div>
    @endif
</div>
