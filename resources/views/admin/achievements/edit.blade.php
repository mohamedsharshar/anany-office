@extends('admin.layout')

@section('header')
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.achievements.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
            <i data-lucide="{{ app()->getLocale() == 'ar' ? 'arrow-right' : 'arrow-left' }}" class="w-5 h-5"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.edit_achievement') }}</h2>
            <p class="text-gray-500 text-sm">{{ $achievement->title_ar }}</p>
        </div>
    </div>
@endsection

@section('content')
    <form action="{{ route('admin.achievements.update', $achievement) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i data-lucide="info" class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }} text-blue-600"></i>
                        {{ __('admin.basic_info') }}
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.achievement_title_ar') }} *</label>
                                <input type="text" name="title_ar" value="{{ old('title_ar', $achievement->title_ar) }}" required dir="rtl"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('title_ar') border-red-500 @enderror">
                                @error('title_ar')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.achievement_title_en') }} *</label>
                                <input type="text" name="title_en" value="{{ old('title_en', $achievement->title_en) }}" required dir="ltr"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('title_en') border-red-500 @enderror">
                                @error('title_en')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.client_name') }}</label>
                            <input type="text" name="client_name" value="{{ old('client_name', $achievement->client_name) }}"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.description_ar') }}</label>
                                <textarea name="description_ar" rows="4" dir="rtl"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('description_ar', $achievement->description_ar) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.description_en') }}</label>
                                <textarea name="description_en" rows="4" dir="ltr"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('description_en', $achievement->description_en) }}</textarea>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.results_ar') }}</label>
                                <textarea name="results_ar" rows="3" dir="rtl"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('results_ar', $achievement->results_ar) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.results_en') }}</label>
                                <textarea name="results_en" rows="3" dir="ltr"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('results_en', $achievement->results_en) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i data-lucide="settings" class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }} text-purple-600"></i>
                        {{ __('admin.publish_settings') }}
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.industries') }}</label>
                            <select name="client_industry_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">{{ __('admin.select_industry') }}</option>
                                @foreach($industries as $industry)
                                    <option value="{{ $industry->id }}" {{ old('client_industry_id', $achievement->client_industry_id) == $industry->id ? 'selected' : '' }}>
                                        {{ $industry->name_ar }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.services') }}</label>
                            <select name="service_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">{{ __('admin.select_service') }}</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ old('service_id', $achievement->service_id) == $service->id ? 'selected' : '' }}>
                                        {{ $service->name_ar }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.display_order') }}</label>
                            <input type="number" name="order" value="{{ old('order', $achievement->order) }}" min="0"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="space-y-3 pt-2">
                            <label class="flex items-center gap-3 cursor-pointer p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $achievement->is_published) ? 'checked' : '' }}
                                    class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <span class="text-sm font-medium text-gray-700">{{ __('admin.published') }}</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $achievement->is_featured) ? 'checked' : '' }}
                                    class="w-5 h-5 text-amber-500 border-gray-300 rounded focus:ring-amber-500">
                                <span class="text-sm font-medium text-gray-700">{{ __('admin.featured') }}</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i data-lucide="image" class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }} text-green-600"></i>
                        {{ __('admin.featured_image') }}
                    </h3>
                    
                    @if($achievement->image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $achievement->image) }}" alt="" class="w-full h-40 object-cover rounded-lg">
                    </div>
                    @endif

                    <input type="file" name="image" accept="image/*"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-2">{{ __('admin.max_size') }}: 2MB</p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <button type="submit" class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium flex items-center justify-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        {{ __('admin.save_changes') }}
                    </button>
                    <a href="{{ route('admin.achievements.index') }}" class="w-full mt-3 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium flex items-center justify-center">
                        {{ __('admin.cancel') }}
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection
