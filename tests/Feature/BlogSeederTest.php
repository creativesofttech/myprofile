<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use Database\Seeders\BlogSeeder;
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
}
