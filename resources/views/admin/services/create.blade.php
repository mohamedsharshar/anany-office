@extends('admin.layout')

@section('header')
<div class="flex items-center justify-between">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.services.index') }}" class="p-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-all">
            <i data-lucide="arrow-right" class="w-5 h-5 text-gray-600"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.add_new_service') }}</h2>
            <p class="text-gray-600 text-sm mt-1">{{ __('admin.add_service_desc') }}</p>
        </div>
    </div>
</div>
@endsection

@section('content')
<form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="file-text" class="w-5 h-5 text-blue-600"></i>
                    {{ __('admin.basic_info') }}
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Name Arabic -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('admin.service_name_ar') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name_ar" value="{{ old('name_ar') }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('name_ar') border-red-500 @enderror" placeholder="{{ __('admin.enter_service_name_ar') }}">
                        @error('name_ar')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Name English -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('admin.service_name_en') }}
                        </label>
                        <input type="text" name="name_en" value="{{ old('name_en') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" placeholder="{{ __('admin.enter_service_name_en') }}" dir="ltr">
                    </div>
                </div>
                
                <!-- Description Arabic -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('admin.description_ar') }}
                    </label>
                    <textarea name="description_ar" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" placeholder="{{ __('admin.enter_description_ar') }}">{{ old('description_ar') }}</textarea>
                </div>
                
                <!-- Description English -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('admin.description_en') }}
                    </label>
                    <textarea name="description_en" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" placeholder="{{ __('admin.enter_description_en') }}" dir="ltr">{{ old('description_en') }}</textarea>
                </div>
            </div>
            
            <!-- Full Description -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="align-left" class="w-5 h-5 text-blue-600"></i>
                    {{ __('admin.full_description') }}
                </h3>
                
                <!-- Full Description Arabic -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('admin.full_description_ar') }}
                    </label>
                    <textarea name="full_description_ar" rows="6" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" placeholder="{{ __('admin.enter_full_description_ar') }}">{{ old('full_description_ar') }}</textarea>
                </div>
                
                <!-- Full Description English -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('admin.full_description_en') }}
                    </label>
                    <textarea name="full_description_en" rows="6" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" placeholder="{{ __('admin.enter_full_description_en') }}" dir="ltr">{{ old('full_description_en') }}</textarea>
                </div>
            </div>
            
            <!-- SEO -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="search" class="w-5 h-5 text-blue-600"></i>
                    {{ __('admin.seo_settings') }}
                </h3>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('admin.meta_description') }}
                    </label>
                    <textarea name="meta_description" rows="2" maxlength="500" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" placeholder="{{ __('admin.enter_meta_description') }}">{{ old('meta_description') }}</textarea>
                    <p class="text-gray-400 text-xs mt-1">{{ __('admin.meta_description_hint') }}</p>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Publish Settings -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="settings" class="w-5 h-5 text-blue-600"></i>
                    {{ __('admin.publish_settings') }}
                </h3>
                
                <!-- Is Active -->
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <div>
                        <p class="font-medium text-gray-900">{{ __('admin.active') }}</p>
                        <p class="text-sm text-gray-500">{{ __('admin.show_on_website') }}</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
                
                <!-- Is Featured -->
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <div>
                        <p class="font-medium text-gray-900">{{ __('admin.featured') }}</p>
                        <p class="text-sm text-gray-500">{{ __('admin.show_in_featured') }}</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
                
                <!-- Order -->
                <div class="pt-3">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('admin.display_order') }}
                    </label>
                    <input type="number" name="order" value="{{ old('order', 0) }}" min="0" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                </div>
            </div>
            
            <!-- Service Category -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="folder" class="w-5 h-5 text-blue-600"></i>
                    {{ __('admin.service_category') }}
                </h3>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('admin.select_category') }}
                    </label>
                    <select name="category_slug" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-white">
                        <option value="">{{ __('admin.no_category') }}</option>
                        @foreach(\App\Models\Service::CATEGORIES as $slug => $category)
                        <option value="{{ $slug }}" {{ old('category_slug') == $slug ? 'selected' : '' }}>
                            {{ $category['name_ar'] }} - {{ $category['name_en'] }}
                        </option>
                        @endforeach
                    </select>
                    <p class="text-gray-400 text-xs mt-2">{{ __('admin.category_hint') }}</p>
                </div>
            </div>
            
            <!-- Icon -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="smile" class="w-5 h-5 text-blue-600"></i>
                    {{ __('admin.service_icon') }}
                </h3>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('admin.icon_name') }}
                    </label>
                    <input type="text" name="icon" value="{{ old('icon', 'briefcase') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" placeholder="briefcase" dir="ltr">
                    <p class="text-gray-400 text-xs mt-2">
                        {{ __('admin.icon_hint') }}
                        <a href="https://lucide.dev/icons" target="_blank" class="text-blue-600 hover:underline">Lucide Icons</a>
                    </p>
                </div>
            </div>
            
            <!-- Featured Image -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="image" class="w-5 h-5 text-blue-600"></i>
                    {{ __('admin.featured_image') }}
                </h3>
                
                <div class="border-2 border-dashed border-gray-200 rounded-lg p-6 text-center hover:border-blue-400 transition-all" id="dropZone">
                    <input type="file" name="featured_image" id="imageInput" accept="image/*" class="hidden" onchange="previewImage(this)">
                    <div id="imagePreview" class="hidden mb-4">
                        <img src="" alt="Preview" class="max-h-40 mx-auto rounded-lg">
                    </div>
                    <div id="uploadPlaceholder">
                        <i data-lucide="upload-cloud" class="w-12 h-12 text-gray-300 mx-auto mb-3"></i>
                        <p class="text-gray-600 mb-2">{{ __('admin.drag_drop_image') }}</p>
                        <p class="text-gray-400 text-sm mb-3">{{ __('admin.or') }}</p>
                    </div>
                    <button type="button" onclick="document.getElementById('imageInput').click()" class="px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-all font-medium">
                        {{ __('admin.choose_image') }}
                    </button>
                    <p class="text-gray-400 text-xs mt-3">PNG, JPG, WEBP {{ __('admin.max_size') }} 5MB</p>
                </div>
            </div>
            
            <!-- Submit -->
            <div class="flex gap-3">
                <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-all shadow-sm hover:shadow-md flex items-center justify-center gap-2">
                    <i data-lucide="save" class="w-5 h-5"></i>
                    {{ __('admin.save_service') }}
                </button>
                <a href="{{ route('admin.services.index') }}" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-all flex items-center justify-center gap-2">
                    {{ __('admin.cancel') }}
                </a>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const placeholder = document.getElementById('uploadPlaceholder');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.querySelector('img').src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Drag and drop
const dropZone = document.getElementById('dropZone');
const imageInput = document.getElementById('imageInput');

['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropZone.addEventListener(eventName, preventDefaults, false);
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

['dragenter', 'dragover'].forEach(eventName => {
    dropZone.addEventListener(eventName, () => dropZone.classList.add('border-blue-400', 'bg-blue-50'), false);
});

['dragleave', 'drop'].forEach(eventName => {
    dropZone.addEventListener(eventName, () => dropZone.classList.remove('border-blue-400', 'bg-blue-50'), false);
});

dropZone.addEventListener('drop', function(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    imageInput.files = files;
    previewImage(imageInput);
}, false);
</script>
@endpush
