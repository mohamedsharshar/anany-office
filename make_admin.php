<?php
/**
 * Script to assign admin role to a specific user
 * Usage: php make_admin.php user@email.com
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;

// Ensure admin role exists
if (!Role::where('name', 'admin')->exists()) {
    Role::create(['name' => 'admin', 'guard_name' => 'web']);
    echo "✓ Admin role created\n";
}

// Check if email provided as argument
if (isset($argv[1])) {
    $email = $argv[1];
    $user = User::where('email', $email)->first();
    
    if (!$user) {
        echo "✗ User not found: {$email}\n";
        exit(1);
    }
    
    if ($user->hasRole('admin')) {
        echo "✓ {$email} already has admin role\n";
    } else {
        $user->assignRole('admin');
        echo "✓ Admin role assigned to: {$email}\n";
    }
    exit(0);
}

// If no argument, show all users
echo "=== All Users ===\n";
$users = User::all();

if ($users->isEmpty()) {
    echo "No users found. Please register first.\n";
    exit;
}

foreach ($users as $user) {
    $roles = $user->getRoleNames()->implode(', ') ?: 'no roles';
    echo "ID: {$user->id} | Email: {$user->email} | Roles: {$roles}\n";
}

echo "\nUsage: php make_admin.php user@email.com\n";
