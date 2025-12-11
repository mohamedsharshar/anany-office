@extends('admin.layout')

@section('header')
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">الإعدادات</h2>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- General Settings -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i data-lucide="settings" class="w-5 h-5 ml-2 text-blue-600"></i>
                الإعدادات العامة
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">اسم الموقع</label>
                    <input type="text" value="مكتب عناني للتدقيق والمراجعة" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">البريد الإلكتروني</label>
                    <input type="email" value="info@ananyoffice.com" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">رقم الهاتف</label>
                    <input type="tel" value="+966 XX XXX XXXX" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                    حفظ التغييرات
                </button>
            </div>
        </div>

        <!-- System Settings -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i data-lucide="server" class="w-5 h-5 ml-2 text-purple-600"></i>
                إعدادات النظام
            </h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-gray-900">وضع الصيانة</p>
                        <p class="text-sm text-gray-500">تفعيل وضع الصيانة للموقع</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-gray-900">التسجيل التلقائي</p>
                        <p class="text-sm text-gray-500">السماح بالتسجيل للمستخدمين الجدد</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-gray-900">تفعيل Zoho CRM</p>
                        <p class="text-sm text-gray-500">دمج نظام Zoho CRM</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Cache & Performance -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i data-lucide="zap" class="w-5 h-5 ml-2 text-yellow-600"></i>
                الأداء والذاكرة المؤقتة
            </h3>
            <div class="space-y-3">
                <button class="w-full bg-yellow-50 hover:bg-yellow-100 text-yellow-700 py-3 px-4 rounded-lg flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <i data-lucide="trash" class="w-4 h-4"></i>
                        مسح الذاكرة المؤقتة
                    </span>
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
                <button class="w-full bg-blue-50 hover:bg-blue-100 text-blue-700 py-3 px-4 rounded-lg flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                        إعادة تحميل التهيئة
                    </span>
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
                <button class="w-full bg-green-50 hover:bg-green-100 text-green-700 py-3 px-4 rounded-lg flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <i data-lucide="database" class="w-4 h-4"></i>
                        تحسين قاعدة البيانات
                    </span>
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- Backup & Security -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i data-lucide="shield" class="w-5 h-5 ml-2 text-green-600"></i>
                النسخ الاحتياطي والأمان
            </h3>
            <div class="space-y-3">
                <button class="w-full bg-green-50 hover:bg-green-100 text-green-700 py-3 px-4 rounded-lg flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        إنشاء نسخة احتياطية
                    </span>
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
                <button class="w-full bg-purple-50 hover:bg-purple-100 text-purple-700 py-3 px-4 rounded-lg flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <i data-lucide="upload" class="w-4 h-4"></i>
                        استعادة نسخة احتياطية
                    </span>
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
                <button class="w-full bg-red-50 hover:bg-red-100 text-red-700 py-3 px-4 rounded-lg flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                        سجل الأمان
                    </span>
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
            </div>
        </div>
    </div>
@endsection
