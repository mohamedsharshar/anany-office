<x-guest-layout>
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-secondary-900">{{ __('auth.admin_register_title') }}</h2>
                <p class="text-red-600 text-sm font-medium">{{ __('auth.admin_register_warning') }}</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('register.admin') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-semibold text-secondary-700 mb-2">{{ __('auth.name') }}</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                class="w-full px-4 py-3 border border-secondary-200 rounded-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none"
                placeholder="اسم المدير"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-secondary-700 mb-2">{{ __('auth.email') }}</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="username"
                class="w-full px-4 py-3 border border-secondary-200 rounded-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none"
                placeholder="admin@anany.com"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-semibold text-secondary-700 mb-2">{{ __('auth.password') }}</label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                class="w-full px-4 py-3 border border-secondary-200 rounded-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none"
                placeholder="••••••••"
            />
            <p class="mt-1 text-xs text-secondary-500">{{ __('auth.password_min_length') }}</p>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-secondary-700 mb-2">{{ __('auth.confirm_password') }}</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                class="w-full px-4 py-3 border border-secondary-200 rounded-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none"
                placeholder="••••••••"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Admin Secret Key -->
        <div class="bg-red-50 border border-red-200 rounded-sm p-4">
            <label for="admin_secret" class="block text-sm font-semibold text-red-700 mb-2">
                <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                </svg>
                {{ __('auth.admin_secret_key') }}
            </label>
            <input
                id="admin_secret"
                type="password"
                name="admin_secret"
                required
                class="w-full px-4 py-3 border border-red-300 rounded-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none bg-white"
                placeholder="أدخل المفتاح السري"
            />
            <p class="mt-2 text-xs text-red-600">{{ __('auth.admin_secret_hint') }}</p>
            <x-input-error :messages="$errors->get('admin_secret')" class="mt-2" />
        </div>

        <!-- Submit Button -->
        <button
            type="submit"
            class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3.5 rounded-sm transition-all shadow-lg shadow-red-600/25 hover:shadow-xl"
        >
            {{ __('auth.create_admin_account') }}
        </button>

        <!-- Back to Login -->
        <div class="text-center pt-4 border-t border-secondary-200">
            <a href="{{ route('login') }}" class="text-secondary-600 hover:text-secondary-800 text-sm font-medium transition-colors">
                ← {{ __('auth.back_to_login') }}
            </a>
        </div>
    </form>
</x-guest-layout>
