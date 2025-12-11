<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('services.corporate.title') }} - {{ __('nav.app_name') }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts (Cairo for Arabic) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                    },
                    colors: {
                        blue: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        .service-header-bg {
            background-image: linear-gradient(rgba(37, 99, 235, 0.9), rgba(30, 58, 138, 0.85)), url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
    </style>
</head>

<body class="font-sans text-gray-800 bg-gray-50">

    <!-- Navbar Component -->
    <x-navbar />

    <!-- Page Header -->
    <header class="service-header-bg h-[45vh] min-h-[350px] flex items-center justify-center relative">
        <div class="container mx-auto px-4 text-center text-white z-10">
            <div
                class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl mb-6">
                <i data-lucide="building-2" class="w-12 h-12"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">{{ __('services.corporate.title') }}</h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">{{ __('services.corporate.hero_desc') }}</p>
        </div>
    </header>

    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-200 py-4">
        <div class="container mx-auto px-4">
            <div class="flex items-center gap-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">{{ __('nav.home') }}</a>
                <i data-lucide="{{ app()->getLocale() == 'ar' ? 'chevron-left' : 'chevron-right' }}"
                    class="w-4 h-4"></i>
                <span>{{ __('nav.services') }}</span>
                <i data-lucide="{{ app()->getLocale() == 'ar' ? 'chevron-left' : 'chevron-right' }}"
                    class="w-4 h-4"></i>
                <span class="text-blue-600 font-medium">{{ __('services.corporate.title') }}</span>
            </div>
        </div>
    </div>

    <!-- Service Overview -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center mb-12">
                <span
                    class="text-blue-600 font-bold uppercase tracking-wider bg-blue-50 px-4 py-2 rounded-full text-sm">{{ __('services.corporate.overview_badge') }}</span>
                <h2 class="text-3xl font-bold text-gray-900 mt-6 mb-6">{{ __('services.corporate.overview_title') }}
                </h2>
                <p class="text-gray-600 text-lg leading-relaxed text-justify">
                    {{ __('services.corporate.overview_text') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Services List -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ __('services.corporate.services_title') }}</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">{{ __('services.corporate.services_desc') }}</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                <!-- Service 1 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="rocket"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.corporate.formation') }}</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.corporate.formation_desc') }}
                    </p>
                </div>

                <!-- Service 2 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="file-signature"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.corporate.contracts') }}</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.corporate.contracts_desc') }}
                    </p>
                </div>

                <!-- Service 3 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="clipboard-check"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.corporate.licensing') }}</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.corporate.licensing_desc') }}
                    </p>
                </div>

                <!-- Service 4 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="play-circle"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.corporate.startup') }}</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.corporate.startup_desc') }}
                    </p>
                </div>

                <!-- Service 5 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="git-merge"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.corporate.mergers') }}</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.corporate.mergers_desc') }}
                    </p>
                </div>

                <!-- Service 6 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="search-check"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.corporate.due_diligence') }}</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.corporate.due_diligence_desc') }}
                    </p>
                </div>

                <!-- Service 7 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="refresh-ccw"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">
                        {{ __('services.corporate.financial_restructuring') }}</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.corporate.financial_restructuring_desc') }}
                    </p>
                </div>

                <!-- Service 8 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="sitemap"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.corporate.admin_restructuring') }}
                    </h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.corporate.admin_restructuring_desc') }}
                    </p>
                </div>

                <!-- Service 9 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="share-2"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.corporate.ownership_transfer') }}
                    </h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.corporate.ownership_transfer_desc') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Company Types -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ __('services.corporate.types_title') }}</h2>
                    <p class="text-gray-600">{{ __('services.corporate.types_desc') }}</p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="building" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">
                                    {{ __('services.corporate.joint_stock') }}</h3>
                                <p class="text-gray-600 text-sm">{{ __('services.corporate.joint_stock_desc') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="users-2" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">
                                    {{ __('services.corporate.limited_liability') }}</h3>
                                <p class="text-gray-600 text-sm">{{ __('services.corporate.limited_liability_desc') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="user" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">
                                    {{ __('services.corporate.one_person') }}</h3>
                                <p class="text-gray-600 text-sm">{{ __('services.corporate.one_person_desc') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="handshake" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">
                                    {{ __('services.corporate.partnerships') }}</h3>
                                <p class="text-gray-600 text-sm">{{ __('services.corporate.partnerships_desc') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Steps -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ __('services.corporate.process_title') }}</h2>
                    <p class="text-gray-600">{{ __('services.corporate.process_desc') }}</p>
                </div>

                <div class="grid md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div
                            class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                            1</div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ __('services.corporate.step_1') }}</h3>
                        <p class="text-gray-600 text-sm">{{ __('services.corporate.step_1_desc') }}</p>
                    </div>

                    <div class="text-center">
                        <div
                            class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                            2</div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ __('services.corporate.step_2') }}</h3>
                        <p class="text-gray-600 text-sm">{{ __('services.corporate.step_2_desc') }}</p>
                    </div>

                    <div class="text-center">
                        <div
                            class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                            3</div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ __('services.corporate.step_3') }}</h3>
                        <p class="text-gray-600 text-sm">{{ __('services.corporate.step_3_desc') }}</p>
                    </div>

                    <div class="text-center">
                        <div
                            class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                            4</div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ __('services.corporate.step_4') }}</h3>
                        <p class="text-gray-600 text-sm">{{ __('services.corporate.step_4_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="grid-pattern" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid-pattern)" />
            </svg>
        </div>

        <div class="container mx-auto px-4 text-center relative z-10">
            <h2 class="text-3xl font-bold mb-4">{{ __('services.corporate.cta_title') }}</h2>
            <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">
                {{ __('services.corporate.cta_desc') }}
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#contact"
                    class="bg-white text-blue-900 px-8 py-3 rounded-lg font-bold hover:bg-blue-50 transition-colors inline-flex items-center gap-2">
                    <i data-lucide="phone" class="w-5 h-5"></i>
                    {{ __('services.corporate.cta_button') }}
                </a>
                <a href="#contact"
                    class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-white/10 transition-colors inline-flex items-center gap-2">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                    {{ __('services.corporate.cta_contact') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Footer Component -->
    <x-footer />

    <!-- Scripts -->
    <script>
        lucide.createIcons();
    </script>
</body>

</html>