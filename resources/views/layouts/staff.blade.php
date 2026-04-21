<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'MRDev Shop | Staff Terminal')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-tint": "#006970",
                        "on-tertiary-container": "#ffbe95",
                        "on-secondary-fixed-variant": "#354a53",
                        "inverse-primary": "#7ad5dd",
                        "secondary-fixed": "#cfe6f2",
                        "error": "#ba1a1a",
                        "surface": "#f8fafb",
                        "surface-container": "#eceeef",
                        "surface-variant": "#e1e3e4",
                        "outline": "#6f7979",
                        "inverse-on-surface": "#eff1f2",
                        "surface-container-high": "#e6e8e9",
                        "surface-bright": "#f8fafb",
                        "on-primary": "#ffffff",
                        "surface-container-low": "#f2f4f5",
                        "on-secondary": "#ffffff",
                        "on-secondary-fixed": "#071e27",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-fixed-variant": "#6b3a16",
                        "on-secondary-container": "#526772",
                        "tertiary-fixed": "#ffdbc7",
                        "primary-container": "#006066",
                        "tertiary": "#62330f",
                        "surface-dim": "#d8dadb",
                        "on-error-container": "#93000a",
                        "on-primary-fixed": "#002022",
                        "error-container": "#ffdad6",
                        "tertiary-container": "#7e4924",
                        "on-primary-container": "#7fdae2",
                        "secondary-fixed-dim": "#b4cad6",
                        "outline-variant": "#bec8c9",
                        "tertiary-fixed-dim": "#ffb688",
                        "on-tertiary": "#ffffff",
                        "on-error": "#ffffff",
                        "surface-container-highest": "#e1e3e4",
                        "secondary": "#4c616c",
                        "on-primary-fixed-variant": "#004f54",
                        "inverse-surface": "#2e3132",
                        "on-surface": "#191c1d",
                        "secondary-container": "#cfe6f2",
                        "on-surface-variant": "#3f4949",
                        "on-background": "#191c1d",
                        "background": "#f8fafb",
                        "primary-fixed": "#96f1fa",
                        "primary": "#00464b",
                        "primary-fixed-dim": "#7ad5dd",
                        "on-tertiary-fixed": "#311300"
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-headline { font-family: 'Manrope', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>
</head>

<body class="bg-surface text-on-surface antialiased">
    <!-- SideNavBar -->
    <aside class="fixed left-0 top-0 h-full flex flex-col p-4 bg-slate-50 dark:bg-slate-900 w-64 border-r-0 z-50">
        <div class="mb-8 px-4">
            <h1 class="text-xl font-extrabold text-teal-900 dark:text-teal-100 font-headline uppercase tracking-wider">MRDev Shop</h1>
            <p class="text-xs text-slate-500 font-medium uppercase tracking-widest">Staff Terminal</p>
        </div>
        <nav class="flex-1 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('staff.dashboard') ? 'bg-white text-teal-700 shadow-sm' : 'text-slate-500 hover:text-teal-600 hover:bg-white/80' }} rounded-lg font-headline text-sm font-semibold tracking-tight transition-all duration-200"
                href="{{ route('staff.dashboard') }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('staff.products*') ? 'bg-white text-teal-700 shadow-sm' : 'text-slate-500 hover:text-teal-600 hover:bg-white/80' }} rounded-lg font-headline text-sm font-semibold tracking-tight transition-all duration-200"
                href="{{ route('staff.products.index') }}">
                <span class="material-symbols-outlined">inventory_2</span>
                <span>Product</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('staff.pembelian*') ? 'bg-white text-teal-700 shadow-sm' : 'text-slate-500 hover:text-teal-600 hover:bg-white/80' }} rounded-lg font-headline text-sm font-semibold tracking-tight transition-all duration-200"
                href="{{ route('staff.pembelian.index') }}">
                <span class="material-symbols-outlined">shopping_cart</span>
                <span>Pembelian</span>
            </a>
        </nav>
        <div class="mt-auto p-4 rounded-xl bg-transparent">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-3 py-3 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-all duration-200 rounded-lg font-headline font-bold text-sm shadow-sm active:scale-95">
                    <span class="material-symbols-outlined text-lg">logout</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- TopAppBar -->
    <header class="fixed top-0 right-0 w-[calc(100%-16rem)] z-40 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md border-b border-slate-200/20 flex justify-between items-center h-16 px-8">
        <div class="flex-1 max-w-xl">
            <div class="relative group">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-teal-600 transition-colors">search</span>
                <input class="w-full bg-surface-container-low border-none rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-primary/20 transition-all outline-none" placeholder="Search data..." type="text" />
            </div>
        </div>
        <div class="flex items-center gap-4">
            <button class="p-2 text-slate-500 hover:bg-slate-100 rounded-full transition-colors relative">
                <span class="material-symbols-outlined">notifications</span>
                <span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full border-2 border-white"></span>
            </button>
            <button class="p-2 text-slate-500 hover:bg-slate-100 rounded-full transition-colors">
                <span class="material-symbols-outlined">settings</span>
            </button>
            <div class="h-8 w-[1px] bg-slate-200 mx-2"></div>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-xs font-bold font-headline text-on-surface">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-slate-500 uppercase tracking-tighter">Available</p>
                </div>
                <div class="h-10 w-10 rounded-xl overflow-hidden bg-teal-700 shadow-sm flex items-center justify-center">
                    <span class="text-white text-sm font-bold font-headline">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Canvas -->
    <main class="ml-64 pt-24 pb-12 px-10 min-h-screen">
        @yield('content')
    </main>

    <!-- FAB (Floating Action Button) untuk Pembelian -->
    <a href="{{ route('staff.pembelian.create') }}"
        class="fixed bottom-8 right-8 w-14 h-14 bg-primary text-on-primary rounded-full shadow-2xl flex items-center justify-center hover:scale-110 active:scale-95 transition-all z-50"
        title="Buat Pembelian Baru">
        <span class="material-symbols-outlined text-3xl">add_shopping_cart</span>
    </a>
</body>
</html>
