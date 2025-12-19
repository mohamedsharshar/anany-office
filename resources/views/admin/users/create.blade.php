@extends('admin.layout')

@section('header')
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.users.index') }}" class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
            <i data-lucide="arrow-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}" class="w-6 h-6"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.add_new_user') }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ __('admin.create_user_desc') }}</p>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- User Avatar Preview -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <div class="flex items-center gap-6 mb-6">
                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-3xl font-bold shadow-lg" id="avatar-preview">
                        <i data-lucide="user" class="w-10 h-10"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">{{ __('admin.new_user') }}</h3>
                        <p class="text-gray-500">{{ __('admin.fill_user_details') }}</p>
                    </div>
                </div>
            </div>

            <!-- Basic Information -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-8 py-5 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <i data-lucide="user-circle" class="w-5 h-5 text-blue-600"></i>
                        {{ __('admin.basic_info') }}
                    </h3>
                </div>
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('admin.name') }} <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                    <i data-lucide="user" class="w-5 h-5 text-gray-400"></i>
                                </div>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                    placeholder="{{ __('admin.enter_name') }}"
                                    class="w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('name') border-red-500 @enderror"
                                    oninput="updateAvatarPreview()">
                            </div>
                            @error('name')
                                <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
                                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('admin.email') }} <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                    <i data-lucide="mail" class="w-5 h-5 text-gray-400"></i>
                                </div>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                    placeholder="example@domain.com"
                                    class="w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('email') border-red-500 @enderror">
                            </div>
                            @error('email')
                                <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
                                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="md:col-span-2">
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('admin.phone') }}
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                    <i data-lucide="phone" class="w-5 h-5 text-gray-400"></i>
                                </div>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                                    placeholder="+20 xxx xxx xxxx"
                                    class="w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('phone') border-red-500 @enderror">
                            </div>
                            @error('phone')
                                <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
                                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-8 py-5 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <i data-lucide="shield" class="w-5 h-5 text-blue-600"></i>
                        {{ __('admin.security') }}
                    </h3>
                </div>
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('admin.password') }} <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                    <i data-lucide="lock" class="w-5 h-5 text-gray-400"></i>
                                </div>
                                <input type="password" name="password" id="password" required
                                    placeholder="••••••••"
                                    class="w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-12' : 'pl-12 pr-12' }} py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('password') border-red-500 @enderror">
                                <button type="button" onclick="togglePassword('password')" class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'left-0 pl-4' : 'right-0 pr-4' }} flex items-center">
                                    <i data-lucide="eye" class="w-5 h-5 text-gray-400 hover:text-gray-600"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
                                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('admin.confirm_password') }} <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                    <i data-lucide="lock" class="w-5 h-5 text-gray-400"></i>
                                </div>
                                <input type="password" name="password_confirmation" id="password_confirmation" required
                                    placeholder="••••••••"
                                    class="w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-12' : 'pl-12 pr-12' }} py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                <button type="button" onclick="togglePassword('password_confirmation')" class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'left-0 pl-4' : 'right-0 pr-4' }} flex items-center">
                                    <i data-lucide="eye" class="w-5 h-5 text-gray-400 hover:text-gray-600"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role & Permissions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-8 py-5 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <i data-lucide="settings" class="w-5 h-5 text-blue-600"></i>
                        {{ __('admin.role_permissions') }}
                    </h3>
                </div>
                <div class="p-8">
                    <!-- Role Selection -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            {{ __('admin.role') }} <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($roles as $role)
                            <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all hover:border-blue-300 {{ old('role') == $role->name ? 'border-blue-500 bg-blue-50' : 'border-gray-200' }}">
                                <input type="radio" name="role" value="{{ $role->name }}" 
                                    {{ old('role', 'user') == $role->name ? 'checked' : '' }}
                                    class="sr-only" onchange="updateRoleSelection(this)">
                                <div class="flex items-center gap-4 w-full">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center {{ $role->name == 'admin' ? 'bg-purple-100 text-purple-600' : 'bg-blue-100 text-blue-600' }}">
                                        <i data-lucide="{{ $role->name == 'admin' ? 'shield-check' : 'user' }}" class="w-6 h-6"></i>
                                    </div>
                                    <div class="flex-1">
                                        <span class="block font-semibold text-gray-800">{{ __('admin.role_' . $role->name) }}</span>
                                        <span class="text-sm text-gray-500">{{ __('admin.role_' . $role->name . '_desc') }}</span>
                                    </div>
                                    <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center {{ old('role', 'user') == $role->name ? 'border-blue-500 bg-blue-500' : 'border-gray-300' }}">
                                        @if(old('role', 'user') == $role->name)
                                        <i data-lucide="check" class="w-3 h-3 text-white"></i>
                                        @endif
                                    </div>
                                </div>
                            </label>
                            @endforeach
                        </div>
                        @error('role')
                            <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-4 h-4"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Is Active Toggle -->
                    <div class="pt-6 border-t border-gray-100">
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-green-100 text-green-600 flex items-center justify-center">
                                    <i data-lucide="user-check" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <span class="block font-semibold text-gray-800">{{ __('admin.user_is_active') }}</span>
                                    <span class="text-sm text-gray-500">{{ __('admin.user_active_desc') }}</span>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-between bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <a href="{{ route('admin.users.index') }}" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors flex items-center gap-2 font-medium">
                    <i data-lucide="x" class="w-5 h-5"></i>
                    {{ __('admin.cancel') }}
                </a>
                <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-colors flex items-center gap-2 font-medium shadow-lg shadow-blue-600/25">
                    <i data-lucide="user-plus" class="w-5 h-5"></i>
                    {{ __('admin.create_user') }}
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function updateAvatarPreview() {
            const name = document.getElementById('name').value;
            const avatar = document.getElementById('avatar-preview');
            if (name.trim()) {
                const initials = name.split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase();
                avatar.innerHTML = initials;
            } else {
                avatar.innerHTML = '<i data-lucide="user" class="w-10 h-10"></i>';
                lucide.createIcons();
            }
        }

        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            field.type = field.type === 'password' ? 'text' : 'password';
        }

        function updateRoleSelection(radio) {
            document.querySelectorAll('input[name="role"]').forEach(r => {
                const label = r.closest('label');
                const checkIcon = label.querySelector('.w-5.h-5.rounded-full');
                if (r.checked) {
                    label.classList.add('border-blue-500', 'bg-blue-50');
                    label.classList.remove('border-gray-200');
                    checkIcon.classList.add('border-blue-500', 'bg-blue-500');
                    checkIcon.classList.remove('border-gray-300');
                    checkIcon.innerHTML = '<i data-lucide="check" class="w-3 h-3 text-white"></i>';
                } else {
                    label.classList.remove('border-blue-500', 'bg-blue-50');
                    label.classList.add('border-gray-200');
                    checkIcon.classList.remove('border-blue-500', 'bg-blue-500');
                    checkIcon.classList.add('border-gray-300');
                    checkIcon.innerHTML = '';
                }
            });
            lucide.createIcons();
        }
    </script>
    @endpush
@endsection
