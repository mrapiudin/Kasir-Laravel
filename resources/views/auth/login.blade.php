<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>MRDev Shop - Sign In</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-variant": "#e1e3e4",
                        "outline-variant": "#bec8c9",
                        "surface-container": "#eceeef",
                        "surface-dim": "#d8dadb",
                        "on-background": "#191c1d",
                        "surface-tint": "#006970",
                        "surface-container-highest": "#e1e3e4",
                        "background": "#f8fafb",
                        "secondary-container": "#cfe6f2",
                        "outline": "#6f7979",
                        "on-primary-container": "#7fdae2",
                        "on-surface": "#191c1d",
                        "surface": "#f8fafb",
                        "error": "#ba1a1a",
                        "primary": "#00464b",
                        "primary-container": "#006066",
                        "surface-container-high": "#e6e8e9",
                        "inverse-primary": "#7ad5dd",
                        "primary-fixed-dim": "#7ad5dd",
                        "surface-bright": "#f8fafb",
                        "surface-container-low": "#f2f4f5",
                        "on-primary": "#ffffff",
                        "error-container": "#ffdad6",
                        "on-secondary-container": "#526772",
                        "primary-fixed": "#96f1fa",
                        "on-surface-variant": "#3f4949",
                        "secondary": "#4c616c",
                        "surface-container-lowest": "#ffffff",
                    },
                    fontFamily: {
                        "headline": ["Manrope", "sans-serif"],
                        "body": ["Inter", "sans-serif"],
                        "label": ["Inter", "sans-serif"]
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
    </style>
</head>

<body class="bg-surface font-body text-on-surface min-h-screen flex flex-col antialiased">
    <!-- Header -->
    <header class="w-full flex items-center justify-between px-10 py-6 absolute top-0 left-0 z-10">
        <a class="flex items-center gap-2 text-on-surface hover:text-primary transition-colors" href="{{ route('home') }}">
            <span class="material-symbols-outlined text-2xl">arrow_back</span>
            <span class="font-headline font-bold text-lg tracking-tight">Back</span>
        </a>
        <div class="flex items-center gap-3">
            <div class="size-6 text-primary">
                <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <path clip-rule="evenodd"
                        d="M24 18.4228L42 11.475V34.3663C42 34.7796 41.7457 35.1504 41.3601 35.2992L24 42V18.4228Z"
                        fill="currentColor" fill-rule="evenodd"></path>
                    <path clip-rule="evenodd"
                        d="M24 8.18819L33.4123 11.574L24 15.2071L14.5877 11.574L24 8.18819ZM9 15.8487L21 20.4805V37.6263L9 32.9945V15.8487ZM27 37.6263V20.4805L39 15.8487V32.9945L27 37.6263ZM25.354 2.29885C24.4788 1.98402 23.5212 1.98402 22.646 2.29885L4.98454 8.65208C3.7939 9.08038 3 10.2097 3 11.475V34.3663C3 36.0196 4.01719 37.5026 5.55962 38.098L22.9197 44.7987C23.6149 45.0671 24.3851 45.0671 25.0803 44.7987L42.4404 38.098C43.9828 37.5026 45 36.0196 45 34.3663V11.475C45 10.2097 44.2061 9.08038 43.0155 8.65208L25.354 2.29885Z"
                        fill="currentColor" fill-rule="evenodd"></path>
                </svg>
            </div>
            <span class="font-headline font-bold text-lg tracking-tight text-primary">MRDev Shop</span>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center p-6 mt-16">
        <div class="w-full max-w-[420px] bg-surface-container-lowest rounded-xl p-10 shadow-[0_20px_40px_rgba(25,28,29,0.06)] border border-surface-container-high relative overflow-hidden">
            <!-- Gradient Accent -->
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-primary to-primary-container"></div>
            
            <h1 class="font-headline text-3xl font-bold text-on-surface mb-2 text-center tracking-tight">Sign In</h1>
            <p class="text-center text-sm text-on-surface-variant mb-8">Masuk ke portal MRDev Shop</p>

            @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-sm text-red-600 font-medium">{{ $errors->first() }}</p>
            </div>
            @endif

            <form class="flex flex-col gap-5" method="POST" action="{{ route('login.post') }}">
                @csrf
                <!-- Username -->
                <div class="flex flex-col gap-2">
                    <label class="font-label text-xs uppercase tracking-[0.05em] font-semibold text-on-surface-variant" for="username">Username</label>
                    <input
                        class="w-full h-12 bg-surface-container-low border-none rounded-lg text-on-surface focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-colors font-body text-base px-4"
                        id="username" name="username" placeholder="Masukkan username" type="text" value="{{ old('username') }}" autocomplete="username" />
                </div>
                <!-- Password -->
                <div class="flex flex-col gap-2">
                    <label class="font-label text-xs uppercase tracking-[0.05em] font-semibold text-on-surface-variant" for="password">Password</label>
                    <input
                        class="w-full h-12 bg-surface-container-low border-none rounded-lg text-on-surface focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-colors font-body text-base px-4"
                        id="password" name="password" placeholder="Masukkan password" type="password" autocomplete="current-password" />
                </div>
                <!-- Remember Me -->
                <div class="flex items-center justify-between mt-1">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input class="w-5 h-5 rounded border-outline-variant bg-surface-container-lowest text-primary focus:ring-primary cursor-pointer transition-all" type="checkbox" name="remember" />
                        <span class="font-body text-sm text-on-surface-variant group-hover:text-on-surface transition-colors">Remember me</span>
                    </label>
                </div>
                <!-- Submit Button -->
                <button
                    class="mt-4 w-full h-12 rounded-lg bg-gradient-to-br from-primary to-primary-container text-on-primary font-headline font-bold text-base hover:shadow-lg transition-all flex items-center justify-center gap-2 active:scale-95"
                    type="submit">
                    Sign In
                    <span class="material-symbols-outlined text-xl">arrow_forward</span>
                </button>
            </form>
        </div>
    </main>
</body>

</html>
