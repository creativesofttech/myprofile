<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_projects_index(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.projects.index'));

        $response->assertOk();
        $response->assertSee('Projects Dashboard');
    }

    public function test_authenticated_user_can_view_create_project_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.projects.create'));

        $response->assertOk();
        $response->assertSee('Add New Project');
    }

    public function test_authenticated_user_can_view_edit_project_screen(): void
    {
        $user = User::factory()->create();
        $project = Project::query()->create([
            'project_title' => 'Portfolio Platform',
            'url' => 'https://rukhumuddin.in',
            'client' => 'Personal Brand',
            'featured_image_path' => 'projects/featured-images/example.webp',
            'tech_stack' => ['Laravel', 'Vue'],
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('admin.projects.edit', $project));

        $response->assertOk();
        $response->assertSee('Edit Project');
        $response->assertSee('Portfolio Platform');
    }

    public function test_authenticated_user_can_create_project(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('admin.projects.store'), [
            'project_title' => 'Portfolio Platform',
            'url' => 'https://rukhumuddin.in',
            'client' => 'Personal Brand',
            'category' => 'Web Application',
            'client_logo' => UploadedFile::fake()->image('logo.png', 200, 200),
            'featured_image' => UploadedFile::fake()->image('featured.png', 1200, 800),
            'tech_stack' => ['Laravel', 'Vue', 'daisyUI'],
            'is_active' => '1',
            'featured' => '1',
        ]);

        $response->assertRedirect(route('admin.projects.index'));

        $project = Project::query()->first();

        $this->assertNotNull($project);
        $this->assertSame('Portfolio Platform', $project->project_title);
        $this->assertSame('Web Application', $project->category);
        $this->assertTrue($project->is_active);
        $this->assertTrue($project->featured);
        $this->assertSame(['Laravel', 'Vue', 'daisyUI'], $project->tech_stack->getArrayCopy());
        $this->assertStringEndsWith('.webp', $project->featured_image_path);
        $this->assertStringEndsWith('.webp', $project->client_logo_path);
        Storage::disk('public')->assertExists($project->featured_image_path);
        Storage::disk('public')->assertExists($project->client_logo_path);
    }

    public function test_authenticated_user_can_update_project(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $project = Project::query()->create([
            'project_title' => 'Old Title',
            'url' => 'https://old.example.com',
            'client' => 'Old Client',
            'featured_image_path' => 'projects/featured-images/old-featured.webp',
            'client_logo_path' => 'projects/client-logos/old-logo.webp',
            'tech_stack' => ['PHP'],
            'is_active' => false,
        ]);

        Storage::disk('public')->put($project->featured_image_path, 'old-featured');
        Storage::disk('public')->put($project->client_logo_path, 'old-logo');

        $response = $this->actingAs($user)->put(route('admin.projects.update', $project), [
            'project_title' => 'Updated Title',
            'url' => 'https://updated.example.com',
            'client' => 'Updated Client',
            'category' => 'SaaS / CRM',
            'client_logo' => UploadedFile::fake()->image('logo.png', 200, 200),
            'featured_image' => UploadedFile::fake()->image('featured.png', 1200, 800),
            'tech_stack' => ['Laravel', 'Vue', 'Tailwind'],
            'is_active' => '1',
            'featured' => '1',
        ]);

        $response->assertRedirect(route('admin.projects.index'));

        $project->refresh();

        $this->assertSame('Updated Title', $project->project_title);
        $this->assertSame('SaaS / CRM', $project->category);
        $this->assertSame('Updated Client', $project->client);
        $this->assertTrue($project->is_active);
        $this->assertTrue($project->featured);
        $this->assertSame(['Laravel', 'Vue', 'Tailwind'], $project->tech_stack->getArrayCopy());
        $this->assertStringEndsWith('.webp', $project->featured_image_path);
        $this->assertStringEndsWith('.webp', $project->client_logo_path);
        Storage::disk('public')->assertExists($project->featured_image_path);
        Storage::disk('public')->assertExists($project->client_logo_path);
        Storage::disk('public')->assertMissing('projects/featured-images/old-featured.webp');
        Storage::disk('public')->assertMissing('projects/client-logos/old-logo.webp');
    }

    public function test_home_page_receives_only_active_featured_projects(): void
    {
        $featuredActive = Project::query()->create([
            'project_title' => 'Featured Active Project',
            'url' => 'https://featured.example.com',
            'client' => 'Featured Client',
            'featured_image_path' => 'projects/featured-images/featured.webp',
            'tech_stack' => ['Laravel', 'Vue'],
            'is_active' => true,
            'featured' => true,
        ]);

        Project::query()->create([
            'project_title' => 'Non Featured Project',
            'url' => 'https://regular.example.com',
            'client' => 'Regular Client',
            'featured_image_path' => 'projects/featured-images/regular.webp',
            'tech_stack' => ['PHP'],
            'is_active' => true,
            'featured' => false,
        ]);

        Project::query()->create([
            'project_title' => 'Featured Inactive Project',
            'url' => 'https://inactive.example.com',
            'client' => 'Inactive Client',
            'featured_image_path' => 'projects/featured-images/inactive.webp',
            'tech_stack' => ['Tailwind'],
            'is_active' => false,
            'featured' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertViewHas('featuredProjects', function (array $projects) use ($featuredActive): bool {
            return count($projects) === 1
                && $projects[0]['id'] === $featuredActive->id
                && $projects[0]['title'] === 'Featured Active Project'
                && $projects[0]['client'] === 'Featured Client'
                && $projects[0]['tech_stack'] === ['Laravel', 'Vue'];
        });
    }
}
