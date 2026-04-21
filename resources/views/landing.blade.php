<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>MRDev Shop | The Precision Ledger</title>
    <meta name="description" content="Modern Point of Sale system for fashion brands. Uniting Staff Terminal and Admin Dashboard in a seamless retail ecosystem." />
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
                        "surface-variant": "#e1e3e4",
                        "on-primary-fixed": "#002022",
                        "on-tertiary-fixed": "#311300",
                        "on-background": "#191c1d",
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .font-headline {
            font-family: 'Manrope', sans-serif;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #00464b 0%, #006066 100%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
        }
    </style>
</head>

<body class="bg-surface font-body text-on-surface selection:bg-primary-fixed selection:text-on-primary-fixed">

    <!-- TopNavBar -->
    <nav class="flex justify-between items-center w-full px-8 py-4 sticky top-0 z-50 bg-white/70 backdrop-blur-md border-b border-slate-100 font-inter text-sm font-medium">
        <div class="flex items-center gap-8">
            <span class="text-xl font-extrabold font-headline text-primary tracking-tight">MRDev Shop</span>
            <div class="hidden md:flex gap-6 items-center">
                <a class="text-primary font-bold border-b-2 border-primary" href="#">Home</a>
                <a class="text-slate-500 hover:text-primary transition-colors" href="#features">Quick Actions</a>
                <a class="text-slate-500 hover:text-primary transition-colors" href="#cta">Support</a>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('login') }}"
                class="px-5 py-2 text-primary font-semibold hover:bg-surface-container-low transition-all rounded-lg inline-block">
                Log In
            </a>
            <a href="{{ route('login') }}"
                class="px-6 py-2.5 bg-gradient-to-br from-primary to-primary-container text-white font-semibold rounded-lg shadow-sm hover:opacity-90 transition-all inline-block">
                Get Started
            </a>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <section class="relative pt-20 pb-32 px-10 overflow-hidden">
            <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
                <div class="lg:col-span-6 z-10">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-xs font-bold tracking-widest uppercase mb-6">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">stars</span>
                        INTEGRATED POS SYSTEM
                    </div>
                    <h1 class="font-headline text-6xl font-extrabold text-on-surface tracking-tighter leading-[1.1] mb-6">
                        Modern Point of Sale <span class="text-primary">for Fashion Brands</span>
                    </h1>
                    <p class="text-lg text-on-surface-variant leading-relaxed max-w-xl mb-10">
                        Move away from cluttered, button-heavy legacy cash registers. MRDev Shop unites your Staff
                        Terminal and Admin Dashboard in a seamless, real-time retail ecosystem.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('login') }}"
                            class="px-8 py-4 bg-gradient-to-br from-primary to-primary-container text-on-primary font-headline font-bold text-lg rounded-lg shadow-xl hover:shadow-2xl transition-all inline-block">
                            Get Started
                        </a>
                        <a href="{{ route('login') }}"
                            class="px-8 py-4 bg-surface-container-highest text-on-surface font-headline font-bold text-lg rounded-lg hover:bg-surface-container-high transition-all inline-block">
                            View Demo
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6 relative">
                    <!-- Bento Grid Style Hero Visual -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4 pt-12">
                            <div class="h-64 rounded-xl overflow-hidden shadow-lg transform -rotate-2">
                                <img class="w-full h-full object-cover"
                                    alt="high-end minimalist boutique interior"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAY6yDKY248wVCyzLFfWNpI-ERCzuFsKKku9bs3ZQ_KfDTY1wceN-evI1Cv0CemF8T16WURkWWbbb_mjtu3NMEN-1aOZHoP8WECbqo0YWwMIBwEHsKAxAPbIEWStTGtTteZUHwXMmSVsJBmKq1_gSX5pspHKM5HyPUJ_LggHep9cA7IrRRmfEsPyLFdNl4fOPnYK7c3IWbpgwNtQao1gU3a4XP-9vNv7HyBPRsDPz-3cx7i8jk_exzZAm33S0NcITT5Qy269LlkvS5g" />
                            </div>
                            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
                                <span class="font-headline uppercase tracking-widest text-outline mb-2 block text-xs">Total Revenue</span>
                                <span class="font-headline text-3xl font-extrabold text-primary">Rp $$$</span>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="bg-primary p-6 rounded-xl shadow-lg text-on-primary">
                                <div class="flex justify-between items-start mb-8">
                                    <span class="material-symbols-outlined text-4xl">payments</span>
                                    <span class="text-xs font-bold bg-white/20 px-2 py-1 rounded">LIVE</span>
                                </div>
                                <p class="font-headline text-xl font-bold mb-1">Instant Checkout</p>
                                <p class="text-on-primary/70 text-sm">Synchronized with global inventory in real-time.</p>
                            </div>
                            <div class="h-80 rounded-xl overflow-hidden shadow-lg transform rotate-3">
                                <img class="w-full h-full object-cover"
                                    alt="modern tablet showing a retail dashboard"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBDrAFh4KY_UmygGT3rr5NoVDqKYfOKMj6zKfL6xEqYQ8q_kqiyL8dCmYCIiYWBkwiCbTMe97JTFGgaeRCp_Kzn0Fy4-OoI1oStCo09YcH7lpem4OTeZFbpnhsRAXuebO-HAXEaKoMkMCQz0MRlXRvcVN5DgH05A_x0QFDhULqgV0sqddP2sNNxAAh-yHUfaNMUDiQewoXmWkraHZWxmKbVSBwGP87ti7nlq7YQez-Ohb7QQv0f3ApUHmIqv1toFGjX6ip7O9IPQDFm" />
                            </div>
                        </div>
                    </div>
                    <!-- Decorative Background -->
                    <div class="absolute -top-20 -right-20 w-96 h-96 bg-primary/5 rounded-full blur-3xl -z-10"></div>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section id="features" class="py-24 bg-surface-container-low px-10">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-20">
                    <h2 class="font-headline text-4xl font-extrabold text-on-surface mb-4">Synchronized Retail Operations</h2>
                    <p class="text-on-surface-variant max-w-2xl mx-auto">Connecting your storefront checkout with powerful administrative oversight, eliminating operational chaos.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Step 1 -->
                    <div class="bg-surface-container-lowest p-10 rounded-xl flex flex-col items-start border border-outline-variant/5 hover:shadow-md transition-all">
                        <div class="w-12 h-12 bg-secondary-container rounded-lg flex items-center justify-center text-on-secondary-container mb-8">
                            <span class="material-symbols-outlined">inventory_2</span>
                        </div>
                        <span class="font-label text-xs font-bold uppercase tracking-[0.2em] text-outline mb-4">Staff Terminal</span>
                        <h3 class="font-headline text-2xl font-bold mb-4">Quick Checkout</h3>
                        <p class="text-on-surface-variant leading-relaxed">
                            Intuitive point-of-sale terminal designed for rapid transactions. Process sales instantly
                            with streamlined UX and reliable printer connectivity.
                        </p>
                    </div>
                    <!-- Step 2 -->
                    <div class="bg-surface-container-lowest p-10 rounded-xl flex flex-col items-start border border-outline-variant/5 hover:shadow-md transition-all scale-105 shadow-xl z-10">
                        <div class="w-12 h-12 bg-primary-fixed rounded-lg flex items-center justify-center text-on-primary-fixed mb-8">
                            <span class="material-symbols-outlined">point_of_sale</span>
                        </div>
                        <span class="font-label text-xs font-bold uppercase tracking-[0.2em] text-outline mb-4">Inventory</span>
                        <h3 class="font-headline text-2xl font-bold mb-4">Real-time Stock</h3>
                        <p class="text-on-surface-variant leading-relaxed">
                            Synchronize your footwear, apparel, and accessories inventory globally. Stay updated on
                            low-stock items at a glance.
                        </p>
                    </div>
                    <!-- Step 3 -->
                    <div class="bg-surface-container-lowest p-10 rounded-xl flex flex-col items-start border border-outline-variant/5 hover:shadow-md transition-all">
                        <div class="w-12 h-12 bg-tertiary-fixed rounded-lg flex items-center justify-center text-on-tertiary-fixed mb-8">
                            <span class="material-symbols-outlined">assessment</span>
                        </div>
                        <span class="font-label text-xs font-bold uppercase tracking-[0.2em] text-outline mb-4">Management</span>
                        <h3 class="font-headline text-2xl font-bold mb-4">Admin Dashboard</h3>
                        <p class="text-on-surface-variant leading-relaxed">
                            Track daily sales, total revenue, and customer activity metrics comprehensively through an
                            overview designed for retail administrators.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- IDR Highlight -->
        <section class="py-24 px-10">
            <div class="max-w-7xl mx-auto glass-card rounded-3xl p-12 lg:p-20 flex flex-col lg:flex-row gap-16 items-center shadow-2xl border border-white">
                <div class="lg:w-1/2">
                    <h2 class="font-headline text-4xl font-extrabold mb-6">Designed for Fashion Design.</h2>
                    <p class="text-lg text-on-surface-variant mb-10">
                        We understand the local landscape. From specialized IDR currency handling to localized tax
                        compliance, MRDev Shop is built for your market.
                    </p>
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-white text-xs" style="font-variation-settings: 'FILL' 1;">check</span>
                            </div>
                            <span class="font-headline font-bold text-on-surface">Integrated QRIS &amp; Local Wallets</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-white text-xs" style="font-variation-settings: 'FILL' 1;">check</span>
                            </div>
                            <span class="font-headline font-bold text-on-surface">Precision IDR Currency Inputs</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-white text-xs" style="font-variation-settings: 'FILL' 1;">check</span>
                            </div>
                            <span class="font-headline font-bold text-on-surface">Simple UI and easy UX</span>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full flex justify-center lg:justify-end items-center">
                    <div class="bg-surface-container-lowest w-full max-w-sm rounded-xl p-8 border border-outline-variant/20 flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mb-4">
                            <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">payments</span>
                        </div>
                        <h3 class="font-headline text-xl font-bold text-on-surface mb-2">Seamless Payments</h3>
                        <p class="text-on-surface-variant text-sm mb-6">Optimized for quick IDR checkouts without the UI clutter.</p>
                        <div class="flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-lg w-full justify-center text-sm font-medium text-on-surface">
                            <span class="material-symbols-outlined text-base">bolt</span>
                            Simple &amp; Fast
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section id="cta" class="py-32 bg-primary text-on-primary relative overflow-hidden">
            <!-- Background Grid -->
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <svg height="100%" width="100%" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern height="40" id="grid" patternUnits="userSpaceOnUse" width="40">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5"></path>
                        </pattern>
                    </defs>
                    <rect fill="url(#grid)" height="100%" width="100%"></rect>
                </svg>
            </div>
            <div class="max-w-4xl mx-auto text-center relative z-10">
                <h2 class="font-headline text-5xl font-extrabold mb-8 tracking-tight">Ready To Start?</h2>
                <p class="text-on-primary-container text-xl mb-12 opacity-90 leading-relaxed">
                    Empower your retail ecosystem with MRDev Shop's advanced Point of Sale and robust Admin
                    functionalities today.
                </p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                    <a href="{{ route('login') }}"
                        class="w-full sm:w-auto px-10 py-5 bg-white text-primary font-headline font-extrabold text-xl rounded-lg shadow-xl hover:scale-105 transition-transform active:opacity-90 inline-block text-center">
                        Get Started
                    </a>
                    <a href="{{ route('login') }}"
                        class="w-full sm:w-auto px-10 py-5 bg-primary-container text-on-primary-container font-headline font-bold text-xl rounded-lg border border-on-primary-container/20 hover:bg-primary-container/80 transition-all inline-block text-center">
                        Login
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-surface py-16 px-10 border-t border-outline-variant/10">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8">
            <div>
                <span class="text-2xl font-extrabold font-headline text-primary tracking-tight block mb-2">MRDev Shop</span>
                <p class="text-on-surface-variant text-sm">© 2026 MRDev Shop Management Portal. All rights reserved.</p>
            </div>
            <div class="flex gap-12">
                <div class="flex flex-col gap-3">
                    <span class="font-label font-bold text-xs uppercase tracking-widest text-outline">Product</span>
                    <a class="text-sm hover:text-primary transition-colors" href="#">Features</a>
                    <a class="text-sm hover:text-primary transition-colors" href="#">Updates</a>
                </div>
                <div class="flex flex-col gap-3">
                    <span class="font-label font-bold text-xs uppercase tracking-widest text-outline">Company</span>
                    <a class="text-sm hover:text-primary transition-colors" href="#">About</a>
                    <a class="text-sm hover:text-primary transition-colors" href="#">Privacy</a>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>
