<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\Profile;
use App\Models\SeoMetadata;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Manages persisted per-entity SEO metadata and fallback resolution. */
class SeoMetadataService
{
    public function __construct(
        private readonly WebpImageService $images,
        private readonly PageSeoStore $pageSeoStore,
    ) {}

    public function find(string $entityType, string $entityKey): ?SeoMetadata
    {
        return SeoMetadata::query()
            ->where('entity_type', $entityType)
            ->where('entity_key', $entityKey)
            ->first();
    }

    public function save(
        string $entityType,
        string $entityKey,
        array $data,
        ?UploadedFile $ogImage = null,
        ?UploadedFile $twitterImage = null,
    ): SeoMetadata {
        $metadata = SeoMetadata::query()->firstOrNew([
            'entity_type' => $entityType,
            'entity_key' => $entityKey,
        ]);

        $oldOg = $metadata->og_image;
        $oldTw = $metadata->twitter_image;
        $removeOg = (bool) ($data['remove_og_image'] ?? false);
        $removeTw = (bool) ($data['remove_twitter_image'] ?? false);

        unset($data['remove_og_image'], $data['remove_twitter_image'], $data['og_image'], $data['twitter_image']);

        $data['og_image_source'] = $data['og_image_source'] ?? 'default';
        $data['twitter_use_og'] = (bool) ($data['twitter_use_og'] ?? true);
        $data['twitter_image_source'] = $data['twitter_image_source'] ?? 'og';

        if ($ogImage) {
            $data['og_image'] = $this->images->store($ogImage, 'seo');
        } elseif ($removeOg) {
            $data['og_image'] = null;
        }

        if ($twitterImage) {
            $data['twitter_image'] = $this->images->store($twitterImage, 'seo');
        } elseif ($removeTw) {
            $data['twitter_image'] = null;
        }

        $metadata->fill($data)->save();

        if (($ogImage || $removeOg) && $oldOg) {
            Storage::disk('public')->delete($oldOg);
        }

        if (($twitterImage || $removeTw) && $oldTw) {
            Storage::disk('public')->delete($oldTw);
        }

        return $metadata->refresh();
    }

    public function delete(string $entityType, string $entityKey): void
    {
        $metadata = $this->find($entityType, $entityKey);

        if (! $metadata) {
            return;
        }

        foreach ([$metadata->og_image, $metadata->twitter_image] as $path) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }

        $metadata->delete();
    }

    /** Validation rules for an optional nested `seo` payload. */
    public static function rules(): array
    {
        return [
            'seo' => ['sometimes', 'array'],
            'seo.meta_title' => ['nullable', 'string', 'max:255'],
            'seo.meta_description' => ['nullable', 'string', 'max:1000'],
            'seo.meta_keywords' => ['nullable', 'string', 'max:1000'],
            'seo.og_title' => ['nullable', 'string', 'max:255'],
            'seo.og_description' => ['nullable', 'string', 'max:1000'],
            'seo.og_image_source' => ['nullable', 'in:default,featured,custom'],
            'seo.og_image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'seo.remove_og_image' => ['sometimes', 'boolean'],
            'seo.twitter_use_og' => ['sometimes', 'boolean'],
            'seo.twitter_title' => ['nullable', 'string', 'max:255'],
            'seo.twitter_description' => ['nullable', 'string', 'max:1000'],
            'seo.twitter_image_source' => ['nullable', 'in:og,featured,custom'],
            'seo.twitter_image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'seo.remove_twitter_image' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Resolve rendered <meta> / OpenGraph / Twitter values for a blog post.
     *
     * @return array<string, string|null>
     */
    public function resolveForPost(BlogPost $post, ?string $defaultImage = null): array
    {
        $seo = $post->seoMetadata;
        $featuredUrl = $post->featured_image_url;

        $metaTitle = trim((string) ($seo?->meta_title ?: "{$post->title} — Blog | Rukhumuddin Profile"));
        $metaDescription = trim((string) ($seo?->meta_description ?: $post->intro));
        $metaKeywords = trim((string) ($seo?->meta_keywords ?? ''));

        $ogTitle = trim((string) ($seo?->og_title ?: $metaTitle));
        $ogDescription = trim((string) ($seo?->og_description ?: $metaDescription));

        $ogSource = $seo?->og_image_source ?: ($featuredUrl ? 'featured' : 'default');
        $ogImage = match ($ogSource) {
            'custom' => $seo?->og_image_url ?: $featuredUrl ?: $defaultImage,
            'featured' => $featuredUrl ?: $defaultImage,
            default => $defaultImage ?: $featuredUrl,
        };

        $twitterUseOg = $seo ? (bool) $seo->twitter_use_og : true;
        $twitterTitle = $twitterUseOg ? $ogTitle : trim((string) ($seo?->twitter_title ?: $ogTitle));
        $twitterDescription = $twitterUseOg ? $ogDescription : trim((string) ($seo?->twitter_description ?: $ogDescription));
        $twitterImage = $ogImage;

        if (! $twitterUseOg) {
            $twitterSource = $seo?->twitter_image_source ?: 'og';
            $twitterImage = match ($twitterSource) {
                'custom' => $seo?->twitter_image_url ?: $ogImage,
                'featured' => $featuredUrl ?: $ogImage,
                default => $ogImage,
            };
        }

        $ogImageType = match (strtolower(pathinfo((string) $ogImage, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => null,
        };

        return [
            'title' => $metaTitle,
            'description' => $metaDescription,
            'keywords' => $metaKeywords !== '' ? $metaKeywords : null,
            'canonical' => route('blog.show', $post->slug),
            'og_site_name' => 'MD Rukhumuddin',
            'og_title' => $ogTitle,
            'og_description' => $ogDescription,
            'og_image' => $ogImage,
            'og_image_secure_url' => $ogImage && str_starts_with($ogImage, 'https://') ? $ogImage : null,
            'og_image_type' => $ogImageType,
            'og_image_alt' => $ogImage ? $ogTitle : null,
            'og_type' => 'article',
            'og_url' => route('blog.show', $post->slug),
            'twitter_title' => $twitterTitle,
            'twitter_description' => $twitterDescription,
            'twitter_image' => $twitterImage,
        ];
    }

    /**
     * Save per-page SEO overrides to JSON storage without touching the database.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function savePage(
        string $page,
        array $data,
        ?UploadedFile $ogImage = null,
        ?UploadedFile $twitterImage = null,
    ): array {
        $existing = $this->pageSeoStore->find($page) ?? [];
        $oldOg = $existing['og_image'] ?? null;
        $oldTw = $existing['twitter_image'] ?? null;
        $removeOg = (bool) ($data['remove_og_image'] ?? false);
        $removeTw = (bool) ($data['remove_twitter_image'] ?? false);

        unset($data['remove_og_image'], $data['remove_twitter_image'], $data['og_image'], $data['twitter_image']);

        $data['og_image_source'] = $data['og_image_source'] ?? 'default';
        $data['twitter_use_og'] = (bool) ($data['twitter_use_og'] ?? true);
        $data['twitter_image_source'] = $data['twitter_image_source'] ?? 'og';

        if ($ogImage) {
            $data['og_image'] = $this->images->store($ogImage, 'seo');
        } elseif ($removeOg) {
            $data['og_image'] = null;
        }

        if ($twitterImage) {
            $data['twitter_image'] = $this->images->store($twitterImage, 'seo');
        } elseif ($removeTw) {
            $data['twitter_image'] = null;
        }

        $saved = $this->pageSeoStore->save($page, $data);

        if (($ogImage || $removeOg) && is_string($oldOg) && $oldOg !== '') {
            Storage::disk('public')->delete($oldOg);
        }

        if (($twitterImage || $removeTw) && is_string($oldTw) && $oldTw !== '') {
            Storage::disk('public')->delete($oldTw);
        }

        return $saved;
    }

    /**
     * Dynamic fallback SEO values for a public page (used both publicly and as admin placeholders).
     *
     * @param  array<string, mixed>  $context
     * @return array<string, string>
     */
    public function defaultPageValues(string $page, ?Profile $profile = null, array $context = []): array
    {
        $fullName = trim(($profile?->first_name ?? '').' '.($profile?->last_name ?? '')) ?: 'MD Rukhumuddin';
        $experienceYears = trim((string) ($profile?->experience ?: '10+'));
        $city = trim((string) ($profile?->city ?: 'Hyderabad'));

        $aboutFallback = "Portfolio of {$fullName}, Full Stack Developer & Tech Lead in {$city} with {$experienceYears} years experience building Laravel, PHP, Vue.js, Nuxt.js, MySQL, and AI-powered web platforms.";
        $aboutSummary = trim((string) ($profile?->about_me ?? '')) !== ''
            ? Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $profile->about_me)) ?? ''), 160)
            : $aboutFallback;

        $defaults = [
            'about' => [
                'title' => "{$fullName} — Full Stack Developer & Tech Lead | Portfolio",
                'description' => $aboutSummary,
                'keywords' => "{$fullName}, Mohammed Rukhumuddin, Full Stack Developer, Tech Lead, Laravel Developer, PHP Developer, Vue.js, Nuxt.js, MySQL, REST APIs, AI Integrations, Vibe Coding, {$city}",
                'canonical' => route('home'),
            ],
            'experience' => [
                'title' => "Experience — {$fullName} | Full Stack Tech Lead",
                'description' => $this->experienceDescription($fullName, $experienceYears, $context['companies'] ?? []),
                'keywords' => "{$fullName} Experience, Tech Lead {$city}, Senior PHP Developer, Laravel Tech Lead, FTL Enterprises Limited, Espirit Technologies, Full Stack Career Timeline",
                'canonical' => route('experience'),
            ],
            'education' => [
                'title' => "Education — {$fullName} | B.Tech CSE",
                'description' => "Academic qualifications of {$fullName} including Bachelor of Technology (CSE) from JBIET Moinabad, Intermediate (MPC) at Narayana Junior College, and SSC at Divyanjali High School.",
                'keywords' => "{$fullName} Education, B.Tech CSE, JBIET Moinabad, Narayana Junior College, Divyanjali High School, Computer Science Engineering",
                'canonical' => route('education'),
            ],
            'projects' => [
                'title' => "Projects — {$fullName} | Web CRMs, APIs & SaaS Work",
                'description' => $this->projectsDescription($fullName, $context['projectTitles'] ?? []),
                'keywords' => "{$fullName} Projects, Laravel Projects, Custom CRM, Vue.js Applications, Nuxt.js, Headless WordPress, Fintech Integrations, REST API Portfolio",
                'canonical' => route('projects'),
            ],
            'ai-studio' => [
                'title' => "AI Studio — {$fullName} | Client Creatives & AI Dev Snippets",
                'description' => "Explore AI-generated Instagram creatives for real brands alongside copyable Laravel, Vue.js, Node.js, and structured prompt engineering snippets by {$fullName}.",
                'keywords' => "{$fullName} AI Studio, AI Social Media Creatives, Instagram AI Posts, AI Code Snippets, Prompt Engineering, Vibe Coding, Laravel AI Workflows",
                'canonical' => route('ai-studio'),
            ],
            'blog' => [
                'title' => "Blog — {$fullName} | Full Stack, Laravel & AI Insights",
                'description' => $this->blogDescription($fullName, $context['categories'] ?? []),
                'keywords' => "{$fullName} Blog, Laravel Tutorials, PHP Architecture, Vue.js Guides, Nuxt.js, Database Optimization, AI Development, Vibe Coding",
                'canonical' => route('blog.index'),
            ],
            'contact' => [
                'title' => "Contact — {$fullName} | Hire Full Stack Developer",
                'description' => "Get in touch with {$fullName} in {$city}, Telangana, India for full-stack web development, technical leadership, SaaS integrations, or consulting opportunities.",
                'keywords' => "Contact {$fullName}, Hire Laravel Developer {$city}, Full Stack Consultant, Tech Lead Contact, Software Development Inquiry",
                'canonical' => route('contact'),
            ],
        ];

        return $defaults[$page] ?? $defaults['about'];
    }

    /**
     * Resolve rendered <meta> / OpenGraph / Twitter values for a public portfolio page.
     *
     * @param  array<string, mixed>  $context
     * @return array<string, string|null>
     */
    public function resolveForPage(string $page, ?Profile $profile = null, array $context = []): array
    {
        $fullName = trim(($profile?->first_name ?? '').' '.($profile?->last_name ?? '')) ?: 'MD Rukhumuddin';
        $isBlogPage = $page === 'blog';
        $avatarUrl = $profile?->avatar_path ? asset('storage/'.$profile->avatar_path) : null;
        $brandedOgImage = asset('images/og-default.jpg');
        $defaultImage = $isBlogPage ? $avatarUrl : $brandedOgImage;

        $base = $this->defaultPageValues($page, $profile, $context);
        $stored = $this->pageSeoStore->find($page);

        $metaTitle = trim((string) (($stored['meta_title'] ?? '') ?: $base['title']));
        $metaDescription = trim((string) (($stored['meta_description'] ?? '') ?: $base['description']));
        $metaKeywords = trim((string) (($stored['meta_keywords'] ?? '') ?: $base['keywords']));

        $ogTitle = trim((string) (($stored['og_title'] ?? '') ?: $metaTitle));
        $ogDescription = trim((string) (($stored['og_description'] ?? '') ?: $metaDescription));

        $ogSource = (string) ($stored['og_image_source'] ?? 'default');
        $customOgUrl = ! empty($stored['og_image']) ? asset('storage/'.$stored['og_image']) : null;
        $ogImage = match ($ogSource) {
            'custom' => $customOgUrl ?: $defaultImage,
            'avatar' => $avatarUrl ?: $defaultImage,
            default => $defaultImage,
        };

        $twitterUseOg = array_key_exists('twitter_use_og', $stored ?? []) ? (bool) $stored['twitter_use_og'] : true;
        $twitterTitle = $twitterUseOg ? $ogTitle : trim((string) (($stored['twitter_title'] ?? '') ?: $ogTitle));
        $twitterDescription = $twitterUseOg ? $ogDescription : trim((string) (($stored['twitter_description'] ?? '') ?: $ogDescription));
        $twitterImage = $ogImage;

        if (! $twitterUseOg) {
            $twitterSource = (string) ($stored['twitter_image_source'] ?? 'og');
            $customTwUrl = ! empty($stored['twitter_image']) ? asset('storage/'.$stored['twitter_image']) : null;
            $twitterImage = match ($twitterSource) {
                'custom' => $customTwUrl ?: $ogImage,
                'avatar' => $avatarUrl ?: $ogImage,
                default => $ogImage,
            };
        }

        $usesBrandedDefault = ! $isBlogPage && $ogImage === $brandedOgImage;
        $ogImageType = match (strtolower(pathinfo((string) $ogImage, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => null,
        };

        return [
            'title' => $metaTitle,
            'description' => $metaDescription,
            'keywords' => $metaKeywords,
            'canonical' => $base['canonical'],
            'og_site_name' => $fullName,
            'og_title' => $ogTitle,
            'og_description' => $ogDescription,
            'og_image' => $ogImage,
            'og_image_secure_url' => $ogImage && str_starts_with($ogImage, 'https://') ? $ogImage : null,
            'og_image_type' => $ogImageType,
            'og_image_width' => $usesBrandedDefault ? '1200' : null,
            'og_image_height' => $usesBrandedDefault ? '630' : null,
            'og_image_alt' => $ogImage ? $ogTitle : null,
            'og_type' => $page === 'about' ? 'profile' : 'website',
            'og_url' => $base['canonical'],
            'twitter_title' => $twitterTitle,
            'twitter_description' => $twitterDescription,
            'twitter_image' => $twitterImage,
        ];
    }

    /**
     * @param  array<int, string>  $companies
     */
    private function experienceDescription(string $fullName, string $experienceYears, array $companies): string
    {
        if ($companies !== []) {
            $listed = implode(', ', array_slice($companies, 0, 4));

            return "Explore {$experienceYears} years of full-stack engineering and tech leadership experience by {$fullName} across {$listed}.";
        }

        return "Explore {$experienceYears} years of software engineering and tech leadership experience across FTL Enterprises Limited, Espirit Technologies, Thinkbee Technologies, Venturewise, and CES Technologies.";
    }

    /**
     * @param  array<int, string>  $projectTitles
     */
    private function projectsDescription(string $fullName, array $projectTitles): string
    {
        if ($projectTitles !== []) {
            $listed = implode(', ', array_slice($projectTitles, 0, 3));

            return "Explore featured web platforms, CRMs, APIs, and client solutions by {$fullName}, including {$listed}.";
        }

        return "Browse active web development projects, custom CRM platforms, headless WordPress builds, Plaid fintech integrations, and mobile APIs engineered by {$fullName}.";
    }

    /**
     * @param  array<int, string>  $categories
     */
    private function blogDescription(string $fullName, array $categories): string
    {
        if ($categories !== []) {
            $listed = implode(', ', array_slice($categories, 0, 4));

            return "Read technical articles by {$fullName} covering {$listed}, full-stack architecture, Laravel, Vue.js, and AI-assisted development.";
        }

        return "Technical articles, architecture notes, and practical guides on Laravel, PHP, Vue.js, Nuxt.js, database performance, and AI-assisted development by {$fullName}.";
    }
}
