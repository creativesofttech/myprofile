<?php

namespace Tests\Feature;

use App\Models\Experience;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExperienceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_experience_index(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.experiences.index'));

        $response->assertOk();
        $response->assertSee('Experience Dashboard');
    }

    public function test_authenticated_user_can_view_create_experience_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.experiences.create'));

        $response->assertOk();
        $response->assertSee('Add Experience');
    }

    public function test_authenticated_user_can_create_experience(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('admin.experiences.store'), [
            'company_name' => 'Open Source Labs',
            'city' => 'Hyderabad',
            'state' => 'Telangana',
            'worked_from_month' => 'January',
            'worked_from_year' => '2022',
            'worked_to_month' => 'March',
            'worked_to_year' => '2025',
            'designation' => 'Senior Laravel Developer',
            'roles_and_responsibilities' => 'Led backend development, mentored team members, and shipped admin modules.',
            'ctc' => '18 LPA',
            'is_present' => '0',
        ]);

        $response->assertRedirect(route('admin.experiences.index'));

        $experience = Experience::query()->first();

        $this->assertNotNull($experience);
        $this->assertSame('Open Source Labs', $experience->company_name);
        $this->assertFalse($experience->is_present);
        $this->assertSame('18 LPA', $experience->ctc);
        $this->assertTrue($experience->is_active);
        $this->assertTrue($experience->show_description_on_resume);
    }

    public function test_authenticated_user_can_create_compact_experience_without_description_or_ctc(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('admin.experiences.store'), [
            'company_name' => 'CES Technologies Pvt Ltd',
            'worked_from_month' => 'July',
            'worked_from_year' => '2016',
            'worked_to_month' => 'February',
            'worked_to_year' => '2018',
            'designation' => 'Software Engineer',
            'roles_and_responsibilities' => '<p></p>',
            'is_present' => '0',
            'is_active' => '1',
            'show_description_on_resume' => '0',
        ]);

        $response->assertRedirect(route('admin.experiences.index'));

        $experience = Experience::query()->first();

        $this->assertNotNull($experience);
        $this->assertNull($experience->city);
        $this->assertNull($experience->state);
        $this->assertNull($experience->roles_and_responsibilities);
        $this->assertNull($experience->ctc);
        $this->assertFalse($experience->show_description_on_resume);
    }

    public function test_authenticated_user_can_edit_update_and_delete_experience(): void
    {
        $user = User::factory()->create();
        $experience = Experience::query()->create([
            'company_name' => 'Thinkbee Technologies',
            'city' => 'Hyderabad',
            'worked_from_month' => 'January',
            'worked_from_year' => 2022,
            'worked_to_month' => 'August',
            'worked_to_year' => 2023,
            'is_present' => false,
            'designation' => 'PHP Full-Stack Developer',
            'roles_and_responsibilities' => null,
            'ctc' => null,
            'is_active' => true,
            'show_description_on_resume' => false,
        ]);

        $this->actingAs($user)
            ->get(route('admin.experiences.edit', $experience))
            ->assertOk()
            ->assertSee('Edit Experience')
            ->assertSee('Thinkbee Technologies');

        $this->actingAs($user)
            ->put(route('admin.experiences.update', $experience), [
                'company_name' => 'Thinkbee Technologies',
                'city' => 'Hyderabad',
                'state' => 'Telangana',
                'worked_from_month' => 'January',
                'worked_from_year' => '2022',
                'worked_to_month' => 'August',
                'worked_to_year' => '2023',
                'is_present' => '0',
                'designation' => 'PHP Full-Stack Developer',
                'roles_and_responsibilities' => '<ul><li>Built full-stack web applications.</li></ul>',
                'ctc' => '14 LPA',
                'is_active' => '1',
                'show_description_on_resume' => '1',
            ])
            ->assertRedirect(route('admin.experiences.index'));

        $experience->refresh();

        $this->assertSame('Telangana', $experience->state);
        $this->assertSame('<ul><li>Built full-stack web applications.</li></ul>', $experience->roles_and_responsibilities);
        $this->assertTrue($experience->show_description_on_resume);

        $this->actingAs($user)
            ->delete(route('admin.experiences.destroy', $experience))
            ->assertRedirect(route('admin.experiences.index'));

        $this->assertDatabaseMissing('experiences', ['id' => $experience->id]);
    }
}
