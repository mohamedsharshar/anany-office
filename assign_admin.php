<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== All Users ===\n";
$users = User::all();

if ($users->isEmpty()) {
    echo "No users found. Please register first.\n";
    exit;
}

foreach ($users as $user) {
    echo "ID: {$user->id} | Email: {$user->email} | Name: {$user->name}\n";
}

echo "\n=== Assigning admin role to all users ===\n";

foreach ($users as $user) {
    if (!$user->hasRole('admin')) {
        $user->assignRole('admin');
        echo "✓ Admin role assigned to: {$user->email}\n";
    } else {
        echo "✓ {$user->email} already has admin role\n";
    }
}

echo "\nDone! All users now have admin role.\n";
