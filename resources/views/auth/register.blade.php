<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-secondary-900 mb-2">{{ __('auth.register_title') }}</h2>
        <p class="text-secondary-600">{{ __('auth.register_subtitle') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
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
                class="w-full px-4 py-3 border border-secondary-200 rounded-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all outline-none"
                placeholder="أحمد محمد"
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
                autocomplete="new-password"
                class="w-full px-4 py-3 border border-secondary-200 rounded-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all outline-none"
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
                class="w-full px-4 py-3 border border-secondary-200 rounded-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all outline-none"
                placeholder="••••••••"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Terms & Conditions -->
        <div class="bg-primary-50 border border-primary-100 rounded-sm p-4">
            <label for="terms" class="inline-flex items-start cursor-pointer">
                <input
                    id="terms"
                    type="checkbox"
                    class="rounded-sm border-secondary-300 text-primary-600 shadow-sm focus:ring-primary-500 cursor-pointer mt-1"
                    required
                >
                <span class="mx-2 text-sm text-secondary-700">
                    {{ __('auth.terms_agreement') }} <a href="#" class="text-primary-600 hover:text-primary-800 font-semibold">{{ __('auth.terms_and_conditions') }}</a> {{ __('auth.and') }} <a href="#" class="text-primary-600 hover:text-primary-800 font-semibold">{{ __('auth.privacy_policy') }}</a>
                </span>
            </label>
        </div>

        <!-- Submit Button -->
        <button
            type="submit"
            class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-3.5 rounded-sm transition-all shadow-lg shadow-primary-600/25 hover:shadow-xl"
        >
            {{ __('auth.register_button') }}
        </button>

        <!-- Login Link -->
        <div class="text-center pt-4 border-t border-secondary-200">
            <p class="text-secondary-600 text-sm">
                {{ __('auth.already_registered') }}
                <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-800 font-bold transition-colors">
                    {{ __('auth.login_here') }}
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
