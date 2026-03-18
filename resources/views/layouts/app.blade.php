<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    @php
        $resolveAssetUrl = function (?string $path): ?string {
            if (blank($path)) {
                return null;
            }

            return \Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])
                ? $path
                : url($path);
        };

        $metaImageUrl = $resolveAssetUrl($portfolio['meta']['image'] ?? ($portfolio['site_logo'] ?? null));
        $faviconUrl = $resolveAssetUrl($portfolio['meta']['favicon'] ?? ($portfolio['site_logo'] ?? '/favicon.ico'));
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $portfolio['meta']['title'] ?? ($portfolio['name'] . ' | ' . $portfolio['role']) }}</title>
    <meta name="description" content="{{ $portfolio['meta']['description'] ?? ($portfolio['name'] . ' is a ' . $portfolio['role'] . ' specializing in Laravel, PHP, and modern web apps.') }}">
    <meta name="keywords" content="{{ $portfolio['meta']['keywords'] ?? 'Laravel developer, PHP developer, Full Stack Developer, React, MySQL' }}">
    <meta property="og:title" content="{{ $portfolio['meta']['title'] ?? ($portfolio['name'] . ' | ' . $portfolio['role']) }}">
    <meta property="og:description" content="{{ $portfolio['meta']['description'] ?? $portfolio['intro'] }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->url() }}">
    @if ($metaImageUrl)
        <meta property="og:image" content="{{ $metaImageUrl }}">
        <meta property="og:image:alt" content="{{ $portfolio['site_logo_alt'] ?? ($portfolio['meta']['title'] ?? $portfolio['name']) }}">
        <meta name="twitter:image" content="{{ $metaImageUrl }}">
        <meta name="twitter:image:alt" content="{{ $portfolio['site_logo_alt'] ?? ($portfolio['meta']['title'] ?? $portfolio['name']) }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $portfolio['meta']['title'] ?? ($portfolio['name'] . ' | ' . $portfolio['role']) }}">
    <meta name="twitter:description" content="{{ $portfolio['meta']['description'] ?? $portfolio['intro'] }}">

    @if ($faviconUrl)
        <link rel="icon" href="{{ $faviconUrl }}">
        <link rel="shortcut icon" href="{{ $faviconUrl }}">
        <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    @endif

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
        html { scroll-behavior: smooth; }
        body { font-family: 'Manrope', sans-serif; }
        .font-display { font-family: 'Sora', sans-serif; }
        a, button { transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease; }
        a:focus-visible, button:focus-visible { outline: 2px solid #14b8a6; outline-offset: 3px; }
        @media (prefers-reduced-motion: reduce) {
            a, button { transition: none; }
        }
    </style>
    @stack('head')
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 antialiased transition-colors duration-300">
    @yield('content')

    <script>
        const nav = document.getElementById('site-nav');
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

        const onScroll = () => {
            if (!nav) return;
            nav.classList.toggle('shadow-lg', window.scrollY > 8);
        };

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    </script>
    @stack('scripts')
</body>
</html>
