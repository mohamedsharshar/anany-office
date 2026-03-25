<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <!-- Name -->
        <div class="relative">
            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">{{ __('profile.full_name') }}</label>
            <div class="relative">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                    <i data-lucide="user" class="w-5 h-5"></i>
                </div>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus
                    autocomplete="name"
                    class="w-full pl-4 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Email -->
        <div class="relative">
            <label for="email"
                class="block text-sm font-bold text-gray-700 mb-2">{{ __('profile.email_address') }}</label>
            <div class="relative">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                    <i data-lucide="mail" class="w-5 h-5"></i>
                </div>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                    autocomplete="username"
                    class="w-full pl-4 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <!-- Phone -->
        <div class="relative">
            <label for="phone"
                class="block text-sm font-bold text-gray-700 mb-2">{{ __('profile.phone') }}</label>
            <div class="relative">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                    <i data-lucide="phone" class="w-5 h-5"></i>
                </div>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}"
                    autocomplete="tel" dir="ltr"
                    class="w-full pl-4 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail)
            @if ($user->hasVerifiedEmail())
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-start gap-3">
                    <i data-lucide="check-circle" class="w-5 h-5 text-green-700 shrink-0 mt-0.5"></i>
                    <p class="text-sm text-green-800 font-bold">
                        {{ __('profile.email_verified') }}
                    </p>
                </div>
            @else
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 flex items-start gap-3">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-yellow-600 shrink-0 mt-0.5"></i>
                    <div>
                        <p class="text-sm text-yellow-800 mb-2">
                            {{ __('profile.email_unverified') }}
                        </p>
                        <button form="send-verification"
                            class="text-sm text-blue-600 hover:text-blue-800 font-bold underline decoration-2 underline-offset-2">
                            {{ __('profile.resend_verification') }}
                        </button>

                        @if (session('status') === 'verification-link-sent' || session('verification_status') === 'verification-link-sent')
                            <p class="mt-2 text-sm text-green-600 font-bold">
                                {{ __('profile.verification_link_sent') }}
                            </p>
                        @endif
                    </div>
                </div>

                <x-input-error class="mt-2" :messages="$errors->get('verification')" />
            @endif
        @endif

        <!-- Save Button -->
        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i>
                {{ __('profile.save_changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                    class="flex items-center gap-2 text-sm text-green-700 font-bold bg-green-50 px-4 py-2 rounded-lg border border-green-100">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    {{ __('profile.saved_successfully') }}
                </div>
            @endif
        </div>
    </form>
</section>
