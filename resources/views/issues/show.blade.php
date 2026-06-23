@extends('layouts.app')

@section('title', $issue->title)

@section('content')
    {{-- Breadcrumb --}}
    <div class="mb-5">
        <a href="{{ route('projects.show', $issue->project) }}"
           class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-brand-600 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            {{ $issue->project->name }}
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT: Main content --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Issue header --}}
            <div class="card p-6">
                <div class="flex items-start justify-between gap-4 mb-4">
                    <h1 class="text-xl font-bold text-slate-900 leading-snug">{{ $issue->title }}</h1>
                    <a href="{{ route('issues.edit', $issue) }}"
                       class="btn-secondary flex-shrink-0 text-xs px-3 py-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit
                    </a>
                </div>
                @if ($issue->description)
                    <p class="text-slate-600 text-sm leading-relaxed">{{ $issue->description }}</p>
                @endif
                <div class="flex flex-wrap items-center gap-2 mt-4">
                    <span class="badge-{{ $issue->status }} text-xs font-semibold px-2.5 py-1 rounded-full">
                        {{ str_replace('_', ' ', ucfirst($issue->status)) }}
                    </span>
                    <span class="badge-{{ $issue->priority }} text-xs font-semibold px-2.5 py-1 rounded-full">
                        {{ ucfirst($issue->priority) }} priority
                    </span>
                    @if ($issue->due_date)
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full
                            {{ $issue->due_date->isPast() && $issue->status !== 'closed'
                                ? 'bg-red-50 text-red-600'
                                : 'bg-slate-100 text-slate-500' }}">
                            Due {{ $issue->due_date->format('d M Y') }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Comments --}}
            <div class="card p-5">
                <h2 class="font-semibold text-slate-900 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    Comments
                </h2>

                {{-- Add comment form --}}
                <div class="bg-slate-50 rounded-lg p-4 mb-5 border border-slate-100">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">Add a comment</p>
                    <div id="comment-form" class="space-y-3">
                        <div>
                            <input type="text" id="author_name" placeholder="Your name"
                                   class="form-input text-sm">
                            <p class="text-red-500 text-xs mt-1 hidden" id="error-author_name"></p>
                        </div>
                        <div>
                            <textarea id="comment_body" rows="3" placeholder="Write a comment..."
                                      class="form-input text-sm resize-none"></textarea>
                            <p class="text-red-500 text-xs mt-1 hidden" id="error-body"></p>
                        </div>
                        <button id="submit-comment" type="button"
                                class="btn-primary text-sm px-4 py-2">
                            Post comment
                        </button>
                    </div>
                </div>

                {{-- Comments list --}}
                <div id="comments-container">
                    <p class="text-sm text-slate-400 flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        Loading comments...
                    </p>
                </div>
            </div>

        </div>

        {{-- RIGHT: Sidebar --}}
        <div class="space-y-5">

            {{-- Tags --}}
            <div class="card p-5">
                <h2 class="font-semibold text-slate-900 mb-3 flex items-center gap-2 text-sm">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    Tags
                </h2>
                <div id="issue-tags" class="flex flex-wrap gap-1.5 mb-3 min-h-6">
                    @foreach ($issue->tags as $tag)
                        <span class="inline-flex items-center gap-1 text-xs font-medium px-2.5 py-1 rounded-full text-white"
                              style="background-color: {{ $tag->color ?? '#6366f1' }}"
                              data-tag-id="{{ $tag->id }}">
                            {{ $tag->name }}
                            <button type="button" class="detach-tag-btn opacity-75 hover:opacity-100 transition-opacity ml-0.5" data-tag-id="{{ $tag->id }}">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </span>
                    @endforeach
                </div>
                <div class="flex gap-2">
                    <select id="tag-select" class="form-select text-xs flex-1">
                        <option value="">— attach a tag —</option>
                        @foreach ($allTags as $tag)
                            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                        @endforeach
                    </select>
                    <button id="attach-tag-btn" type="button" class="btn-primary text-xs px-3 py-1.5">
                        Attach
                    </button>
                </div>
            </div>

            {{-- Members (bonus) --}}
            <div class="card p-5">
                <h2 class="font-semibold text-slate-900 mb-3 flex items-center gap-2 text-sm">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Assigned members
                </h2>
                <div id="issue-members" class="space-y-1.5 mb-3 min-h-4">
                    @foreach ($issue->members as $member)
                        <div class="flex items-center justify-between py-1" data-member-id="{{ $member->id }}">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-brand-100 text-brand-700 text-xs font-bold flex items-center justify-center">
                                    {{ strtoupper(substr($member->name, 0, 1)) }}
                                </div>
                                <span class="text-sm text-slate-700">{{ $member->name }}</span>
                            </div>
                            <button type="button" class="detach-member-btn text-slate-300 hover:text-red-500 transition-colors" data-member-id="{{ $member->id }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    @endforeach
                </div>
                <div class="flex gap-2">
                    <select id="member-select" class="form-select text-xs flex-1">
                        <option value="">— assign member —</option>
                        @foreach ($allUsers as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    <button id="attach-member-btn" type="button" class="btn-primary text-xs px-3 py-1.5">
                        Assign
                    </button>
                </div>
            </div>

            {{-- Meta --}}
            <div class="card p-5">
                <h2 class="font-semibold text-slate-900 mb-3 text-sm">Details</h2>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-slate-400">Project</dt>
                        <dd>
                            <a href="{{ route('projects.show', $issue->project) }}"
                               class="text-brand-600 hover:underline font-medium">
                                {{ $issue->project->name }}
                            </a>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-400">Created</dt>
                        <dd class="text-slate-600">{{ $issue->created_at->format('d M Y') }}</dd>
                    </div>
                    @if ($issue->due_date)
                        <div class="flex justify-between">
                            <dt class="text-slate-400">Due date</dt>
                            <dd class="text-slate-600">{{ $issue->due_date->format('d M Y') }}</dd>
                        </div>
                    @endif
                </dl>
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <form action="{{ route('issues.destroy', $issue) }}" method="POST"
                          onsubmit="return confirm('Delete this issue permanently?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-500 hover:text-red-700 transition-colors flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Delete issue
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const issueId   = {{ $issue->id }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // ─── TAGS ───────────────────────────────────────────────
    const tagsContainer = document.getElementById('issue-tags');
    const tagSelect     = document.getElementById('tag-select');

    function renderTags(tags) {
        tagsContainer.innerHTML = tags.length === 0
            ? '<span class="text-xs text-slate-400">No tags attached.</span>'
            : tags.map(function (tag) {
                return '<span class="inline-flex items-center gap-1 text-xs font-medium px-2.5 py-1 rounded-full text-white" '
                    + 'style="background-color:' + (tag.color || '#6366f1') + '" '
                    + 'data-tag-id="' + tag.id + '">'
                    + tag.name
                    + '<button type="button" class="detach-tag-btn opacity-75 hover:opacity-100 transition-opacity ml-0.5" data-tag-id="' + tag.id + '">'
                    + '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>'
                    + '</button></span>';
            }).join('');
    }

    document.getElementById('attach-tag-btn').addEventListener('click', function () {
        const tagId = tagSelect.value;
        if (!tagId) return;
        fetch('/issues/' + issueId + '/tags', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ tag_id: tagId }),
        }).then(r => r.json()).then(data => { renderTags(data.tags); tagSelect.value = ''; });
    });

    tagsContainer.addEventListener('click', function (e) {
        const btn = e.target.closest('.detach-tag-btn');
        if (!btn) return;
        fetch('/issues/' + issueId + '/tags/' + btn.dataset.tagId, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
        }).then(r => r.json()).then(data => renderTags(data.tags));
    });

    // ─── MEMBERS ─────────────────────────────────────────────
    const membersContainer = document.getElementById('issue-members');
    const memberSelect     = document.getElementById('member-select');

    function renderMembers(members) {
        membersContainer.innerHTML = members.length === 0
            ? '<span class="text-xs text-slate-400">No members assigned.</span>'
            : members.map(function (m) {
                return '<div class="flex items-center justify-between py-1" data-member-id="' + m.id + '">'
                    + '<div class="flex items-center gap-2">'
                    + '<div class="w-6 h-6 rounded-full bg-brand-100 text-brand-700 text-xs font-bold flex items-center justify-center">'
                    + m.name.charAt(0).toUpperCase()
                    + '</div>'
                    + '<span class="text-sm text-slate-700">' + m.name + '</span>'
                    + '</div>'
                    + '<button type="button" class="detach-member-btn text-slate-300 hover:text-red-500 transition-colors" data-member-id="' + m.id + '">'
                    + '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>'
                    + '</button></div>';
            }).join('');
    }

    document.getElementById('attach-member-btn').addEventListener('click', function () {
        const userId = memberSelect.value;
        if (!userId) return;
        fetch('/issues/' + issueId + '/members', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ user_id: userId }),
        }).then(r => r.json()).then(data => { renderMembers(data.members); memberSelect.value = ''; });
    });

    membersContainer.addEventListener('click', function (e) {
        const btn = e.target.closest('.detach-member-btn');
        if (!btn) return;
        fetch('/issues/' + issueId + '/members/' + btn.dataset.memberId, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
        }).then(r => r.json()).then(data => renderMembers(data.members));
    });

    // ─── COMMENTS ────────────────────────────────────────────
    const commentsContainer = document.getElementById('comments-container');

    function loadComments(page) {
        page = page || 1;
        fetch('/issues/' + issueId + '/comments?page=' + page, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(r => r.text()).then(html => {
            if (page === 1) {
                commentsContainer.innerHTML = html;
            } else {
                const temp = document.createElement('div');
                temp.innerHTML = html;
                const newList   = temp.querySelector('#comments-list');
                const newPager  = temp.querySelector('#comments-pagination');
                if (newList)  document.querySelector('#comments-list').insertAdjacentHTML('beforeend', newList.innerHTML);
                if (newPager) document.querySelector('#comments-pagination').outerHTML = newPager.outerHTML;
            }
        });
    }

    commentsContainer.addEventListener('click', function (e) {
        const link = e.target.closest('a[data-comment-page]');
        if (link) { e.preventDefault(); loadComments(link.dataset.commentPage); }
    });

    loadComments(1);

    // ─── ADD COMMENT ─────────────────────────────────────────
    document.getElementById('submit-comment').addEventListener('click', function () {
        const errName = document.getElementById('error-author_name');
        const errBody = document.getElementById('error-body');
        errName.classList.add('hidden');
        errBody.classList.add('hidden');

        const authorName = document.getElementById('author_name').value;
        const body       = document.getElementById('comment_body').value;

        fetch('/issues/' + issueId + '/comments', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ author_name: authorName, body: body }),
        })
        .then(r => r.json().then(data => ({ status: r.status, data })))
        .then(({ status, data }) => {
            if (status === 422) {
                if (data.errors.author_name) { errName.textContent = data.errors.author_name[0]; errName.classList.remove('hidden'); }
                if (data.errors.body)        { errBody.textContent = data.errors.body[0];        errBody.classList.remove('hidden'); }
                return;
            }
            const c = data.comment;
            const date = new Date(c.created_at).toLocaleDateString('en-GB', { day:'2-digit', month:'short', year:'numeric' });
            const html = '<div class="flex gap-3 py-3 border-b border-slate-100 last:border-0">'
                + '<div class="w-7 h-7 rounded-full bg-slate-200 text-slate-600 text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">'
                + c.author_name.charAt(0).toUpperCase()
                + '</div>'
                + '<div class="flex-1 min-w-0">'
                + '<div class="flex items-baseline gap-2 mb-1">'
                + '<span class="text-sm font-semibold text-slate-800">' + c.author_name + '</span>'
                + '<span class="text-xs text-slate-400">' + date + '</span>'
                + '</div>'
                + '<p class="text-sm text-slate-600 leading-relaxed">' + c.body + '</p>'
                + '</div></div>';

            let list = document.getElementById('comments-list');
            if (!list) {
                commentsContainer.innerHTML = '<div id="comments-list">' + html + '</div><div id="comments-pagination"></div>';
            } else {
                list.insertAdjacentHTML('afterbegin', html);
            }
            document.getElementById('author_name').value  = '';
            document.getElementById('comment_body').value = '';
        });
    });
})();
</script>
@endpush
