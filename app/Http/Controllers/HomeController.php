<?php

namespace App\Http\Controllers;

use App\Models\AiCodeSnippet;
use App\Models\AiSocialPost;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Services\EducationStore;
use App\Services\ProfileAnalyticsService;
use App\Services\SeoMetadataService;
use App\Services\SkillsStore;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly EducationStore $educationStore,
        private readonly SkillsStore $skillsStore,
        private readonly ProfileAnalyticsService $analytics,
        private readonly SeoMetadataService $seoMetadata,
    ) {}

    public function about(Request $request): View
    {
        $featuredProjects = Project::query()
            ->where('is_active', true)
            ->where('featured', true)
            ->latest()
            ->take(4)
            ->get()
            ->map($this->formatProject(...))
            ->values()
            ->all();

        $recentPosts = BlogPost::query()
            ->published()
            ->with(['categories:id,name,slug', 'tags:id,name,slug'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(fn (BlogPost $post) => $this->formatBlogPost($post))
            ->values()
            ->all();

        return $this->renderPage($request, 'about', 'Rukhumuddin Profile', [
            'featuredProjects' => $featuredProjects,
            'recentPosts' => $recentPosts,
            'skillGroups' => $this->skillsStore->activeGrouped(),
        ]);
    }

    public function experience(Request $request): View
    {
        $experiences = Experience::sortChronologically(
            Experience::query()->where('is_active', true)->get()
        )
            ->map(fn (Experience $experience) => [
                'id' => $experience->id,
                'company_name' => $experience->company_name,
                'designation' => $experience->designation,
                'location' => $experience->formattedLocation(),
                'period' => $experience->formattedPeriod(),
                'is_present' => (bool) $experience->is_present,
                'roles_and_responsibilities' => $experience->roles_and_responsibilities
                    ? strip_tags(
                        $experience->roles_and_responsibilities,
                        '<p><br><ul><ol><li><strong><em><b><i><u><a>'
                    )
                    : null,
            ])
            ->all();

        return $this->renderPage($request, 'experience', 'Experience — Rukhumuddin Profile', [
            'experiences' => $experiences,
            'seoContext' => [
                'companies' => array_values(array_unique(array_filter(array_column($experiences, 'company_name')))),
            ],
        ]);
    }

    public function education(Request $request): View
    {
        $education = array_map(fn (array $item): array => [
            'id' => $item['id'],
            'degree' => $item['degree'],
            'institution' => $item['institution'],
            'location' => $item['location'] ?? null,
            'period' => EducationStore::formatPeriod($item),
            'description' => $item['description'] ?? null,
        ], $this->educationStore->active());

        return $this->renderPage($request, 'education', 'Education — Rukhumuddin Profile', [
            'education' => $education,
        ]);
    }

    public function projects(Request $request): View
    {
        $projects = Project::query()
            ->where('is_active', true)
            ->latest()
            ->get()
            ->map($this->formatProject(...))
            ->values()
            ->all();

        $projectCategories = collect($projects)
            ->pluck('category')
            ->filter()
            ->unique()
            ->values()
            ->all();

        return $this->renderPage($request, 'projects', 'Projects — Rukhumuddin Profile', [
            'projects' => $projects,
            'projectCategories' => $projectCategories,
            'seoContext' => [
                'projectTitles' => array_values(array_unique(array_filter(array_column($projects, 'title')))),
            ],
        ]);
    }

    public function aiStudio(Request $request): View
    {
        $socialPosts = AiSocialPost::query()
            ->active()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest()
            ->get()
            ->map(fn (AiSocialPost $post): array => [
                'id' => $post->id,
                'title' => $post->title,
                'client_name' => $post->client_name,
                'instagram_username' => $post->instagram_username,
                'handle' => $post->formattedHandle(),
                'instagram_url' => $post->instagram_url,
                'post_type' => $post->post_type,
                'image_url' => $post->image_url,
                'caption' => $post->caption,
                'prompt_used' => $post->prompt_used,
                'tools_used' => $post->tools_used ?? [],
                'is_featured' => (bool) $post->is_featured,
            ])
            ->values()
            ->all();

        $rawSnippets = AiCodeSnippet::query()
            ->active()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest()
            ->get();

        $candidateSlugs = $rawSnippets
            ->pluck('related_blog_slug')
            ->filter()
            ->unique()
            ->values();

        $liveBlogSlugs = $candidateSlugs->isNotEmpty()
            ? BlogPost::query()
                ->published()
                ->whereIn('slug', $candidateSlugs)
                ->pluck('slug')
                ->flip()
            : collect();

        $snippets = $rawSnippets
            ->map(fn (AiCodeSnippet $snippet): array => [
                'id' => $snippet->id,
                'title' => $snippet->title,
                'slug' => $snippet->slug,
                'category' => $snippet->category,
                'language' => $snippet->language,
                'summary' => $snippet->summary,
                'code' => $snippet->code,
                'prompt_used' => $snippet->prompt_used,
                'related_blog_slug' => $snippet->related_blog_slug && $liveBlogSlugs->has($snippet->related_blog_slug)
                    ? $snippet->related_blog_slug
                    : null,
                'is_featured' => (bool) $snippet->is_featured,
            ])
            ->values()
            ->all();

        return $this->renderPage($request, 'ai-studio', 'AI Studio — Rukhumuddin Profile', [
            'aiStudioData' => [
                'socialPosts' => $socialPosts,
                'snippets' => $snippets,
            ],
        ]);
    }

    public function blog(Request $request): View
    {
        $posts = BlogPost::query()
            ->published()
            ->with(['categories:id,name,slug', 'tags:id,name,slug'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (BlogPost $post) => $this->formatBlogPost($post))
            ->values()
            ->all();

        $categories = BlogCategory::query()
            ->withCount(['posts as published_posts_count' => fn ($q) => $q->published()])
            ->whereHas('posts', fn ($q) => $q->published())
            ->orderBy('name')
            ->get(['id', 'name', 'slug'])
            ->map(fn (BlogCategory $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'count' => (int) $category->published_posts_count,
            ])
            ->values()
            ->all();

        $tags = BlogTag::query()
            ->withCount(['posts as published_posts_count' => fn ($q) => $q->published()])
            ->whereHas('posts', fn ($q) => $q->published())
            ->orderByDesc('published_posts_count')
            ->orderBy('name')
            ->limit(16)
            ->get(['id', 'name', 'slug'])
            ->map(fn (BlogTag $tag) => [
                'id' => $tag->id,
                'name' => $tag->name,
                'slug' => $tag->slug,
                'count' => (int) $tag->published_posts_count,
            ])
            ->values()
            ->all();

        return $this->renderPage($request, 'blog', 'Blog — Rukhumuddin Profile', [
            'blogData' => [
                'posts' => $posts,
                'categories' => $categories,
                'tags' => $tags,
                'total' => count($posts),
                'initialCategory' => (string) $request->query('category', 'all'),
                'initialTag' => (string) $request->query('tag', ''),
                'initialSearch' => (string) $request->query('search', ''),
            ],
            'seoContext' => [
                'categories' => array_values(array_unique(array_filter(array_column($categories, 'name')))),
            ],
        ]);
    }

    public function blogPost(Request $request, string $slug): View
    {
        $post = BlogPost::query()
            ->published()
            ->where('slug', $slug)
            ->with(['categories:id,name,slug', 'tags:id,name,slug', 'seoMetadata'])
            ->firstOrFail();

        $allPublished = BlogPost::query()
            ->published()
            ->with(['categories:id,name,slug', 'tags:id,name,slug'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        $index = $allPublished->search(fn (BlogPost $item) => $item->id === $post->id);
        $olderPost = ($index !== false && isset($allPublished[$index + 1])) ? $allPublished[$index + 1] : null;
        $newerPost = ($index !== false && $index > 0 && isset($allPublished[$index - 1])) ? $allPublished[$index - 1] : null;

        $categoryIds = $post->categories->pluck('id');
        $tagIds = $post->tags->pluck('id');

        $related = $allPublished
            ->filter(fn (BlogPost $candidate) => $candidate->id !== $post->id)
            ->sortByDesc(function (BlogPost $candidate) use ($categoryIds, $tagIds): int {
                return $candidate->categories->pluck('id')->intersect($categoryIds)->count() * 2
                    + $candidate->tags->pluck('id')->intersect($tagIds)->count();
            })
            ->take(3)
            ->map(fn (BlogPost $item) => $this->formatBlogPost($item))
            ->values()
            ->all();

        $recent = $allPublished
            ->filter(fn (BlogPost $candidate) => $candidate->id !== $post->id)
            ->take(4)
            ->map(fn (BlogPost $item) => $this->formatBlogPost($item))
            ->values()
            ->all();

        $categories = BlogCategory::query()
            ->withCount(['posts as published_posts_count' => fn ($q) => $q->published()])
            ->whereHas('posts', fn ($q) => $q->published())
            ->orderBy('name')
            ->get(['id', 'name', 'slug'])
            ->map(fn (BlogCategory $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'count' => (int) $category->published_posts_count,
            ])
            ->values()
            ->all();

        ['html' => $articleHtml, 'toc' => $toc] = $this->prepareArticleHtml((string) $post->content);
        $profile = Profile::query()->first();
        $defaultImage = $profile?->avatar_path ? asset('storage/'.$profile->avatar_path) : null;
        $seo = $this->seoMetadata->resolveForPost($post, $defaultImage);

        return $this->renderPage($request, 'blog-post', $seo['title'] ?? "{$post->title} — Blog", [
            'blogPostData' => [
                'post' => array_merge($this->formatBlogPost($post), [
                    'content_html' => $articleHtml,
                ]),
                'toc' => $toc,
                'prev' => $olderPost ? $this->formatBlogPost($olderPost) : null,
                'next' => $newerPost ? $this->formatBlogPost($newerPost) : null,
                'related' => $related,
                'recent' => $recent,
                'categories' => $categories,
                'totalPosts' => $allPublished->count(),
            ],
            'seo' => $seo,
        ]);
    }

    public function contact(Request $request): View
    {
        return $this->renderPage($request, 'contact', 'Contact — Rukhumuddin Profile');
    }

    private function renderPage(Request $request, string $page, string $pageTitle, array $data = []): View
    {
        $profile = Profile::query()->first();
        $seoContext = $data['seoContext'] ?? [];
        $seo = $data['seo'] ?? $this->seoMetadata->resolveForPage($page, $profile, $seoContext);
        unset($data['seo'], $data['seoContext']);

        $payload = array_merge([
            'currentPage' => $page,
            'profile' => $this->formatProfile($profile),
            'featuredSkills' => $this->skillsStore->featuredForSidebar(),
            'analyticsViewToken' => $this->analytics->recordView($request, $page),
            'skillGroups' => [],
            'featuredProjects' => [],
            'recentPosts' => [],
            'projects' => [],
            'projectCategories' => [],
            'experiences' => [],
            'education' => [],
            'blogData' => null,
            'blogPostData' => null,
            'aiStudioData' => null,
        ], $data);

        return view('welcome', [
            'pageTitle' => $seo['title'] ?? $pageTitle,
            'seo' => $seo,
            'portfolioPayload' => $payload,
            'featuredProjects' => $payload['featuredProjects'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatBlogPost(BlogPost $post): array
    {
        return [
            'id' => $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'intro' => $post->intro,
            'featured_image_url' => $post->featured_image_url,
            'published_date' => $post->published_at?->format('M j, Y') ?? $post->created_at?->format('M j, Y'),
            'published_iso' => $post->published_at?->toIso8601String(),
            'read_minutes' => $post->readMinutes(),
            'categories' => $post->categories->map(fn (BlogCategory $c) => [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
            ])->values()->all(),
            'tags' => $post->tags->map(fn (BlogTag $t) => [
                'id' => $t->id,
                'name' => $t->name,
                'slug' => $t->slug,
            ])->values()->all(),
        ];
    }

    /**
     * Sanitize article HTML and inject stable anchor IDs into <h2> headings.
     *
     * @return array{html: string, toc: array<int, array{id: string, label: string}>}
     */
    private function prepareArticleHtml(string $content): array
    {
        $safe = strip_tags(
            $content,
            '<p><br><h1><h2><h3><h4><h5><ul><ol><li><blockquote><pre><code><strong><em><b><i><u><s><a><hr><span>',
        );

        $toc = [];
        $used = [];

        $html = preg_replace_callback('/<h2([^>]*)>([\s\S]*?)<\/h2>/i', function (array $matches) use (&$toc, &$used): string {
            $attrs = $matches[1];
            $inner = $matches[2];
            $label = trim(html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5));
            $baseId = Str::slug($label) ?: 'section';
            $id = $baseId;

            for ($i = 2; isset($used[$id]); $i++) {
                $id = "{$baseId}-{$i}";
            }

            $used[$id] = true;
            if ($label !== '') {
                $toc[] = ['id' => $id, 'label' => $label];
            }

            $cleanAttrs = preg_replace('/\sid="[^"]*"/i', '', $attrs) ?? $attrs;

            return "<h2{$cleanAttrs} id=\"{$id}\">{$inner}</h2>";
        }, $safe) ?? $safe;

        return ['html' => $html, 'toc' => $toc];
    }

    private function formatProject(Project $project): array
    {
        return [
            'id' => $project->id,
            'title' => $project->project_title,
            'client' => $project->client,
            'category' => $project->category,
            'url' => $project->url,
            'featured' => (bool) $project->featured,
            'featured_image_url' => $project->featured_image_path
                ? asset('storage/'.$project->featured_image_path)
                : null,
            'client_logo_url' => $project->client_logo_path
                ? asset('storage/'.$project->client_logo_path)
                : null,
            'tech_stack' => array_values((array) $project->tech_stack),
        ];
    }

    private function formatProfile(?Profile $profile): array
    {
        $locationParts = array_filter([
            $profile?->city,
            $profile?->state,
            $profile?->country ? ucwords(strtolower($profile->country)) : null,
        ]);

        $firstName = trim((string) ($profile?->first_name ?? ''));
        $lastName = trim((string) ($profile?->last_name ?? ''));
        $fullName = trim("{$firstName} {$lastName}") ?: 'MD Rukhumuddin';
        $initialSource = $firstName !== '' ? $firstName : $fullName;

        return [
            'first_name' => $firstName ?: 'MD',
            'last_name' => $lastName ?: 'Rukhumuddin',
            'full_name' => $fullName,
            'title' => $profile?->title ?: 'Full Stack Developer',
            'initial' => strtoupper(mb_substr($initialSource, 0, 1)),
            'avatar_url' => $profile?->avatar_path ? asset('storage/'.$profile->avatar_path) : null,
            'about_me' => $profile?->about_me ?: "I'm a passionate Full Stack Developer with a strong focus on building user-friendly web applications. I love turning ideas into real products that make a difference.",
            'experience' => $profile?->experience ?: '10+',
            'personal_email' => $profile?->personal_email ?: 'rukhumuddin.md@gmail.com',
            'professional_email' => $profile?->professional_email,
            'phone_number' => $profile?->phone_number ?: '+91 9989 686 498',
            'alternate_number' => $profile?->alternate_number,
            'location' => $locationParts !== [] ? implode(', ', $locationParts) : 'Hyderabad, Telangana, India',
            'github_account' => $profile?->github_account,
            'linkedin_profile' => $profile?->linkedin_profile,
            'instagram' => $profile?->instagram,
            'resume_url' => $profile?->resume_path ? asset('storage/'.$profile->resume_path) : null,
        ];
    }
}
