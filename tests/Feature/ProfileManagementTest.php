<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_profile_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.profile.edit'));

        $response->assertOk();
        $response->assertSee('Profile Details');
    }

    public function test_authenticated_user_can_update_profile_with_resume(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('admin.profile.update'), [
            'first_name' => 'Mohammed',
            'last_name' => 'Rukhumuddin',
            'about_me' => 'Full stack developer profile information.',
            'personal_email' => 'personal@example.com',
            'professional_email' => 'professional@example.com',
            'experience' => '5+ Years',
            'phone_number' => '+91 99999 99999',
            'alternate_number' => '+91 88888 88888',
            'city' => 'Hyderabad',
            'state' => 'Telangana',
            'country' => 'INDIA',
            'github_account' => 'https://github.com/rukhumuddin',
            'linkedin_profile' => 'https://linkedin.com/in/rukhumuddin',
            'indeed_profile' => 'https://www.indeed.com',
            'instagram' => 'https://instagram.com/rukhumuddin',
            'avatar' => UploadedFile::fake()->image('avatar.png', 300, 300),
            'resume' => UploadedFile::fake()->create('resume.pdf', 120, 'application/pdf'),
        ]);

        $response->assertRedirect(route('admin.profile.edit'));

        $profile = $user->fresh()->profile;

        $this->assertNotNull($profile);
        $this->assertSame('Mohammed', $profile->first_name);
        $this->assertSame('INDIA', $profile->country);
        $this->assertNotNull($profile->avatar_path);
        $this->assertNotNull($profile->resume_path);
        $this->assertStringEndsWith('.webp', $profile->avatar_path);
        Storage::disk('public')->assertExists($profile->avatar_path);
        Storage::disk('public')->assertExists($profile->resume_path);

        $this->actingAs($user->fresh())
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee(asset('storage/'.$profile->avatar_path));
    }
}
