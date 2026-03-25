<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_admin')->default(false)->after('role');
            });
        }

        $adminIds = [];

        if (Schema::hasTable('roles') && Schema::hasTable('model_has_roles')) {
            $adminIds = DB::table('model_has_roles')
                ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
                ->where('model_has_roles.model_type', User::class)
                ->where('roles.name', 'admin')
                ->pluck('model_has_roles.model_id')
                ->all();
        }

        $adminLookup = array_fill_keys(array_map('intval', $adminIds), true);

        DB::table('users')
            ->select('id', 'role', 'remember_token')
            ->orderBy('id')
            ->chunkById(100, function ($users) use ($adminLookup) {
                foreach ($users as $user) {
                    $isAdmin = isset($adminLookup[(int) $user->id]) || $user->role === 'admin';
                    $role = $user->role ?: ($isAdmin ? 'admin' : 'user');

                    $updates = [
                        'role' => $isAdmin ? 'admin' : $role,
                        'is_admin' => $isAdmin,
                    ];

                    if (! is_string($user->remember_token) || trim($user->remember_token) === '') {
                        $updates['remember_token'] = Str::random(60);
                    }

                    DB::table('users')
                        ->where('id', $user->id)
                        ->update($updates);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_admin');
            });
        }
    }
};
