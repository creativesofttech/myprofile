<?php

namespace Tests\Feature;

use App\Models\AiCodeSnippet;
use App\Models\AiSocialPost;
use App\Models\BlogPost;
use App\Models\User;
use Database\Seeders\AiStudioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AiStudioManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_admin_ai_studio_routes(): void
    {
        $this->get(route('admin.ai-social-posts.index'))->assertRedirect(route('login'));
        $this->get(route('admin.ai-code-snippets.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_crud_ai_social_creatives_and_dev_snippets(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $creative = UploadedFile::fake()->image('campaign.png', 800, 1000);

        $this->actingAs($user)->post(route('admin.ai-social-posts.store'), [
            'title' => 'Autumn Kitchen Launch',
            'client_name' => 'Interior Choose',
            'instagram_username' => '@interiorchoose',
            'instagram_url' => 'https://www.instagram.com/p/example123/',
            'post_type' => 'Carousel',
            'image' => $creative,
            'caption' => 'Custom modular kitchen showcase.',
            'prompt_used' => 'Warm natural daylight architectural render prompt.',
            'tools_used_input' => 'Gemini, Nano Banana',
            'is_featured' => '1',
            'is_active' => '1',
            'sort_order' => '1',
        ])->assertRedirect(route('admin.ai-social-posts.index'));

        $socialPost = AiSocialPost::query()->firstOrFail();
        $this->assertSame('interiorchoose', $socialPost->instagram_username);
        $this->assertSame('@interiorchoose', $socialPost->formattedHandle());
        $this->assertSame(['Gemini', 'Nano Banana'], $socialPost->tools_used);
        $this->assertStringEndsWith('.webp', $socialPost->image_path);
        Storage::disk('public')->assertExists($socialPost->image_path);

        $this->actingAs($user)->post(route('admin.ai-code-snippets.store'), [
            'title' => 'Rate Limit Contact Form',
            'slug' => '',
            'category' => 'Laravel',
            'language' => 'php',
            'summary' => 'Throttle public contact submissions cleanly.',
            'code' => 'Limit::perMinute(5)->by($request->ip());',
            'prompt_used' => 'Generate a per-IP Laravel RateLimiter closure.',
            'is_featured' => '1',
            'is_active' => '1',
            'sort_order' => '1',
        ])->assertRedirect(route('admin.ai-code-snippets.index'));

        $snippet = AiCodeSnippet::query()->firstOrFail();
        $this->assertSame('rate-limit-contact-form', $snippet->slug);

        // Public /ai-studio displays both active social creatives and snippets.
        $public = $this->get(route('ai-studio'));
        $public->assertOk();
        $public->assertViewHas('portfolioPayload', function (array $payload): bool {
            return $payload['currentPage'] === 'ai-studio'
                && count($payload['aiStudioData']['socialPosts'] ?? []) === 1
                && count($payload['aiStudioData']['snippets'] ?? []) === 1
                && ($payload['aiStudioData']['socialPosts'][0]['handle'] ?? null) === '@interiorchoose'
                && ($payload['aiStudioData']['snippets'][0]['title'] ?? null) === 'Rate Limit Contact Form';
        });

        // Deleting social creative also deletes stored WebP file.
        $storedPath = $socialPost->image_path;
        $this->actingAs($user)
            ->delete(route('admin.ai-social-posts.destroy', $socialPost))
            ->assertRedirect(route('admin.ai-social-posts.index'));
        Storage::disk('public')->assertMissing($storedPath);

        $this->actingAs($user)
            ->delete(route('admin.ai-code-snippets.destroy', $snippet))
            ->assertRedirect(route('admin.ai-code-snippets.index'));
        $this->assertDatabaseCount('ai_code_snippets', 0);
    }

    public function test_ai_studio_seeder_is_idempotent_and_seeds_snippets_only(): void
    {
        $this->seed(AiStudioSeeder::class);

        $this->assertSame(0, AiSocialPost::query()->count());
        $this->assertSame(8, AiCodeSnippet::query()->count());
        $this->assertSame(2, AiCodeSnippet::query()->whereNull('related_blog_slug')->count());
        $this->assertSame(6, AiCodeSnippet::query()->whereNotNull('related_blog_slug')->count());

        // Re-running seeder does not duplicate records.
        $this->seed(AiStudioSeeder::class);
        $this->assertSame(0, AiSocialPost::query()->count());
        $this->assertSame(8, AiCodeSnippet::query()->count());
    }

    public function test_ai_studio_only_exposes_related_blog_slug_when_linked_post_is_live(): void
    {
        BlogPost::query()->create([
            'title' => 'Scheduled Future Guide',
            'slug' => 'scheduled-future-guide',
            'intro' => 'Future post summary.',
            'content' => '<p>Future body</p>',
            'status' => 'scheduled',
            'published_at' => now()->addDay(),
        ]);

        BlogPost::query()->create([
            'title' => 'Live Published Guide',
            'slug' => 'live-published-guide',
            'intro' => 'Live post summary.',
            'content' => '<p>Live body</p>',
            'status' => 'published',
            'published_at' => now()->subHour(),
        ]);

        AiCodeSnippet::query()->create([
            'title' => 'Scheduled Link Snippet',
            'slug' => 'scheduled-link-snippet',
            'category' => 'Laravel',
            'language' => 'php',
            'summary' => 'Hidden link until scheduled post goes live.',
            'code' => '// sample',
            'related_blog_slug' => 'scheduled-future-guide',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        AiCodeSnippet::query()->create([
            'title' => 'Live Link Snippet',
            'slug' => 'live-link-snippet',
            'category' => 'Laravel',
            'language' => 'php',
            'summary' => 'Visible link.',
            'code' => '// sample',
            'related_blog_slug' => 'live-published-guide',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $this->get(route('ai-studio'))
            ->assertOk()
            ->assertViewHas('portfolioPayload', function (array $payload): bool {
                $snippets = collect($payload['aiStudioData']['snippets'] ?? [])->keyBy('slug');

                return $snippets['scheduled-link-snippet']['related_blog_slug'] === null
                    && $snippets['live-link-snippet']['related_blog_slug'] === 'live-published-guide';
            });
    }
}
