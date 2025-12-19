<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'مكتب عناني') }} - لوحة التحكم</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts (Cairo) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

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

    <style>
        [x-cloak] { display: none !important; }
    </style>

    @stack('styles')
</head>
<body class="font-sans bg-gray-100 antialiased" x-data="{ sidebarOpen: false }">

    <!-- Admin Navbar -->
    <nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200">
        <div class="px-3 py-3 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">
                <!-- Left: Toggle + Logo -->
                <div class="flex items-center justify-start rtl:justify-end">
                    <!-- Sidebar Toggle -->
                    <button @click="sidebarOpen = !sidebarOpen" type="button" class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg lg:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
                        <span class="sr-only">{{ __('admin.open_menu') }}</span>
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                    <!-- Logo -->
                    <a href="{{ route('admin.dashboard') }}" class="flex mr-4 md:mr-6">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-blue-600 rounded flex items-center justify-center text-white font-bold">ع</div>
                            <span class="self-center text-xl font-semibold sm:text-2xl whitespace-nowrap text-gray-900">مكتب عناني</span>
                        </div>
                    </a>
                </div>

                <!-- Right: User Dropdown -->
                <div class="flex items-center">
                    <div class="flex items-center mr-3" x-data="{ dropdownOpen: false }">
                        <button @click="dropdownOpen = !dropdownOpen" type="button" class="flex text-sm bg-gray-200 rounded-full focus:ring-4 focus:ring-gray-300">
                            <span class="sr-only">{{ __('admin.open_user_menu') }}</span>
                            <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        </button>
                        <!-- Dropdown menu -->
                        <div x-show="dropdownOpen" @click.away="dropdownOpen = false" x-cloak class="absolute left-0 top-14 z-50 my-4 text-base list-none bg-white divide-y divide-gray-100 rounded shadow">
                            <div class="px-4 py-3">
                                <p class="text-sm text-gray-900">{{ Auth::user()->name }}</p>
                                <p class="text-sm font-medium text-gray-900 truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <ul class="py-1">
                                <li>
                                    <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i data-lucide="home" class="w-4 h-4 inline ml-2"></i>
                                        الصفحة الرئيسية
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i data-lucide="user" class="w-4 h-4 inline ml-2"></i>
                                        الملف الشخصي
                                    </a>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-right px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                            <i data-lucide="log-out" class="w-4 h-4 inline ml-2"></i>
                                            تسجيل الخروج
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed top-0 right-0 z-40 w-64 h-screen pt-20 transition-transform bg-white border-l border-gray-200 lg:translate-x-0">
        <div class="h-full px-3 pb-4 overflow-y-auto bg-white">
            <ul class="space-y-2 font-medium">
                <!-- Dashboard -->
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700' : '' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        <span class="mr-3">{{ __('admin.dashboard') }}</span>
                    </a>
                </li>

                <!-- Users Management -->
                <li>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.users.*') ? 'bg-blue-50 text-blue-700' : '' }}">
                        <i data-lucide="users" class="w-5 h-5"></i>
                        <span class="mr-3">{{ __('admin.user_management') }}</span>
                    </a>
                </li>

                <!-- Services -->
                <li>
                    <a href="{{ route('admin.services.index') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.services.*') ? 'bg-blue-50 text-blue-700' : '' }}">
                        <i data-lucide="briefcase" class="w-5 h-5"></i>
                        <span class="mr-3">{{ __('admin.services') }}</span>
                    </a>
                </li>

                <!-- Knowledge Center -->
                <li>
                    <a href="{{ route('admin.knowledge-center.index') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.knowledge-center.*') ? 'bg-blue-50 text-blue-700' : '' }}">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                        <span class="mr-3">المركز المعرفي</span>
                    </a>
                </li>

                <!-- Messages -->
                <li>
                    <a href="{{ route('admin.messages') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.messages') ? 'bg-blue-50 text-blue-700' : '' }}">
                        <i data-lucide="mail" class="w-5 h-5"></i>
                        <span class="mr-3">{{ __('admin.messages') }}</span>
                    </a>
                </li>

                <!-- Settings -->
                <li>
                    <a href="{{ route('admin.settings') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.settings') ? 'bg-blue-50 text-blue-700' : '' }}">
                        <i data-lucide="settings" class="w-5 h-5"></i>
                        <span class="mr-3">{{ __('admin.settings') }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <!-- Overlay for mobile -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="bg-gray-900/50 fixed inset-0 z-30 lg:hidden"></div>

    <!-- Main Content -->
    <div class="p-4 lg:mr-64">
        <div class="p-4 mt-14">
            <!-- Page Header -->
            @hasSection('header')
                <div class="bg-white rounded-lg shadow mb-6 p-6">
                    @yield('header')
                </div>
            @endif

            <!-- Page Content -->
            <main>
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Initialize Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });
    </script>

    @stack('scripts')
</body>
</html>
