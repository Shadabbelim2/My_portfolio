@extends('layouts.admin')

@section('content')
@php
    $navItems = old('nav', $portfolio['nav'] ?? []);
    $highlightItems = old('hero.highlights', $portfolio['hero']['highlights'] ?? []);
    $highlightItems = is_array($highlightItems) ? array_values($highlightItems) : [];
    while (count($highlightItems) < 2) {
        $highlightItems[] = ['label' => '', 'value' => ''];
    }
    $experienceItems = old('experiences', $portfolio['experience']['items'] ?? []);
    $skillItems = old('skills_items', $portfolio['skills']['items'] ?? []);
    $projectItems = old('projects_items', $portfolio['projects']['items'] ?? []);
    $socialItems = old('socials', $portfolio['contact']['socials'] ?? []);
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-accent">Content</p>
            <h2 class="font-display text-2xl font-semibold">Update Portfolio</h2>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Edit every section and publish instantly.</p>
        </div>
        <a href="{{ route('home') }}" class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 transition hover:border-accent hover:text-accent dark:border-slate-700 dark:text-slate-300">View Site</a>
    </div>

    @if (session('success'))
        <div class="rounded-xl bg-teal-100 px-4 py-3 text-sm text-teal-800 dark:bg-teal-500/10 dark:text-teal-200">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-red-100 px-4 py-3 text-sm text-red-700 dark:bg-red-500/10 dark:text-red-200">
            <p class="font-semibold">Please fix the errors below:</p>
            <ul class="mt-2 list-disc space-y-1 pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.portfolio.update') }}" class="space-y-10">
        @csrf

        <section class="rounded-2xl border border-slate-200 bg-white/80 p-6 shadow-lg shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900/70">
            <h3 class="font-display text-lg font-semibold">Primary Details</h3>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Name</label>
                    <input name="name" type="text" value="{{ old('name', $portfolio['name']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Role</label>
                    <input name="role" type="text" value="{{ old('role', $portfolio['role']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Intro</label>
                    <textarea name="intro" rows="3" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>{{ old('intro', $portfolio['intro']) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Objective</label>
                    <textarea name="objective" rows="3" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>{{ old('objective', $portfolio['objective']) }}</textarea>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Profile Image URL</label>
                    <input name="profile_image" type="text" value="{{ old('profile_image', $portfolio['profile_image']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Site Logo URL</label>
                    <input name="site_logo" type="text" value="{{ old('site_logo', $portfolio['site_logo'] ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Site Logo Alt Text</label>
                    <input name="site_logo_alt" type="text" value="{{ old('site_logo_alt', $portfolio['site_logo_alt'] ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Resume URL</label>
                    <input name="resume_url" type="text" value="{{ old('resume_url', $portfolio['resume_url']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white/80 p-6 shadow-lg shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900/70">
            <h3 class="font-display text-lg font-semibold">Meta Settings</h3>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Meta Title</label>
                    <input name="meta[title]" type="text" value="{{ old('meta.title', $portfolio['meta']['title'] ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Meta Description</label>
                    <textarea name="meta[description]" rows="2" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">{{ old('meta.description', $portfolio['meta']['description'] ?? '') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Meta Keywords</label>
                    <input name="meta[keywords]" type="text" value="{{ old('meta.keywords', $portfolio['meta']['keywords'] ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Meta Image URL</label>
                    <input name="meta[image]" type="text" value="{{ old('meta.image', $portfolio['meta']['image'] ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Favicon / Logo Icon URL</label>
                    <input name="meta[favicon]" type="text" value="{{ old('meta.favicon', $portfolio['meta']['favicon'] ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white/80 p-6 shadow-lg shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900/70">
            <div class="flex items-center justify-between">
                <h3 class="font-display text-lg font-semibold">Navigation</h3>
                <button type="button" data-add-row data-target="nav-list" data-template="nav-template" class="rounded-full bg-accent px-4 py-2 text-xs font-semibold text-white shadow-sm">Add Link</button>
            </div>
            <div id="nav-list" data-next-index="{{ count($navItems) }}" class="mt-4 space-y-3">
                @foreach ($navItems as $index => $item)
                    <div class="flex flex-wrap items-center gap-3" data-row>
                        <input name="nav[{{ $index }}][label]" type="text" value="{{ $item['label'] ?? '' }}" placeholder="Label" class="flex-1 rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        <input name="nav[{{ $index }}][href]" type="text" value="{{ $item['href'] ?? '' }}" placeholder="#section" class="flex-1 rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        <button type="button" data-remove-row class="rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-red-300 hover:text-red-500 dark:border-slate-700 dark:text-slate-300">Remove</button>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white/80 p-6 shadow-lg shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900/70">
            <h3 class="font-display text-lg font-semibold">Hero Section</h3>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hero Label</label>
                    <input name="hero[label]" type="text" value="{{ old('hero.label', $portfolio['hero']['label']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hire Me Button Text</label>
                    <input name="hero[hire_me_label]" type="text" value="{{ old('hero.hire_me_label', $portfolio['hero']['hire_me_label']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hire Me Link</label>
                    <input name="hero[hire_me_url]" type="text" value="{{ old('hero.hire_me_url', $portfolio['hero']['hire_me_url']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Primary CTA</label>
                    <input name="hero[cta_primary]" type="text" value="{{ old('hero.cta_primary', $portfolio['hero']['cta_primary']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Secondary CTA</label>
                    <input name="hero[cta_secondary]" type="text" value="{{ old('hero.cta_secondary', $portfolio['hero']['cta_secondary']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Secondary CTA Link</label>
                    <input name="hero[cta_secondary_url]" type="text" value="{{ old('hero.cta_secondary_url', $portfolio['hero']['cta_secondary_url'] ?? '#contact') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
            </div>
            <div class="mt-6">
                <h4 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Highlights</h4>
                <div class="mt-3 grid gap-4 md:grid-cols-2">
                    @foreach ($highlightItems as $index => $highlight)
                        <div class="rounded-xl border border-slate-200 bg-white/80 p-4 dark:border-slate-800 dark:bg-slate-900/60">
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Label</label>
                            <input name="hero[highlights][{{ $index }}][label]" type="text" value="{{ $highlight['label'] ?? '' }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            <label class="mt-3 block text-xs font-semibold uppercase tracking-wide text-slate-500">Value</label>
                            <input name="hero[highlights][{{ $index }}][value]" type="text" value="{{ $highlight['value'] ?? '' }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white/80 p-6 shadow-lg shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900/70">
            <h3 class="font-display text-lg font-semibold">About Section</h3>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Label</label>
                    <input name="about[label]" type="text" value="{{ old('about.label', $portfolio['about']['label']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Heading</label>
                    <input name="about[heading]" type="text" value="{{ old('about.heading', $portfolio['about']['heading']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</label>
                    <textarea name="about[description]" rows="3" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>{{ old('about.description', $portfolio['about']['description']) }}</textarea>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Objective Heading</label>
                    <input name="about[objective_heading]" type="text" value="{{ old('about.objective_heading', $portfolio['about']['objective_heading']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white/80 p-6 shadow-lg shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900/70">
            <h3 class="font-display text-lg font-semibold">Education</h3>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Heading</label>
                    <input name="education[heading]" type="text" value="{{ old('education.heading', $portfolio['education']['heading']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Degree</label>
                    <input name="education[degree]" type="text" value="{{ old('education.degree', $portfolio['education']['degree']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">College</label>
                    <input name="education[college]" type="text" value="{{ old('education.college', $portfolio['education']['college']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Year</label>
                    <input name="education[year]" type="text" value="{{ old('education.year', $portfolio['education']['year']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">CGPA</label>
                    <input name="education[cgpa]" type="text" value="{{ old('education.cgpa', $portfolio['education']['cgpa']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Primary Score Label</label>
                    <input name="education[score_label]" type="text" value="{{ old('education.score_label', $portfolio['education']['score_label'] ?? 'Academic Score') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Secondary Degree</label>
                    <input name="education[secondary_degree]" type="text" value="{{ old('education.secondary_degree', $portfolio['education']['secondary_degree'] ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Secondary College</label>
                    <input name="education[secondary_college]" type="text" value="{{ old('education.secondary_college', $portfolio['education']['secondary_college'] ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Secondary Year</label>
                    <input name="education[secondary_year]" type="text" value="{{ old('education.secondary_year', $portfolio['education']['secondary_year'] ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Secondary Score</label>
                    <input name="education[secondary_score]" type="text" value="{{ old('education.secondary_score', $portfolio['education']['secondary_score'] ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Secondary Score Label</label>
                    <input name="education[secondary_score_label]" type="text" value="{{ old('education.secondary_score_label', $portfolio['education']['secondary_score_label'] ?? 'Academic Score') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white/80 p-6 shadow-lg shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900/70">
            <h3 class="font-display text-lg font-semibold">Experience Section</h3>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Label</label>
                    <input name="experience[label]" type="text" value="{{ old('experience.label', $portfolio['experience']['label']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Heading</label>
                    <input name="experience[heading]" type="text" value="{{ old('experience.heading', $portfolio['experience']['heading']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Snapshot Label</label>
                    <input name="experience[snapshot_label]" type="text" value="{{ old('experience.snapshot_label', $portfolio['experience']['snapshot_label']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Snapshot CTA</label>
                    <input name="experience[snapshot_cta_label]" type="text" value="{{ old('experience.snapshot_cta_label', $portfolio['experience']['snapshot_cta_label']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-between">
                <h4 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Experiences</h4>
                <button type="button" data-add-row data-target="experience-list" data-template="experience-template" class="rounded-full bg-accent px-4 py-2 text-xs font-semibold text-white shadow-sm">Add Experience</button>
            </div>
            <div id="experience-list" data-next-index="{{ count($experienceItems) }}" class="mt-4 space-y-4">
                @foreach ($experienceItems as $index => $item)
                    <div class="rounded-xl border border-slate-200 bg-white/80 p-4 dark:border-slate-800 dark:bg-slate-900/60" data-row>
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Company</label>
                                <input name="experiences[{{ $index }}][company]" type="text" value="{{ $item['company'] ?? '' }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Role</label>
                                <input name="experiences[{{ $index }}][role]" type="text" value="{{ $item['role'] ?? '' }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Duration</label>
                                <input name="experiences[{{ $index }}][duration]" type="text" value="{{ $item['duration'] ?? '' }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Responsibilities (one per line)</label>
                            <textarea name="experiences[{{ $index }}][responsibilities]" rows="3" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">{{ is_array($item['responsibilities'] ?? null) ? implode("\n", $item['responsibilities']) : ($item['responsibilities'] ?? '') }}</textarea>
                        </div>
                        <div class="mt-4 flex justify-end">
                            <button type="button" data-remove-row class="rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-red-300 hover:text-red-500 dark:border-slate-700 dark:text-slate-300">Remove</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white/80 p-6 shadow-lg shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900/70">
            <h3 class="font-display text-lg font-semibold">Skills</h3>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Label</label>
                    <input name="skills[label]" type="text" value="{{ old('skills.label', $portfolio['skills']['label']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Heading</label>
                    <input name="skills[heading]" type="text" value="{{ old('skills.heading', $portfolio['skills']['heading']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-between">
                <h4 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Skill Items</h4>
                <button type="button" data-add-row data-target="skills-list" data-template="skills-template" class="rounded-full bg-accent px-4 py-2 text-xs font-semibold text-white shadow-sm">Add Skill</button>
            </div>
            <div id="skills-list" data-next-index="{{ count($skillItems) }}" class="mt-4 space-y-3">
                @foreach ($skillItems as $index => $skill)
                    <div class="flex flex-wrap items-center gap-3" data-row>
                        <input name="skills_items[{{ $index }}][name]" type="text" value="{{ $skill['name'] ?? '' }}" placeholder="Skill" class="flex-1 rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        <input name="skills_items[{{ $index }}][level]" type="number" min="0" max="100" value="{{ $skill['level'] ?? 0 }}" placeholder="Level" class="w-28 rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        <button type="button" data-remove-row class="rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-red-300 hover:text-red-500 dark:border-slate-700 dark:text-slate-300">Remove</button>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white/80 p-6 shadow-lg shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900/70">
            <h3 class="font-display text-lg font-semibold">Projects</h3>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Label</label>
                    <input name="projects[label]" type="text" value="{{ old('projects.label', $portfolio['projects']['label']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Heading</label>
                    <input name="projects[heading]" type="text" value="{{ old('projects.heading', $portfolio['projects']['heading']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">CTA Label</label>
                    <input name="projects[cta_label]" type="text" value="{{ old('projects.cta_label', $portfolio['projects']['cta_label']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-between">
                <h4 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Project Items</h4>
                <button type="button" data-add-row data-target="projects-list" data-template="projects-template" class="rounded-full bg-accent px-4 py-2 text-xs font-semibold text-white shadow-sm">Add Project</button>
            </div>
            <div id="projects-list" data-next-index="{{ count($projectItems) }}" class="mt-4 space-y-4">
                @foreach ($projectItems as $index => $project)
                    <div class="rounded-xl border border-slate-200 bg-white/80 p-4 dark:border-slate-800 dark:bg-slate-900/60" data-row>
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Title</label>
                                <input name="projects_items[{{ $index }}][title]" type="text" value="{{ $project['title'] ?? '' }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Link</label>
                                <input name="projects_items[{{ $index }}][link]" type="text" value="{{ $project['link'] ?? '' }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</label>
                            <textarea name="projects_items[{{ $index }}][description]" rows="3" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">{{ $project['description'] ?? '' }}</textarea>
                        </div>
                        <div class="mt-4">
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tech Stack (comma separated)</label>
                            <input name="projects_items[{{ $index }}][tech]" type="text" value="{{ is_array($project['tech'] ?? null) ? implode(', ', $project['tech']) : ($project['tech'] ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        </div>
                        <div class="mt-4 flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                            <input id="featured-{{ $index }}" name="projects_items[{{ $index }}][featured]" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-accent focus:ring-accent" {{ !empty($project['featured']) ? 'checked' : '' }}>
                            <label for="featured-{{ $index }}">Featured project</label>
                        </div>
                        <div class="mt-4 flex justify-end">
                            <button type="button" data-remove-row class="rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-red-300 hover:text-red-500 dark:border-slate-700 dark:text-slate-300">Remove</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white/80 p-6 shadow-lg shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900/70">
            <h3 class="font-display text-lg font-semibold">Contact Section</h3>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Label</label>
                    <input name="contact[label]" type="text" value="{{ old('contact.label', $portfolio['contact']['label']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Heading</label>
                    <input name="contact[heading]" type="text" value="{{ old('contact.heading', $portfolio['contact']['heading']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</label>
                    <textarea name="contact[description]" rows="3" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>{{ old('contact.description', $portfolio['contact']['description']) }}</textarea>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</label>
                    <input name="contact[email]" type="email" value="{{ old('contact.email', $portfolio['contact']['email']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Phone</label>
                    <input name="contact[phone]" type="text" value="{{ old('contact.phone', $portfolio['contact']['phone']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Location</label>
                    <input name="contact[location]" type="text" value="{{ old('contact.location', $portfolio['contact']['location']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-between">
                <h4 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Social Links</h4>
                <button type="button" data-add-row data-target="socials-list" data-template="socials-template" class="rounded-full bg-accent px-4 py-2 text-xs font-semibold text-white shadow-sm">Add Social</button>
            </div>
            <div id="socials-list" data-next-index="{{ count($socialItems) }}" class="mt-4 space-y-3">
                @foreach ($socialItems as $index => $social)
                    <div class="flex flex-wrap items-center gap-3" data-row>
                        <input name="socials[{{ $index }}][label]" type="text" value="{{ $social['label'] ?? '' }}" placeholder="Label" class="flex-1 rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        <input name="socials[{{ $index }}][url]" type="text" value="{{ $social['url'] ?? '' }}" placeholder="URL" class="flex-1 rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        <button type="button" data-remove-row class="rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-red-300 hover:text-red-500 dark:border-slate-700 dark:text-slate-300">Remove</button>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white/80 p-6 shadow-lg shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900/70">
            <h3 class="font-display text-lg font-semibold">Footer</h3>
            <div class="mt-4">
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Footer Text</label>
                <input name="footer[text]" type="text" value="{{ old('footer.text', $portfolio['footer']['text']) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
            </div>
        </section>

        <div class="flex justify-end">
            <button type="submit" class="rounded-full bg-accent px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-500/30 transition hover:-translate-y-0.5 hover:bg-teal-500">
                Save Changes
            </button>
        </div>
    </form>
</div>

<template id="nav-template">
    <div class="flex flex-wrap items-center gap-3" data-row>
        <input name="nav[__INDEX__][label]" type="text" placeholder="Label" class="flex-1 rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
        <input name="nav[__INDEX__][href]" type="text" placeholder="#section" class="flex-1 rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
        <button type="button" data-remove-row class="rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-red-300 hover:text-red-500 dark:border-slate-700 dark:text-slate-300">Remove</button>
    </div>
</template>

<template id="experience-template">
    <div class="rounded-xl border border-slate-200 bg-white/80 p-4 dark:border-slate-800 dark:bg-slate-900/60" data-row>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Company</label>
                <input name="experiences[__INDEX__][company]" type="text" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
            </div>
            <div>
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Role</label>
                <input name="experiences[__INDEX__][role]" type="text" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
            </div>
            <div>
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Duration</label>
                <input name="experiences[__INDEX__][duration]" type="text" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
            </div>
        </div>
        <div class="mt-4">
            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Responsibilities (one per line)</label>
            <textarea name="experiences[__INDEX__][responsibilities]" rows="3" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white"></textarea>
        </div>
        <div class="mt-4 flex justify-end">
            <button type="button" data-remove-row class="rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-red-300 hover:text-red-500 dark:border-slate-700 dark:text-slate-300">Remove</button>
        </div>
    </div>
</template>

<template id="skills-template">
    <div class="flex flex-wrap items-center gap-3" data-row>
        <input name="skills_items[__INDEX__][name]" type="text" placeholder="Skill" class="flex-1 rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
        <input name="skills_items[__INDEX__][level]" type="number" min="0" max="100" value="0" placeholder="Level" class="w-28 rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
        <button type="button" data-remove-row class="rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-red-300 hover:text-red-500 dark:border-slate-700 dark:text-slate-300">Remove</button>
    </div>
</template>

<template id="projects-template">
    <div class="rounded-xl border border-slate-200 bg-white/80 p-4 dark:border-slate-800 dark:bg-slate-900/60" data-row>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Title</label>
                <input name="projects_items[__INDEX__][title]" type="text" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
            </div>
            <div>
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Link</label>
                <input name="projects_items[__INDEX__][link]" type="text" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
            </div>
        </div>
        <div class="mt-4">
            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</label>
            <textarea name="projects_items[__INDEX__][description]" rows="3" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white"></textarea>
        </div>
        <div class="mt-4">
            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tech Stack (comma separated)</label>
            <input name="projects_items[__INDEX__][tech]" type="text" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
        </div>
        <div class="mt-4 flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
            <input id="featured-__INDEX__" name="projects_items[__INDEX__][featured]" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-accent focus:ring-accent">
            <label for="featured-__INDEX__">Featured project</label>
        </div>
        <div class="mt-4 flex justify-end">
            <button type="button" data-remove-row class="rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-red-300 hover:text-red-500 dark:border-slate-700 dark:text-slate-300">Remove</button>
        </div>
    </div>
</template>

<template id="socials-template">
    <div class="flex flex-wrap items-center gap-3" data-row>
        <input name="socials[__INDEX__][label]" type="text" placeholder="Label" class="flex-1 rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
        <input name="socials[__INDEX__][url]" type="text" placeholder="URL" class="flex-1 rounded-xl border border-slate-200 bg-white/90 px-4 py-2 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
        <button type="button" data-remove-row class="rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:border-red-300 hover:text-red-500 dark:border-slate-700 dark:text-slate-300">Remove</button>
    </div>
</template>

<script>
    const addRowButtons = document.querySelectorAll('[data-add-row]');

    addRowButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-target');
            const templateId = button.getAttribute('data-template');
            const list = document.getElementById(targetId);
            const template = document.getElementById(templateId);

            if (!list || !template) return;

            const nextIndex = parseInt(list.dataset.nextIndex || '0', 10);
            const html = template.innerHTML.replace(/__INDEX__/g, nextIndex);
            list.insertAdjacentHTML('beforeend', html);
            list.dataset.nextIndex = String(nextIndex + 1);
        });
    });

    document.addEventListener('click', (event) => {
        const target = event.target;
        if (target && target.matches('[data-remove-row]')) {
            const row = target.closest('[data-row]');
            row?.remove();
        }
    });
</script>
@endsection
