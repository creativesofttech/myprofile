<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\EducationStore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class EducationManagementTest extends TestCase
{
    use RefreshDatabase;

    private string $tempPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempPath = storage_path('framework/testing/education-test.json');
        File::ensureDirectoryExists(dirname($this->tempPath));
        File::copy(database_path('data/education.json'), $this->tempPath);

        $this->app->instance(EducationStore::class, new EducationStore($this->tempPath));
    }

    protected function tearDown(): void
    {
        if (File::exists($this->tempPath)) {
            File::delete($this->tempPath);
        }

        parent::tearDown();
    }

    public function test_public_education_route_loads_resume_entries_from_json(): void
    {
        $response = $this->get(route('education'));

        $response->assertOk();
        $response->assertViewHas('portfolioPayload', function (array $payload): bool {
            $education = $payload['education'];

            return $payload['currentPage'] === 'education'
                && count($education) === 3
                && $education[0]['degree'] === 'Bachelor of Technology'
                && $education[0]['institution'] === 'JBIET'
                && $education[0]['period'] === '2009 – 2013'
                && $education[1]['degree'] === 'Intermediate (MPC)'
                && $education[1]['institution'] === 'Narayana Junior College'
                && $education[1]['period'] === '2007 – 2009'
                && $education[2]['degree'] === 'SSC'
                && $education[2]['institution'] === 'Divyanjali High School'
                && $education[2]['period'] === 'Till 2007';
        });
    }

    public function test_authenticated_user_can_view_create_edit_and_delete_education_entries(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.education.index'))
            ->assertOk()
            ->assertSee('Education Dashboard')
            ->assertSee('Bachelor of Technology')
            ->assertSee('Narayana Junior College')
            ->assertSee('Divyanjali High School')
            ->assertSee('Till 2007');

        $this->actingAs($user)
            ->get(route('admin.education.create'))
            ->assertOk()
            ->assertSee('Add Education');

        $this->actingAs($user)
            ->post(route('admin.education.store'), [
                'degree' => 'Master of Science',
                'institution' => 'Example University',
                'location' => 'Hyderabad',
                'start_year' => 2014,
                'end_year' => 2016,
                'description' => 'Computer Science',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.education.index'));

        $store = $this->app->make(EducationStore::class);
        $created = collect($store->all())->firstWhere('degree', 'Master of Science');

        $this->assertNotNull($created);

        $this->actingAs($user)
            ->get(route('admin.education.edit', $created['id']))
            ->assertOk()
            ->assertSee('Edit Education')
            ->assertSee('Example University');

        $this->actingAs($user)
            ->put(route('admin.education.update', $created['id']), [
                'degree' => 'M.Sc. Computer Science',
                'institution' => 'Example University',
                'location' => 'Hyderabad',
                'start_year' => 2014,
                'end_year' => 2016,
                'description' => 'Distributed Systems',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.education.index'));

        $updated = $store->find($created['id']);

        $this->assertSame('M.Sc. Computer Science', $updated['degree']);
        $this->assertFalse($updated['is_active']);

        // Hidden entries should not appear on the public /education page.
        $this->get(route('education'))
            ->assertViewHas('portfolioPayload', fn (array $payload): bool => count($payload['education']) === 3);

        $this->actingAs($user)
            ->delete(route('admin.education.destroy', $created['id']))
            ->assertRedirect(route('admin.education.index'));

        $this->assertNull($store->find($created['id']));
    }
}
