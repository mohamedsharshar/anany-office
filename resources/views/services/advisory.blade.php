<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('services.advisory.title') }} - {{ __('nav.app_name') }}</title>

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
            background-image: linear-gradient(rgba(37, 99, 235, 0.9), rgba(30, 58, 138, 0.85)), url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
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
                <i data-lucide="trending-up" class="w-12 h-12"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">{{ __('services.advisory.title') }}</h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">{{ __('services.advisory.hero_desc') }}</p>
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
                <span class="text-blue-600 font-medium">{{ __('services.advisory.title') }}</span>
            </div>
        </div>
    </div>

    <!-- Service Overview -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center mb-12">
                <span
                    class="text-blue-600 font-bold uppercase tracking-wider bg-blue-50 px-4 py-2 rounded-full text-sm">{{ __('services.advisory.overview_badge') }}</span>
                <h2 class="text-3xl font-bold text-gray-900 mt-6 mb-6">{{ __('services.advisory.overview_title') }}</h2>
                <p class="text-gray-600 text-lg leading-relaxed text-justify">
                    {{ __('services.advisory.overview_text') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Services List -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ __('services.advisory.services_title') }}</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">{{ __('services.advisory.services_desc') }}</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                <!-- Service 1 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="file-bar-chart"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.advisory.feasibility_studies') }}
                    </h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.advisory.feasibility_studies_desc') }}
                    </p>
                </div>

                <!-- Service 2 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="calculator"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.advisory.valuation') }}</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.advisory.valuation_desc') }}
                    </p>
                </div>

                <!-- Service 3 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="target"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.advisory.budgeting') }}</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.advisory.budgeting_desc') }}
                    </p>
                </div>

                <!-- Service 4 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="bar-chart-3"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.advisory.financial_analysis') }}
                    </h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.advisory.financial_analysis_desc') }}
                    </p>
                </div>

                <!-- Service 5 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="crystal-ball"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.advisory.forecasting') }}</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.advisory.forecasting_desc') }}
                    </p>
                </div>

                <!-- Service 6 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="alert-triangle"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.advisory.risk_management') }}</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.advisory.risk_management_desc') }}
                    </p>
                </div>

                <!-- Service 7 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="line-chart"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('services.advisory.economic_reports') }}</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.advisory.economic_reports_desc') }}
                    </p>
                </div>

                <!-- Service 8 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="banknote"
                            class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">
                        {{ __('services.advisory.financing_restructuring') }}</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('services.advisory.financing_restructuring_desc') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Advisory Areas -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ __('services.advisory.areas_title') }}</h2>
                    <p class="text-gray-600">{{ __('services.advisory.areas_desc') }}</p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div
                        class="flex items-start gap-4 p-6 bg-gradient-to-br from-blue-50 to-white rounded-xl border border-blue-100">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="pie-chart" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">
                                {{ __('services.advisory.strategic_planning') }}</h3>
                            <p class="text-gray-600 text-sm">{{ __('services.advisory.strategic_planning_desc') }}</p>
                        </div>
                    </div>

                    <div
                        class="flex items-start gap-4 p-6 bg-gradient-to-br from-blue-50 to-white rounded-xl border border-blue-100">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="wallet" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">
                                {{ __('services.advisory.working_capital') }}</h3>
                            <p class="text-gray-600 text-sm">{{ __('services.advisory.working_capital_desc') }}</p>
                        </div>
                    </div>

                    <div
                        class="flex items-start gap-4 p-6 bg-gradient-to-br from-blue-50 to-white rounded-xl border border-blue-100">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="trending-up" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">
                                {{ __('services.advisory.growth_strategies') }}</h3>
                            <p class="text-gray-600 text-sm">{{ __('services.advisory.growth_strategies_desc') }}</p>
                        </div>
                    </div>

                    <div
                        class="flex items-start gap-4 p-6 bg-gradient-to-br from-blue-50 to-white rounded-xl border border-blue-100">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="shield" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('services.advisory.profitability') }}
                            </h3>
                            <p class="text-gray-600 text-sm">{{ __('services.advisory.profitability_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Approach Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ __('services.advisory.approach_title') }}</h2>
                    <p class="text-gray-600">{{ __('services.advisory.approach_desc') }}</p>
                </div>

                <div class="grid md:grid-cols-4 gap-6">
                    <div
                        class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:shadow-md transition-shadow">
                        <div
                            class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                            1</div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ __('services.advisory.understanding') }}</h3>
                        <p class="text-gray-600 text-sm">{{ __('services.advisory.understanding_desc') }}</p>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:shadow-md transition-shadow">
                        <div
                            class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                            2</div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ __('services.advisory.analysis') }}</h3>
                        <p class="text-gray-600 text-sm">{{ __('services.advisory.analysis_desc') }}</p>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:shadow-md transition-shadow">
                        <div
                            class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                            3</div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ __('services.advisory.custom_solutions') }}</h3>
                        <p class="text-gray-600 text-sm">{{ __('services.advisory.custom_solutions_desc') }}</p>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:shadow-md transition-shadow">
                        <div
                            class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                            4</div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ __('services.advisory.ongoing_support') }}</h3>
                        <p class="text-gray-600 text-sm">{{ __('services.advisory.ongoing_support_desc') }}</p>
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
            <h2 class="text-3xl font-bold mb-4">{{ __('services.advisory.cta_title') }}</h2>
            <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">
                {{ __('services.advisory.cta_desc') }}
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#contact"
                    class="bg-white text-blue-900 px-8 py-3 rounded-lg font-bold hover:bg-blue-50 transition-colors inline-flex items-center gap-2">
                    <i data-lucide="phone" class="w-5 h-5"></i>
                    {{ __('services.advisory.cta_button') }}
                </a>
                <a href="#contact"
                    class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-white/10 transition-colors inline-flex items-center gap-2">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                    {{ __('services.advisory.cta_contact') }}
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