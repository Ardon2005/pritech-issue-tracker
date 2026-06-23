<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Issue Tracker') — PRITECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] },
                    colors: {
                        brand: {
                            50:  '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui; }
        .badge-open        { background:#dbeafe; color:#1d4ed8; }
        .badge-in_progress { background:#fef9c3; color:#854d0e; }
        .badge-closed      { background:#dcfce7; color:#15803d; }
        .badge-low         { background:#f1f5f9; color:#475569; }
        .badge-medium      { background:#fff7ed; color:#c2410c; }
        .badge-high        { background:#fef2f2; color:#b91c1c; }
        .btn-primary { display:inline-flex; align-items:center; gap:0.375rem; background:#4f46e5; color:#fff; font-size:0.875rem; font-weight:500; padding:0.5rem 1rem; border-radius:0.5rem; transition:background 0.15s; box-shadow:0 1px 2px rgba(0,0,0,0.05); }
        .btn-primary:hover { background:#4338ca; }
        .btn-secondary { display:inline-flex; align-items:center; gap:0.375rem; background:#fff; color:#374151; font-size:0.875rem; font-weight:500; padding:0.5rem 1rem; border-radius:0.5rem; border:1px solid #e2e8f0; transition:background 0.15s; box-shadow:0 1px 2px rgba(0,0,0,0.05); }
        .btn-secondary:hover { background:#f8fafc; }
        .btn-danger { display:inline-flex; align-items:center; gap:0.375rem; background:#dc2626; color:#fff; font-size:0.875rem; font-weight:500; padding:0.5rem 1rem; border-radius:0.5rem; transition:background 0.15s; }
        .btn-danger:hover { background:#b91c1c; }
        .card { background:#fff; border-radius:0.75rem; border:1px solid #e2e8f0; box-shadow:0 1px 3px rgba(0,0,0,0.06); }
        .form-input { width:100%; border:1px solid #e2e8f0; border-radius:0.5rem; padding:0.5rem 0.75rem; font-size:0.875rem; color:#1e293b; transition:all 0.15s; outline:none; }
        .form-input:focus { border-color:transparent; box-shadow:0 0 0 2px #6366f1; }
        .form-label { display:block; font-size:0.875rem; font-weight:500; color:#374151; margin-bottom:0.375rem; }
        .form-select { border:1px solid #e2e8f0; border-radius:0.5rem; padding:0.5rem 0.75rem; font-size:0.875rem; color:#1e293b; background:#fff; outline:none; transition:all 0.15s; }
        .form-select:focus { border-color:transparent; box-shadow:0 0 0 2px #6366f1; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <nav class="bg-slate-900 border-b border-slate-800 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 flex items-center justify-between">
            <a href="{{ route('projects.index') }}" class="flex items-center gap-2.5 text-white font-semibold text-base tracking-tight">
                <span class="w-7 h-7 bg-indigo-600 rounded-md flex items-center justify-center text-xs font-bold">IT</span>
                Issue Tracker
            </a>
            <div class="flex items-center gap-6">
                <a href="{{ route('projects.index') }}"
                   class="text-slate-300 hover:text-white text-sm font-medium transition-colors {{ request()->routeIs('projects.*') ? 'text-white' : '' }}">
                    Projects
                </a>
                <a href="{{ route('issues.index') }}"
                   class="text-slate-300 hover:text-white text-sm font-medium transition-colors {{ request()->routeIs('issues.*') ? 'text-white' : '' }}">
                    Issues
                </a>
                <a href="{{ route('tags.index') }}"
                   class="text-slate-300 hover:text-white text-sm font-medium transition-colors {{ request()->routeIs('tags.*') ? 'text-white' : '' }}">
                    Tags
                </a>
                @auth
                <div class="flex items-center gap-3 ml-2 pl-4 border-l border-slate-700">
                    <span class="text-slate-400 text-sm">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-slate-400 hover:text-white text-sm transition-colors">
                            Logout
                        </button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex-1 w-full">
        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium">
                <svg class="w-4 h-4 flex-shrink-0 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white mt-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <span class="text-xs text-slate-400">PRITECH Issue Tracker</span>
            <span class="text-xs text-slate-400">Laravel {{ app()->version() }}</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>