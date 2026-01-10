@extends('admin.layout')

@section('header')
<div class="flex items-center gap-4">
    <a href="{{ route('admin.knowledge-center.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
        <i data-lucide="arrow-right" class="w-5 h-5"></i>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-gray-900">إضافة محتوى جديد</h1>
        <p class="text-gray-600 mt-1">أضف مقال أو دليل أو تقرير جديد للمركز المعرفي</p>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.css">
<style>
.EasyMDEContainer .CodeMirror {
    border-radius: 0 0 8px 8px;
    border: 1px solid #d1d5db;
    font-family: 'Cairo', monospace;
    font-size: 14px;
    direction: ltr;
    text-align: left;
}
.EasyMDEContainer .editor-toolbar {
    border-radius: 8px 8px 0 0;
    border: 1px solid #d1d5db;
    border-bottom: none;
}
.EasyMDEContainer .editor-preview {
    font-family: 'Cairo', sans-serif;
    direction: rtl;
    text-align: right;
    padding: 20px;
}
.EasyMDEContainer .editor-preview h1,
.EasyMDEContainer .editor-preview h2,
.EasyMDEContainer .editor-preview h3 {
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 8px;
    margin-bottom: 16px;
}
.EasyMDEContainer .editor-preview pre {
    background: #1f2937;
    color: #e5e7eb;
    padding: 16px;
    border-radius: 8px;
    overflow-x: auto;
    direction: ltr;
    text-align: left;
}
.EasyMDEContainer .editor-preview code {
    background: #f3f4f6;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 0.9em;
}
.EasyMDEContainer .editor-preview pre code {
    background: transparent;
    padding: 0;
}
.EasyMDEContainer .editor-preview table {
    width: 100%;
    border-collapse: collapse;
    margin: 16px 0;
}
.EasyMDEContainer .editor-preview th,
.EasyMDEContainer .editor-preview td {
    border: 1px solid #d1d5db;
    padding: 8px 12px;
    text-align: right;
}
.EasyMDEContainer .editor-preview th {
    background: #f3f4f6;
    font-weight: 600;
}
</style>
@endpush

@section('content')
<form action="{{ route('admin.knowledge-center.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    
    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Arabic Content -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 bg-green-100 text-green-600 rounded-lg flex items-center justify-center text-sm font-bold">ع</span>
                    المحتوى العربي
                </h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">العنوان بالعربية <span class="text-red-500">*</span></label>
                        <input type="text" name="title_ar" value="{{ old('title_ar') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('title_ar') border-red-500 @enderror">
                        @error('title_ar')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">الملخص بالعربية</label>
                        <textarea name="excerpt_ar" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="ملخص قصير يظهر في قائمة المقالات...">{{ old('excerpt_ar') }}</textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">المحتوى بالعربية (يدعم Markdown)</label>
                        <textarea name="content_ar" id="content_ar">{{ old('content_ar') }}</textarea>
                    </div>
                </div>
            </div>
            
            <!-- English Content -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-sm font-bold">En</span>
                    المحتوى الإنجليزي (اختياري)
                </h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">العنوان بالإنجليزية</label>
                        <input type="text" name="title_en" value="{{ old('title_en') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">الملخص بالإنجليزية</label>
                        <textarea name="excerpt_en" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('excerpt_en') }}</textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">المحتوى بالإنجليزية (يدعم Markdown)</label>
                        <textarea name="content_en" id="content_en">{{ old('content_en') }}</textarea>
                    </div>
                </div>
            </div>
            
            <!-- SEO -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                    تحسين محركات البحث (SEO)
                </h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">الكلمات المفتاحية</label>
                        <input type="text" name="meta_keywords" value="{{ old('meta_keywords') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="كلمة1, كلمة2, كلمة3">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">وصف الميتا</label>
                        <textarea name="meta_description" rows="2" maxlength="255" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="وصف قصير للصفحة (أقصى 255 حرف)">{{ old('meta_description') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Publish Settings -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">إعدادات النشر</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">نوع المحتوى <span class="text-red-500">*</span></label>
                        <select name="type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @foreach($types as $key => $type)
                                <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>{{ $type['ar'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="is_published" value="1" id="is_published" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ old('is_published', true) ? 'checked' : '' }}>
                        <label for="is_published" class="text-sm text-gray-700">نشر مباشرة</label>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="is_featured" value="1" id="is_featured" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ old('is_featured') ? 'checked' : '' }}>
                        <label for="is_featured" class="text-sm text-gray-700">محتوى مميز</label>
                    </div>
                </div>
            </div>
            
            <!-- Featured Image -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">الصورة الرئيسية</h2>
                
                <div class="space-y-4">
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors" id="image-drop-zone">
                        <input type="file" name="featured_image" id="featured_image" accept="image/*" class="hidden" onchange="previewImage(this)">
                        <label for="featured_image" class="cursor-pointer">
                            <div id="image-preview" class="hidden mb-4">
                                <img src="" alt="Preview" class="max-h-40 mx-auto rounded-lg">
                            </div>
                            <div id="image-placeholder">
                                <i data-lucide="image" class="w-10 h-10 mx-auto text-gray-400 mb-2"></i>
                                <p class="text-sm text-gray-600">اضغط لاختيار صورة</p>
                                <p class="text-xs text-gray-400 mt-1">PNG, JPG, WEBP (أقصى 2MB)</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Downloadable File -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">ملف للتحميل</h2>
                
                <div class="space-y-4">
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
                        <input type="file" name="downloadable_file" id="downloadable_file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip" class="hidden" onchange="previewFile(this)">
                        <label for="downloadable_file" class="cursor-pointer">
                            <div id="file-preview" class="hidden mb-4">
                                <i data-lucide="file-check" class="w-10 h-10 mx-auto text-green-500 mb-2"></i>
                                <p class="text-sm text-gray-600" id="file-name"></p>
                            </div>
                            <div id="file-placeholder">
                                <i data-lucide="upload" class="w-10 h-10 mx-auto text-gray-400 mb-2"></i>
                                <p class="text-sm text-gray-600">اضغط لرفع ملف</p>
                                <p class="text-xs text-gray-400 mt-1">PDF, DOC, XLS, PPT, ZIP (أقصى 10MB)</p>
                            </div>
                        </label>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="is_downloadable" value="1" id="is_downloadable" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ old('is_downloadable') ? 'checked' : '' }}>
                        <label for="is_downloadable" class="text-sm text-gray-700">السماح بالتحميل</label>
                    </div>
                </div>
            </div>
            
            <!-- Submit -->
            <div class="flex gap-3">
                <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                    حفظ المحتوى
                </button>
                <a href="{{ route('admin.knowledge-center.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium">
                    إلغاء
                </a>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.js"></script>
<script>
// Initialize Markdown editors
document.addEventListener('DOMContentLoaded', function() {
    const editorConfig = {
        spellChecker: false,
        autosave: { enabled: false },
        status: ['lines', 'words'],
        toolbar: [
            'bold', 'italic', 'strikethrough', 'heading', '|',
            'quote', 'unordered-list', 'ordered-list', 'table', '|',
            'link', 'image', 'code', 'horizontal-rule', '|',
            'preview', 'side-by-side', 'fullscreen', '|',
            'guide'
        ],
        placeholder: 'اكتب المحتوى هنا... يدعم Markdown',
        minHeight: '300px',
    };

    // Arabic editor
    if (document.getElementById('content_ar')) {
        new EasyMDE({
            ...editorConfig,
            element: document.getElementById('content_ar'),
        });
    }

    // English editor
    if (document.getElementById('content_en')) {
        new EasyMDE({
            ...editorConfig,
            element: document.getElementById('content_en'),
            placeholder: 'Write content here... Supports Markdown',
        });
    }
});

function previewImage(input) {
    const preview = document.getElementById('image-preview');
    const placeholder = document.getElementById('image-placeholder');
    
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

function previewFile(input) {
    const preview = document.getElementById('file-preview');
    const placeholder = document.getElementById('file-placeholder');
    const fileName = document.getElementById('file-name');
    
    if (input.files && input.files[0]) {
        fileName.textContent = input.files[0].name;
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
        document.getElementById('is_downloadable').checked = true;
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }
}
</script>
@endpush