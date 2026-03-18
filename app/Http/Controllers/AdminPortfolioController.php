<?php

namespace App\Http\Controllers;

use App\Services\PortfolioService;
use Illuminate\Http\Request;

class AdminPortfolioController extends Controller
{
    public function edit(PortfolioService $service)
    {
        $portfolio = $service->get();

        return view('admin.dashboard', compact('portfolio'));
    }

    public function update(Request $request, PortfolioService $service)
    {
        $base = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'intro' => ['required', 'string', 'max:2000'],
            'objective' => ['required', 'string', 'max:2000'],
            'profile_image' => ['nullable', 'string', 'max:255'],
            'site_logo' => ['nullable', 'string', 'max:255'],
            'site_logo_alt' => ['nullable', 'string', 'max:255'],
            'resume_url' => ['nullable', 'string', 'max:255'],
            'meta.title' => ['nullable', 'string', 'max:255'],
            'meta.description' => ['nullable', 'string', 'max:255'],
            'meta.keywords' => ['nullable', 'string', 'max:255'],
            'meta.image' => ['nullable', 'string', 'max:255'],
            'meta.favicon' => ['nullable', 'string', 'max:255'],
            'hero.label' => ['required', 'string', 'max:100'],
            'hero.cta_primary' => ['required', 'string', 'max:100'],
            'hero.cta_secondary' => ['required', 'string', 'max:100'],
            'hero.cta_secondary_url' => ['required', 'string', 'max:255'],
            'hero.hire_me_label' => ['required', 'string', 'max:100'],
            'hero.hire_me_url' => ['required', 'string', 'max:255'],
            'about.label' => ['required', 'string', 'max:100'],
            'about.heading' => ['required', 'string', 'max:255'],
            'about.description' => ['required', 'string', 'max:2000'],
            'about.objective_heading' => ['required', 'string', 'max:100'],
            'education.heading' => ['required', 'string', 'max:100'],
            'education.degree' => ['required', 'string', 'max:120'],
            'education.college' => ['required', 'string', 'max:255'],
            'education.year' => ['required', 'string', 'max:50'],
            'education.cgpa' => ['required', 'string', 'max:50'],
            'education.score_label' => ['nullable', 'string', 'max:100'],
            'education.secondary_degree' => ['nullable', 'string', 'max:120'],
            'education.secondary_college' => ['nullable', 'string', 'max:255'],
            'education.secondary_year' => ['nullable', 'string', 'max:50'],
            'education.secondary_score' => ['nullable', 'string', 'max:50'],
            'education.secondary_score_label' => ['nullable', 'string', 'max:100'],
            'experience.label' => ['required', 'string', 'max:100'],
            'experience.heading' => ['required', 'string', 'max:255'],
            'experience.snapshot_label' => ['required', 'string', 'max:100'],
            'experience.snapshot_cta_label' => ['required', 'string', 'max:120'],
            'skills.label' => ['required', 'string', 'max:100'],
            'skills.heading' => ['required', 'string', 'max:255'],
            'projects.label' => ['required', 'string', 'max:100'],
            'projects.heading' => ['required', 'string', 'max:255'],
            'projects.cta_label' => ['required', 'string', 'max:120'],
            'contact.label' => ['required', 'string', 'max:100'],
            'contact.heading' => ['required', 'string', 'max:255'],
            'contact.description' => ['required', 'string', 'max:2000'],
            'contact.email' => ['required', 'email', 'max:255'],
            'contact.phone' => ['required', 'string', 'max:100'],
            'contact.location' => ['required', 'string', 'max:255'],
            'footer.text' => ['required', 'string', 'max:255'],
        ]);

        $navItems = collect($request->input('nav', []))
            ->map(fn ($item) => [
                'label' => trim($item['label'] ?? ''),
                'href' => trim($item['href'] ?? ''),
            ])
            ->filter(fn ($item) => $item['label'] !== '' && $item['href'] !== '')
            ->values()
            ->all();

        $highlights = collect($request->input('hero.highlights', []))
            ->map(fn ($item) => [
                'label' => trim($item['label'] ?? ''),
                'value' => trim($item['value'] ?? ''),
            ])
            ->filter(fn ($item) => $item['label'] !== '' && $item['value'] !== '')
            ->values()
            ->all();

        $experiences = collect($request->input('experiences', []))
            ->map(function ($item) {
                $responsibilities = preg_split('/\r\n|\r|\n/', $item['responsibilities'] ?? '') ?: [];
                $responsibilities = array_values(array_filter(array_map('trim', $responsibilities)));

                return [
                    'company' => trim($item['company'] ?? ''),
                    'role' => trim($item['role'] ?? ''),
                    'duration' => trim($item['duration'] ?? ''),
                    'responsibilities' => $responsibilities,
                ];
            })
            ->filter(fn ($item) => $item['company'] !== '' || $item['role'] !== '')
            ->values()
            ->all();

        $skills = collect($request->input('skills_items', []))
            ->map(function ($item) {
                $level = is_numeric($item['level'] ?? null) ? (int) $item['level'] : 0;
                $level = max(0, min(100, $level));

                return [
                    'name' => trim($item['name'] ?? ''),
                    'level' => $level,
                ];
            })
            ->filter(fn ($item) => $item['name'] !== '')
            ->values()
            ->all();

        $projects = collect($request->input('projects_items', []))
            ->map(function ($item) {
                $tech = array_values(array_filter(array_map('trim', explode(',', $item['tech'] ?? ''))));

                return [
                    'title' => trim($item['title'] ?? ''),
                    'description' => trim($item['description'] ?? ''),
                    'tech' => $tech,
                    'link' => trim($item['link'] ?? ''),
                    'featured' => !empty($item['featured']),
                ];
            })
            ->filter(fn ($item) => $item['title'] !== '')
            ->values()
            ->all();

        $socials = collect($request->input('socials', []))
            ->map(fn ($item) => [
                'label' => trim($item['label'] ?? ''),
                'url' => trim($item['url'] ?? ''),
            ])
            ->filter(fn ($item) => $item['label'] !== '' && $item['url'] !== '')
            ->values()
            ->all();

        $payload = $base;
        $payload['nav'] = $navItems;
        $payload['hero']['highlights'] = $highlights;
        $payload['experience']['items'] = $experiences;
        $payload['skills']['items'] = $skills;
        $payload['projects']['items'] = $projects;
        $payload['contact']['socials'] = $socials;

        $service->save($payload);

        return back()->with('success', 'Portfolio updated successfully.');
    }
}
