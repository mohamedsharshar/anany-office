@extends('admin.layout')

@section('header')
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.industries.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
            <i data-lucide="{{ app()->getLocale() == 'ar' ? 'arrow-right' : 'arrow-left' }}" class="w-5 h-5"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.edit_industry') }}</h2>
            <p class="text-gray-500 text-sm">{{ $industry->name_ar }}</p>
        </div>
    </div>
@endsection

@section('content')
    <form action="{{ route('admin.industries.update', $industry) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Info -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i data-lucide="info" class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }} text-blue-600"></i>
                        {{ __('admin.basic_info') }}
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.industry_name_ar') }} *</label>
                                <input type="text" name="name_ar" value="{{ old('name_ar', $industry->name_ar) }}" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name_ar') border-red-500 @enderror"
                                    dir="rtl">
                                @error('name_ar')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.industry_name_en') }} *</label>
                                <input type="text" name="name_en" value="{{ old('name_en', $industry->name_en) }}" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name_en') border-red-500 @enderror"
                                    dir="ltr">
                                @error('name_en')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.description_ar') }}</label>
                                <textarea name="description_ar" rows="4" dir="rtl"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description_ar', $industry->description_ar) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.description_en') }}</label>
                                <textarea name="description_en" rows="4" dir="ltr"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description_en', $industry->description_en) }}</textarea>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.our_experience_ar') }}</label>
                                <textarea name="our_experience_ar" rows="4" dir="rtl"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('our_experience_ar', $industry->our_experience_ar) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.our_experience_en') }}</label>
                                <textarea name="our_experience_en" rows="4" dir="ltr"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('our_experience_en', $industry->our_experience_en) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Publish Settings -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i data-lucide="settings" class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }} text-purple-600"></i>
                        {{ __('admin.publish_settings') }}
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.icon_name') }}</label>
                            <input type="text" name="icon" value="{{ old('icon', $industry->icon) }}" placeholder="building-2"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" dir="ltr">
                            <p class="text-xs text-gray-500 mt-1">
                                <a href="https://lucide.dev/icons" target="_blank" class="text-blue-600 hover:underline">Lucide Icons</a>
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.display_order') }}</label>
                            <input type="number" name="order" value="{{ old('order', $industry->order) }}" min="0"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="pt-2">
                            <label class="flex items-center gap-3 cursor-pointer p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $industry->is_active) ? 'checked' : '' }}
                                    class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <span class="text-sm font-medium text-gray-700">{{ __('admin.show_on_website') }}</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Image -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i data-lucide="image" class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }} text-green-600"></i>
                        {{ __('admin.featured_image') }}
                    </h3>
                    
                    @if($industry->image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $industry->image) }}" alt="" class="w-full h-40 object-cover rounded-lg">
                    </div>
                    @endif

                    <input type="file" name="image" accept="image/*"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-2">{{ __('admin.max_size') }}: 2MB</p>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <button type="submit" class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium flex items-center justify-center gap-2 transition-colors">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        {{ __('admin.save_changes') }}
                    </button>
                    <a href="{{ route('admin.industries.index') }}" class="w-full mt-3 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium flex items-center justify-center gap-2 transition-colors">
                        {{ __('admin.cancel') }}
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection
