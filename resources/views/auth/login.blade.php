<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-secondary-900 mb-2">{{ __('auth.login_title') }}</h2>
        <p class="text-secondary-600">{{ __('auth.login_subtitle') }}</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-secondary-700 mb-2">{{ __('auth.email') }}</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                class="w-full px-4 py-3 border border-secondary-200 rounded-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all outline-none"
                placeholder="example@domain.com"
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
                autocomplete="current-password"
                class="w-full px-4 py-3 border border-secondary-200 rounded-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all outline-none"
                placeholder="••••••••"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- User Type Selection -->
        <div>
            <label for="user_type" class="block text-sm font-semibold text-secondary-700 mb-2">{{ __('auth.account_type') }}</label>
            <select
                id="user_type"
                name="user_type"
                class="w-full px-4 py-3 border border-secondary-200 rounded-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all cursor-pointer outline-none bg-white"
            >
                <option value="user">{{ __('auth.user_type_user') }}</option>
                <option value="admin">{{ __('auth.user_type_admin') }}</option>
            </select>
            <x-input-error :messages="$errors->get('user_type')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded-sm border-secondary-300 text-primary-600 shadow-sm focus:ring-primary-500 cursor-pointer"
                    name="remember"
                >
                <span class="mx-2 text-sm text-secondary-600 font-medium">{{ __('auth.remember_me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-primary-600 hover:text-primary-800 font-medium transition-colors" href="{{ route('password.request') }}">
                    {{ __('auth.forgot_password') }}
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <button
            type="submit"
            class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-3.5 rounded-sm transition-all shadow-lg shadow-primary-600/25 hover:shadow-xl"
        >
            {{ __('auth.login_button') }}
        </button>

        <!-- Register Link -->
        <div class="text-center pt-4 border-t border-secondary-200">
            <p class="text-secondary-600 text-sm">
                {{ __('auth.no_account') }}
                <a href="{{ route('register') }}" class="text-primary-600 hover:text-primary-800 font-bold transition-colors">
                    {{ __('auth.create_account') }}
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
