@extends('admin.layout')

@section('header')
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.users.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
            <i data-lucide="arrow-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}" class="w-6 h-6"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.edit_user') }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ $user->name }} - {{ $user->email }}</p>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-2xl">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="bg-white rounded-lg shadow-md p-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.name') }} <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.email') }} <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div class="mb-6">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.phone') }}</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('phone') border-red-500 @enderror">
                @error('phone')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.new_password') }}</label>
                <input type="password" name="password" id="password"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-500 @enderror">
                <p class="mt-1 text-sm text-gray-500">{{ __('admin.leave_empty_password') }}</p>
                @error('password')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.confirm_password') }}</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Role -->
            <div class="mb-6">
                <label for="role" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.role') }} <span class="text-red-500">*</span></label>
                <select name="role" id="role" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('role') border-red-500 @enderror"
                    {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                            {{ __('admin.role_' . $role->name) }}
                        </option>
                    @endforeach
                </select>
                @if($user->id === auth()->id())
                    <input type="hidden" name="role" value="{{ $user->roles->first()?->name }}">
                    <p class="mt-1 text-sm text-yellow-600">{{ __('admin.cannot_change_own_role') }}</p>
                @endif
                @error('role')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Is Active -->
            <div class="mb-6">
                <label class="flex items-center gap-3 cursor-pointer {{ $user->id === auth()->id() ? 'opacity-50' : '' }}">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                        class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                        {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                    <span class="text-sm font-medium text-gray-700">{{ __('admin.user_is_active') }}</span>
                </label>
                @if($user->id === auth()->id())
                    <input type="hidden" name="is_active" value="1">
                    <p class="mt-1 text-sm text-yellow-600">{{ __('admin.cannot_deactivate_self') }}</p>
                @else
                    <p class="mt-1 text-sm text-gray-500">{{ __('admin.user_active_desc') }}</p>
                @endif
            </div>

            <!-- User Info -->
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <h4 class="text-sm font-medium text-gray-700 mb-3">{{ __('admin.user_info') }}</h4>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">{{ __('admin.joined') }}:</span>
                        <span class="text-gray-900">{{ $user->created_at->format('Y/m/d H:i') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">{{ __('admin.last_login') }}:</span>
                        <span class="text-gray-900">{{ $user->last_login ? $user->last_login->format('Y/m/d H:i') : __('admin.never') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">{{ __('admin.email_verified') }}:</span>
                        <span class="text-gray-900">{{ $user->email_verified_at ? $user->email_verified_at->format('Y/m/d') : __('admin.not_verified') }}</span>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center gap-4 pt-4 border-t border-gray-200">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    {{ __('admin.save_changes') }}
                </button>
                <a href="{{ route('admin.users.index') }}" class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                    {{ __('admin.cancel') }}
                </a>
            </div>
        </form>
    </div>
@endsection
