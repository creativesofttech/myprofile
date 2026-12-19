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

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Frontend',
            'Backend',
            'Laravel',
            'Node Apps',
            'AI Agentic Coding',
            'AI Workflow Management',
        ];

        $articles = [
            [
                'slug' => 'modern-frontend-architecture-vue-nuxt-tailwind',
                'title' => 'Modern Frontend Architecture with Vue.js, Nuxt.js, and Tailwind CSS',
                'intro' => 'Structure scalable Vue 3 and Nuxt.js interfaces with predictable component boundaries, reactive computed state, utility-first design tokens, and fast Core Web Vitals.',
                'category' => 'Frontend',
                'image' => 'frontend-architecture.webp',
                'tags' => ['Vue.js', 'Nuxt.js', 'Tailwind CSS', 'TypeScript', 'Frontend Performance'],
                'seo' => [
                    'meta_title' => 'Modern Frontend Architecture with Vue.js, Nuxt.js & Tailwind CSS',
                    'meta_description' => 'Learn how to organize Vue 3 and Nuxt.js applications using clean component boundaries, computed state, and Tailwind CSS design tokens.',
                    'meta_keywords' => 'Vue.js, Nuxt.js, Tailwind CSS, Frontend Architecture, TypeScript, Web Performance',
                ],
            ],
            [
                'slug' => 'designing-scalable-rest-apis-and-database-indexing',
                'title' => 'Designing Scalable REST APIs and High-Performance Database Schemas',
                'intro' => 'Build resilient backend services with clean request contracts, bounded pagination, composite MySQL indexes, N+1 query prevention, and solid observability.',
                'category' => 'Backend',
                'image' => 'backend-apis.webp',
                'tags' => ['REST APIs', 'MySQL', 'Database Design', 'System Architecture', 'Security'],
                'seo' => [
                    'meta_title' => 'Designing Scalable REST APIs & High-Performance Database Schemas',
                    'meta_description' => 'Best practices for designing predictable REST APIs, composite MySQL indexes, query optimization, and production API reliability.',
                    'meta_keywords' => 'REST APIs, Backend Engineering, MySQL Indexing, Query Optimization, Database Design',
                ],
            ],
            [
                'slug' => 'modular-laravel-architecture-for-production-apps',
                'title' => 'Modular Laravel Architecture: Service Layers, Caching, and Clean Queues',
                'intro' => 'Keep growing Laravel CRM and SaaS codebases clean with thin controllers, FormRequest validation, transactional service layers, queues, and automated WebP asset handling.',
                'category' => 'Laravel',
                'image' => 'laravel-architecture.webp',
                'tags' => ['Laravel', 'PHP', 'Service Layer', 'Queues', 'Feature Testing'],
                'seo' => [
                    'meta_title' => 'Modular Laravel Architecture: Service Layers, Caching & Queues',
                    'meta_description' => 'Keep production Laravel apps clean using thin controllers, FormRequests, transactional services, background queues, and automated tests.',
                    'meta_keywords' => 'Laravel Architecture, PHP, Service Layer, Laravel Queues, WebP Optimization, Feature Tests',
                ],
            ],
            [
                'slug' => 'building-resilient-node-express-sync-and-webhook-services',
                'title' => 'Building Resilient Node.js & Express Apps for Real-Time Data Sync',
                'intro' => 'Architect reliable Node.js and Express microservices for webhook processing, cursor-based financial data syncs, exponential retries, and memory-safe background workers.',
                'category' => 'Node Apps',
                'image' => 'node-apps.webp',
                'tags' => ['Node.js', 'Express.js', 'Webhooks', 'Plaid API', 'Firebase'],
                'seo' => [
                    'meta_title' => 'Building Resilient Node.js & Express Apps for Real-Time Data Sync',
                    'meta_description' => 'Design reliable Node.js and Express backend workers for webhook verification, Plaid & Firebase syncs, retries, and clean observability.',
                    'meta_keywords' => 'Node.js, Express.js, Webhooks, Plaid Integration, Firebase, Backend Microservices',
                ],
            ],
            [
                'slug' => 'shipping-production-software-with-ai-agentic-coding',
                'title' => 'Shipping Production Code with AI Agentic Coding & Vibe Coding Workflows',
                'intro' => 'Turn agentic coding and vibe coding into a reliable engineering workflow using sharp architectural specs, vertical slices, style checks, and full test verification.',
                'category' => 'AI Agentic Coding',
                'image' => 'ai-agentic-coding.webp',
                'tags' => ['Agentic Coding', 'Vibe Coding', 'Prompt Engineering', 'Code Review', 'Developer Productivity'],
                'seo' => [
                    'meta_title' => 'Shipping Production Code with AI Agentic & Vibe Coding Workflows',
                    'meta_description' => 'Practical tech lead guide to shipping production software faster with AI agentic coding, clear specifications, and automated test verification.',
                    'meta_keywords' => 'AI Agentic Coding, Vibe Coding, LLM Coding, Prompt Engineering, Software Engineering',
                ],
            ],
            [
                'slug' => 'orchestrating-reliable-ai-workflows-in-production',
                'title' => 'AI Workflow Management: Orchestrating Multi-Step LLM Pipelines in Production',
                'intro' => 'Engineer dependable multi-step AI pipelines with schema-enforced outputs, smart model routing, step-level idempotency, token budgets, and human-in-the-loop checkpoints.',
                'category' => 'AI Workflow Management',
                'image' => 'ai-workflow-management.webp',
                'tags' => ['AI Workflows', 'LLM Pipelines', 'Structured Outputs', 'Evaluation', 'Automation'],
                'seo' => [
                    'meta_title' => 'AI Workflow Management: Orchestrating Multi-Step LLM Pipelines',
                    'meta_description' => 'Apply distributed-systems reliability to AI workflow management using typed schemas, model routing, retries, cost guardrails, and evaluations.',
                    'meta_keywords' => 'AI Workflow Management, LLM Orchestration, Multi-Step AI Pipelines, Prompt Contracts, AI Engineering',
                ],
            ],
        ];

        foreach ($articles as $article) {
            foreach ([
                database_path('seeders/assets/blogs/'.$article['image']),
                database_path('seeders/content/blogs/'.$article['slug'].'.html'),
            ] as $file) {
                if (! is_readable($file)) {
                    throw new RuntimeException('Missing blog seed file: '.$file);
                }
            }
        }

        $seoService = app(SeoMetadataService::class);

        DB::transaction(function () use ($categories, $articles, $seoService): void {
            $categoryIds = [];
            foreach ($categories as $name) {
                $category = BlogCategory::query()->firstOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name],
                );
                $categoryIds[$name] = $category->id;
            }

            $publishedAt = now();
            $disk = Storage::disk('public');

            foreach ($articles as $index => $article) {
                $tagIds = collect($article['tags'])
                    ->map(fn (string $name): int => BlogTag::query()->firstOrCreate(
                        ['slug' => Str::slug($name)],
                        ['name' => $name],
                    )->id)
                    ->all();

                $post = BlogPost::query()->where('slug', $article['slug'])->first();
                if ($post) {
                    continue;
                }

                $image = 'blog-posts/initial/'.$article['image'];
                if (! $disk->exists($image)) {
                    $stored = $disk->put($image, (string) file_get_contents(database_path('seeders/assets/blogs/'.$article['image'])));
                    if (! $stored) {
                        throw new RuntimeException('Unable to store blog seed image: '.$image);
                    }
                }

                $post = BlogPost::query()->create([
                    'slug' => $article['slug'],
                    'title' => $article['title'],
                    'intro' => $article['intro'],
                    'content' => (string) file_get_contents(database_path('seeders/content/blogs/'.$article['slug'].'.html')),
                    'featured_image' => $image,
                    'status' => 'published',
                    'published_at' => $publishedAt->copy()->subHours($index * 6),
                ]);

                $post->categories()->sync([$categoryIds[$article['category']]]);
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
