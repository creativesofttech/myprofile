<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\ProfileView;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAnalyticsAndContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_page_views_are_recorded_while_authenticated_admin_views_are_excluded(): void
    {
        $guestResponse = $this->get(route('home'));
        $guestResponse->assertOk();

        $this->assertDatabaseCount('profile_views', 1);
        $this->assertDatabaseHas('profile_views', ['page' => 'about']);

        $token = $guestResponse->viewData('portfolioPayload')['analyticsViewToken'];
        $this->assertNotNull($token);

        $this->post(route('analytics.duration'), [
            'token' => $token,
            'duration' => 125,
        ])->assertNoContent();

        $this->assertSame(125, ProfileView::query()->first()->duration_seconds);

        // Tampered token must not modify stored duration.
        $this->post(route('analytics.duration'), [
            'token' => '1|invalid-signature',
            'duration' => 999,
        ])->assertNoContent();

        $this->assertSame(125, ProfileView::query()->first()->duration_seconds);

        // Logged-in admin browsing public pages must not inflate view counts.
        $admin = User::factory()->create();
        $adminResponse = $this->actingAs($admin)->get(route('projects'));
        $adminResponse->assertOk();
        $this->assertNull($adminResponse->viewData('portfolioPayload')['analyticsViewToken']);
        $this->assertDatabaseCount('profile_views', 1);
    }

    public function test_contact_form_validates_all_required_fields_and_saves_message(): void
    {
        $this->postJson(route('contact.store'), [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['full_name', 'phone', 'email', 'subject', 'message']);

        $this->postJson(route('contact.store'), [
            'full_name' => 'Aarav Sharma',
            'phone' => '+91 98765 43210',
            'email' => 'aarav@example.com',
            'subject' => 'Web Platform Build',
            'message' => 'Looking to collaborate on a Laravel + Vue CRM project.',
        ])
            ->assertStatus(201)
            ->assertJson(['message' => 'Thank you! Your message has been sent.']);

        $this->assertDatabaseHas('contact_messages', [
            'full_name' => 'Aarav Sharma',
            'email' => 'aarav@example.com',
            'subject' => 'Web Platform Build',
            'is_read' => false,
        ]);
    }

    public function test_admin_can_view_real_dashboard_analytics_and_manage_contact_messages(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->givePermissionTo('view-dashboard');

        Project::query()->create([
            'project_title' => 'CRM Platform',
            'url' => 'https://crm.example.com',
            'client' => 'Acme Corp',
            'featured_image_path' => 'projects/featured-images/crm.webp',
            'tech_stack' => ['Laravel', 'Vue'],
            'is_active' => true,
            'featured' => true,
        ]);

        Experience::query()->create([
            'company_name' => 'FTL Group',
            'worked_from_month' => 'June',
            'worked_from_year' => 2026,
            'is_present' => true,
            'designation' => 'Tech Lead',
        ]);

        ProfileView::query()->create([
            'visitor_hash' => hash('sha256', 'visitor-1'),
            'page' => 'about',
            'duration_seconds' => 95,
            'viewed_at' => now(),
        ]);

        $message = ContactMessage::query()->create([
            'full_name' => 'Neha Verma',
            'phone' => '+91 91234 56789',
            'email' => 'neha@example.com',
            'subject' => 'Consulting Inquiry',
            'message' => 'Can we schedule a call?',
            'is_read' => false,
        ]);

        $dashboardResponse = $this->actingAs($user)->get(route('dashboard', ['range' => '7d']));

        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('Total Projects');
        $dashboardResponse->assertSee('Blogs');
        $dashboardResponse->assertDontSee('Achievements');
        $dashboardResponse->assertSee('CRM Platform');
        $dashboardResponse->assertSee('Neha Verma');
        $dashboardResponse->assertSee('1m 35s');

        $this->actingAs($user)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Consulting Inquiry')
            ->assertSee('Neha Verma');

        $this->actingAs($user)
            ->patch(route('admin.messages.read', $message))
            ->assertRedirect(route('admin.messages.index'));

        $this->assertTrue($message->fresh()->is_read);

        $this->actingAs($user)
            ->delete(route('admin.messages.destroy', $message))
            ->assertRedirect(route('admin.messages.index'));

        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }
}
