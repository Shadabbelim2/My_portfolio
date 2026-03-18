@extends('layouts.app')

@php
    $navItems = $portfolio['nav'] ?? [];
    $experiences = $portfolio['experience']['items'] ?? [];
    $skills = $portfolio['skills']['items'] ?? [];
    $projects = $portfolio['projects']['items'] ?? [];
    $socials = $portfolio['contact']['socials'] ?? [];
    $siteLogo = $portfolio['site_logo'] ?? null;
    $siteLogoAlt = $portfolio['site_logo_alt'] ?? ($portfolio['name'] . ' logo');
    $education = $portfolio['education'] ?? [];
    $educationItems = collect([
        [
            'heading' => $education['heading'] ?? 'Education',
            'degree' => $education['degree'] ?? '',
            'college' => $education['college'] ?? '',
            'year' => $education['year'] ?? '',
            'score' => $education['cgpa'] ?? '',
            'score_label' => $education['score_label'] ?? 'Academic Score',
            'objective' => $portfolio['objective'] ?? '',
            'is_primary' => true,
        ],
        [
            'heading' => $education['heading'] ?? 'Education',
            'degree' => $education['secondary_degree'] ?? '',
            'college' => $education['secondary_college'] ?? '',
            'year' => $education['secondary_year'] ?? '',
            'score' => $education['secondary_score'] ?? '',
            'score_label' => $education['secondary_score_label'] ?? 'Academic Score',
            'objective' => null,
            'is_primary' => false,
        ],
    ])->filter(fn ($item) => !empty($item['degree']) || !empty($item['college']))->values();
    $educationStats = $educationItems
        ->flatMap(function ($item) {
            return array_values(array_filter([
                !empty($item['year'])
                    ? [
                        'value' => $item['year'],
                        'label' => $item['degree'],
                    ]
                    : null,
                !empty($item['score'])
                    ? [
                        'value' => $item['score'],
                        'label' => $item['score_label'],
                    ]
                    : null,
            ]));
        })
        ->values();
    $highlightItems = collect($portfolio['hero']['highlights'] ?? [])
        ->filter(fn ($item) => !empty($item['label']) && !empty($item['value']))
        ->values();
    $featuredProject = collect($projects)->firstWhere('featured', true) ?? ($projects[0] ?? null);

    $nameParts = preg_split('/\s+/', trim($portfolio['name']), 2) ?: [$portfolio['name']];
    $firstName = $nameParts[0] ?? $portfolio['name'];
    $lastName = $nameParts[1] ?? '';

    $serviceCards = [
        [
            'title' => 'Frontend Development',
            'description' => 'Crafting intuitive, responsive interfaces with React and modern CSS systems.',
            'tone' => 'emerald',
            'icon' => 'panels',
        ],
        [
            'title' => 'Backend Engineering',
            'description' => 'Designing dependable APIs, business logic, and database flows with Laravel and Python.',
            'tone' => 'cyan',
            'icon' => 'server',
        ],
        [
            'title' => 'API Architecture',
            'description' => 'Connecting products with scalable integrations, automation, and third-party services.',
            'tone' => 'violet',
            'icon' => 'cpu',
        ],
    ];

    $contactItems = array_values(array_filter([
        [
            'label' => 'Email',
            'value' => $portfolio['contact']['email'] ?? null,
            'href' => !empty($portfolio['contact']['email']) ? 'mailto:' . $portfolio['contact']['email'] : null,
            'icon' => 'mail',
        ],
        [
            'label' => 'Phone',
            'value' => $portfolio['contact']['phone'] ?? null,
            'href' => !empty($portfolio['contact']['phone']) ? 'tel:' . preg_replace('/\s+/', '', $portfolio['contact']['phone']) : null,
            'icon' => 'phone',
        ],
        [
            'label' => 'Location',
            'value' => $portfolio['contact']['location'] ?? null,
            'href' => null,
            'icon' => 'map',
        ],
    ], fn ($item) => !empty($item['value'])));

    $skillPalette = [
        'laravel' => '#ff2d20',
        'php' => '#777bb4',
        'react' => '#61dafb',
        'javascript' => '#f7df1e',
        'django' => '#092e20',
        'mysql' => '#00758f',
        'tailwind css' => '#38b2ac',
        'python' => '#3776ab',
        'docker' => '#2496ed',
        'aws' => '#ff9900',
    ];
    $fallbackSkillColors = ['#34d399', '#38bdf8', '#a855f7', '#fb7185', '#f59e0b', '#60a5fa', '#f97316'];
    $skillColor = function (string $name, int $index) use ($skillPalette, $fallbackSkillColors): string {
        return $skillPalette[strtolower($name)] ?? $fallbackSkillColors[$index % count($fallbackSkillColors)];
    };

    $projectGradients = [
        'linear-gradient(135deg, rgba(16, 185, 129, 0.95), rgba(6, 182, 212, 0.86))',
        'linear-gradient(135deg, rgba(59, 130, 246, 0.92), rgba(168, 85, 247, 0.84))',
        'linear-gradient(135deg, rgba(249, 115, 22, 0.92), rgba(236, 72, 153, 0.82))',
    ];
    $projectGradient = function (int $index) use ($projectGradients): string {
        return $projectGradients[$index % count($projectGradients)];
    };

    $linkFor = function (string $needle) use ($socials): ?string {
        foreach ($socials as $social) {
            if (str_contains(strtolower($social['label'] ?? ''), $needle)) {
                return $social['url'] ?? null;
            }
        }

        return null;
    };

    $linkedinUrl = $linkFor('linkedin');
    $githubUrl = $linkFor('github');
    $emailUrl = $linkFor('email') ?? (!empty($portfolio['contact']['email']) ? 'mailto:' . $portfolio['contact']['email'] : null);
@endphp

@push('head')
    <style>
        :root {
            color-scheme: light;
            --page-bg: #eef4ff;
            --nav-bg: rgba(255, 255, 255, 0.78);
            --surface: rgba(255, 255, 255, 0.7);
            --surface-strong: rgba(255, 255, 255, 0.88);
            --surface-soft: rgba(15, 23, 42, 0.05);
            --border-subtle: rgba(15, 23, 42, 0.1);
            --text-main: #0f172a;
            --text-soft: #334155;
            --text-muted: #64748b;
            --accent: #10b981;
            --accent-strong: #059669;
            --glow-primary: rgba(16, 185, 129, 0.16);
            --glow-secondary: rgba(56, 189, 248, 0.18);
            --section-tint: rgba(15, 23, 42, 0.03);
            --hero-grid: rgba(15, 23, 42, 0.08);
            --shadow-panel: 0 28px 80px rgba(15, 23, 42, 0.12);
            --input-bg: rgba(255, 255, 255, 0.86);
        }

        html.dark {
            color-scheme: dark;
            --page-bg: #020617;
            --nav-bg: rgba(2, 6, 23, 0.68);
            --surface: rgba(15, 23, 42, 0.72);
            --surface-strong: rgba(15, 23, 42, 0.92);
            --surface-soft: rgba(255, 255, 255, 0.05);
            --border-subtle: rgba(255, 255, 255, 0.09);
            --text-main: #e2e8f0;
            --text-soft: #cbd5e1;
            --text-muted: #94a3b8;
            --accent: #34d399;
            --accent-strong: #10b981;
            --glow-primary: rgba(16, 185, 129, 0.16);
            --glow-secondary: rgba(14, 165, 233, 0.16);
            --section-tint: rgba(15, 23, 42, 0.45);
            --hero-grid: rgba(148, 163, 184, 0.12);
            --shadow-panel: 0 28px 80px rgba(2, 6, 23, 0.42);
            --input-bg: rgba(255, 255, 255, 0.04);
        }

        .portfolio-shell {
            background-color: var(--page-bg);
            background-image:
                radial-gradient(circle at 12% 12%, var(--glow-primary), transparent 30%),
                radial-gradient(circle at 88% 8%, var(--glow-secondary), transparent 28%);
        }

        .glass-panel {
            background: var(--surface);
            border: 1px solid var(--border-subtle);
            box-shadow: var(--shadow-panel);
            backdrop-filter: blur(18px);
        }

        .glass-strong {
            background: var(--surface-strong);
            border: 1px solid var(--border-subtle);
            box-shadow: var(--shadow-panel);
            backdrop-filter: blur(20px);
        }

        .mesh-grid {
            background-image:
                linear-gradient(to right, var(--hero-grid) 1px, transparent 1px),
                linear-gradient(to bottom, var(--hero-grid) 1px, transparent 1px);
            background-size: 72px 72px;
            mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.9), transparent 82%);
        }

        .section-band {
            background: var(--section-tint);
        }

        .section-rule {
            width: 6rem;
            height: 4px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--accent), rgba(56, 189, 248, 0.9));
            box-shadow: 0 0 24px rgba(16, 185, 129, 0.18);
        }

        .hero-portrait::before {
            content: '';
            position: absolute;
            inset: -1rem;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.28), rgba(56, 189, 248, 0.16));
            filter: blur(36px);
            border-radius: 999px;
            z-index: -1;
        }

        .theme-chip {
            background: var(--surface-strong);
            border: 1px solid var(--border-subtle);
            color: var(--text-main);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08);
        }

        .project-thumb::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.05), rgba(15, 23, 42, 0.75));
        }

        .skill-fill {
            transition: width 1.2s cubic-bezier(0.22, 1, 0.36, 1);
        }

        [data-reveal] {
            opacity: 0;
            transform: translate3d(0, 26px, 0);
            transition:
                opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
        }

        [data-reveal="left"] {
            transform: translate3d(-48px, 0, 0);
        }

        [data-reveal="right"] {
            transform: translate3d(48px, 0, 0);
        }

        [data-reveal="scale"] {
            transform: scale(0.94);
        }

        [data-reveal].is-visible {
            opacity: 1;
            transform: none;
        }

        @media (prefers-reduced-motion: reduce) {
            [data-reveal] {
                opacity: 1;
                transform: none;
                transition: none;
            }

            .skill-fill {
                transition: none;
            }
        }
    </style>
@endpush

@section('content')
    <div class="portfolio-shell relative min-h-screen overflow-x-hidden text-[var(--text-main)] selection:bg-emerald-500/30 selection:text-emerald-500">
        <div id="scroll-progress" class="pointer-events-none fixed inset-x-0 top-0 z-50 h-1 origin-left bg-gradient-to-r from-emerald-400 via-cyan-400 to-sky-500" style="transform: scaleX(0);"></div>

        <nav id="site-nav" class="fixed inset-x-0 top-0 z-40 border-b border-[var(--border-subtle)] bg-[var(--nav-bg)] backdrop-blur-xl">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-6">
                <a href="#hero" class="flex items-center gap-3 text-[var(--text-main)]">
                    @if (!empty($siteLogo))
                        <img src="{{ $siteLogo }}" alt="{{ $siteLogoAlt }}" class="h-11 w-auto max-w-[11.5rem] object-contain">
                    @endif
                    <span class="font-display text-xl font-bold tracking-tight {{ !empty($siteLogo) ? 'hidden sm:inline-flex' : '' }}">
                        {{ $firstName }}
                        @if ($lastName !== '')
                            <span class="text-emerald-500">{{ $lastName }}</span>
                        @endif
                    </span>
                </a>

                <div class="hidden items-center gap-8 text-sm font-medium md:flex">
                    @foreach ($navItems as $item)
                        <a href="{{ $item['href'] }}" class="text-[var(--text-soft)] hover:text-emerald-400">{{ $item['label'] }}</a>
                    @endforeach
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" id="theme-toggle" class="theme-chip inline-flex h-11 w-11 items-center justify-center rounded-full transition hover:-translate-y-0.5 hover:border-emerald-500/40 hover:text-emerald-400">
                        <span class="sr-only">Toggle theme</span>
                        <svg id="icon-sun" class="hidden h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364-1.414 1.414M7.05 16.95l-1.414 1.414m0-12.728 1.414 1.414M16.95 16.95l1.414 1.414M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z" />
                        </svg>
                        <svg id="icon-moon" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79z" />
                        </svg>
                    </button>

                    <a href="{{ $portfolio['hero']['hire_me_url'] ?? '#contact' }}" class="hidden rounded-full bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-slate-950 shadow-lg shadow-emerald-500/20 transition hover:-translate-y-0.5 hover:bg-emerald-400 md:inline-flex">
                        {{ $portfolio['hero']['hire_me_label'] }}
                    </a>

                    <button type="button" id="menu-toggle" class="theme-chip inline-flex h-11 w-11 items-center justify-center rounded-full transition hover:-translate-y-0.5 md:hidden" aria-expanded="false" aria-controls="mobile-nav">
                        <span class="sr-only">Toggle navigation</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <div id="mobile-nav" class="hidden border-t border-[var(--border-subtle)] bg-[var(--nav-bg)] md:hidden">
                <div class="mx-auto flex max-w-7xl flex-col gap-4 px-6 py-5">
                    @foreach ($navItems as $item)
                        <a href="{{ $item['href'] }}" class="text-sm font-medium text-[var(--text-soft)] hover:text-emerald-400">{{ $item['label'] }}</a>
                    @endforeach
                    <a href="{{ $portfolio['hero']['hire_me_url'] ?? '#contact' }}" class="inline-flex w-full items-center justify-center rounded-full bg-emerald-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-emerald-500/20">
                        {{ $portfolio['hero']['hire_me_label'] }}
                    </a>
                </div>
            </div>
        </nav>

        <section id="hero" class="relative flex min-h-screen items-center overflow-hidden pt-16">
            <div class="pointer-events-none absolute inset-0">
                <div class="mesh-grid absolute inset-0"></div>
                <div class="absolute inset-y-0 left-[8%] w-72 rounded-full bg-emerald-500/10 blur-3xl"></div>
                <div class="absolute right-[10%] top-[12%] h-72 w-72 rounded-full bg-cyan-500/10 blur-3xl"></div>
                <div class="absolute bottom-[12%] right-[22%] h-56 w-56 rounded-full bg-violet-500/10 blur-3xl"></div>
            </div>

            <div class="relative z-10 mx-auto grid max-w-7xl items-center gap-16 px-6 pb-20 pt-20 md:grid-cols-[1.05fr_0.95fr]">
                <div data-reveal="left" class="max-w-2xl">
                    <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-mono uppercase tracking-[0.28em] text-emerald-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" />
                        </svg>
                        <span>{{ $portfolio['role'] }}</span>
                    </div>

                    <h1 class="font-display text-5xl font-bold leading-[0.92] tracking-tight text-[var(--text-main)] sm:text-6xl md:text-7xl xl:text-[5.75rem]">
                        Building<br>
                        <span class="bg-gradient-to-r from-emerald-400 via-cyan-400 to-sky-500 bg-clip-text text-transparent">Digital Worlds.</span>
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-8 text-[var(--text-muted)]">
                        {{ $portfolio['intro'] }}
                        @if (!empty($portfolio['objective']))
                            {{ $portfolio['objective'] }}
                        @endif
                    </p>

                    <div class="mt-8 flex flex-wrap gap-4">
                        @if (!empty($portfolio['resume_url']))
                            <a href="{{ $portfolio['resume_url'] }}" class="inline-flex items-center gap-2 rounded-2xl bg-emerald-500 px-8 py-4 text-sm font-bold text-slate-950 shadow-lg shadow-emerald-500/20 transition hover:-translate-y-1 hover:bg-emerald-400" download>
                                <span>{{ $portfolio['hero']['cta_primary'] }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v12m0 0 5-5m-5 5-5-5M4 21h16" />
                                </svg>
                            </a>
                        @endif

                        <a href="{{ $portfolio['hero']['cta_secondary_url'] ?? '#contact' }}" class="inline-flex items-center gap-2 rounded-2xl border border-[var(--border-subtle)] bg-[var(--surface)] px-8 py-4 text-sm font-bold text-[var(--text-main)] transition hover:-translate-y-1 hover:border-emerald-500/30 hover:text-emerald-400">
                            <span>{{ $portfolio['hero']['cta_secondary'] }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </a>
                    </div>

                    <div class="mt-10 flex flex-wrap gap-3">
                        @if (!empty($portfolio['contact']['location']))
                            <span class="inline-flex items-center gap-2 rounded-full border border-[var(--border-subtle)] bg-[var(--surface-soft)] px-4 py-2 text-sm text-[var(--text-soft)]">
                                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                {{ $portfolio['contact']['location'] }}
                            </span>
                        @endif
                        @if (!empty($portfolio['contact']['email']))
                            <a href="mailto:{{ $portfolio['contact']['email'] }}" class="inline-flex items-center gap-2 rounded-full border border-[var(--border-subtle)] bg-[var(--surface-soft)] px-4 py-2 text-sm text-[var(--text-soft)] transition hover:border-emerald-500/30 hover:text-emerald-400">
                                {{ $portfolio['contact']['email'] }}
                            </a>
                        @endif
                    </div>
                </div>

                <div data-reveal="right" class="hero-portrait relative hidden md:block">
                    <div class="glass-strong group relative mx-auto max-w-md rounded-[2rem] p-4">
                        <div class="relative overflow-hidden rounded-[1.7rem] border border-white/10 bg-slate-900">
                            <img src="{{ $portfolio['profile_image'] }}" alt="{{ $portfolio['name'] }}" class="h-full w-full object-cover transition duration-700 md:grayscale md:group-hover:grayscale-0">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/10 to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 p-6">
                                <div class="flex items-end justify-between gap-4">
                                    <div>
                                        <h3 class="font-display text-2xl font-bold text-white">{{ $portfolio['name'] }}</h3>
                                        <p class="mt-1 text-sm font-mono uppercase tracking-[0.28em] text-emerald-400">
                                            {{ $highlightItems[0]['value'] ?? 'Backend + UX' }}
                                        </p>
                                    </div>
                                    <div class="flex gap-2">
                                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-white backdrop-blur-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 16l4-4-4-4M6 8l-4 4 4 4m8.5-12l-5 16" />
                                            </svg>
                                        </span>
                                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-white backdrop-blur-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <rect x="3" y="3" width="18" height="7" rx="2" />
                                                <rect x="3" y="14" width="18" height="7" rx="2" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 18h.01" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($highlightItems->isNotEmpty())
                            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                @foreach ($highlightItems->take(2) as $highlight)
                                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-4 backdrop-blur-sm">
                                        <p class="text-[0.7rem] font-mono uppercase tracking-[0.28em] text-slate-400">{{ $highlight['label'] }}</p>
                                        <p class="mt-2 text-sm font-semibold text-white">{{ $highlight['value'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <a href="#about" class="absolute bottom-10 left-1/2 z-10 -translate-x-1/2 text-[var(--text-muted)] transition hover:text-emerald-400">
                <span class="sr-only">Scroll to about section</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 6l6 6-6 6" />
                </svg>
            </a>
        </section>

        <main>
            <section id="about" class="relative py-24">
                <div class="mx-auto grid max-w-7xl items-stretch gap-10 px-6 lg:gap-14 xl:grid-cols-[minmax(0,1.02fr)_minmax(0,0.98fr)]">
                    <div data-reveal="left" class="flex h-full flex-col">
                        <div class="max-w-2xl">
                            <span class="block text-sm font-mono uppercase tracking-[0.32em] text-emerald-400">{{ $portfolio['about']['label'] }}</span>
                            <h2 class="mt-3 font-display text-4xl font-bold tracking-tight text-[var(--text-main)] md:text-5xl">{{ $portfolio['about']['heading'] }}</h2>
                            <div class="section-rule mt-5"></div>

                            <p class="mt-8 text-lg leading-8 text-[var(--text-muted)]">{{ $portfolio['about']['description'] }}</p>
                            <p class="mt-6 text-lg leading-8 text-[var(--text-muted)]">{{ $portfolio['objective'] }}</p>
                            <p class="mt-6 text-lg leading-8 text-[var(--text-muted)]">{{ $portfolio['about_description'] }}</p>
                        </div>

                        @if ($educationStats->isNotEmpty())
                            <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:mt-auto xl:pt-10">
                                @foreach ($educationStats as $stat)
                                    <div class="glass-panel rounded-[1.6rem] p-6 transition hover:-translate-y-1 hover:border-emerald-500/30">
                                        <div class="text-3xl font-bold text-emerald-400">{{ $stat['value'] }}</div>
                                        <div class="mt-2 text-sm font-mono uppercase tracking-[0.24em] text-[var(--text-muted)]">{{ $stat['label'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="grid content-start gap-6" data-reveal="scale">
                        @foreach ($serviceCards as $card)
                            <div class="glass-panel flex h-full items-start gap-4 rounded-[1.6rem] p-6 transition hover:-translate-y-1 hover:border-emerald-500/30">
                                <div class="@if ($card['tone'] === 'emerald') bg-emerald-500/10 text-emerald-400 @elseif ($card['tone'] === 'cyan') bg-cyan-500/10 text-cyan-400 @else bg-violet-500/10 text-violet-400 @endif rounded-2xl p-3">
                                    @if ($card['icon'] === 'panels')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9h18M9 21V9" />
                                        </svg>
                                    @elseif ($card['icon'] === 'server')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <rect x="2.5" y="3" width="19" height="7" rx="2" />
                                            <rect x="2.5" y="14" width="19" height="7" rx="2" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 6.5h.01M7 17.5h.01" />
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <rect x="4" y="4" width="16" height="16" rx="2" />
                                            <rect x="9" y="9" width="6" height="6" rx="1" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5M17.5 17.5L19 19" />
                                        </svg>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-[var(--text-main)]">{{ $card['title'] }}</h3>
                                    <p class="mt-2 text-sm leading-7 text-[var(--text-muted)]">{{ $card['description'] }}</p>
                                </div>
                            </div>
                        @endforeach

                        @foreach ($educationItems as $educationItem)
                            <div class="glass-panel h-full rounded-[1.6rem] p-6 transition hover:-translate-y-1 hover:border-emerald-500/30">
                                <div class="flex flex-wrap items-start gap-4">
                                    <div>
                                        <p class="text-sm font-mono uppercase tracking-[0.24em] text-emerald-400">
                                            {{ $educationItem['is_primary'] ? $educationItem['heading'] : 'Previous Qualification' }}
                                        </p>
                                        <div class="mt-3 flex flex-wrap items-center gap-3">
                                            <h3 class="text-xl font-bold text-[var(--text-main)]">{{ $educationItem['degree'] }}</h3>
                                            @if (!empty($educationItem['year']))
                                                <span class="rounded-full border border-[var(--border-subtle)] bg-[var(--surface-soft)] px-3 py-1 text-xs font-mono uppercase tracking-[0.24em] text-[var(--text-soft)]">
                                                    {{ $educationItem['year'] }}
                                                </span>
                                            @endif
                                            @if (!empty($educationItem['score']))
                                                <span class="rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-mono uppercase tracking-[0.24em] text-emerald-400">
                                                    {{ $educationItem['score'] }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="mt-3 text-base font-semibold text-[var(--text-soft)]">{{ $educationItem['college'] }}</p>
                                    </div>
                                </div>

                                @if (!empty($educationItem['objective']))
                                    <p class="mt-4 text-sm leading-7 text-[var(--text-muted)]">{{ $portfolio['about']['objective_heading'] }}: {{ $educationItem['objective'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="skills" class="section-band py-24">
                <div class="mx-auto max-w-7xl px-6">
                    <div data-reveal="left" class="mb-12">
                        <span class="block text-sm font-mono uppercase tracking-[0.32em] text-emerald-400">{{ $portfolio['skills']['label'] }}</span>
                        <h2 class="mt-3 font-display text-4xl font-bold tracking-tight text-[var(--text-main)] md:text-5xl">{{ $portfolio['skills']['heading'] }}</h2>
                        <div class="section-rule mt-5"></div>
                    </div>

                    <div class="grid gap-8 md:grid-cols-2">
                        @forelse ($skills as $index => $skill)
                            @php
                                $color = $skillColor($skill['name'], $index);
                            @endphp
                            <div data-reveal style="transition-delay: {{ $index * 90 }}ms;" class="glass-panel rounded-[1.8rem] p-6">
                                <div class="mb-3 flex items-center justify-between gap-4">
                                    <span class="flex items-center gap-3 text-lg font-semibold text-[var(--text-main)]">
                                        <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $color }};"></span>
                                        {{ $skill['name'] }}
                                    </span>
                                    <span class="text-sm font-mono text-emerald-400">{{ $skill['level'] }}%</span>
                                </div>
                                <div class="h-3 overflow-hidden rounded-full bg-[var(--surface-soft)]">
                                    <div data-skill-level="{{ $skill['level'] }}" class="skill-fill relative h-full rounded-full" style="width: 0%; background-color: {{ $color }};">
                                        <div class="absolute inset-0 bg-white/40"></div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="glass-panel rounded-[1.8rem] p-6 text-sm text-[var(--text-muted)]">
                                Add your skills from the admin panel.
                            </div>
                        @endforelse
                    </div>

                    @if (!empty($skills))
                        <div data-reveal="up" class="mt-16 flex flex-wrap justify-center gap-3">
                            @foreach ($skills as $skill)
                                <span class="rounded-full border border-[var(--border-subtle)] bg-[var(--surface)] px-4 py-2 text-sm font-mono text-[var(--text-muted)] transition hover:border-emerald-500/30 hover:text-emerald-400">
                                    {{ $skill['name'] }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            <section id="projects" class="py-24">
                <div class="mx-auto max-w-7xl px-6">
                    <div data-reveal="left" class="mb-12">
                        <span class="block text-sm font-mono uppercase tracking-[0.32em] text-emerald-400">{{ $portfolio['projects']['label'] }}</span>
                        <h2 class="mt-3 font-display text-4xl font-bold tracking-tight text-[var(--text-main)] md:text-5xl">Selected work &amp; experiments</h2>
                        <div class="section-rule mt-5"></div>
                    </div>

                    <div class="grid gap-8 md:grid-cols-2 xl:grid-cols-3">
                        @forelse ($projects as $index => $project)
                            <div data-reveal="scale" style="transition-delay: {{ $index * 100 }}ms;" class="group flex h-full flex-col">
                                <div class="glass-panel flex h-full flex-col rounded-[2rem] p-5 transition duration-300 hover:-translate-y-2 hover:border-emerald-500/30">
                                    <div class="project-thumb relative mb-6 aspect-[16/10] overflow-hidden rounded-[1.5rem] border border-white/10">
                                        @if (!empty($project['image']))
                                            <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-slate-950/5"></div>
                                        @else
                                            <div class="absolute inset-0 transition duration-500 group-hover:scale-110" style="background: {{ $projectGradient($index) }};"></div>
                                            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.28),transparent_35%)]"></div>
                                        @endif
                                        <div class="absolute right-4 top-4 z-10 flex gap-3 opacity-0 transition duration-300 group-hover:opacity-100">
                                            <a href="{{ $project['link'] }}" class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white text-slate-900 shadow-xl transition hover:scale-105" target="_blank" rel="noreferrer">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 3h6m0 0v6m0-6L10 14M21 14v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4" />
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="absolute inset-x-0 bottom-0 z-10 p-5">
                                            <p class="text-[0.7rem] font-mono uppercase tracking-[0.3em] text-white/70">{{ collect($project['tech'] ?? [])->take(3)->implode(' • ') }}</p>
                                            <h3 class="mt-2 font-display text-2xl font-bold text-white">{{ $project['title'] }}</h3>
                                        </div>
                                    </div>

                                    <p class="text-sm leading-7 text-[var(--text-muted)]">{{ $project['description'] }}</p>

                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @foreach (collect($project['tech'] ?? [])->take(4) as $tech)
                                            <span class="rounded-md bg-emerald-500/10 px-2.5 py-1 text-[10px] font-mono uppercase tracking-[0.24em] text-emerald-400">{{ $tech }}</span>
                                        @endforeach
                                    </div>

                                    <a href="{{ $project['link'] }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-emerald-400 transition hover:text-emerald-300" target="_blank" rel="noreferrer">
                                        {{ $portfolio['projects']['cta_label'] }}
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 6l6 6-6 6" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="glass-panel rounded-[1.8rem] p-6 text-sm text-[var(--text-muted)]">
                                Add your projects from the admin panel.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

            <section id="experience" class="section-band py-24">
                <div class="mx-auto max-w-4xl px-6">
                    <div data-reveal="left" class="mb-12">
                        <span class="block text-sm font-mono uppercase tracking-[0.32em] text-emerald-400">{{ $portfolio['experience']['label'] }}</span>
                        <h2 class="mt-3 font-display text-4xl font-bold tracking-tight text-[var(--text-main)] md:text-5xl">{{ $portfolio['experience']['heading'] }}</h2>
                        <div class="section-rule mt-5"></div>
                    </div>

                    <div class="space-y-10">
                        @forelse ($experiences as $index => $experience)
                            <div data-reveal="left" style="transition-delay: {{ $index * 120 }}ms;" class="relative border-l border-emerald-500/30 pl-10">
                                <div class="absolute -left-[9px] top-1 h-4 w-4 rounded-full bg-emerald-500 shadow-[0_0_0_6px_rgba(16,185,129,0.15)]"></div>
                                <div class="glass-panel rounded-[1.8rem] p-6">
                                    <div class="mb-3 flex flex-wrap items-start justify-between gap-4">
                                        <div>
                                            <h3 class="text-2xl font-bold text-[var(--text-main)]">
                                                {{ $experience['role'] }} @ <span class="text-emerald-400">{{ $experience['company'] }}</span>
                                            </h3>
                                            <p class="mt-1 text-sm font-mono uppercase tracking-[0.24em] text-[var(--text-muted)]">{{ $experience['duration'] }}</p>
                                        </div>
                                    </div>

                                    @if (!empty($experience['responsibilities']))
                                        <ul class="space-y-3">
                                            @foreach ($experience['responsibilities'] as $item)
                                                <li class="flex gap-3 text-[var(--text-muted)]">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-1 h-4 w-4 flex-shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 6l6 6-6 6" />
                                                    </svg>
                                                    <span class="leading-7">{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="glass-panel rounded-[1.8rem] p-6 text-sm text-[var(--text-muted)]">
                                Add your first experience from the admin panel.
                            </div>
                        @endforelse
                    </div>

                    @if ($featuredProject)
                        <div data-reveal="scale" class="glass-panel mt-14 rounded-[1.8rem] p-6">
                            <p class="text-sm font-mono uppercase tracking-[0.24em] text-emerald-400">{{ $portfolio['experience']['snapshot_label'] }}</p>
                            <h3 class="mt-3 font-display text-2xl font-bold text-[var(--text-main)]">{{ $featuredProject['title'] }}</h3>
                            <p class="mt-3 text-sm leading-7 text-[var(--text-muted)]">{{ $featuredProject['description'] }}</p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach (collect($featuredProject['tech'] ?? [])->take(5) as $tech)
                                    <span class="rounded-full border border-[var(--border-subtle)] bg-[var(--surface-soft)] px-3 py-1 text-xs font-mono text-[var(--text-soft)]">{{ $tech }}</span>
                                @endforeach
                            </div>
                            <a href="{{ $featuredProject['link'] }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-emerald-400 transition hover:text-emerald-300" target="_blank" rel="noreferrer">
                                {{ $portfolio['experience']['snapshot_cta_label'] }}
                            </a>
                        </div>
                    @endif
                </div>
            </section>

            <section id="contact" class="relative overflow-hidden py-24">
                <div class="pointer-events-none absolute right-0 top-0 h-[32rem] w-[32rem] translate-x-1/3 -translate-y-1/3 rounded-full bg-emerald-500/10 blur-[120px]"></div>

                <div class="relative mx-auto grid max-w-7xl gap-16 px-6 md:grid-cols-[0.92fr_1.08fr]">
                    <div>
                        <div data-reveal="left" class="mb-12">
                            <span class="block text-sm font-mono uppercase tracking-[0.32em] text-emerald-400">{{ $portfolio['contact']['label'] }}</span>
                            <h2 class="mt-3 font-display text-4xl font-bold tracking-tight text-[var(--text-main)] md:text-5xl">{{ $portfolio['contact']['heading'] }}</h2>
                            <div class="section-rule mt-5"></div>
                        </div>

                        <p data-reveal="left" class="max-w-xl text-lg leading-8 text-[var(--text-muted)]">{{ $portfolio['contact']['description'] }}</p>

                        <div class="mt-10 space-y-6">
                            @foreach ($contactItems as $index => $item)
                                <div data-reveal="left" style="transition-delay: {{ $index * 90 }}ms;" class="flex items-center gap-5">
                                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-[var(--border-subtle)] bg-[var(--surface)] text-emerald-400">
                                        @if ($item['icon'] === 'mail')
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                        @elseif ($item['icon'] === 'phone')
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.2a1 1 0 01.95.68l1.2 3.6a1 1 0 01-.28 1.05l-1.5 1.23a16 16 0 006.98 6.98l1.23-1.5a1 1 0 011.05-.28l3.6 1.2a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 10c0 4.97-5.37 10.02-7.17 11.57a1.2 1.2 0 01-1.66 0C9.37 20.02 4 14.97 4 10a8 8 0 1116 0z" />
                                                <circle cx="12" cy="10" r="3" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-xs font-mono uppercase tracking-[0.28em] text-[var(--text-muted)]">{{ $item['label'] }}</div>
                                        @if (!empty($item['href']))
                                            <a href="{{ $item['href'] }}" class="mt-1 block text-lg font-bold text-[var(--text-main)] transition hover:text-emerald-400">{{ $item['value'] }}</a>
                                        @else
                                            <div class="mt-1 text-lg font-bold text-[var(--text-main)]">{{ $item['value'] }}</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if (!empty($socials))
                            <div data-reveal="left" class="mt-10 flex flex-wrap gap-3">
                                @foreach ($socials as $social)
                                    <a href="{{ $social['url'] }}" class="rounded-full border border-[var(--border-subtle)] bg-[var(--surface)] px-4 py-2 text-sm font-medium text-[var(--text-soft)] transition hover:-translate-y-0.5 hover:border-emerald-500/30 hover:text-emerald-400" target="_blank" rel="noreferrer">
                                        {{ $social['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div data-reveal="scale" class="glass-strong rounded-[2rem] p-8">
                        @if (session('success'))
                            <div class="mb-6 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mb-6 rounded-2xl border border-rose-500/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-400">
                                <p class="font-semibold">Please fix the errors below:</p>
                                <ul class="mt-2 list-disc space-y-1 pl-4">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="https://formsubmit.co/shadabbelim008@gmail.com" method="POST" class="space-y-6">
                            @csrf
                            <div class="grid gap-6 md:grid-cols-2">
                                <div>
                                    <label for="name" class="block text-xs font-mono uppercase tracking-[0.28em] text-[var(--text-muted)]">Name</label>
                                    <input id="name" name="name" type="text" value="{{ old('name') }}" class="mt-2 w-full rounded-2xl border border-[var(--border-subtle)] bg-[var(--input-bg)] px-4 py-3 text-[var(--text-main)] focus:border-emerald-500 focus:outline-none" placeholder="John Doe" required>
                                    @error('name')
                                        <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-xs font-mono uppercase tracking-[0.28em] text-[var(--text-muted)]">Email</label>
                                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="mt-2 w-full rounded-2xl border border-[var(--border-subtle)] bg-[var(--input-bg)] px-4 py-3 text-[var(--text-main)] focus:border-emerald-500 focus:outline-none" placeholder="john@example.com" required>
                                    @error('email')
                                        <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="message" class="block text-xs font-mono uppercase tracking-[0.28em] text-[var(--text-muted)]">Message</label>
                                <textarea id="message" name="message" rows="6" class="mt-2 w-full resize-none rounded-2xl border border-[var(--border-subtle)] bg-[var(--input-bg)] px-4 py-3 text-[var(--text-main)] focus:border-emerald-500 focus:outline-none" placeholder="Tell me about your project..." required>{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-emerald-500 px-6 py-4 text-sm font-bold text-slate-950 shadow-lg shadow-emerald-500/20 transition hover:-translate-y-1 hover:bg-emerald-400">
                                <span>Send Message</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14M13 5l7 7-7 7" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-[var(--border-subtle)] bg-[var(--surface-strong)] py-10">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 px-6 text-sm md:flex-row">
                <div class="text-[var(--text-muted)]">© {{ date('Y') }} {{ $portfolio['name'] }}. {{ $portfolio['footer']['text'] }}</div>

                <div class="flex items-center gap-4">
                    @if ($githubUrl)
                        <a href="{{ $githubUrl }}" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-[var(--border-subtle)] bg-[var(--surface)] text-[var(--text-soft)] transition hover:-translate-y-0.5 hover:text-emerald-400" target="_blank" rel="noreferrer" aria-label="GitHub">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 22v-4a4.8 4.8 0 00-1-3.5c3 0 6-2 6-5.5a5.4 5.4 0 00-1-3.5c.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5a11 11 0 00-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.4 5.4 0 004 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 18c-4.51 2-5-2-7-2" />
                            </svg>
                        </a>
                    @endif

                    @if ($linkedinUrl)
                        <a href="{{ $linkedinUrl }}" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-[var(--border-subtle)] bg-[var(--surface)] text-[var(--text-soft)] transition hover:-translate-y-0.5 hover:text-emerald-400" target="_blank" rel="noreferrer" aria-label="LinkedIn">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 9H2v12h4zM4 4a2 2 0 100 4 2 2 0 000-4z" />
                            </svg>
                        </a>
                    @endif

                    @if ($emailUrl)
                        <a href="{{ $emailUrl }}" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-[var(--border-subtle)] bg-[var(--surface)] text-[var(--text-soft)] transition hover:-translate-y-0.5 hover:text-emerald-400" aria-label="Email">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </a>
                    @endif
                </div>

                <div class="flex items-center gap-2 font-mono text-[var(--text-muted)]">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Available for new projects
                </div>
            </div>
        </footer>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const progress = document.getElementById('scroll-progress');
            const menuToggle = document.getElementById('menu-toggle');
            const mobileNav = document.getElementById('mobile-nav');
            const revealItems = Array.from(document.querySelectorAll('[data-reveal]'));
            const skillBars = Array.from(document.querySelectorAll('[data-skill-level]'));
            const mobileLinks = Array.from(document.querySelectorAll('#mobile-nav a'));

            const updateProgress = () => {
                if (!progress) return;

                const scrollableHeight = document.documentElement.scrollHeight - window.innerHeight;
                const ratio = scrollableHeight > 0 ? window.scrollY / scrollableHeight : 0;
                progress.style.transform = `scaleX(${Math.min(Math.max(ratio, 0), 1)})`;
            };

            const setMobileNav = (isOpen) => {
                if (!mobileNav || !menuToggle) return;

                mobileNav.classList.toggle('hidden', !isOpen);
                menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            };

            menuToggle?.addEventListener('click', () => {
                const isOpen = mobileNav?.classList.contains('hidden') ?? true;
                setMobileNav(isOpen);
            });

            mobileLinks.forEach((link) => {
                link.addEventListener('click', () => setMobileNav(false));
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    setMobileNav(false);
                }
            });

            if ('IntersectionObserver' in window) {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) {
                            return;
                        }

                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    });
                }, { threshold: 0.16 });

                revealItems.forEach((item) => revealObserver.observe(item));

                const skillObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) {
                            return;
                        }

                        const level = entry.target.getAttribute('data-skill-level');
                        if (level) {
                            entry.target.style.width = `${level}%`;
                        }

                        observer.unobserve(entry.target);
                    });
                }, { threshold: 0.4 });

                skillBars.forEach((bar) => skillObserver.observe(bar));
            } else {
                revealItems.forEach((item) => item.classList.add('is-visible'));
                skillBars.forEach((bar) => {
                    const level = bar.getAttribute('data-skill-level');
                    if (level) {
                        bar.style.width = `${level}%`;
                    }
                });
            }

            updateProgress();
            window.addEventListener('scroll', updateProgress, { passive: true });
        })();
    </script>
@endpush
