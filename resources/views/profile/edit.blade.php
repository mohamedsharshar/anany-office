<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مكتب عناني - الملف الشخصي</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts (Cairo) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans bg-gray-50">

    <!-- Navbar Component -->
    <x-navbar />

    <!-- Spacer for fixed navbar -->
    <div class="h-20"></div>

    <!-- Page Header -->
    <div class="bg-gradient-to-l from-blue-600 to-blue-800 text-white py-12 ">
        <div class="container mx-auto px-4">
            <div class="flex items-center gap-4 mb-4">
                <a href="{{ route('home') }}" class="text-blue-200 hover:text-white transition-colors">
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </a>
                <h1 class="text-3xl md:text-4xl font-bold">الملف الشخصي</h1>
            </div>
            <p class="text-blue-100 text-lg">إدارة معلومات حسابك وإعدادات الأمان</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-5xl mx-auto space-y-6">

            <!-- Profile Information Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <div class="bg-gradient-to-l from-blue-50 to-white px-8 py-6 border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <div class="bg-blue-600 p-3 rounded-lg">
                            <i data-lucide="user" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">معلومات الحساب</h2>
                            <p class="text-gray-600 text-sm">قم بتحديث بيانات حسابك الشخصية</p>
                        </div>
                    </div>
                </div>
                <div class="p-8">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <div class="bg-gradient-to-l from-orange-50 to-white px-8 py-6 border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <div class="bg-orange-600 p-3 rounded-lg">
                            <i data-lucide="lock" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">تحديث كلمة المرور</h2>
                            <p class="text-gray-600 text-sm">تأكد من استخدام كلمة مرور قوية للحفاظ على أمان حسابك</p>
                        </div>
                    </div>
                </div>
                <div class="p-8">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-red-200">
                <div class="bg-gradient-to-l from-red-50 to-white px-8 py-6 border-b border-red-200">
                    <div class="flex items-center gap-3">
                        <div class="bg-red-600 p-3 rounded-lg">
                            <i data-lucide="trash-2" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">حذف الحساب</h2>
                            <p class="text-gray-600 text-sm">حذف حسابك نهائياً - هذا الإجراء لا يمكن التراجع عنه</p>
                        </div>
                    </div>
                </div>
                <div class="p-8">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>

    <!-- Footer Component -->
    <x-footer />

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
