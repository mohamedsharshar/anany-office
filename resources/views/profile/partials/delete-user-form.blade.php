<section class="space-y-6">
    <header>
        <h2 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-2 mb-4 hidden">
            {{ __('profile.delete_account') }}
        </h2>

        <div class="bg-red-50 border border-red-100 rounded-xl p-4 flex items-start gap-3">
            <i data-lucide="alert-octagon" class="w-6 h-6 text-red-600 shrink-0 mt-0.5"></i>
            <p class="text-sm text-red-800 leading-relaxed font-medium">
                {{ __('profile.delete_account_desc') }}
            </p>
        </div>
    </header>

    <div class="flex justify-end">
        <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3 rounded-xl transition-all shadow-sm hover:shadow-md flex items-center gap-2">
            <i data-lucide="trash-2" class="w-4 h-4"></i>
            {{ __('profile.delete_account') }}
        </button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8">
            @csrf
            @method('delete')

            <div class="text-center mb-6">
                <div
                    class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4 text-red-600">
                    <i data-lucide="alert-triangle" class="w-8 h-8"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">
                    {{ __('profile.delete_confirm') }}
                </h2>
                <p class="text-sm text-gray-500 max-w-sm mx-auto">
                    {{ __('profile.delete_confirm_desc') }}
                </p>
            </div>

            <div class="mt-6">
                <label for="password" class="sr-only">{{ __('profile.current_password') }}</label>

                <div class="relative">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                        <i data-lucide="lock" class="w-5 h-5"></i>
                    </div>
                </div>
                <input id="password" name="password" type="password"
                    class="w-full pl-4 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white"
                    placeholder="{{ __('profile.current_password') }}" />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-8 flex justify-center gap-3">
                <button type="button" x-on:click="$dispatch('close')"
                    class="px-6 py-2.5 font-bold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    {{ __('profile.cancel') }}
                </button>

                <button type="submit"
                    class="px-6 py-2.5 font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors shadow-lg flex items-center gap-2">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    {{ __('profile.delete_account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>