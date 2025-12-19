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

                <!-- Right: Notifications + User Dropdown -->
                <div class="flex items-center gap-4">
                    <!-- Notifications Dropdown -->
                    <div class="relative" x-data="{ notifOpen: false, messages: [], unreadCount: 0 }" x-init="
                        fetch('{{ route('admin.messages.latest') }}')
                            .then(r => r.json())
                            .then(data => { messages = data.messages; unreadCount = data.count; });
                        setInterval(() => {
                            fetch('{{ route('admin.messages.latest') }}')
                                .then(r => r.json())
                                .then(data => { messages = data.messages; unreadCount = data.count; });
                        }, 30000);
                    ">
                        <button @click="notifOpen = !notifOpen" type="button" class="relative p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <i data-lucide="bell" class="w-6 h-6"></i>
                            <span x-show="unreadCount > 0" x-text="unreadCount" x-cloak class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold"></span>
                        </button>
                        
                        <!-- Notifications Panel -->
                        <div x-show="notifOpen" @click.away="notifOpen = false" x-cloak
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform scale-95"
                            x-transition:enter-end="opacity-100 transform scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 transform scale-100"
                            x-transition:leave-end="opacity-0 transform scale-95"
                            class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-12 w-80 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden z-[100]">
                            <div class="px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 flex items-center justify-between">
                                <h3 class="font-semibold text-white">{{ __('admin.notifications') }}</h3>
                                <button @click="
                                    fetch('{{ route('admin.messages.mark-all-read') }}', {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                                    }).then(() => { messages = []; unreadCount = 0; });
                                " x-show="unreadCount > 0" class="text-xs text-blue-100 hover:text-white">
                                    {{ __('admin.mark_all_read') }}
                                </button>
                            </div>
                            <div class="max-h-80 overflow-y-auto">
                                <template x-if="messages.length === 0">
                                    <div class="p-6 text-center text-gray-500">
                                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                        </svg>
                                        <p class="text-sm">{{ __('admin.no_new_messages') }}</p>
                                    </div>
                                </template>
                                <template x-for="msg in messages" :key="msg.message_type + '-' + msg.id">
                                    <a :href="`{{ url('admin/messages') }}/${msg.message_type}/${msg.id}`" 
                                        class="block px-4 py-3 hover:bg-blue-50 border-b border-gray-100 transition-colors">
                                        <div class="flex items-start gap-3">
                                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0"
                                                :class="{
                                                    'bg-purple-100 text-purple-600': msg.message_type === 'contact',
                                                    'bg-green-100 text-green-600': msg.message_type === 'quote',
                                                    'bg-amber-100 text-amber-600': msg.message_type === 'investment'
                                                }">
                                                <span x-text="msg.name.charAt(0).toUpperCase()"></span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="font-semibold text-gray-900 text-sm truncate" x-text="msg.name"></p>
                                                <p class="text-xs text-gray-500 truncate" x-text="msg.email"></p>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <span class="text-xs px-2 py-0.5 rounded-full font-medium"
                                                        :class="{
                                                            'bg-purple-100 text-purple-700': msg.message_type === 'contact',
                                                            'bg-green-100 text-green-700': msg.message_type === 'quote',
                                                            'bg-amber-100 text-amber-700': msg.message_type === 'investment'
                                                        }"
                                                        x-text="msg.message_type === 'contact' ? '{{ __('admin.contact') }}' : (msg.message_type === 'quote' ? '{{ __('admin.quote') }}' : '{{ __('admin.investment') }}')">
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </template>
                            </div>
                            <a href="{{ route('admin.messages.index') }}" class="block px-4 py-3 text-center text-sm font-medium text-blue-600 hover:bg-blue-50 border-t border-gray-200 transition-colors">
                                {{ __('admin.view_all_messages') }}
                            </a>
                        </div>
                    </div>

                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ dropdownOpen: false }">
                        <button @click="dropdownOpen = !dropdownOpen" type="button" class="flex text-sm bg-gray-200 rounded-full focus:ring-4 focus:ring-gray-300">
                            <span class="sr-only">{{ __('admin.open_user_menu') }}</span>
                            <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        </button>
                        <!-- Dropdown menu -->
                        <div x-show="dropdownOpen" @click.away="dropdownOpen = false" x-cloak 
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform scale-95"
                            x-transition:enter-end="opacity-100 transform scale-100"
                            class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-12 z-[100] w-48 text-base list-none bg-white divide-y divide-gray-100 rounded-xl shadow-lg border border-gray-200">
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
                    <a href="{{ route('admin.messages.index') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.messages.*') ? 'bg-blue-50 text-blue-700' : '' }}">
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
