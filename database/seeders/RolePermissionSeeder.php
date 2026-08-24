<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'View Dashboard', 'slug' => 'view-dashboard', 'description' => 'Access the user dashboard'],
            ['name' => 'Manage Users', 'slug' => 'manage-users', 'description' => 'Create and manage user accounts'],
            ['name' => 'Manage Roles', 'slug' => 'manage-roles', 'description' => 'Create and assign roles and permissions'],
            ['name' => 'Edit Content', 'slug' => 'edit-content', 'description' => 'Edit site content'],
            ['name' => 'Publish Content', 'slug' => 'publish-content', 'description' => 'Publish profile and content updates'],
            ['name' => 'Moderate Community', 'slug' => 'moderate-community', 'description' => 'Review comments or submissions'],
            ['name' => 'Submit Content', 'slug' => 'submit-content', 'description' => 'Submit content for review'],
        ];

        foreach ($permissions as $permissionData) {
            Permission::query()->updateOrCreate(
                ['slug' => $permissionData['slug']],
                $permissionData,
            );
        }

        $roles = [
            'admin' => [
                'name' => 'Admin',
                'description' => 'Full access to the application',
                'permissions' => collect($permissions)->pluck('slug')->all(),
            ],
            'editor' => [
                'name' => 'Editor',
                'description' => 'Can edit and publish content',
                'permissions' => ['view-dashboard', 'edit-content', 'publish-content'],
            ],
            'contributor' => [
                'name' => 'Contributor',
                'description' => 'Can submit content',
                'permissions' => ['view-dashboard', 'submit-content'],
            ],
            'moderator' => [
                'name' => 'Moderator',
                'description' => 'Can moderate the platform',
                'permissions' => ['view-dashboard', 'moderate-community'],
            ],
        ];

        foreach ($roles as $slug => $roleData) {
            $role = Role::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $roleData['name'],
                    'description' => $roleData['description'],
                ],
            );

            $permissionIds = Permission::query()
                ->whereIn('slug', $roleData['permissions'])
                ->pluck('id');

            $role->permissions()->sync($permissionIds);
        }
    }
}
