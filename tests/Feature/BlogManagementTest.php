<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\SeoMetadata;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_admin_blog_routes(): void
    {
        $this->get(route('admin.blog-posts.index'))->assertRedirect(route('login'));
        $this->get(route('admin.blog-posts.create'))->assertRedirect(route('login'));
        $this->get(route('admin.blog-categories.index'))->assertRedirect(route('login'));
        $this->get(route('admin.blog-tags.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_crud_blog_posts_with_webp_image_taxonomies_and_seo(): void
    {
        Storage::fake('public');

        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $category = BlogCategory::query()->create(['name' => 'Laravel', 'slug' => 'laravel']);
        $tag = BlogTag::query()->create(['name' => 'Architecture', 'slug' => 'architecture']);

        $featured = UploadedFile::fake()->image('cover.png', 1200, 675);
        $ogCustom = UploadedFile::fake()->image('og.jpg', 1200, 630);

        $createResponse = $this->actingAs($admin)->post(route('admin.blog-posts.store'), [
            'title' => 'Scaling Laravel APIs',
            'slug' => '',
            'intro' => 'Practical optimization techniques for Laravel backend services.',
            'content' => '<h2>Introduction</h2><p>Start with indexes.</p><h2>Query Tuning</h2><p>Avoid N+1 queries.</p>',
            'status' => 'published',
            'featured_image' => $featured,
            'category_ids' => [$category->id],
            'tag_ids' => [$tag->id],
            'seo' => [
                'meta_title' => 'Scaling Laravel APIs — Guide',
                'meta_description' => 'Learn query tuning and caching.',
                'meta_keywords' => 'laravel, performance',
                'og_title' => 'Scaling Laravel APIs OG',
                'og_description' => 'OG summary for social share.',
                'og_image_source' => 'custom',
                'og_image' => $ogCustom,
                'twitter_use_og' => '1',
            ],
        ]);

        $post = BlogPost::query()->firstOrFail();
        $createResponse->assertRedirect(route('admin.blog-posts.edit', $post));

        $this->assertSame('scaling-laravel-apis', $post->slug);
        $this->assertSame('published', $post->status);
        $this->assertNotNull($post->published_at);
        $this->assertStringEndsWith('.webp', (string) $post->featured_image);
        Storage::disk('public')->assertExists($post->featured_image);

        $seo = SeoMetadata::query()->where('entity_type', 'post')->where('entity_key', (string) $post->id)->firstOrFail();
        $this->assertSame('Scaling Laravel APIs — Guide', $seo->meta_title);
        $this->assertSame('custom', $seo->og_image_source);
        Storage::disk('public')->assertExists($seo->og_image);

        // Creating a post with colliding title receives -2 suffix.
        $this->actingAs($admin)->post(route('admin.blog-posts.store'), [
            'title' => 'Scaling Laravel APIs',
            'intro' => 'Second post summary.',
            'content' => '<p>Body text</p>',
            'status' => 'draft',
        ])->assertRedirect();

        $this->assertDatabaseHas('blog_posts', [
            'slug' => 'scaling-laravel-apis-2',
            'status' => 'draft',
            'published_at' => null,
        ]);

        // Dashboard reflects total blog counts dynamically.
        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('1 published · 1 draft');

        // Updating first post removes featured image when requested.
        $oldImage = $post->featured_image;
        $this->actingAs($admin)->put(route('admin.blog-posts.update', $post), [
            'title' => 'Scaling Laravel APIs Updated',
            'slug' => 'scaling-laravel-apis',
            'intro' => 'Updated summary.',
            'content' => '<h2>Introduction</h2><p>Updated body.</p>',
            'status' => 'published',
            'remove_featured_image' => '1',
            'category_ids' => [$category->id],
            'tag_ids' => [$tag->id],
            'seo' => [
                'meta_title' => 'Updated Meta Title',
                'og_image_source' => 'default',
                'twitter_use_og' => '1',
            ],
        ])->assertRedirect(route('admin.blog-posts.edit', $post));

        $post->refresh();
        $this->assertNull($post->featured_image);
        Storage::disk('public')->assertMissing($oldImage);

        // Deleting post cleans up record and associated SEO metadata.
        $ogPath = $seo->og_image;
        $this->actingAs($admin)
            ->delete(route('admin.blog-posts.destroy', $post))
            ->assertRedirect(route('admin.blog-posts.index'));

        $this->assertDatabaseMissing('blog_posts', ['id' => $post->id]);
        $this->assertDatabaseMissing('seo_metadata', ['entity_type' => 'post', 'entity_key' => (string) $post->id]);
        Storage::disk('public')->assertMissing($ogPath);
    }

    public function test_admin_can_manage_categories_and_tags_via_form_and_json_quick_add(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)->post(route('admin.blog-categories.store'), [
            'name' => 'Full Stack',
        ])->assertRedirect(route('admin.blog-categories.index'));

        $category = BlogCategory::query()->where('slug', 'full-stack')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.blog-categories.update', $category->id), [
            'name' => 'Full Stack Web',
        ])->assertRedirect(route('admin.blog-categories.index'));

        $this->assertDatabaseHas('blog_categories', [
            'id' => $category->id,
            'slug' => 'full-stack-web',
        ]);

        $this->actingAs($admin)
            ->postJson(route('admin.blog-tags.store'), ['name' => 'Livewire & Vue'])
            ->assertCreated()
            ->assertJsonPath('data.slug', 'livewire-vue');

        $tag = BlogTag::query()->where('slug', 'livewire-vue')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.blog-tags.destroy', $tag->id))
            ->assertRedirect(route('admin.blog-tags.index'));

        $this->assertDatabaseMissing('blog_tags', ['id' => $tag->id]);
    }

    public function test_public_blog_lists_only_published_posts_and_renders_toc_and_seo(): void
    {
        $category = BlogCategory::query()->create(['name' => 'Engineering', 'slug' => 'engineering']);
        $tag = BlogTag::query()->create(['name' => 'Laravel', 'slug' => 'laravel']);

        $published = BlogPost::query()->create([
            'title' => 'Clean Laravel Modules',
            'slug' => 'clean-laravel-modules',
            'intro' => 'Structuring maintainable modules in Laravel.',
            'content' => '<h2>Overview</h2><p>Keep controllers slim.</p><h2>Service Layer</h2><p>Put domain logic in services.</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $published->categories()->sync([$category->id]);
        $published->tags()->sync([$tag->id]);

        SeoMetadata::query()->create([
            'entity_type' => 'post',
            'entity_key' => (string) $published->id,
            'meta_title' => 'Clean Laravel Modules SEO Title',
            'meta_description' => 'SEO description for Clean Laravel Modules.',
            'meta_keywords' => 'laravel, modular',
            'og_image_source' => 'default',
            'twitter_use_og' => true,
        ]);

        BlogPost::query()->create([
            'title' => 'Hidden Draft Post',
            'slug' => 'hidden-draft-post',
            'intro' => 'Should stay hidden.',
            'content' => '<p>Draft content</p>',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $indexResponse = $this->get(route('blog.index'));
        $indexResponse->assertOk();
        $blogData = $indexResponse->viewData('portfolioPayload')['blogData'];
        $this->assertCount(1, $blogData['posts']);
        $this->assertSame('clean-laravel-modules', $blogData['posts'][0]['slug']);
        $this->assertCount(1, $blogData['categories']);

        $showResponse = $this->get(route('blog.show', 'clean-laravel-modules'));
        $showResponse->assertOk();
        $showResponse->assertSee('Clean Laravel Modules SEO Title', false);
        $showResponse->assertSee('SEO description for Clean Laravel Modules.', false);

        $postData = $showResponse->viewData('portfolioPayload')['blogPostData'];
        $this->assertCount(2, $postData['toc']);
        $this->assertSame('overview', $postData['toc'][0]['id']);
        $this->assertSame('service-layer', $postData['toc'][1]['id']);
        $this->assertStringContainsString('id="overview"', $postData['post']['content_html']);

        // Draft posts cannot be viewed publicly.
        $this->get(route('blog.show', 'hidden-draft-post'))->assertNotFound();
    }

    public function test_scheduled_blog_posts_stay_hidden_until_publish_time_then_go_live_automatically(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $category = BlogCategory::query()->create(['name' => 'DevOps', 'slug' => 'devops']);

        // Missing published_at when scheduling should fail validation.
        $this->actingAs($admin)
            ->from(route('admin.blog-posts.create'))
            ->post(route('admin.blog-posts.store'), [
                'title' => 'Future Scheduled Article',
                'intro' => 'Waiting for morning slot.',
                'content' => '<h2>Schedule</h2><p>Automated release.</p>',
                'status' => 'scheduled',
            ])
            ->assertRedirect(route('admin.blog-posts.create'))
            ->assertSessionHasErrors(['published_at']);

        $publishAt = now()->addHours(4)->startOfMinute();

        $this->actingAs($admin)
            ->post(route('admin.blog-posts.store'), [
                'title' => 'Future Scheduled Article',
                'intro' => 'Waiting for morning slot.',
                'content' => '<h2>Schedule</h2><p>Automated release.</p>',
                'status' => 'scheduled',
                'published_at' => $publishAt->format('Y-m-d\TH:i'),
                'category_ids' => [$category->id],
            ])
            ->assertRedirect();

        $post = BlogPost::query()->where('slug', 'future-scheduled-article')->firstOrFail();
        $this->assertSame('scheduled', $post->status);
        $this->assertTrue($post->isScheduled());
        $this->assertFalse($post->isLive());

        $this->actingAs($admin)
            ->get(route('admin.blog-posts.index', ['status' => 'scheduled']))
            ->assertOk()
            ->assertSee('Future Scheduled Article')
            ->assertSee('1 scheduled');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('0 published · 1 scheduled · 0 draft');

        // Hidden from public pages until scheduled time arrives.
        $this->get(route('blog.index'))
            ->assertOk()
            ->assertViewHas('portfolioPayload', fn (array $payload): bool => $payload['blogData']['total'] === 0 && count($payload['blogData']['categories']) === 0);
        $this->get(route('blog.show', $post->slug))->assertNotFound();

        // Automatically becomes live once scheduled timestamp passes.
        $this->travel(5)->hours();

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertViewHas('portfolioPayload', fn (array $payload): bool => $payload['blogData']['total'] === 1 && count($payload['blogData']['categories']) === 1);
        $this->get(route('blog.show', $post->slug))->assertOk();
    }
}
