<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'MRDev Shop | Management Portal')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-tertiary-fixed-variant": "#6b3a16",
                        "on-error-container": "#93000a",
                        "on-secondary-fixed": "#071e27",
                        "on-error": "#ffffff",
                        "error": "#ba1a1a",
                        "on-secondary": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "error-container": "#ffdad6",
                        "surface-container-lowest": "#ffffff",
                        "on-surface": "#191c1d",
                        "on-tertiary-container": "#ffbe95",
                        "surface-container-high": "#e6e8e9",
                        "secondary-fixed": "#cfe6f2",
                        "primary": "#00464b",
                        "outline-variant": "#bec8c9",
                        "on-primary": "#ffffff",
                        "on-secondary-fixed-variant": "#354a53",
                        "primary-fixed": "#96f1fa",
                        "secondary-fixed-dim": "#b4cad6",
                        "primary-container": "#006066",
                        "on-surface-variant": "#3f4949",
                        "outline": "#6f7979",
                        "tertiary-fixed": "#ffdbc7",
                        "primary-fixed-dim": "#7ad5dd",
                        "secondary-container": "#cfe6f2",
                        "surface-bright": "#f8fafb",
                        "tertiary-fixed-dim": "#ffb688",
                        "surface-container-low": "#f2f4f5",
                        "inverse-surface": "#2e3132",
                        "surface-container-highest": "#e1e3e4",
                        "inverse-on-surface": "#eff1f2",
                        "on-secondary-container": "#526772",
                        "tertiary-container": "#7e4924",
                        "inverse-primary": "#7ad5dd",
                        "on-primary-fixed-variant": "#004f54",
                        "surface-tint": "#006970",
                        "surface": "#f8fafb",
                        "surface-container": "#eceeef",
                        "on-primary-container": "#7fdae2",
                        "secondary": "#4c616c",
                        "surface-dim": "#d8dadb",
                        "tertiary": "#62330f",
                        "background": "#f8fafb"
                    },
                    fontFamily: {
                        "headline": ["Manrope"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    },
                    borderRadius: { "DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem" },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        body { font-family: 'Inter', sans-serif; }
        .font-headline { font-family: 'Manrope', sans-serif; }
        .nav-active { @apply bg-white text-teal-700 shadow-sm; }
        .nav-inactive { @apply text-slate-500 hover:text-teal-600 hover:bg-white/80; }
    </style>
</head>

<body class="bg-surface text-on-surface antialiased">
    <!-- SideNavBar -->
    <aside class="fixed left-0 top-0 h-full flex flex-col p-4 bg-slate-50 dark:bg-slate-900 w-64 border-r-0 z-50">
        <div class="mb-8 px-4">
            <h1 class="text-xl font-extrabold text-teal-900 dark:text-teal-100 font-headline uppercase tracking-wider">MRDev Shop</h1>
            <p class="text-xs text-slate-500 font-medium uppercase tracking-widest">Management Portal</p>
        </div>
        <nav class="flex-1 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-white text-teal-700 shadow-sm' : 'text-slate-500 hover:text-teal-600 hover:bg-white/80' }} rounded-lg text-sm font-semibold tracking-tight transition-all duration-200"
                href="{{ route('admin.dashboard') }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.products*') ? 'bg-white text-teal-700 shadow-sm' : 'text-slate-500 hover:text-teal-600 hover:bg-white/80' }} rounded-lg text-sm font-semibold tracking-tight transition-all duration-200"
                href="{{ route('admin.products.index') }}">
                <span class="material-symbols-outlined">inventory_2</span>
                <span>Inventory</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.transactions*') ? 'bg-white text-teal-700 shadow-sm' : 'text-slate-500 hover:text-teal-600 hover:bg-white/80' }} rounded-lg text-sm font-semibold tracking-tight transition-all duration-200"
                href="{{ route('admin.transactions.index') }}">
                <span class="material-symbols-outlined">receipt_long</span>
                <span>Transactions</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.users*') ? 'bg-white text-teal-700 shadow-sm' : 'text-slate-500 hover:text-teal-600 hover:bg-white/80' }} rounded-lg text-sm font-semibold tracking-tight transition-all duration-200"
                href="{{ route('admin.users.index') }}">
                <span class="material-symbols-outlined">group</span>
                <span>Users</span>
            </a>
        </nav>
        <div class="mt-auto p-4 rounded-xl bg-transparent">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-3 py-3 border border-slate-200 text-slate-600 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-all duration-200 rounded-lg font-headline font-bold text-sm shadow-sm active:scale-95">
                    <span class="material-symbols-outlined text-lg">logout</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- TopNavBar -->
    <header class="flex justify-between items-center py-3 sticky top-0 z-40 ml-64 bg-white/70 backdrop-blur-md border-b border-slate-100 shadow-sm w-[calc(100%-16rem)] pr-10 pl-8">
        <div class="flex items-center gap-4 flex-1">
            <div class="relative w-full max-w-md">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg">search</span>
                <input class="w-full bg-surface-container-low border-none rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Search orders, products, or customers..." type="text" />
            </div>
        </div>
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-3">
                <button class="p-2 text-slate-500 hover:bg-slate-100 rounded-full transition-colors relative">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full border-2 border-white"></span>
                </button>
                <button class="p-2 text-slate-500 hover:bg-slate-100 rounded-full transition-colors">
                    <span class="material-symbols-outlined">help_outline</span>
                </button>
            </div>
            <div class="flex items-center gap-3 ml-2">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-bold font-headline text-on-surface">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wider">Store Admin</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-teal-700 flex items-center justify-center ring-2 ring-slate-100">
                    <span class="text-white text-xs font-bold font-headline">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="ml-64 p-10 min-h-screen">
        @yield('content')
    </main>

</body>
</html>
