@extends('layouts.app')

@section('title', 'Issues')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Issues</h1>
            <p class="text-slate-500 text-sm mt-1">{{ $issues->total() }} issue{{ $issues->total() !== 1 ? 's' : '' }} found</p>
        </div>
        <a href="{{ route('issues.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Issue
        </a>
    </div>

    {{-- Filters --}}
    <div class="card p-4 mb-5">
        <div class="flex flex-wrap gap-3 items-end">
            {{-- Search (bonus debounce) --}}
            <div class="flex-1 min-w-48">
                <label class="form-label text-xs uppercase tracking-wide text-slate-400">Search</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" id="search-input" value="{{ request('q') }}"
                           placeholder="Search title or description..."
                           class="form-input pl-9 text-sm">
                </div>
            </div>
            {{-- Status --}}
            <div>
                <label class="form-label text-xs uppercase tracking-wide text-slate-400">Status</label>
                <select id="filter-status" class="form-select text-sm">
                    <option value="">All statuses</option>
                    <option value="open"        {{ request('status') === 'open'        ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="closed"      {{ request('status') === 'closed'      ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            {{-- Priority --}}
            <div>
                <label class="form-label text-xs uppercase tracking-wide text-slate-400">Priority</label>
                <select id="filter-priority" class="form-select text-sm">
                    <option value="">All priorities</option>
                    <option value="low"    {{ request('priority') === 'low'    ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high"   {{ request('priority') === 'high'   ? 'selected' : '' }}>High</option>
                </select>
            </div>
            {{-- Tag --}}
            <div>
                <label class="form-label text-xs uppercase tracking-wide text-slate-400">Tag</label>
                <select id="filter-tag" class="form-select text-sm">
                    <option value="">All tags</option>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}" {{ request('tag') == $tag->id ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            {{-- Clear --}}
            @if (request()->hasAny(['q','status','priority','tag']))
                <a href="{{ route('issues.index') }}"
                   class="btn-secondary text-sm self-end">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Clear
                </a>
            @endif
        </div>
    </div>

    {{-- Results --}}
    <div id="issues-results">
        @include('issues.partials.table')
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const searchInput  = document.getElementById('search-input');
    const statusSelect = document.getElementById('filter-status');
    const prioritySelect = document.getElementById('filter-priority');
    const tagSelect    = document.getElementById('filter-tag');
    const results      = document.getElementById('issues-results');
    let debounceTimer;

    function getParams() {
        const p = new URLSearchParams();
        const q  = searchInput.value.trim();
        const st = statusSelect.value;
        const pr = prioritySelect.value;
        const tg = tagSelect.value;
        if (q)  p.set('q', q);
        if (st) p.set('status', st);
        if (pr) p.set('priority', pr);
        if (tg) p.set('tag', tg);
        return p;
    }

    function fetchIssues() {
        const params = getParams();
        // Update browser URL without reload
        const newUrl = window.location.pathname + (params.toString() ? '?' + params.toString() : '');
        window.history.replaceState(null, '', newUrl);

        fetch('/issues?' + params.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.text())
        .then(html => { results.innerHTML = html; });
    }

    // Debounce search
    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchIssues, 350);
    });

    // Instant for selects
    statusSelect.addEventListener('change', fetchIssues);
    prioritySelect.addEventListener('change', fetchIssues);
    tagSelect.addEventListener('change', fetchIssues);
})();
</script>
@endpush
