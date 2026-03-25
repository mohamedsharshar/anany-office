<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class AdminCreateCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create
                            {email : The admin email address}
                            {--name= : The admin display name}
                            {--password= : The admin password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user or promote an existing user to admin';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));
        $existingUser = User::where('email', $email)->first();
        $name = trim((string) ($this->option('name') ?: $existingUser?->name ?: $this->ask('Admin name')));
        $password = (string) ($this->option('password') ?: '');

        if (! $existingUser && $password === '') {
            $password = (string) $this->secret('Admin password');
        }

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => $existingUser
                ? ['nullable', 'string', Password::defaults()]
                : ['required', 'string', Password::defaults()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        Role::findOrCreate('admin', 'web');

        if ($existingUser) {
            $existingUser->forceFill([
                'name' => $name,
                'is_active' => true,
                'is_admin' => true,
                'email_verified_at' => $existingUser->email_verified_at ?: now(),
                'role' => 'admin',
            ]);

            if ($password !== '') {
                $existingUser->password = Hash::make($password);
            }

            $existingUser->save();
            $existingUser->syncAccessState('admin');

            $this->info("User promoted to admin: {$existingUser->email}");

            return self::SUCCESS;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'is_admin' => true,
            'is_active' => true,
        ]);

        $user->forceFill([
            'email_verified_at' => now(),
        ])->save();
        $user->syncAccessState('admin');

        $this->info("Admin user created: {$user->email}");

        return self::SUCCESS;
    }
}
