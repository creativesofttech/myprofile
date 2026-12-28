<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Services\SeoMetadataService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class DailyNightBlogSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'context-engineering-for-large-laravel-and-vue-codebases',
                'title' => 'Context Engineering for Large Laravel & Vue Codebases: Getting Better Output from AI Agents',
                'intro' => 'Improve AI-assisted development quality across established Laravel and Vue 3 apps by sharing compact architecture maps, payload contracts, and shared service conventions.',
                'category' => 'AI Agentic Coding',
                'image' => 'ai-agentic-context-engineering.webp',
                'status' => 'published',
                'dayOffset' => 0,
                'tags' => ['Context Engineering', 'Agentic Coding', 'Laravel', 'Vue.js', 'Architecture'],
                'seo' => [
                    'meta_title' => 'Context Engineering for Large Laravel & Vue Codebases',
                    'meta_description' => 'Learn how compact system maps, payload contracts, and shared service conventions dramatically improve AI agent code quality in Laravel and Vue.',
                    'meta_keywords' => 'Context Engineering, AI Agentic Coding, Laravel, Vue.js, Software Architecture, Vibe Coding',
                ],
            ],
            [
                'slug' => 'optimizing-eloquent-queries-and-caching-strategies-in-laravel',
                'title' => 'Optimizing Eloquent Queries and Smart Cache Invalidation in Busy Laravel Apps',
                'intro' => 'Eliminate N+1 bottlenecks and stale dashboard counters in production Laravel apps using column projection, scoped withCount aggregates, and schedule-aware cache keys.',
                'category' => 'Laravel',
                'image' => 'laravel-eloquent-caching.webp',
                'status' => 'scheduled',
                'dayOffset' => 1,
                'tags' => ['Laravel', 'Eloquent', 'MySQL', 'Caching', 'Performance'],
                'seo' => [
                    'meta_title' => 'Optimizing Eloquent Queries & Smart Cache Invalidation in Laravel',
                    'meta_description' => 'Speed up production Laravel backends with explicit column projection, scoped withCount aggregates, lazy-loading guards, and schedule-aware caching.',
                    'meta_keywords' => 'Laravel Eloquent Optimization, Laravel Caching, Query Performance, MySQL, PHP',
                ],
            ],
            [
                'slug' => 'accessible-custom-inputs-modals-and-drawers-in-vue-and-tailwind',
                'title' => 'Building Accessible Custom Dropdowns, Lightboxes, and Drawers in Vue 3 & Tailwind',
                'intro' => 'Craft custom Vue 3 and Tailwind overlays that feel native everywhere using Teleport, body scroll locks, Escape/arrow keyboard handlers, and unified dark-mode selects.',
                'category' => 'Frontend',
                'image' => 'frontend-accessible-ui-patterns.webp',
                'status' => 'scheduled',
                'dayOffset' => 2,
                'tags' => ['Vue.js', 'Tailwind CSS', 'Accessibility', 'UI Architecture', 'Frontend'],
                'seo' => [
                    'meta_title' => 'Building Accessible Dropdowns, Lightboxes & Drawers in Vue 3',
                    'meta_description' => 'Build clean accessible Vue 3 and Tailwind custom selects, image lightboxes, and mobile drawers using Teleport, focus hygiene, and keyboard support.',
                    'meta_keywords' => 'Vue 3 Teleport, Accessible Modals, Custom Select UI, Tailwind CSS, Frontend Engineering',
                ],
            ],
            [
                'slug' => 'idempotent-webhooks-and-third-party-payment-integrations-php',
                'title' => 'Designing Idempotent Webhooks and Reliable Third-Party Integrations in Production',
                'intro' => 'Handle duplicate retries, out-of-order deliveries, and external API outages safely with HMAC verification, unique webhook event ledgers, queued workers, and reconciliation.',
                'category' => 'Backend',
                'image' => 'backend-idempotent-webhooks.webp',
                'status' => 'scheduled',
                'dayOffset' => 3,
                'tags' => ['Webhooks', 'Idempotency', 'PHP', 'API Integrations', 'Reliability'],
                'seo' => [
                    'meta_title' => 'Idempotent Webhooks & Reliable Third-Party Integrations in PHP',
                    'meta_description' => 'Protect production PHP and Laravel backends against duplicate webhook retries, out-of-order events, and vendor API downtime.',
                    'meta_keywords' => 'Idempotent Webhooks, PHP Integrations, HMAC Verification, Laravel Queues, Backend Reliability',
                ],
            ],
            [
                'slug' => 'building-fast-nodejs-realtime-notification-and-presence-gateways',
                'title' => 'Building Lightweight Real-Time Notification and Event Gateways with Node.js & SSE',
                'intro' => 'Deliver live dashboard alerts and workflow progress cleanly with Node.js Server-Sent Events, Redis pub/sub fan-out, proxy-safe headers, and Last-Event-ID recovery.',
                'category' => 'Node Apps',
                'image' => 'nodejs-realtime-sse-gateway.webp',
                'status' => 'scheduled',
                'dayOffset' => 4,
                'tags' => ['Node.js', 'Server-Sent Events', 'Redis', 'Real-Time', 'Microservices'],
                'seo' => [
                    'meta_title' => 'Real-Time Notification Gateways with Node.js & Server-Sent Events',
                    'meta_description' => 'Build lightweight real-time event streams with Node.js, SSE, Redis pub/sub, keepalive heartbeats, and Nginx-safe response headers.',
                    'meta_keywords' => 'Node.js SSE, Server-Sent Events, Redis Pub Sub, Real-Time Notifications, Express.js',
                ],
            ],
            [
                'slug' => 'cost-predictable-ai-content-and-seo-pipelines-with-structured-outputs',
                'title' => 'Building Cost-Predictable AI Content & SEO Pipelines with Structured JSON Schemas',
                'intro' => 'Keep automated publishing systems dependable and affordable by pairing strict JSON output validation with topic deduplication, draft fallbacks, and scheduled queues.',
                'category' => 'AI Workflow Management',
                'image' => 'ai-workflow-structured-seo.webp',
                'status' => 'scheduled',
                'dayOffset' => 5,
                'tags' => ['Structured Outputs', 'AI Workflows', 'SEO Automation', 'JSON Schema', 'Cost Control'],
                'seo' => [
                    'meta_title' => 'Cost-Predictable AI Content & SEO Pipelines with JSON Schemas',
                    'meta_description' => 'Design affordable AI publishing and SEO workflows using strict JSON schemas, topic rotation, draft safety fallbacks, and scheduled queues.',
                    'meta_keywords' => 'Structured JSON Outputs, AI Content Pipeline, SEO Automation, AI Workflow Management',
                ],
            ],
        ];

        foreach ($articles as $article) {
            foreach ([
                database_path('seeders/assets/blogs/'.$article['image']),
                database_path('seeders/content/blogs/'.$article['slug'].'.html'),
            ] as $file) {
                if (! is_readable($file)) {
                    throw new RuntimeException('Missing daily night blog seed file: '.$file);
                }
            }
        }

        $seoService = app(SeoMetadataService::class);
        $nowIst = now('Asia/Kolkata');
        $scheduleBase = $nowIst->copy()->startOfDay();
        $disk = Storage::disk('public');

        DB::transaction(function () use ($articles, $seoService, $nowIst, $scheduleBase, $disk): void {
            foreach ($articles as $article) {
                $category = BlogCategory::query()->firstOrCreate(
                    ['slug' => Str::slug($article['category'])],
                    ['name' => $article['category']],
                );

                $tagIds = collect($article['tags'])
                    ->map(fn (string $name): int => BlogTag::query()->firstOrCreate(
                        ['slug' => Str::slug($name)],
                        ['name' => $name],
                    )->id)
                    ->all();

                if (BlogPost::query()->where('slug', $article['slug'])->exists()) {
                    continue;
                }

                $image = 'blog-posts/daily-night/'.$article['image'];
                if (! $disk->exists($image)) {
                    $stored = $disk->put($image, (string) file_get_contents(database_path('seeders/assets/blogs/'.$article['image'])));
                    if (! $stored) {
                        throw new RuntimeException('Unable to store daily night blog seed image: '.$image);
                    }
                }

                $publishedAt = $article['status'] === 'published'
                    ? $nowIst->copy()
                    : $scheduleBase->copy()->addDays($article['dayOffset'])->setTime(23, 0);

                $post = BlogPost::query()->create([
                    'slug' => $article['slug'],
                    'title' => $article['title'],
                    'intro' => $article['intro'],
                    'content' => (string) file_get_contents(database_path('seeders/content/blogs/'.$article['slug'].'.html')),
                    'featured_image' => $image,
                    'status' => $article['status'],
                    'published_at' => $publishedAt,
                ]);

                $post->categories()->sync([$category->id]);
                $post->tags()->sync($tagIds);

                $seoService->save('post', (string) $post->id, [
                    'meta_title' => $article['seo']['meta_title'],
                    'meta_description' => $article['seo']['meta_description'],
                    'meta_keywords' => $article['seo']['meta_keywords'],
                    'og_title' => $article['seo']['meta_title'],
                    'og_description' => $article['seo']['meta_description'],
                    'og_image_source' => 'featured',
                    'twitter_use_og' => true,
                    'twitter_image_source' => 'featured',
                ]);
            }
        });
    }
}
