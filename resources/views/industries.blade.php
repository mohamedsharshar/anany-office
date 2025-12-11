<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('industries.title') }} - {{ __('nav.app_name') }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts (Cairo) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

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
        .industry-card {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .industry-card:hover {
            transform: translateY(-5px);
        }

        .industry-card:hover .industry-content {
            transform: translateY(0);
        }

        /* Blue-900 based overlay */
        .industry-overlay {
            background: linear-gradient(to top, rgba(30, 58, 138, 0.95) 0%, rgba(30, 58, 138, 0.6) 50%, rgba(30, 58, 138, 0.3) 100%);
            transition: all 0.5s ease;
        }

        .industry-card:hover .industry-overlay {
            background: linear-gradient(to top, rgba(30, 58, 138, 0.98) 0%, rgba(30, 58, 138, 0.8) 100%);
        }

        .industry-bg-img {
            transition: transform 0.7s ease;
        }

        .industry-card:hover .industry-bg-img {
            transform: scale(1.1);
        }
    </style>
</head>

<body class="font-sans bg-gray-50 text-gray-800">

    <x-navbar />

    <!-- Modern Dark Hero Section -->
    <div class="relative bg-blue-900 text-white min-h-[50vh] flex items-center overflow-hidden pt-20">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80"
                alt="Industries Background" class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-blue-900/80 to-transparent"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-200 text-sm mb-6 backdrop-blur-sm">
                    <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                    <span>{{ __('industries.subtitle') }}</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight">
                    {{ __('industries.title') }}
                </h1>
                <p class="text-xl text-blue-100 leading-relaxed border-s-4 border-blue-500 ps-6">
                    {{ __('industries.hero_desc') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="py-20">
        <div class="container mx-auto px-4">

            <!-- Grid Layout with Image Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- 1. Industrial (Factory) -->
                <div
                    class="industry-card group relative h-[400px] rounded-2xl overflow-hidden shadow-xl cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        class="industry-bg-img absolute inset-0 w-full h-full object-cover" alt="Industrial">
                    <div class="industry-overlay absolute inset-0 flex flex-col justify-end p-8">
                        <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mb-4 text-white shadow-lg border border-blue-400/30">
                                <i data-lucide="factory" class="w-6 h-6"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-2">{{ __('industries.industrial') }}</h3>
                            <p
                                class="text-blue-100 text-sm leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100 line-clamp-3">
                                {{ __('industries.industrial_desc') }}
                            </p>
                            <span
                                class="inline-flex items-center gap-2 text-blue-300 text-sm font-bold mt-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">
                                {{ __('industries.cta_button') }} <i data-lucide="arrow-left"
                                    class="w-4 h-4 rtl:rotate-180"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- 2. Commercial (Shopping) -->
                <div
                    class="industry-card group relative h-[400px] rounded-2xl overflow-hidden shadow-xl cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        class="industry-bg-img absolute inset-0 w-full h-full object-cover" alt="Commercial">
                    <div class="industry-overlay absolute inset-0 flex flex-col justify-end p-8">
                        <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mb-4 text-white shadow-lg border border-blue-400/30">
                                <i data-lucide="shopping-bag" class="w-6 h-6"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-2">{{ __('industries.commercial') }}</h3>
                            <p
                                class="text-blue-100 text-sm leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100 line-clamp-3">
                                {{ __('industries.commercial_desc') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 3. Construction (Hard Hat) -->
                <div
                    class="industry-card group relative h-[400px] rounded-2xl overflow-hidden shadow-xl cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        class="industry-bg-img absolute inset-0 w-full h-full object-cover" alt="Construction">
                    <div class="industry-overlay absolute inset-0 flex flex-col justify-end p-8">
                        <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mb-4 text-white shadow-lg border border-blue-400/30">
                                <i data-lucide="hard-hat" class="w-6 h-6"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-2">{{ __('industries.construction') }}</h3>
                            <p
                                class="text-blue-100 text-sm leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100 line-clamp-3">
                                {{ __('industries.construction_desc') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- SPECIAL SECTION: Startups & SMEs (Full Width Row) -->
                <div class="md:col-span-2 lg:col-span-3 my-8">
                    <div
                        class="bg-gradient-to-r from-blue-800 to-blue-900 rounded-3xl p-8 md:p-12 relative overflow-hidden shadow-2xl border border-blue-700">
                        <div
                            class="absolute top-0 right-0 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl -mr-20 -mt-20">
                        </div>
                        <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
                            <div
                                class="w-20 h-20 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-sm text-blue-200 flex-shrink-0">
                                <i data-lucide="rocket" class="w-10 h-10"></i>
                            </div>
                            <div class="flex-1 text-center md:text-right">
                                <h3 class="text-3xl font-bold text-white mb-3">{{ __('industries.startups') }} &
                                    {{ __('industries.smes') }}</h3>
                                <p class="text-blue-100 text-lg mb-2">{{ __('industries.smes_desc') }}</p>
                                <p class="text-blue-300 text-sm">{{ __('industries.startups_desc') }}</p>
                            </div>
                            <a href="#contact"
                                class="bg-blue-600 hover:bg-blue-500 text-white font-bold px-8 py-3 rounded-xl transition-colors shadow-lg shadow-blue-500/20 whitespace-nowrap">
                                {{ __('industries.cta_button') }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 4. Technology -->
                <div
                    class="industry-card group relative h-[350px] rounded-2xl overflow-hidden shadow-xl cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        class="industry-bg-img absolute inset-0 w-full h-full object-cover" alt="Technology">
                    <div class="industry-overlay absolute inset-0 flex flex-col justify-end p-8">
                        <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mb-4 text-white shadow-lg border border-blue-400/30">
                                <i data-lucide="cpu" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">{{ __('industries.technology') }}</h3>
                            <p
                                class="text-blue-100 text-xs leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                {{ __('industries.technology_desc') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 5. Healthcare -->
                <div
                    class="industry-card group relative h-[350px] rounded-2xl overflow-hidden shadow-xl cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1538108149393-fbbd81895907?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        class="industry-bg-img absolute inset-0 w-full h-full object-cover" alt="Healthcare">
                    <div class="industry-overlay absolute inset-0 flex flex-col justify-end p-8">
                        <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mb-4 text-white shadow-lg border border-blue-400/30">
                                <i data-lucide="heart-pulse" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">{{ __('industries.healthcare') }}</h3>
                            <p
                                class="text-blue-100 text-xs leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                {{ __('industries.healthcare_desc') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 6. Education -->
                <div
                    class="industry-card group relative h-[350px] rounded-2xl overflow-hidden shadow-xl cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        class="industry-bg-img absolute inset-0 w-full h-full object-cover" alt="Education">
                    <div class="industry-overlay absolute inset-0 flex flex-col justify-end p-8">
                        <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mb-4 text-white shadow-lg border border-blue-400/30">
                                <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">{{ __('industries.education') }}</h3>
                            <p
                                class="text-blue-100 text-xs leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                {{ __('industries.education_desc') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 7. Logistics -->
                <div
                    class="industry-card group relative h-[350px] rounded-2xl overflow-hidden shadow-xl cursor-pointer lg:col-span-1">
                    <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        class="industry-bg-img absolute inset-0 w-full h-full object-cover" alt="Logistics">
                    <div class="industry-overlay absolute inset-0 flex flex-col justify-end p-8">
                        <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mb-4 text-white shadow-lg border border-blue-400/30">
                                <i data-lucide="truck" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">{{ __('industries.logistics') }}</h3>
                            <p
                                class="text-blue-100 text-xs leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                {{ __('industries.logistics_desc') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 8. Services -->
                <div
                    class="industry-card group relative h-[350px] rounded-2xl overflow-hidden shadow-xl cursor-pointer lg:col-span-2">
                    <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80"
                        class="industry-bg-img absolute inset-0 w-full h-full object-cover" alt="Services">
                    <div class="industry-overlay absolute inset-0 flex flex-col justify-end p-8">
                        <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mb-4 text-white shadow-lg border border-blue-400/30">
                                <i data-lucide="briefcase" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">{{ __('industries.service') }}</h3>
                            <p
                                class="text-blue-100 text-xs leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100 max-w-2xl">
                                {{ __('industries.service_desc') }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Minimal CTA -->
    <div class="bg-gray-50 border-t border-gray-200 py-20" id="contact">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold text-blue-900 mb-8">{{ __('industries.cta_title') }}</h2>
            <p class="text-gray-600 mb-8 max-w-xl mx-auto">{{ __('industries.cta_desc') }}</p>
            <a href="#contact"
                class="inline-flex items-center gap-3 bg-blue-900 text-white px-10 py-4 rounded-full font-bold hover:bg-blue-800 transition-all shadow-lg hover:shadow-xl hover:-translate-y-1">
                {{ __('industries.cta_button') }}
                <i data-lucide="arrow-right" class="w-5 h-5 rtl:rotate-180"></i>
            </a>
        </div>
    </div>

    <x-footer />

    <script>
        lucide.createIcons();
    </script>
</body>

</html>