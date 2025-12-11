@extends('admin.layout')

@section('header')
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800">لوحة التحكم</h2>
            <p class="text-sm text-gray-500">{{ now()->locale('ar')->isoFormat('dddd، D MMMM YYYY') }}</p>
        </div>
@endsection

@section('content')
    <div class="py-6">
        <!-- Welcome Card -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg shadow-lg p-8 mb-6 text-white">
            <h1 class="text-3xl font-bold mb-2">مرحباً، {{ Auth::user()->name }}!</h1>
            <p class="text-blue-100">نظرة عامة على نشاطات مكتب عناني للتدقيق والمراجعة</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Users Card -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">إجمالي المستخدمين</p>
                        <p class="text-3xl font-bold text-gray-800">{{ \App\Models\User::count() }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i data-lucide="users" class="w-8 h-8 text-blue-600"></i>
                    </div>
                </div>
            </div>

            <!-- Services Card -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">الخدمات المتاحة</p>
                        <p class="text-3xl font-bold text-gray-800">6</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i data-lucide="briefcase" class="w-8 h-8 text-green-600"></i>
                    </div>
                </div>
            </div>

            <!-- Messages Card -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">الرسائل</p>
                        <p class="text-3xl font-bold text-gray-800">0</p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <i data-lucide="mail" class="w-8 h-8 text-yellow-600"></i>
                    </div>
                </div>
            </div>

            <!-- Sessions Card -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">الجلسات النشطة</p>
                        <p class="text-3xl font-bold text-gray-800">{{ \DB::table('sessions')->count() }}</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i data-lucide="activity" class="w-8 h-8 text-purple-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i data-lucide="zap" class="w-5 h-5 ml-2 text-blue-600"></i>
                إجراءات سريعة
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('register') }}" class="flex items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                    <i data-lucide="user-plus" class="w-6 h-6 ml-3 text-blue-600"></i>
                    <span class="text-gray-700 font-medium">إضافة مستخدم جديد</span>
                </a>
                <a href="#" class="flex items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-colors">
                    <i data-lucide="file-text" class="w-6 h-6 ml-3 text-green-600"></i>
                    <span class="text-gray-700 font-medium">إنشاء تقرير</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors">
                    <i data-lucide="settings" class="w-6 h-6 ml-3 text-purple-600"></i>
                    <span class="text-gray-700 font-medium">إعدادات النظام</span>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i data-lucide="clock" class="w-5 h-5 ml-2 text-blue-600"></i>
                النشاطات الأخيرة
            </h3>
            <div class="space-y-4">
                <div class="flex items-start border-r-4 border-blue-500 pr-4">
                    <div class="bg-blue-100 rounded-full p-2 ml-4">
                        <i data-lucide="user-check" class="w-4 h-4 text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-gray-800 font-medium">تم تسجيل دخول المستخدم {{ Auth::user()->name }}</p>
                        <p class="text-sm text-gray-500">منذ دقائق</p>
                    </div>
                </div>
                <div class="flex items-start border-r-4 border-green-500 pr-4">
                    <div class="bg-green-100 rounded-full p-2 ml-4">
                        <i data-lucide="database" class="w-4 h-4 text-green-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-gray-800 font-medium">تم تحديث قاعدة البيانات بنجاح</p>
                        <p class="text-sm text-gray-500">منذ ساعة واحدة</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

