<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\SkillsStore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SkillsManagementTest extends TestCase
{
    use RefreshDatabase;

    private string $tempPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempPath = storage_path('framework/testing/skills-test.json');
        File::ensureDirectoryExists(dirname($this->tempPath));
        File::copy(database_path('data/skills.json'), $this->tempPath);

        $this->app->instance(SkillsStore::class, new SkillsStore($this->tempPath));
    }

    protected function tearDown(): void
    {
        if (File::exists($this->tempPath)) {
            File::delete($this->tempPath);
        }

        parent::tearDown();
    }

    public function test_home_page_receives_featured_sidebar_skills_and_categorized_skill_groups(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertViewHas('portfolioPayload', function (array $payload): bool {
            $featuredLabels = array_column($payload['featuredSkills'], 'label');
            $groupKeys = array_column($payload['skillGroups'], 'key');

            return in_array('Laravel', $featuredLabels, true)
                && in_array('Vue.js', $featuredLabels, true)
                && in_array('frontend', $groupKeys, true)
                && in_array('backend', $groupKeys, true)
                && in_array('database', $groupKeys, true)
                && in_array('ai', $groupKeys, true);
        });
    }

    public function test_authenticated_user_can_manage_skills_in_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.skills.index'))
            ->assertOk()
            ->assertSee('Skills Dashboard')
            ->assertSee('Frontend')
            ->assertSee('Backend')
            ->assertSee('Database')
            ->assertSee('AI');

        $this->actingAs($user)
            ->get(route('admin.skills.create'))
            ->assertOk()
            ->assertSee('Add Skill');

        $this->actingAs($user)
            ->post(route('admin.skills.store'), [
                'name' => 'Gemini API',
                'category' => 'ai',
                'proficiency' => 88,
                'sort_order' => 3,
                'is_featured' => '1',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.skills.index'));

        $store = $this->app->make(SkillsStore::class);
        $created = collect($store->all())->firstWhere('name', 'Gemini API');

        $this->assertNotNull($created);
        $this->assertSame('ai', $created['category']);
        $this->assertTrue($created['is_featured']);

        $this->actingAs($user)
            ->get(route('admin.skills.edit', $created['id']))
            ->assertOk()
            ->assertSee('Edit Skill')
            ->assertSee('Gemini API');

        $this->actingAs($user)
            ->put(route('admin.skills.update', $created['id']), [
                'name' => 'Google Gemini API',
                'category' => 'ai',
                'proficiency' => 92,
                'sort_order' => 1,
                'is_featured' => '0',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.skills.index'));

        $updated = $store->find($created['id']);

        $this->assertSame('Google Gemini API', $updated['name']);
        $this->assertFalse($updated['is_featured']);
        $this->assertFalse($updated['is_active']);

        // Hidden skill should not be sent to public home payload.
        $this->get(route('home'))
            ->assertViewHas('portfolioPayload', function (array $payload): bool {
                $aiGroup = collect($payload['skillGroups'])->firstWhere('key', 'ai');
                $aiNames = array_column($aiGroup['items'] ?? [], 'name');

                return ! in_array('Google Gemini API', $aiNames, true);
            });

        $this->actingAs($user)
            ->delete(route('admin.skills.destroy', $created['id']))
            ->assertRedirect(route('admin.skills.index'));

        $this->assertNull($store->find($created['id']));
    }
}
