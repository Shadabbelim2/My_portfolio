<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&family=Sora:wght@400;600;700&display=swap" rel="stylesheet">

    <script>
        (function () {
            try {
                const stored = localStorage.getItem('theme');
                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;

                if (stored === 'dark' || (!stored && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (error) {
                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;

                if (prefersDark) {
                    document.documentElement.classList.add('dark');
                }
            }
        })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        ink: '#0f172a',
                        mist: '#f8fafc',
                        accent: '#14b8a6',
                        glow: '#f97316'
                    },
                    fontFamily: {
                        display: ['Sora', 'sans-serif'],
                        body: ['Manrope', 'sans-serif']
                    }
                }
            }
        };
    </script>
    <style>
        body { font-family: 'Manrope', sans-serif; }
        .font-display { font-family: 'Sora', sans-serif; }
        a, button { transition: transform 0.2s ease, color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease; }
        a:hover, button:hover { transform: translateY(-2px); }
        a:focus-visible, button:focus-visible { outline: 2px solid #14b8a6; outline-offset: 3px; }
        @media (prefers-reduced-motion: reduce) {
            a, button { transition: none; }
            a:hover, button:hover { transform: none; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 antialiased transition-colors duration-300">
    <div class="min-h-screen">
        <header class="border-b border-slate-200/60 bg-white/70 backdrop-blur dark:border-slate-800/60 dark:bg-slate-950/70">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-accent">Admin</p>
                    <h1 class="font-display text-xl font-semibold">Portfolio Manager</h1>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" id="theme-toggle" class="rounded-full border border-slate-200 bg-white/70 p-2 text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-accent/50 hover:text-accent dark:border-slate-700 dark:bg-slate-900/70 dark:text-slate-200">
                        <span class="sr-only">Toggle theme</span>
                        <svg id="icon-sun" class="hidden h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364-1.414 1.414M7.05 16.95l-1.414 1.414m0-12.728 1.414 1.414M16.95 16.95l1.414 1.414M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z" />
                        </svg>
                        <svg id="icon-moon" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79z" />
                        </svg>
                    </button>
                    @auth
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-800 dark:bg-white dark:text-slate-900">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('home') }}" class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 transition hover:border-accent hover:text-accent dark:border-slate-700 dark:text-slate-300">Back to Site</a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-6 py-10">
            @yield('content')
        </main>
    </div>

    <script>
        const toggle = document.getElementById('theme-toggle');
        const iconSun = document.getElementById('icon-sun');
        const iconMoon = document.getElementById('icon-moon');

        const setTheme = (mode) => {
            const isDark = mode === 'dark';
            document.documentElement.classList.toggle('dark', isDark);
            document.body.classList.toggle('dark', isDark);
            document.documentElement.dataset.theme = mode;
            document.documentElement.style.colorScheme = mode;

            if (iconSun && iconMoon) {
                iconSun.classList.toggle('hidden', !isDark);
                iconMoon.classList.toggle('hidden', isDark);
            }

            try {
                localStorage.setItem('theme', mode);
            } catch (error) {
                // Ignore storage failures and keep the active theme applied.
            }
        };

        const initial = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
        setTheme(initial);

        toggle?.addEventListener('click', () => {
            const next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
            setTheme(next);
        });
    </script>
</body>
</html>
