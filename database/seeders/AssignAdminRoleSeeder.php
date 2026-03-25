<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AssignAdminRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::findOrCreate('admin', 'web');

        // Assign admin role to first user (or create one if none exists)
        $user = User::first();

        if ($user) {
            $user->syncAccessState('admin');
            $this->command->info("Admin role assigned to user: {$user->email}");
        } else {
            $this->command->warn("No users found in database. Please register a user first.");
        }
    }
}
