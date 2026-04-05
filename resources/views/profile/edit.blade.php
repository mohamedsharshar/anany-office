<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Support\SiteBranding::browserTitle(__('profile.profile_page_title')) }}</title>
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

<body class="font-sans bg-gray-50 text-gray-800">

    <x-navbar />

    <div class="min-h-screen pt-24 pb-12" x-data="{ activeTab: 'profile' }">
        <div class="container mx-auto px-4 max-w-6xl">

            <!-- Header -->
            <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ __('profile.profile_page_title') }}</h1>
                    <p class="text-gray-500 mt-1">{{ __('profile.profile_page_subtitle') }}</p>
                </div>
                <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-100">
                    <div
                        class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-lg">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900 leading-none">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ Auth::user()->email }}</p>
                        @if(Auth::user()->phone)
                            <p class="text-xs text-gray-500 mt-1" dir="ltr">{{ Auth::user()->phone }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">

                <!-- Sidebar / Tabs -->
                <div class="lg:w-1/4 shrink-0">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-28">
                        <nav class="flex flex-col p-2 space-y-1">
                            <button @click="activeTab = 'profile'"
                                :class="activeTab === 'profile' ? 'bg-blue-50 text-blue-700 font-bold shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-right w-full">
                                <i data-lucide="user" class="w-5 h-5"></i>
                                <span>{{ __('profile.account_info_title') }}</span>
                            </button>

                            <button @click="activeTab = 'security'"
                                :class="activeTab === 'security' ? 'bg-blue-50 text-blue-700 font-bold shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-right w-full">
                                <i data-lucide="lock" class="w-5 h-5"></i>
                                <span>{{ __('profile.update_password_title') }}</span>
                            </button>

                            <div class="h-px bg-gray-100 my-2"></div>

                            <button @click="activeTab = 'danger'"
                                :class="activeTab === 'danger' ? 'bg-red-50 text-red-700 font-bold shadow-sm' : 'text-gray-600 hover:bg-red-50 hover:text-red-700'"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-right w-full">
                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                                <span>{{ __('profile.delete_account_title') }}</span>
                            </button>
                        </nav>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="lg:w-3/4">

                    <!-- Profile Tab -->
                    <div x-show="activeTab === 'profile'" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4"
                        x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                                <div
                                    class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                                    <i data-lucide="id-card" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-gray-900">{{ __('profile.account_info_title') }}
                                    </h2>
                                    <p class="text-gray-500 text-sm">{{ __('profile.account_info_desc') }}</p>
                                </div>
                            </div>
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <!-- Security Tab -->
                    <div x-show="activeTab === 'security'" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4"
                        x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6" style="display: none;">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                                <div
                                    class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center text-orange-600">
                                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-gray-900">
                                        {{ __('profile.update_password_title') }}</h2>
                                    <p class="text-gray-500 text-sm">{{ __('profile.update_password_desc') }}</p>
                                </div>
                            </div>
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    <!-- Danger Tab -->
                    <div x-show="activeTab === 'danger'" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4"
                        x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6" style="display: none;">
                        <div class="bg-white rounded-2xl shadow-sm border border-red-100 p-8">
                            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-red-50">
                                <div
                                    class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center text-red-600">
                                    <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-gray-900">{{ __('profile.delete_account_title') }}
                                    </h2>
                                    <p class="text-gray-500 text-sm">{{ __('profile.delete_account_subtitle') }}</p>
                                </div>
                            </div>
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <x-footer />

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
