<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRolesPermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_registration_assigns_contributor_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Rukhumuddin',
            'email' => 'rukhu@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect('/dashboard');

        $user = User::query()->where('email', 'rukhu@example.com')->firstOrFail();

        $this->assertTrue($user->hasRole('contributor'));
        $this->assertTrue($user->hasPermission('submit-content'));
    }

    public function test_user_with_role_inherits_role_permissions(): void
    {
        $user = User::factory()->create();
        $user->assignRole('editor');

        $this->assertTrue($user->fresh()->hasPermission('edit-content'));
        $this->assertTrue($user->fresh()->hasPermission('publish-content'));
    }

    public function test_permission_middleware_blocks_unauthorized_users(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/dashboard');

        $response->assertForbidden();
    }

    public function test_role_middleware_allows_admin_only_routes(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin);

        $response = $this->get('/admin/roles');

        $response->assertOk();
    }

    public function test_direct_permissions_work_without_a_role(): void
    {
        $user = User::factory()->create();
        $permission = Permission::query()->where('slug', 'view-dashboard')->firstOrFail();
        $user->givePermissionTo($permission);

        $this->assertTrue($user->fresh()->hasPermission('view-dashboard'));
    }
}
