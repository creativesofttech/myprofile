<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Services\PageSeoStore;
use App\Services\SeoMetadataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageSeoController extends Controller
{
    public function __construct(
        private readonly PageSeoStore $pageSeoStore,
        private readonly SeoMetadataService $seoService,
    ) {}

    public function edit(Request $request): View
    {
        $selectedPage = (string) $request->query('page', 'about');
        if (! array_key_exists($selectedPage, PageSeoStore::PAGES)) {
            $selectedPage = 'about';
        }

        $profile = Profile::query()->first();
        $context = $this->pageContext($selectedPage);
        $allStored = $this->pageSeoStore->all();

        return view('seo.edit', [
            'user' => $request->user(),
            'pages' => PageSeoStore::PAGES,
            'selectedPage' => $selectedPage,
            'allStored' => $allStored,
            'stored' => $allStored[$selectedPage] ?? [],
            'defaults' => $this->seoService->defaultPageValues($selectedPage, $profile, $context),
            'effective' => $this->seoService->resolveForPage($selectedPage, $profile, $context),
        ]);
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        abort_unless(array_key_exists($page, PageSeoStore::PAGES), 404);

        $validated = $request->validate([
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'meta_keywords' => ['nullable', 'string', 'max:1000'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:1000'],
            'og_image_source' => ['nullable', 'in:default,avatar,custom'],
            'og_image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_og_image' => ['sometimes', 'boolean'],
            'twitter_use_og' => ['sometimes', 'boolean'],
            'twitter_title' => ['nullable', 'string', 'max:255'],
            'twitter_description' => ['nullable', 'string', 'max:1000'],
            'twitter_image_source' => ['nullable', 'in:og,avatar,custom'],
            'twitter_image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_twitter_image' => ['sometimes', 'boolean'],
        ]);

        $this->seoService->savePage(
            $page,
            $validated,
            $request->file('og_image'),
            $request->file('twitter_image'),
        );

        return redirect()
            ->route('admin.seo.edit', ['page' => $page])
            ->with('status', PageSeoStore::PAGES[$page]['label'].' SEO settings saved.');
    }

    public function reset(string $page): RedirectResponse
    {
        abort_unless(array_key_exists($page, PageSeoStore::PAGES), 404);

        $this->pageSeoStore->reset($page);

        return redirect()
            ->route('admin.seo.edit', ['page' => $page])
            ->with('status', PageSeoStore::PAGES[$page]['label'].' SEO reset to dynamic defaults.');
    }

    /**
     * @return array<string, mixed>
     */
    private function pageContext(string $page): array
    {
        return match ($page) {
            'experience' => [
                'companies' => Experience::sortChronologically(
                    Experience::query()->where('is_active', true)->get()
                )->pluck('company_name')->filter()->unique()->values()->all(),
            ],
            'projects' => [
                'projectTitles' => Project::query()
                    ->where('is_active', true)
                    ->latest()
                    ->pluck('project_title')
                    ->filter()
                    ->unique()
                    ->values()
                    ->all(),
            ],
            'blog' => [
                'categories' => BlogCategory::query()
                    ->whereHas('posts', fn ($q) => $q->where('status', 'published'))
                    ->orderBy('name')
                    ->pluck('name')
                    ->values()
                    ->all(),
            ],
            default => [],
        };
    }
}
