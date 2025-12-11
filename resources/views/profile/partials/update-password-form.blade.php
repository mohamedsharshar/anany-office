<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <!-- Current Password -->
        <div>
            <label for="update_password_current_password"
                class="block text-sm font-bold text-gray-700 mb-2">{{ __('profile.current_password') }}</label>
            <div class="relative">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                    <i data-lucide="key" class="w-5 h-5"></i>
                </div>
                <input id="update_password_current_password" name="current_password" type="password"
                    autocomplete="current-password"
                    class="w-full pl-4 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white"
                    placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <!-- New Password -->
        <div>
            <label for="update_password_password"
                class="block text-sm font-bold text-gray-700 mb-2">{{ __('profile.new_password') }}</label>
            <div class="relative">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                    <i data-lucide="lock" class="w-5 h-5"></i>
                </div>
                <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                    class="w-full pl-4 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white"
                    placeholder="••••••••" />
            </div>
            <p class="mt-2 text-xs text-gray-500 flex items-center gap-1">
                <i data-lucide="info" class="w-3 h-3"></i>
                {{ __('profile.password_min_length') }}
            </p>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="update_password_password_confirmation"
                class="block text-sm font-bold text-gray-700 mb-2">{{ __('profile.confirm_password') }}</label>
            <div class="relative">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                    autocomplete="new-password"
                    class="w-full pl-4 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white"
                    placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Save Button -->
        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                class="bg-orange-600 hover:bg-orange-700 text-white font-bold px-8 py-3 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i>
                {{ __('profile.update_password_button') }}
            </button>

            @if (session('status') === 'password-updated')
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                    class="flex items-center gap-2 text-sm text-green-700 font-bold bg-green-50 px-4 py-2 rounded-lg border border-green-100">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    {{ __('profile.password_updated_success') }}
                </div>
            @endif
        </div>
    </form>
</section>
