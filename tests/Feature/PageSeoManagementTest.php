<?php

namespace Tests\Feature;

use App\Models\SeoMetadata;
use App\Models\User;
use App\Services\PageSeoStore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PageSeoManagementTest extends TestCase
{
    use RefreshDatabase;

    private string $tempSeoPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempSeoPath = storage_path('framework/testing/page-seo-'.uniqid().'.json');
        $this->app->instance(PageSeoStore::class, new PageSeoStore($this->tempSeoPath));
    }

    protected function tearDown(): void
    {
        if (File::exists($this->tempSeoPath)) {
            File::delete($this->tempSeoPath);
        }

        parent::tearDown();
    }

    public function test_guests_cannot_access_admin_page_seo_settings(): void
    {
        $this->get(route('admin.seo.edit'))->assertRedirect(route('login'));
        $this->put(route('admin.seo.update', 'about'), [])->assertRedirect(route('login'));
    }

    public function test_admin_can_view_update_and_reset_page_seo_via_json_without_db_rows(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.seo.edit', ['page' => 'projects']))
            ->assertOk()
            ->assertSee('Public Pages SEO')
            ->assertSee('Projects')
            ->assertSee('value="Projects — MD Rukhumuddin | Web CRMs, APIs &amp; SaaS Work"', false);

        $customOg = UploadedFile::fake()->image('projects-og.png', 1200, 630);

        $this->actingAs($admin)
            ->put(route('admin.seo.update', 'projects'), [
                'meta_title' => 'Custom Projects SEO Title',
                'meta_description' => 'Custom meta description for Projects page.',
                'meta_keywords' => 'custom projects, laravel, vue',
                'og_title' => 'Custom Projects OG Title',
                'og_description' => 'Custom OG description for WhatsApp & Facebook.',
                'og_image_source' => 'custom',
                'og_image' => $customOg,
                'twitter_use_og' => '1',
            ])
            ->assertRedirect(route('admin.seo.edit', ['page' => 'projects']))
            ->assertSessionHasNoErrors();

        // Saved strictly in JSON, not in seo_metadata DB table.
        $this->assertSame(0, SeoMetadata::query()->where('entity_type', 'page')->count());
        $this->assertFileExists($this->tempSeoPath);

        $stored = app(PageSeoStore::class)->find('projects');
        $this->assertNotNull($stored);
        $this->assertSame('Custom Projects SEO Title', $stored['meta_title']);
        $this->assertStringEndsWith('.webp', (string) $stored['og_image']);
        Storage::disk('public')->assertExists($stored['og_image']);

        // Public /projects route immediately uses JSON overrides.
        $publicResponse = $this->get(route('projects'));
        $publicResponse->assertOk();
        $publicResponse->assertSee('<title>Custom Projects SEO Title</title>', false);
        $publicResponse->assertSee('Custom meta description for Projects page.', false);
        $publicResponse->assertSee('custom projects, laravel, vue', false);
        $publicResponse->assertSee($stored['og_image'], false);

        $oldImage = $stored['og_image'];

        // Reset clears JSON entry, removes uploaded file, and restores dynamic defaults.
        $this->actingAs($admin)
            ->delete(route('admin.seo.reset', 'projects'))
            ->assertRedirect(route('admin.seo.edit', ['page' => 'projects']))
            ->assertSessionHasNoErrors();

        $this->assertNull(app(PageSeoStore::class)->find('projects'));
        Storage::disk('public')->assertMissing($oldImage);

        $resetResponse = $this->get(route('projects'));
        $resetResponse->assertOk();
        $resetResponse->assertSee('Projects — MD Rukhumuddin | Web CRMs, APIs &amp; SaaS Work', false);
        $resetResponse->assertSee('images/og-default.jpg', false);
    }
}
