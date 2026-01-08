<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Ensure role exists, create if not
     */
    private function ensureRoleExists(string $roleName): void
    {
        if (!Role::where('name', $roleName)->where('guard_name', 'web')->exists()) {
            Role::create(['name' => $roleName, 'guard_name' => 'web']);
        }
    }

    /**
     * Display the registration view for regular users.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request for regular users.
     * Users registered here will NOT have admin role.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        // Ensure 'user' role exists and assign it
        $this->ensureRoleExists('user');
        $user->assignRole('user');

        event(new Registered($user));

        Auth::login($user);

        // Redirect regular users to home page
        return redirect()->route('home')->with('success', __('auth.registration_success'));
    }

    /**
     * Display the admin registration view (hidden page).
     */
    public function createAdmin(): View
    {
        return view('auth.register-admin');
    }

    /**
     * Handle admin registration request.
     * This creates users with admin role.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function storeAdmin(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'admin_secret' => ['required', 'string', 'in:' . config('auth.admin_secret', 'AnanyAdmin2025!')],
        ], [
            'admin_secret.in' => __('auth.invalid_admin_secret'),
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        // Ensure 'admin' role exists and assign it
        $this->ensureRoleExists('admin');
        $user->assignRole('admin');

        event(new Registered($user));

        Auth::login($user);

        // Redirect admin to dashboard
        return redirect()->route('admin.dashboard')->with('success', __('auth.admin_registration_success'));
    }
}
