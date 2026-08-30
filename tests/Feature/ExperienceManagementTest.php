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
    }
}
