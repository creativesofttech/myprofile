<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use Database\Seeders\BlogSeeder;
use Database\Seeders\DailyNightBlogSeeder;
use Database\Seeders\ScheduledBlogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_seeder_seeds_six_categorized_published_posts_with_webp_images_and_seo(): void
    {
        Storage::fake('public');

        $this->seed(BlogSeeder::class);

        $this->assertSame(6, BlogPost::query()->where('status', 'published')->count());
        $this->assertSame(6, BlogCategory::query()->count());
        $this->assertGreaterThanOrEqual(20, BlogTag::query()->count());

        $expectedCategories = [
            'Frontend',
            'Backend',
            'Laravel',
            'Node Apps',
            'AI Agentic Coding',
            'AI Workflow Management',
        ];

        foreach ($expectedCategories as $categoryName) {
            $category = BlogCategory::query()->where('name', $categoryName)->first();
            $this->assertNotNull($category);
            $this->assertSame(1, $category->posts()->count());
        }

        BlogPost::query()->with('seoMetadata')->get()->each(function (BlogPost $post): void {
            $this->assertNotNull($post->featured_image);
            $this->assertStringEndsWith('.webp', (string) $post->featured_image);
            Storage::disk('public')->assertExists($post->featured_image);
            $this->assertNotNull($post->seoMetadata);
        });

        // Running seeder a second time is idempotent and does not duplicate records.
        $this->seed(BlogSeeder::class);
        $this->assertSame(6, BlogPost::query()->count());
    }

    public function test_scheduled_blog_seeder_schedules_six_posts_two_per_day_morning_and_evening_with_webp_and_seo(): void
    {
        Storage::fake('public');

        $this->seed([BlogSeeder::class, ScheduledBlogSeeder::class]);

        $this->assertSame(12, BlogPost::query()->count());
        $this->assertSame(6, BlogPost::query()->published()->count());
        $this->assertSame(6, BlogPost::query()->scheduledFuture()->count());

        $scheduled = BlogPost::query()
            ->with('seoMetadata')
            ->where('status', 'scheduled')
            ->orderBy('published_at')
            ->get();

        $this->assertCount(6, $scheduled);

        $slots = $scheduled->map(fn (BlogPost $post): string => $post->published_at->timezone('Asia/Kolkata')->format('Y-m-d H:i'))->all();
        $base = now('Asia/Kolkata')->startOfDay();
        $expectedSlots = [
            $base->copy()->addDay()->setTime(9, 0)->format('Y-m-d H:i'),
            $base->copy()->addDay()->setTime(18, 0)->format('Y-m-d H:i'),
            $base->copy()->addDays(2)->setTime(9, 0)->format('Y-m-d H:i'),
            $base->copy()->addDays(2)->setTime(18, 0)->format('Y-m-d H:i'),
            $base->copy()->addDays(3)->setTime(9, 0)->format('Y-m-d H:i'),
            $base->copy()->addDays(3)->setTime(18, 0)->format('Y-m-d H:i'),
        ];
        $this->assertSame($expectedSlots, $slots);

        $scheduled->each(function (BlogPost $post): void {
            $this->assertNotNull($post->featured_image);
            $this->assertStringEndsWith('.webp', (string) $post->featured_image);
            Storage::disk('public')->assertExists($post->featured_image);
            $this->assertNotNull($post->seoMetadata);
        });

        // Running seeder again stays idempotent.
        $this->seed(ScheduledBlogSeeder::class);
        $this->assertSame(12, BlogPost::query()->count());

        // Only the 6 initial posts appear publicly now; after 4 days all 12 are live.
        $this->get(route('blog.index'))
            ->assertOk()
            ->assertViewHas('portfolioPayload', fn (array $payload): bool => $payload['blogData']['total'] === 6);

        $this->travel(4)->days();

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertViewHas('portfolioPayload', fn (array $payload): bool => $payload['blogData']['total'] === 12);
    }

    public function test_daily_night_blog_seeder_publishes_one_now_and_schedules_five_at_eleven_pm_using_existing_categories(): void
    {
        Storage::fake('public');

        $this->seed([BlogSeeder::class, ScheduledBlogSeeder::class, DailyNightBlogSeeder::class]);

        $this->assertSame(18, BlogPost::query()->count());
        $this->assertSame(6, BlogCategory::query()->count());
        $this->assertSame(7, BlogPost::query()->published()->count());
        $this->assertSame(11, BlogPost::query()->scheduledFuture()->count());

        $immediate = BlogPost::query()
            ->where('slug', 'context-engineering-for-large-laravel-and-vue-codebases')
            ->firstOrFail();
        $this->assertSame('published', $immediate->status);
        $this->assertTrue($immediate->isLive());

        $scheduledNightSlugs = [
            'optimizing-eloquent-queries-and-caching-strategies-in-laravel',
            'accessible-custom-inputs-modals-and-drawers-in-vue-and-tailwind',
            'idempotent-webhooks-and-third-party-payment-integrations-php',
            'building-fast-nodejs-realtime-notification-and-presence-gateways',
            'cost-predictable-ai-content-and-seo-pipelines-with-structured-outputs',
        ];

        $scheduledNight = BlogPost::query()
            ->with('seoMetadata')
            ->whereIn('slug', $scheduledNightSlugs)
            ->orderBy('published_at')
            ->get();

        $this->assertCount(5, $scheduledNight);

        $base = now('Asia/Kolkata')->startOfDay();
        $expectedSlots = collect(range(1, 5))
            ->map(fn (int $day): string => $base->copy()->addDays($day)->setTime(23, 0)->format('Y-m-d H:i'))
            ->all();

        $this->assertSame(
            $expectedSlots,
            $scheduledNight->map(fn (BlogPost $post): string => $post->published_at->timezone('Asia/Kolkata')->format('Y-m-d H:i'))->all(),
        );

        foreach ($scheduledNight->push($immediate) as $post) {
            $this->assertStringEndsWith('.webp', (string) $post->featured_image);
            Storage::disk('public')->assertExists($post->featured_image);
            $this->assertNotNull($post->seoMetadata);
        }

        // Running again stays idempotent.
        $this->seed(DailyNightBlogSeeder::class);
        $this->assertSame(18, BlogPost::query()->count());
    }
}
