<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $admin = User::query()->updateOrCreate(
                ['email' => 'admin@rukhumuddin.in'],
                [
                    'name' => 'Admin User',
                    'password' => 'password',
                    'email_verified_at' => now(),
                ],
            );

            $admin->assignRole('admin');
        });
    }
}
