<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

// Keep only admin@anany.com as admin
$adminUser = User::where('email', 'admin@anany.com')->first();
$normalUser = User::where('email', 'user@anany.com')->first();

if ($adminUser) {
    if (!$adminUser->hasRole('admin')) {
        $adminUser->assignRole('admin');
    }
    echo "✓ admin@anany.com has admin role\n";
}

if ($normalUser) {
    // Remove admin role and add user role
    $normalUser->removeRole('admin');
    if (!$normalUser->hasRole('user')) {
        $normalUser->assignRole('user');
    }
    echo "✓ user@anany.com now has user role only\n";
}

echo "\nRoles assigned successfully!\n";
echo "- admin@anany.com → admin role\n";
echo "- user@anany.com → user role\n";
