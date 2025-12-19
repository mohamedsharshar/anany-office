@extends('admin.layout')

@section('header')
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.users.index') }}" class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
            <i data-lucide="arrow-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}" class="w-6 h-6"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.edit_user') }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ __('admin.edit_user_desc') }}</p>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- User Profile Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <div class="flex flex-col md:flex-row items-center gap-6">
                    <div class="w-28 h-28 rounded-full bg-gradient-to-br {{ $user->is_active ? 'from-blue-500 to-blue-600' : 'from-gray-400 to-gray-500' }} flex items-center justify-center text-white text-4xl font-bold shadow-lg">
                        {{ $user->initials }}
                    </div>
                    <div class="text-center md:text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} flex-1">
                        <h3 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h3>
                        <p class="text-gray-500 mt-1">{{ $user->email }}</p>
                        <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 mt-3">
                            @foreach($user->roles as $role)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                    {{ $role->name == 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                    <i data-lucide="{{ $role->name == 'admin' ? 'shield-check' : 'user' }}" class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                                    {{ __('admin.role_' . $role->name) }}
                                </span>
                            @endforeach
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                <i data-lucide="{{ $user->is_active ? 'check-circle' : 'x-circle' }}" class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                                {{ $user->is_active ? __('admin.active') : __('admin.inactive') }}
                            </span>
                        </div>
                    </div>
                    <div class="hidden md:block text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}">
                        <p class="text-sm text-gray-500">{{ __('admin.member_since') }}</p>
                        <p class="text-lg font-semibold text-gray-800">{{ $user->created_at->format('Y/m/d') }}</p>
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
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                    class="w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('name') border-red-500 @enderror">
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
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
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
                                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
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
                        {{ __('admin.change_password') }}
                    </h3>
                </div>
                <div class="p-8">
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
                        <div class="flex items-start gap-3">
                            <i data-lucide="info" class="w-5 h-5 text-yellow-600 mt-0.5"></i>
                            <p class="text-sm text-yellow-800">{{ __('admin.leave_empty_password') }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('admin.new_password') }}
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                    <i data-lucide="lock" class="w-5 h-5 text-gray-400"></i>
                                </div>
                                <input type="password" name="password" id="password"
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
                                {{ __('admin.confirm_password') }}
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                    <i data-lucide="lock" class="w-5 h-5 text-gray-400"></i>
                                </div>
                                <input type="password" name="password_confirmation" id="password_confirmation"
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
                        @if($user->id === auth()->id())
                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-4">
                                <div class="flex items-start gap-3">
                                    <i data-lucide="alert-triangle" class="w-5 h-5 text-yellow-600 mt-0.5"></i>
                                    <p class="text-sm text-yellow-800">{{ __('admin.cannot_change_own_role') }}</p>
                                </div>
                            </div>
                            <input type="hidden" name="role" value="{{ $user->roles->first()?->name }}">
                        @endif
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($roles as $role)
                            <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all hover:border-blue-300 {{ $user->hasRole($role->name) ? 'border-blue-500 bg-blue-50' : 'border-gray-200' }} {{ $user->id === auth()->id() ? 'opacity-60 pointer-events-none' : '' }}">
                                <input type="radio" name="role" value="{{ $role->name }}" 
                                    {{ $user->hasRole($role->name) ? 'checked' : '' }}
                                    {{ $user->id === auth()->id() ? 'disabled' : '' }}
                                    class="sr-only" onchange="updateRoleSelection(this)">
                                <div class="flex items-center gap-4 w-full">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center {{ $role->name == 'admin' ? 'bg-purple-100 text-purple-600' : 'bg-blue-100 text-blue-600' }}">
                                        <i data-lucide="{{ $role->name == 'admin' ? 'shield-check' : 'user' }}" class="w-6 h-6"></i>
                                    </div>
                                    <div class="flex-1">
                                        <span class="block font-semibold text-gray-800">{{ __('admin.role_' . $role->name) }}</span>
                                        <span class="text-sm text-gray-500">{{ __('admin.role_' . $role->name . '_desc') }}</span>
                                    </div>
                                    <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center {{ $user->hasRole($role->name) ? 'border-blue-500 bg-blue-500' : 'border-gray-300' }}">
                                        @if($user->hasRole($role->name))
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
                        @if($user->id === auth()->id())
                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-4">
                                <div class="flex items-start gap-3">
                                    <i data-lucide="alert-triangle" class="w-5 h-5 text-yellow-600 mt-0.5"></i>
                                    <p class="text-sm text-yellow-800">{{ __('admin.cannot_deactivate_self') }}</p>
                                </div>
                            </div>
                            <input type="hidden" name="is_active" value="1">
                        @endif
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl {{ $user->id === auth()->id() ? 'opacity-60' : '' }}">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl {{ $user->is_active ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }} flex items-center justify-center">
                                    <i data-lucide="{{ $user->is_active ? 'user-check' : 'user-x' }}" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <span class="block font-semibold text-gray-800">{{ __('admin.user_is_active') }}</span>
                                    <span class="text-sm text-gray-500">{{ __('admin.user_active_desc') }}</span>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer {{ $user->id === auth()->id() ? 'pointer-events-none' : '' }}">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" 
                                    {{ old('is_active', $user->is_active) ? 'checked' : '' }} 
                                    {{ $user->id === auth()->id() ? 'disabled' : '' }}
                                    class="sr-only peer">
                                <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-500"></div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Activity Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-8 py-5 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <i data-lucide="activity" class="w-5 h-5 text-blue-600"></i>
                        {{ __('admin.user_activity') }}
                    </h3>
                </div>
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center p-4 bg-gray-50 rounded-xl">
                            <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                                <i data-lucide="calendar" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm text-gray-500 mb-1">{{ __('admin.joined') }}</p>
                            <p class="font-semibold text-gray-800">{{ $user->created_at->format('Y/m/d') }}</p>
                            <p class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="text-center p-4 bg-gray-50 rounded-xl">
                            <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-green-100 text-green-600 flex items-center justify-center">
                                <i data-lucide="log-in" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm text-gray-500 mb-1">{{ __('admin.last_login') }}</p>
                            <p class="font-semibold text-gray-800">{{ $user->last_login ? $user->last_login->format('Y/m/d H:i') : '-' }}</p>
                            <p class="text-xs text-gray-400">{{ $user->last_login ? $user->last_login->diffForHumans() : __('admin.never') }}</p>
                        </div>
                        <div class="text-center p-4 bg-gray-50 rounded-xl">
                            <div class="w-12 h-12 mx-auto mb-3 rounded-xl {{ $user->email_verified_at ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }} flex items-center justify-center">
                                <i data-lucide="{{ $user->email_verified_at ? 'mail-check' : 'mail-question' }}" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm text-gray-500 mb-1">{{ __('admin.email_verified') }}</p>
                            <p class="font-semibold text-gray-800">{{ $user->email_verified_at ? $user->email_verified_at->format('Y/m/d') : '-' }}</p>
                            <p class="text-xs text-gray-400">{{ $user->email_verified_at ? __('admin.verified') : __('admin.not_verified') }}</p>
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
                <div class="flex items-center gap-3">
                    @if($user->id !== auth()->id())
                    <button type="button" onclick="confirmDelete()" class="px-6 py-3 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl transition-colors flex items-center gap-2 font-medium">
                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                        {{ __('admin.delete') }}
                    </button>
                    @endif
                    <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-colors flex items-center gap-2 font-medium shadow-lg shadow-blue-600/25">
                        <i data-lucide="save" class="w-5 h-5"></i>
                        {{ __('admin.save_changes') }}
                    </button>
                </div>
            </div>
        </form>

        @if($user->id !== auth()->id())
        <form id="delete-form" action="{{ route('admin.users.destroy', $user) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
        @endif
    </div>

    @push('scripts')
    <script>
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

        function confirmDelete() {
            if (confirm('{{ __('admin.confirm_delete_user') }}')) {
                document.getElementById('delete-form').submit();
            }
        }
    </script>
    @endpush
@endsection
