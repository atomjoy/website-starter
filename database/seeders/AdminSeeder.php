<?php

namespace Database\Seeders;

use App\Enums\Permissions\SystemPermission;
use App\Models\User;
use App\Enums\Roles\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');

        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name'              => env('ADMIN_NAME', 'Administrator'),
                'password'          => Hash::make(env('ADMIN_PASSWORD', 'password')),
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole(UserRole::ADMIN);

        $admin->givePermissionTo(SystemPermission::LIMIT_BYPASS);
    }
}
