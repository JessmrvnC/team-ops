<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeamOps | Management Portal</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-brand: #6366f1;
            --color-surface: #0f172a;
            --color-card: #1e293b;
        }

        /* Transcendental Perfection: Cursor & Depth */
        * { cursor: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 10 10'%3E%3Ccircle cx='5' cy='5' r='3' fill='%236366f1' fill-opacity='0.4'/%3E%3C/svg%3E"), auto; }
        a, button, input, select, textarea { cursor: pointer !important; }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(to bottom, #334155, #6366f1); border-radius: 20px; }

        .brand-glow { text-shadow: 0 0 15px rgba(99, 102, 241, 0.4); }
        .nav-link { @apply transition-all duration-500 ease-out hover:translate-x-1; }
        
        @keyframes pageReveal { from { opacity: 0; filter: blur(8px); transform: scale(0.99); } to { opacity: 1; filter: blur(0); transform: scale(1); } }
        .page-animate { animation: pageReveal 0.5s cubic-bezier(0.23, 1, 0.32, 1) forwards; }
    </style>
</head>
<body class="bg-surface text-slate-200 font-sans min-h-screen selection:bg-brand selection:text-white antialiased overflow-x-hidden">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 h-screen sticky top-0 border-r border-slate-800 flex flex-col shadow-2xl">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-brand tracking-tighter flex items-center space-x-2 brand-glow">
                    <span class="w-8 h-8 bg-brand rounded-lg flex items-center justify-center text-white text-base shadow-[0_0_15px_rgba(99,102,241,0.5)]">T</span>
                    <span>TeamOps</span>
                </h1>
            </div>
            
            <nav class="flex-1 px-4 space-y-1">
                <a href="/" class="flex items-center px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('/') ? 'bg-brand/10 text-brand font-bold' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">Home</a>
                @auth
                    <a href="{{ route('companies.index') }}" class="flex items-center px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('companies*') ? 'bg-brand/10 text-brand font-bold' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">Companies</a>
                    <a href="{{ route('employees.index') }}" class="flex items-center px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('employees*') ? 'bg-brand/10 text-brand font-bold' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">Employees</a>
                    <a href="{{ route('tasks.index') }}" class="flex items-center px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('tasks*') ? 'bg-brand/10 text-brand font-bold' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">Tasks</a>
                    @if(Auth::user()->is_admin)
                        <div class="pt-6 pb-2 px-4 text-[10px] font-bold text-slate-600 uppercase tracking-widest">Administration</div>
                        <a href="{{ route('users.index') }}" class="flex items-center px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('users*') ? 'bg-brand/10 text-brand font-bold' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">Manage Users</a>
                    @endif
                @endauth
            </nav>

            <div class="p-4 border-t border-slate-800">
                @auth
                    <div class="flex items-center justify-between">
                        <a href="{{ route('users.show', Auth::user()) }}" class="text-sm font-medium text-slate-300 hover:text-white truncate pr-2">{{ Auth::user()->name }}</a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-xs text-slate-500 hover:text-rose-400">Logout</button>
                        </form>
                    </div>
                @else
                    <div class="space-y-2">
                        <a href="{{ route('login') }}" class="block text-center text-sm bg-brand py-2 rounded-lg font-medium text-white hover:bg-indigo-500 transition">Login</a>
                        <a href="{{ route('register') }}" class="block text-center text-sm border border-slate-700 py-2 rounded-lg font-medium text-slate-300 hover:bg-slate-800 transition">Register</a>
                    </div>
                @endauth
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-y-auto page-animate">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (isset($errors) && $errors->any())
                <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-xl text-sm">
                    <div class="font-bold mb-1">Attention Required:</div>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="max-w-6xl mx-auto">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
