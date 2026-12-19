<?php

namespace Tests\Feature;

use App\Models\Project;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_seeder_seeds_three_creativesofttech_portfolio_projects_without_duplicating_existing(): void
    {
        Storage::fake('public');

        // Simulate existing manually added "Interior Choose" entry without category or client logo
        Storage::disk('public')->put('projects/featured-images/existing.webp', 'existing-image');
        $existing = Project::query()->create([
            'project_title' => 'Interior Choose',
            'url' => 'https://interiorchoose.com/',
            'client' => 'FTL Enterprises Limited',
            'featured_image_path' => 'projects/featured-images/existing.webp',
            'tech_stack' => ['PHP', 'WordPress', 'Elementor'],
            'is_active' => true,
            'featured' => true,
        ]);

        $this->seed(ProjectSeeder::class);

        $this->assertSame(3, Project::query()->count());
        $this->assertDatabaseMissing('projects', ['project_title' => 'Creative Soft Tech']);

        $existing->refresh();
        $this->assertSame('Business', $existing->category);
        $this->assertNotNull($existing->client_logo_path);
        Storage::disk('public')->assertExists($existing->client_logo_path);

        $magickaro = Project::query()->where('project_title', 'MagicKaro')->firstOrFail();
        $this->assertSame('Business', $magickaro->category);
        $this->assertTrue($magickaro->featured);
        Storage::disk('public')->assertExists($magickaro->featured_image_path);
        Storage::disk('public')->assertExists($magickaro->client_logo_path);

        $everva = Project::query()->where('project_title', 'EVERVA')->firstOrFail();
        $this->assertSame('Ecommerce', $everva->category);
        $this->assertTrue($everva->featured);
        Storage::disk('public')->assertExists($everva->featured_image_path);
        Storage::disk('public')->assertExists($everva->client_logo_path);

        // Re-running seeder is idempotent
        $this->seed(ProjectSeeder::class);
        $this->assertSame(3, Project::query()->count());
    }
}
