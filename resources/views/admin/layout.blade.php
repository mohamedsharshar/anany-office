<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ \App\Support\SiteBranding::pageTitle(trim($__env->yieldContent('title', __('admin.dashboard')))) }}</title>
    <link rel="icon" href="{{ \App\Support\SiteBranding::faviconUrl() }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ \App\Support\SiteBranding::logoUrl() }}">

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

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
        /* Smooth transitions */
        .sidebar-transition { transition: transform 0.3s ease-in-out; }
    </style>

    @stack('styles')
</head>
<body class="font-sans bg-gray-100 antialiased" x-data="adminLayout()">

    <!-- Admin Navbar -->
    <nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200">
        <div class="px-3 py-3 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">
                <!-- Left: Toggle + Logo -->
                <div class="flex items-center justify-start rtl:justify-end">
                    <button @click="sidebarOpen = !sidebarOpen" type="button" class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg lg:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
                        <span class="sr-only">{{ __('admin.open_menu') }}</span>
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="flex {{ app()->getLocale() == 'ar' ? 'mr-4 md:mr-6' : 'ml-4 md:ml-6' }}">
                        <div class="flex items-center gap-2">
                            <x-site-logo class="h-9 w-9 rounded-lg bg-black p-1 shadow-sm" />
                            <span class="self-center text-xl font-semibold sm:text-2xl whitespace-nowrap text-gray-900 hidden sm:block">{{ \App\Support\SiteBranding::shortName() }}</span>
                        </div>
                    </a>
                </div>

                <!-- Right: Language + Notifications + User -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Language Switcher -->
                    <a href="{{ route('locale', app()->getLocale() == 'ar' ? 'en' : 'ar') }}" 
                        class="flex items-center gap-1 sm:gap-2 px-2 sm:px-3 py-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors"
                        title="{{ app()->getLocale() == 'ar' ? 'English' : 'العربية' }}">
                        <i data-lucide="languages" class="w-5 h-5"></i>
                        <span class="text-sm font-medium hidden sm:inline">{{ app()->getLocale() == 'ar' ? 'EN' : 'ع' }}</span>
                    </a>

                    <!-- Notifications -->
                    <div class="relative">
                        <button @click="notifOpen = !notifOpen; if(notifOpen) fetchNotifications()" type="button" class="relative p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <i data-lucide="bell" class="w-6 h-6"></i>
                            <span x-show="unreadCount > 0" x-text="unreadCount > 9 ? '9+' : unreadCount" x-cloak class="absolute -top-1 -right-1 min-w-[20px] h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold px-1"></span>
                        </button>
                        
                        <!-- Notifications Panel -->
                        <div x-show="notifOpen" @click.away="notifOpen = false" x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-12 w-80 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden z-[100]">
                            <div class="px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 flex items-center justify-between">
                                <h3 class="font-semibold text-white">{{ __('admin.notifications') }}</h3>
                                <button @click="markAllRead()" x-show="unreadCount > 0" class="text-xs text-blue-100 hover:text-white">
                                    {{ __('admin.mark_all_read') }}
                                </button>
                            </div>
                            <div class="max-h-72 overflow-y-auto">
                                <template x-if="!loading && messages.length === 0">
                                    <div class="p-6 text-center text-gray-500">
                                        <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                        </svg>
                                        <p class="text-sm">{{ __('admin.no_new_messages') }}</p>
                                    </div>
                                </template>
                                <template x-if="loading">
                                    <div class="p-6 text-center">
                                        <div class="w-6 h-6 border-2 border-blue-600 border-t-transparent rounded-full animate-spin mx-auto"></div>
                                    </div>
                                </template>
                                <template x-for="msg in messages" :key="msg.message_type + '-' + msg.id">
                                    <a :href="`{{ url('admin/messages') }}/${msg.message_type}/${msg.id}`" 
                                        class="block px-4 py-3 hover:bg-blue-50 border-b border-gray-100 transition-colors">
                                        <div class="flex items-start gap-3">
                                            <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0"
                                                :class="getTypeClass(msg.message_type)">
                                                <span x-text="msg.name.charAt(0).toUpperCase()"></span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="font-semibold text-gray-900 text-sm truncate" x-text="msg.name"></p>
                                                <p class="text-xs text-gray-500 truncate" x-text="msg.email"></p>
                                                <span class="text-xs px-2 py-0.5 rounded-full font-medium mt-1 inline-block"
                                                    :class="getBadgeClass(msg.message_type)"
                                                    x-text="getTypeLabel(msg.message_type)">
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                </template>
                            </div>
                            <a href="{{ route('admin.messages.index') }}" class="block px-4 py-3 text-center text-sm font-medium text-blue-600 hover:bg-blue-50 border-t border-gray-200">
                                {{ __('admin.view_all_messages') }}
                            </a>
                        </div>
                    </div>

                    <!-- User Dropdown -->
                    <div class="relative">
                        <button @click="userOpen = !userOpen" type="button" class="flex text-sm rounded-full focus:ring-4 focus:ring-gray-300">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                                {{ mb_substr(Auth::user()->name, 0, 1) }}
                            </div>
                        </button>
                        <div x-show="userOpen" @click.away="userOpen = false" x-cloak 
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-12 z-[100] w-48 bg-white divide-y divide-gray-100 rounded-xl shadow-lg border border-gray-200">
                            <div class="px-4 py-3">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <ul class="py-1">
                                <li>
                                    <a href="{{ route('home') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i data-lucide="home" class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                                        {{ __('admin.home_page') }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i data-lucide="user" class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                                        {{ __('admin.profile') }}
                                    </a>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                            <i data-lucide="log-out" class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                                            {{ __('admin.logout') }}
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
    <aside :class="sidebarOpen ? 'translate-x-0' : '{{ app()->getLocale() == 'ar' ? 'translate-x-full' : '-translate-x-full' }}'" 
        class="sidebar-transition fixed top-0 {{ app()->getLocale() == 'ar' ? 'right-0 border-l' : 'left-0 border-r' }} z-40 w-64 h-screen pt-20 bg-white border-gray-200 lg:translate-x-0">
        <div class="h-full px-3 pb-4 overflow-y-auto">
            <ul class="space-y-2 font-medium">
                @php
                    $menuItems = [
                        ['route' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'label' => __('admin.dashboard'), 'match' => 'admin.dashboard'],
                        ['route' => 'admin.users.index', 'icon' => 'users', 'label' => __('admin.user_management'), 'match' => 'admin.users.*'],
                        ['route' => 'admin.services.index', 'icon' => 'briefcase', 'label' => __('admin.services'), 'match' => 'admin.services.*'],
                        ['route' => 'admin.industries.index', 'icon' => 'building-2', 'label' => __('admin.industries'), 'match' => 'admin.industries.*'],
                        ['route' => 'admin.achievements.index', 'icon' => 'trophy', 'label' => __('admin.achievements'), 'match' => 'admin.achievements.*'],
                        ['route' => 'admin.knowledge-center.index', 'icon' => 'book-open', 'label' => __('admin.knowledge_center'), 'match' => 'admin.knowledge-center.*'],
                        ['route' => 'admin.faqs.index', 'icon' => 'help-circle', 'label' => __('admin.faqs'), 'match' => 'admin.faqs.*'],
                        ['route' => 'admin.messages.index', 'icon' => 'mail', 'label' => __('admin.messages'), 'match' => 'admin.messages.*'],
                        ['route' => 'admin.reports.index', 'icon' => 'file-bar-chart', 'label' => __('admin.reports'), 'match' => 'admin.reports.*'],
                        ['route' => 'admin.settings', 'icon' => 'settings', 'label' => __('admin.settings'), 'match' => 'admin.settings'],
                    ];
                @endphp
                @foreach($menuItems as $item)
                <li>
                    <a href="{{ route($item['route']) }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 {{ request()->routeIs($item['match']) ? 'bg-blue-50 text-blue-700' : '' }}">
                        <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5"></i>
                        <span class="{{ app()->getLocale() == 'ar' ? 'mr-3' : 'ml-3' }}">{{ $item['label'] }}</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </aside>

    <!-- Overlay -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak 
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        class="bg-gray-900/50 fixed inset-0 z-30 lg:hidden"></div>

    <!-- Main Content -->
    <div class="p-4 {{ app()->getLocale() == 'ar' ? 'lg:mr-64' : 'lg:ml-64' }}">
        <div class="p-4 mt-14">
            @hasSection('header')
                <div class="bg-white rounded-lg shadow mb-6 p-6">
                    @yield('header')
                </div>
            @endif
            <main>
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div x-show="toast.show" x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed bottom-4 {{ app()->getLocale() == 'ar' ? 'left-4' : 'right-4' }} z-[300]">
        <div class="flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg"
            :class="toast.type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'">
            <i :data-lucide="toast.type === 'success' ? 'check-circle' : 'x-circle'" class="w-5 h-5"></i>
            <span x-text="toast.message"></span>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div x-show="confirmModal.show" x-cloak class="fixed inset-0 z-[200] overflow-y-auto"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-900/60" @click="confirmModal.show = false"></div>
            <div x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100"
                class="relative w-full max-w-md p-6 bg-white rounded-2xl shadow-2xl">
                <div class="flex items-center justify-center w-14 h-14 mx-auto mb-4 rounded-full bg-red-100">
                    <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 text-center mb-2" x-text="confirmModal.title"></h3>
                <p class="text-gray-600 text-center mb-6" x-text="confirmModal.message"></p>
                <div class="flex items-center justify-center gap-3">
                    <button @click="closeConfirmModal()" class="px-5 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl font-medium">
                        {{ __('admin.cancel') }}
                    </button>
                    <button @click="confirmAction()" class="px-5 py-2.5 text-white bg-red-600 hover:bg-red-700 rounded-xl font-medium">
                        {{ __('admin.delete') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js - load before use -->
    <script src="https://unpkg.com/alpinejs@3.13.3/dist/cdn.min.js" defer></script>

    <script>
        // Global state for confirmation modal
        window.confirmModalState = {
            show: false,
            title: '',
            message: '',
            formToSubmit: null
        };

        function adminLayout() {
            return {
                sidebarOpen: false,
                notifOpen: false,
                userOpen: false,
                messages: [],
                unreadCount: {{ \App\Models\ContactSubmission::unread()->count() + \App\Models\QuoteRequest::unread()->count() + \App\Models\InvestmentRequest::unread()->count() }},
                loading: false,
                toast: { show: false, message: '', type: 'success' },
                confirmModal: window.confirmModalState,
                pollingInterval: null,
                
                init() {
                    // Make this instance globally accessible
                    window.adminApp = this;
                    
                    // Initialize icons first
                    this.$nextTick(() => {
                        if (typeof lucide !== 'undefined') lucide.createIcons();
                    });
                    
                    // Start polling after a short delay to ensure everything is ready
                    setTimeout(() => {
                        this.startPolling();
                    }, 1000);
                },
                
                startPolling() {
                    // Clear any existing interval
                    if (this.pollingInterval) {
                        clearInterval(this.pollingInterval);
                    }
                    
                    // Poll for unread count every 5 seconds (more responsive)
                    this.pollingInterval = setInterval(() => {
                        this.fetchUnreadCount();
                    }, 5000);
                },
                
                async fetchUnreadCount() {
                    try {
                        const res = await fetch('{{ route('admin.messages.unread-count') }}', {
                            headers: { 
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            credentials: 'same-origin'
                        });
                        
                        if (!res.ok) {
                            console.error('Unread count fetch failed:', res.status);
                            return;
                        }
                        
                        const data = await res.json();
                        const newCount = data.count || 0;
                        
                        // Show notification if count increased
                        if (newCount > this.unreadCount) {
                            this.showToast('{{ __("admin.new_message_received") }}', 'success');
                            // Play notification sound (optional)
                            // this.playNotificationSound();
                        }
                        
                        this.unreadCount = newCount;
                    } catch (e) {
                        console.error('Unread count fetch error:', e);
                    }
                },
                
                async fetchNotifications() {
                    if (this.loading) return;
                    this.loading = true;
                    try {
                        const res = await fetch('{{ route('admin.messages.latest') }}', {
                            headers: { 'Accept': 'application/json' }
                        });
                        const data = await res.json();
                        this.messages = data.messages || [];
                        this.unreadCount = data.count || 0;
                    } catch (e) {
                        console.error('Notification fetch error:', e);
                    }
                    this.loading = false;
                },
                
                async markAllRead() {
                    try {
                        await fetch('{{ route('admin.messages.mark-all-read') }}', {
                            method: 'POST',
                            headers: { 
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        });
                        this.messages = [];
                        this.unreadCount = 0;
                        this.showToast('{{ __("admin.all_marked_read") }}', 'success');
                    } catch (e) {
                        console.error('Mark all read error:', e);
                    }
                },
                
                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3000);
                    this.$nextTick(() => {
                        if (typeof lucide !== 'undefined') lucide.createIcons();
                    });
                },
                
                openConfirmModal(title, message, form) {
                    this.confirmModal.title = title;
                    this.confirmModal.message = message;
                    this.confirmModal.formToSubmit = form;
                    this.confirmModal.show = true;
                },
                
                closeConfirmModal() {
                    this.confirmModal.show = false;
                    this.confirmModal.formToSubmit = null;
                },
                
                confirmAction() {
                    if (this.confirmModal.formToSubmit) {
                        this.confirmModal.formToSubmit.submit();
                    }
                    this.closeConfirmModal();
                },
                
                getTypeClass(type) {
                    const classes = {
                        'contact': 'bg-purple-100 text-purple-600',
                        'quote': 'bg-green-100 text-green-600',
                        'investment': 'bg-amber-100 text-amber-600'
                    };
                    return classes[type] || 'bg-gray-100 text-gray-600';
                },
                
                getBadgeClass(type) {
                    const classes = {
                        'contact': 'bg-purple-100 text-purple-700',
                        'quote': 'bg-green-100 text-green-700',
                        'investment': 'bg-amber-100 text-amber-700'
                    };
                    return classes[type] || 'bg-gray-100 text-gray-700';
                },
                
                getTypeLabel(type) {
                    const labels = {
                        'contact': '{{ __("admin.contact") }}',
                        'quote': '{{ __("admin.quote") }}',
                        'investment': '{{ __("admin.investment") }}'
                    };
                    return labels[type] || type;
                }
            }
        }

        // Initialize Lucide icons on DOM ready
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });

        // Handle form confirmations - wait for Alpine to be ready
        document.addEventListener('alpine:init', () => {
            // Form confirmation handler
            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (form.hasAttribute('data-confirm') && window.adminApp) {
                    e.preventDefault();
                    window.adminApp.openConfirmModal(
                        form.getAttribute('data-confirm-title') || '{{ __("admin.confirm_delete") }}',
                        form.getAttribute('data-confirm') || '{{ __("admin.are_you_sure") }}',
                        form
                    );
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
