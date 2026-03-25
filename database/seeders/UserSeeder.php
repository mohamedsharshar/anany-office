<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('Skipping demo user seeding outside local/testing environments.');

            return;
        }

        Role::findOrCreate('admin', 'web');
        Role::findOrCreate('user', 'web');

        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@anany.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'admin',
                'is_admin' => true,
            ]
        );
        $admin->role = 'admin';
        $admin->is_admin = true;
        $admin->email_verified_at = $admin->email_verified_at ?: now();
        $admin->save();
        $admin->syncAccessState('admin');

        // Create Regular User
        $user = User::firstOrCreate(
            ['email' => 'user@anany.com'],
            [
                'name' => 'User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'user',
                'is_admin' => false,
            ]
        );
        $user->role = 'user';
        $user->is_admin = false;
        $user->email_verified_at = $user->email_verified_at ?: now();
        $user->save();
        $user->syncAccessState('user');
    }
}
