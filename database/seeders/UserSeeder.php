<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Demo',
                'email' => 'admin@demo.gov.py',
                'password' => 'Password123!',
                'auth_provider' => 'email',
                'is_guest' => false,
                'notifications_enabled' => true,
                'dark_mode_enabled' => false,
                'language' => 'es',
            ],
            [
                'name' => 'Inspector Demo',
                'email' => 'inspector@demo.gov.py',
                'password' => 'Password123!',
                'auth_provider' => 'email',
                'is_guest' => false,
                'notifications_enabled' => true,
                'dark_mode_enabled' => false,
                'language' => 'es',
            ],
            [
                'name' => 'Ciudadano Demo',
                'email' => 'ciudadano@demo.gov.py',
                'password' => 'Password123!',
                'auth_provider' => 'email',
                'is_guest' => false,
                'notifications_enabled' => true,
                'dark_mode_enabled' => false,
                'language' => 'es',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make($user['password']),
                    'auth_provider' => $user['auth_provider'],
                    'provider_id' => null,
                    'is_guest' => $user['is_guest'],
                    'avatar_url' => null,
                    'language' => $user['language'],
                    'notifications_enabled' => $user['notifications_enabled'],
                    'dark_mode_enabled' => $user['dark_mode_enabled'],
                    'last_login_at' => null,
                ]
            );
        }
    }
}
