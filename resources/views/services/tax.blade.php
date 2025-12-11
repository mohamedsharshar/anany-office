<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('services.tax.title') }} - {{ __('nav.app_name') }}</title>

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
            background-image: linear-gradient(rgba(37, 99, 235, 0.9), rgba(30, 58, 138, 0.85)), url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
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
                <i data-lucide="receipt" class="w-12 h-12"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
                {{ __('services.tax.title') }}
                <span
                    class="block text-2xl md:text-3xl font-light text-blue-200 mt-2">{{ __('services.tax.subtitle') }}</span>
            </h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">{{ __('services.tax.hero_desc') }}</p>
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
                <span class="text-blue-600 font-medium">{{ __('services.tax.title') }}</span>
            </div>
        </div>
    </div>

    <!-- Service Overview -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center mb-12">
                <span
                    class="text-blue-600 font-bold uppercase tracking-wider bg-blue-50 px-4 py-2 rounded-full text-sm">{{ __('services.tax.overview_badge') }}</span>
                <h2 class="text-3xl font-bold text-gray-900 mt-6 mb-6">{{ __('services.tax.overview_title') }}</h2>
                <p class="text-gray-600 text-lg leading-relaxed text-justify">
                    {{ __('services.tax.overview_text') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Tax Compliance Process Flow (Replaces Grid) -->
    <section class="py-20 bg-gray-50 overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="text-center mb-20 relative">
                <span
                    class="text-blue-600 font-bold uppercase tracking-wider bg-blue-100 px-4 py-1 rounded-full text-sm">{{ __('services.tax.process_tile_badge') ?? 'Process' }}</span>
                <h2 class="text-4xl font-bold text-gray-900 mt-4 mb-4">{{ __('services.tax.process_title') }}</h2>
                <p class="text-gray-600 max-w-2xl mx-auto text-lg">{{ __('services.tax.process_desc') }}</p>
            </div>

            <div class="space-y-24 relative">
                <!-- Vertical Line for Desktop -->
                <div
                    class="hidden lg:block absolute left-1/2 top-0 bottom-0 w-0.5 bg-gradient-to-b from-blue-200 via-blue-400 to-blue-200 -translate-x-1/2 z-0">
                </div>

                <!-- Step 1 -->
                <div class="relative z-10 flex flex-col lg:flex-row items-center gap-10 lg:gap-20">
                    <div class="lg:w-1/2 lg:text-end order-2 lg:order-1">
                        <div
                            class="bg-white p-8 rounded-2xl shadow-lg border-r-4 border-blue-500 relative transform hover:-translate-y-2 transition-transform duration-300">
                            <div class="absolute -right-3 top-8 w-6 h-6 bg-blue-500 transform rotate-45"></div>
                            <div
                                class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6 text-blue-600">
                                <i data-lucide="search" class="w-8 h-8"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ __('services.tax.analysis') }}</h3>
                            <p class="text-gray-600 leading-relaxed">{{ __('services.tax.analysis_desc') ?? '' }}</p>
                        </div>
                    </div>
                    <div class="lg:w-1/2 flex justify-center lg:justify-start order-1 lg:order-2">
                        <div
                            class="w-12 h-12 bg-blue-600 rounded-full border-4 border-white shadow-xl flex items-center justify-center text-white font-bold text-xl relative z-10">
                            1</div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative z-10 flex flex-col lg:flex-row items-center gap-10 lg:gap-20">
                    <div class="lg:w-1/2 flex justify-center lg:justify-end order-1">
                        <div
                            class="w-12 h-12 bg-blue-600 rounded-full border-4 border-white shadow-xl flex items-center justify-center text-white font-bold text-xl relative z-10">
                            2</div>
                    </div>
                    <div class="lg:w-1/2 order-2">
                        <div
                            class="bg-white p-8 rounded-2xl shadow-lg border-l-4 border-green-500 relative transform hover:-translate-y-2 transition-transform duration-300">
                            <div class="absolute -left-3 top-8 w-6 h-6 bg-green-500 transform rotate-45"></div>
                            <div
                                class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-6 text-green-600">
                                <i data-lucide="lightbulb" class="w-8 h-8"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ __('services.tax.planning') }}</h3>
                            <p class="text-gray-600 leading-relaxed">{{ __('services.tax.planning_desc') ?? '' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative z-10 flex flex-col lg:flex-row items-center gap-10 lg:gap-20">
                    <div class="lg:w-1/2 lg:text-end order-2 lg:order-1">
                        <div
                            class="bg-white p-8 rounded-2xl shadow-lg border-r-4 border-red-500 relative transform hover:-translate-y-2 transition-transform duration-300">
                            <div class="absolute -right-3 top-8 w-6 h-6 bg-red-500 transform rotate-45"></div>
                            <div
                                class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-6 text-red-600">
                                <i data-lucide="file-check" class="w-8 h-8"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ __('services.tax.filing') }}</h3>
                            <p class="text-gray-600 leading-relaxed">{{ __('services.tax.filing_desc') ?? '' }}</p>
                        </div>
                    </div>
                    <div class="lg:w-1/2 flex justify-center lg:justify-start order-1 lg:order-2">
                        <div
                            class="w-12 h-12 bg-blue-600 rounded-full border-4 border-white shadow-xl flex items-center justify-center text-white font-bold text-xl relative z-10">
                            3</div>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="relative z-10 flex flex-col lg:flex-row items-center gap-10 lg:gap-20">
                    <div class="lg:w-1/2 flex justify-center lg:justify-end order-1">
                        <div
                            class="w-12 h-12 bg-blue-600 rounded-full border-4 border-white shadow-xl flex items-center justify-center text-white font-bold text-xl relative z-10">
                            4</div>
                    </div>
                    <div class="lg:w-1/2 order-2">
                        <div
                            class="bg-white p-8 rounded-2xl shadow-lg border-l-4 border-indigo-500 relative transform hover:-translate-y-2 transition-transform duration-300">
                            <div class="absolute -left-3 top-8 w-6 h-6 bg-indigo-500 transform rotate-45"></div>
                            <div
                                class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mb-6 text-indigo-600">
                                <i data-lucide="shield" class="w-8 h-8"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ __('services.tax.defense') }}</h3>
                            <p class="text-gray-600 leading-relaxed">{{ __('services.tax.defense_desc') ?? '' }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Tax Types Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ __('services.tax.services_title') }}</h2>
                    <p class="text-gray-600">{{ __('services.tax.services_desc') }}</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        class="flex items-start gap-4 p-6 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition-shadow">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="percent" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('services.tax.vat') }}</h3>
                            <p class="text-gray-600 text-sm">{{ __('services.tax.vat_desc') }}</p>
                        </div>
                    </div>

                    <div
                        class="flex items-start gap-4 p-6 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition-shadow">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="briefcase" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('services.tax.income_tax') }}</h3>
                            <p class="text-gray-600 text-sm">{{ __('services.tax.income_tax_desc') }}</p>
                        </div>
                    </div>

                    <div
                        class="flex items-start gap-4 p-6 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition-shadow">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="users" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('services.tax.withholding_tax') }}
                            </h3>
                            <p class="text-gray-600 text-sm">{{ __('services.tax.withholding_tax_desc') }}</p>
                        </div>
                    </div>

                    <div
                        class="flex items-start gap-4 p-6 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition-shadow">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="stamp" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('services.tax.stamp_duty') }}</h3>
                            <p class="text-gray-600 text-sm">{{ __('services.tax.stamp_duty_desc') }}</p>
                        </div>
                    </div>

                    <div
                        class="flex items-start gap-4 p-6 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition-shadow">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="home" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('services.tax.property_tax') }}</h3>
                            <p class="text-gray-600 text-sm">{{ __('services.tax.property_tax_desc') }}</p>
                        </div>
                    </div>

                    <div
                        class="flex items-start gap-4 p-6 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition-shadow">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="globe" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('services.tax.international_tax') }}
                            </h3>
                            <p class="text-gray-600 text-sm">{{ __('services.tax.international_tax_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ __('services.tax.why_us_title') }}</h2>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div
                        class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:border-blue-200 transition-colors">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="award" class="w-8 h-8 text-blue-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('services.tax.experience_years') }}</h3>
                        <p class="text-gray-600 text-sm">{{ __('services.tax.experience_years_desc') }}</p>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:border-blue-200 transition-colors">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="shield-check" class="w-8 h-8 text-blue-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('services.tax.success_rate') }}</h3>
                        <p class="text-gray-600 text-sm">{{ __('services.tax.success_rate_desc') }}</p>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:border-blue-200 transition-colors">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="clock" class="w-8 h-8 text-blue-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('services.tax.fast_response') }}</h3>
                        <p class="text-gray-600 text-sm">{{ __('services.tax.fast_response_desc') }}</p>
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
            <h2 class="text-3xl font-bold mb-4">{{ __('services.tax.cta_title') }}</h2>
            <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">
                {{ __('services.tax.cta_desc') }}
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#contact"
                    class="bg-white text-blue-900 px-8 py-3 rounded-lg font-bold hover:bg-blue-50 transition-colors inline-flex items-center gap-2">
                    <i data-lucide="phone" class="w-5 h-5"></i>
                    {{ __('services.tax.cta_contact') }}
                </a>
                <a href="#contact"
                    class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-white/10 transition-colors inline-flex items-center gap-2">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                    {{ __('services.tax.cta_button') }}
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