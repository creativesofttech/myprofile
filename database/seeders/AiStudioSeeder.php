<?php

namespace Database\Seeders;

use App\Models\AiCodeSnippet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AiStudioSeeder extends Seeder
{
    public function run(): void
    {
        $snippets = [
            [
                'title' => 'Idempotent Inbound Webhook Controller & Ledger Guard',
                'slug' => 'idempotent-inbound-webhook-controller-guard',
                'category' => 'Laravel',
                'language' => 'php',
                'summary' => 'Verify raw HMAC webhook signatures cleanly and queue work asynchronously with a unique event ledger check.',
                'code' => <<<'PHP'
public function handle(Request $request): Response
{
    $signature = (string) $request->header('X-Webhook-Signature', '');
    $expected = hash_hmac('sha256', $request->getContent(), config('services.billing.webhook_secret'));

    abort_unless(hash_equals($expected, $signature), 401, 'Invalid webhook signature.');

    $eventId = (string) $request->input('event_id');
    abort_if($eventId === '', 422, 'Missing event identifier.');

    ProcessWebhookEvent::dispatch($eventId, $request->all());

    return response()->noContent(202);
}
PHP,
                'prompt_used' => 'Write a lean Laravel webhook entrypoint that validates raw payload HMAC-SHA256 signatures with constant-time comparison and dispatches an async job before returning HTTP 202.',
                'related_blog_slug' => 'idempotent-webhooks-and-third-party-payment-integrations-php',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Vue 3 Teleport Lightbox Scroll-Lock & Keyboard Handler',
                'slug' => 'vue-3-teleport-lightbox-scroll-lock-keyboard',
                'category' => 'Vue / Tailwind',
                'language' => 'vue',
                'summary' => 'Safely lock document scrolling and handle Escape / Arrow navigation when opening full-screen Vue modals or image lightboxes.',
                'code' => <<<'VUE'
let previousOverflow = '';

watch(
    () => props.open,
    (isOpen) => {
        if (isOpen) {
            previousOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
            window.addEventListener('keydown', onKeyDown);
        } else {
            document.body.style.overflow = previousOverflow;
            window.removeEventListener('keydown', onKeyDown);
        }
    },
    { immediate: true },
);

onBeforeUnmount(() => {
    document.body.style.overflow = previousOverflow;
    window.removeEventListener('keydown', onKeyDown);
});
VUE,
                'prompt_used' => 'Generate an SSR-safe Vue 3 script setup lifecycle hook for locking body scroll cleanly on modal open and always restoring overflow and listeners on unmount.',
                'related_blog_slug' => 'accessible-custom-inputs-modals-and-drawers-in-vue-and-tailwind',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Strict Blog Article + SEO Structured Output Schema Prompt',
                'slug' => 'strict-blog-article-seo-json-schema-prompt',
                'category' => 'JSON Schemas',
                'language' => 'json',
                'summary' => 'Enforce a predictable JSON payload when generating technical blog posts, categories, tags, and Open Graph SEO fields from LLMs.',
                'code' => <<<'JSON'
{
  "title": "Concise practitioner headline under 90 characters",
  "slug": "kebab-case-unique-slug",
  "category": "Frontend | Backend | Laravel | Node Apps | AI Agentic Coding | AI Workflow Management",
  "intro": "1-2 sentence summary under 220 characters",
  "content_html": "6 semantic H2 sections with ul/ol/pre/blockquote tags (~650 words)",
  "tags": ["Tag1", "Tag2", "Tag3", "Tag4"],
  "seo": {
    "meta_title": "Max 60 chars",
    "meta_description": "Max 160 chars",
    "meta_keywords": "comma, separated, technical, keywords"
  }
}
JSON,
                'prompt_used' => 'Design a strict JSON response contract for automated engineering blog generation that maps 1-to-1 to Laravel FormRequest validation and SEO metadata storage.',
                'related_blog_slug' => 'cost-predictable-ai-content-and-seo-pipelines-with-structured-outputs',
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'title' => 'Node.js Stream Pipeline with Backpressure & Chunked Batches',
                'slug' => 'nodejs-stream-pipeline-backpressure-batches',
                'category' => 'Node.js',
                'language' => 'javascript',
                'summary' => 'Process large webhook feeds or CSV imports in bounded batches without blowing up Node.js heap memory.',
                'code' => <<<'JS'
import { pipeline } from 'node:stream/promises';

export async function processSyncFeed(sourceStream, persistBatch) {
  let batch = [];

  await pipeline(sourceStream, async function* chunkToDatabase(source) {
    for await (const item of source) {
      batch.push(normalizeRecord(item));
      if (batch.length >= 150) {
        await persistBatch(batch);
        batch = [];
      }
    }
    if (batch.length > 0) {
      await persistBatch(batch);
    }
  });
}
JS,
                'prompt_used' => 'Write an async generator transform inside Node.js stream/promises pipeline that flushes batches of 150 records while honoring upstream backpressure.',
                'related_blog_slug' => 'memory-safe-streams-and-background-workers-in-nodejs',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'title' => 'Parenthesized Schedule-Aware Eloquent Scope & Scoped Category Counts',
                'slug' => 'parenthesized-schedule-aware-eloquent-scope',
                'category' => 'Laravel',
                'language' => 'php',
                'summary' => 'Wrap scheduled OR branches inside an outer where() closure so adjacent filters never break SQL operator precedence.',
                'code' => <<<'PHP'
public function scopePublished(Builder $query): Builder
{
    $now = now();

    return $query->where(function (Builder $outer) use ($now): void {
        $outer
            ->where(function (Builder $published) use ($now): void {
                $published
                    ->where('status', 'published')
                    ->where(fn (Builder $time) => $time->whereNull('published_at')->orWhere('published_at', '<=', $now));
            })
            ->orWhere(function (Builder $scheduled) use ($now): void {
                $scheduled
                    ->where('status', 'scheduled')
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', $now);
            });
    });
}
PHP,
                'prompt_used' => 'Write a composable Laravel Eloquent published scope that supports immediate published posts alongside future scheduled timestamps without breaking chained where clauses.',
                'related_blog_slug' => 'optimizing-eloquent-queries-and-caching-strategies-in-laravel',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Large-Codebase Context Engineering Prompt Blueprint',
                'slug' => 'large-codebase-context-engineering-prompt',
                'category' => 'LLM Prompts',
                'language' => 'markdown',
                'summary' => 'Give coding agents compact architectural boundaries, shared helper pointers, and clear verification exit criteria before editing.',
                'code' => <<<'MD'
## Task Goal
Implement [feature name] cleanly using existing repo conventions.

## Shared Contracts to Reuse (Do Not Duplicate)
- Validation: reuse existing FormRequest + SeoMetadataService::rules()
- Media: convert image uploads via WebpImageService::store()
- Frontend: extend AppIcon.vue and Tailwind tokens; preserve custom <select> behavior

## Target Files & Edge Cases
- Touch only [controller/model/view paths]
- Handle empty states, authorization boundaries, and DB::transaction() rollbacks

## Definition of Done
1. Add feature tests covering permissions, validation, and happy path.
2. Run `npm run build` and `php artisan test` with zero failures.
MD,
                'prompt_used' => 'Draft a concise prompt template for full-stack Laravel + Vue repositories that prevents agents from duplicating existing services or breaking shared conventions.',
                'related_blog_slug' => 'context-engineering-for-large-laravel-and-vue-codebases',
                'is_featured' => false,
                'sort_order' => 6,
            ],
            [
                'title' => 'Composite Index & EXPLAIN Filesort Audit for Chronological Feeds',
                'slug' => 'composite-index-explain-filesort-audit-sql',
                'category' => 'SQL & Performance',
                'language' => 'sql',
                'summary' => 'Eliminate expensive filesort passes on filtered blog and feed listings by matching composite index column order to WHERE + ORDER BY.',
                'code' => <<<'SQL'
-- Equality column first (status), range/sort columns next (published_at, id)
CREATE INDEX idx_blog_posts_status_published
    ON blog_posts (status, published_at DESC, id DESC);

-- Verify MySQL uses an index scan without "Using filesort"
EXPLAIN SELECT id, title, slug, intro, published_at
FROM blog_posts
WHERE status = 'published'
  AND published_at <= NOW()
ORDER BY published_at DESC, id DESC
LIMIT 6;
SQL,
                'prompt_used' => 'Show the optimal MySQL composite index column ordering and EXPLAIN verification query for a filtered feed sorted newest-first.',
                'related_blog_slug' => null,
                'is_featured' => false,
                'sort_order' => 7,
            ],
            [
                'title' => 'Tech Lead Pre-Commit Diff & Regression Review Prompt',
                'slug' => 'tech-lead-pre-commit-diff-review-prompt',
                'category' => 'LLM Prompts',
                'language' => 'markdown',
                'summary' => 'Audit any AI-generated or PR diff critically for duplicated logic, N+1 queries, missing transactions, and security gaps before merging.',
                'code' => <<<'MD'
Review the current `git diff` as a strict senior full-stack engineer:

1. **Correctness & Edge Cases:** Flag missing null guards, timezone mismatches, or validation bypasses.
2. **Database Safety:** Check multi-table writes for DB::transaction(), N+1 loops, and unindexed filters.
3. **Auth & Security:** Confirm every new route checks auth/roles/ownership and cleans up old storage files on update/delete.
4. **Simplicity & Reuse:** Identify any duplicated blocks that should use an existing service helper or loop.

Return only concrete bugs or high-value improvements with exact file paths and line references.
MD,
                'prompt_used' => 'Create a focused code-review prompt that forces high-signal findings on database transactions, auth boundaries, and duplicated helpers instead of nitpicks.',
                'related_blog_slug' => null,
                'is_featured' => false,
                'sort_order' => 8,
            ],
        ];

        DB::transaction(function () use ($snippets): void {
            foreach ($snippets as $snippet) {
                AiCodeSnippet::query()->firstOrCreate(
                    ['slug' => $snippet['slug']],
                    [
                        'title' => $snippet['title'],
                        'category' => $snippet['category'],
                        'language' => $snippet['language'],
                        'summary' => $snippet['summary'],
                        'code' => $snippet['code'],
                        'prompt_used' => $snippet['prompt_used'],
                        'related_blog_slug' => $snippet['related_blog_slug'],
                        'is_featured' => $snippet['is_featured'],
                        'is_active' => true,
                        'sort_order' => $snippet['sort_order'],
                    ],
                );
            }
        });
    }
}
