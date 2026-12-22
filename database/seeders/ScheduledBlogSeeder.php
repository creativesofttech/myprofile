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

class ScheduledBlogSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'zero-downtime-database-migrations-and-seeding-in-laravel',
                'title' => 'Zero-Downtime Laravel Migrations and Idempotent Production Seeders',
                'intro' => 'Ship safe Laravel schema updates using expand-and-contract steps, chunked backfills, and repeatable idempotent seeders that work cleanly across shared hosting and CI/CD deploys.',
                'category' => 'Laravel',
                'image' => 'laravel-migrations-seeders.webp',
                'dayOffset' => 1,
                'hour' => 9,
                'tags' => ['Laravel', 'Migrations', 'MySQL', 'Zero Downtime', 'Deployment'],
                'seo' => [
                    'meta_title' => 'Zero-Downtime Laravel Migrations & Idempotent Production Seeders',
                    'meta_description' => 'Learn expand-and-contract Laravel migrations, chunked backfills, and repeatable seeders for safe production deployments.',
                    'meta_keywords' => 'Laravel Migrations, Idempotent Seeders, MySQL Zero Downtime, Production Deploys, PHP',
                ],
            ],
            [
                'slug' => 'core-web-vitals-image-optimization-and-css-delivery-vue-nuxt',
                'title' => 'Optimizing Core Web Vitals in Vue.js and Nuxt.js: LCP, CLS, and Lean Bundles',
                'intro' => 'Eliminate layout shifts and improve mobile responsiveness in Vue 3 and Nuxt.js using WebP media budgets, explicit aspect-ratio frames, lazy loading, and lean client bundles.',
                'category' => 'Frontend',
                'image' => 'frontend-core-web-vitals.webp',
                'dayOffset' => 1,
                'hour' => 18,
                'tags' => ['Vue.js', 'Nuxt.js', 'Core Web Vitals', 'WebP', 'Frontend Performance'],
                'seo' => [
                    'meta_title' => 'Optimizing Core Web Vitals in Vue.js & Nuxt.js: LCP, CLS & Bundles',
                    'meta_description' => 'Practical guide to keeping Vue 3 and Nuxt.js interfaces fast with WebP compression, aspect-ratio locking, and lean bundles.',
                    'meta_keywords' => 'Core Web Vitals, Vue.js Performance, Nuxt.js Optimization, WebP Images, CLS, LCP',
                ],
            ],
            [
                'slug' => 'securing-multi-tenant-crm-apis-rbac-rate-limiting-audit-logs',
                'title' => 'Securing Multi-Tenant CRM Backends: RBAC, Rate Limiting, and Audit Trails',
                'intro' => 'Protect CRM and SaaS backends with strict server-side role middleware, workspace-scoped route bindings, targeted rate limits, and clear audit logs for critical actions.',
                'category' => 'Backend',
                'image' => 'backend-crm-security.webp',
                'dayOffset' => 2,
                'hour' => 9,
                'tags' => ['Backend Security', 'RBAC', 'Rate Limiting', 'CRM Architecture', 'Laravel'],
                'seo' => [
                    'meta_title' => 'Securing Multi-Tenant CRM Backends: RBAC, Rate Limits & Audit Trails',
                    'meta_description' => 'Harden multi-tenant CRM APIs using role permissions, scoped queries, endpoint throttling, and immutable audit trails.',
                    'meta_keywords' => 'CRM Security, RBAC, Multi-Tenant Backend, Rate Limiting, Audit Logs, REST APIs',
                ],
            ],
            [
                'slug' => 'memory-safe-streams-and-background-workers-in-nodejs',
                'title' => 'Processing Large Datasets Safely in Node.js with Streams and Worker Queues',
                'intro' => 'Avoid out-of-memory crashes and event-loop stalls when syncing large payloads in Node.js by combining stream pipelines, backpressure, chunked batches, and dead-letter queues.',
                'category' => 'Node Apps',
                'image' => 'nodejs-streams-workers.webp',
                'dayOffset' => 2,
                'hour' => 18,
                'tags' => ['Node.js', 'Streams', 'Backpressure', 'Workers', 'Scalability'],
                'seo' => [
                    'meta_title' => 'Processing Large Datasets Safely in Node.js with Streams & Workers',
                    'meta_description' => 'Handle large API syncs and file processing in Node.js using stream pipelines, backpressure, graceful shutdowns, and dead-letter queues.',
                    'meta_keywords' => 'Node.js Streams, Backpressure, Background Workers, Express.js, Scalable Node Apps',
                ],
            ],
            [
                'slug' => 'guardrails-for-ai-agentic-coding-tests-linters-and-diffs',
                'title' => 'Engineering Guardrails for AI Agentic Coding: Specs, Automated Tests, and Clean Diffs',
                'intro' => 'Keep AI-assisted development maintainable at scale by pairing targeted codebase specifications with automated feature tests, static checks, and disciplined diff reviews.',
                'category' => 'AI Agentic Coding',
                'image' => 'ai-agentic-guardrails.webp',
                'dayOffset' => 3,
                'hour' => 9,
                'tags' => ['Agentic Coding', 'Automated Testing', 'Code Review', 'Vibe Coding', 'Software Quality'],
                'seo' => [
                    'meta_title' => 'Engineering Guardrails for AI Agentic Coding: Specs, Tests & Diffs',
                    'meta_description' => 'Ship higher-quality code with AI agentic coding tools by combining clear specs, feature tests, build checks, and tight diff review.',
                    'meta_keywords' => 'AI Agentic Coding, Vibe Coding Guardrails, Automated Feature Tests, AI Code Review',
                ],
            ],
            [
                'slug' => 'human-in-the-loop-approvals-and-evals-for-ai-automations',
                'title' => 'Designing Human-in-the-Loop Checkpoints and Evals for AI Automations',
                'intro' => 'Build trustworthy enterprise AI workflows using draft and scheduled review queues, confidence-threshold routing, regression eval fixtures, and full per-step observability.',
                'category' => 'AI Workflow Management',
                'image' => 'ai-workflow-hitl-evals.webp',
                'dayOffset' => 3,
                'hour' => 18,
                'tags' => ['AI Workflows', 'Human in the Loop', 'LLM Evals', 'Automation', 'Observability'],
                'seo' => [
                    'meta_title' => 'Human-in-the-Loop Checkpoints & Evals for AI Automations',
                    'meta_description' => 'Design reliable AI workflow pipelines with reviewable draft states, confidence routing, regression evals, and cost observability.',
                    'meta_keywords' => 'AI Workflow Management, Human in the Loop, LLM Evals, AI Automation, Production AI',
                ],
            ],
        ];

        foreach ($articles as $article) {
            foreach ([
                database_path('seeders/assets/blogs/'.$article['image']),
                database_path('seeders/content/blogs/'.$article['slug'].'.html'),
            ] as $file) {
                if (! is_readable($file)) {
                    throw new RuntimeException('Missing scheduled blog seed file: '.$file);
                }
            }
        }

        $seoService = app(SeoMetadataService::class);
        $scheduleBase = now('Asia/Kolkata')->startOfDay();
        $disk = Storage::disk('public');

        DB::transaction(function () use ($articles, $seoService, $scheduleBase, $disk): void {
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

                $image = 'blog-posts/scheduled/'.$article['image'];
                if (! $disk->exists($image)) {
                    $stored = $disk->put($image, (string) file_get_contents(database_path('seeders/assets/blogs/'.$article['image'])));
                    if (! $stored) {
                        throw new RuntimeException('Unable to store scheduled blog seed image: '.$image);
                    }
                }

                $post = BlogPost::query()->create([
                    'slug' => $article['slug'],
                    'title' => $article['title'],
                    'intro' => $article['intro'],
                    'content' => (string) file_get_contents(database_path('seeders/content/blogs/'.$article['slug'].'.html')),
                    'featured_image' => $image,
                    'status' => 'scheduled',
                    'published_at' => $scheduleBase->copy()->addDays($article['dayOffset'])->setTime($article['hour'], 0),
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
