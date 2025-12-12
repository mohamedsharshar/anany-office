<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('about.title') }}</title>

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

        .about-header-bg {
            background-image: linear-gradient(rgba(30, 58, 138, 0.85), rgba(30, 58, 138, 0.7)), url('https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
    </style>
</head>

<body class="font-sans text-gray-800 bg-gray-50 overflow-x-hidden">

    <!-- Navbar Component -->
    <x-navbar />

    <!-- Page Header -->
    <header class="about-header-bg h-[40vh] min-h-[300px] flex items-center justify-center relative">
        <div class="container mx-auto px-4 text-center text-white z-10">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">{{ __('about.hero_title') }}</h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto">{{ __('about.hero_subtitle') }}</p>
        </div>
    </header>

    <!-- 1. Definition Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="md:w-1/2">
                    <div class="relative">
                        <div class="absolute -top-4 -right-4 w-24 h-24 bg-blue-100 rounded-full opacity-50 z-0"></div>
                        <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80"
                            alt="About Anani Office"
                            class="rounded-2xl shadow-xl relative z-10 w-full object-cover h-[400px]">
                        <div
                            class="absolute -bottom-6 -left-6 bg-blue-600 text-white p-6 rounded-xl shadow-lg z-20 hidden md:block">
                            <p class="text-3xl font-bold">+25</p>
                            <p class="text-sm opacity-90">{{ __('home.stats_experience') }}</p>
                        </div>
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <span
                        class="text-blue-600 font-bold uppercase tracking-wider bg-blue-50 px-3 py-1 rounded-full text-sm">{{ __('about.hero_title') }}</span>
                    <h2 class="text-3xl font-bold text-gray-900">{{ __('about.hero_subtitle') }}</h2>
                    <p class="text-gray-600 leading-loose text-lg text-justify">
                        {{ __('about.story_desc_1') }}
                    </p>
                    <p class="text-gray-600 leading-loose text-lg text-justify">
                        {{ __('about.story_desc_2') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Vision & Mission -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Vision -->
                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border-t-4 border-blue-600 hover:shadow-lg transition-shadow">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="bg-blue-100 p-3 rounded-full text-blue-600">
                            <i data-lucide="telescope" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ __('about.vision_title') }}</h3>
                    </div>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        {{ __('about.vision_desc') }}
                    </p>
                </div>

                <!-- Mission -->
                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border-t-4 border-green-500 hover:shadow-lg transition-shadow">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="bg-green-100 p-3 rounded-full text-green-600">
                            <i data-lucide="target" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ __('about.mission_title') }}</h3>
                    </div>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        {{ __('about.mission_desc') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Values -->
    <section class="py-20 bg-blue-900 text-white relative overflow-hidden">
        <!-- Decoration BG -->
        <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid)" />
            </svg>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">{{ __('about.values_title') }}</h2>
                <p class="text-blue-200 max-w-2xl mx-auto">{{ __('about.hero_subtitle') }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Value 1: Integrity -->
                <div
                    class="bg-blue-800/50 backdrop-blur p-6 rounded-xl border border-blue-700 hover:bg-blue-700 transition-colors text-center group">
                    <div
                        class="bg-white text-blue-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <i data-lucide="shield-check" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">{{ __('about.value_1') }}</h3>
                    <p class="text-blue-100 text-sm">{{ __('about.value_1_desc') }}
                    </p>
                </div>

                <!-- Value 2: Objectivity -->
                <div
                    class="bg-blue-800/50 backdrop-blur p-6 rounded-xl border border-blue-700 hover:bg-blue-700 transition-colors text-center group">
                    <div
                        class="bg-white text-blue-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <i data-lucide="scale" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">{{ __('about.value_2') }}</h3>
                    <p class="text-blue-100 text-sm">{{ __('about.value_2_desc') }}</p>
                </div>

                <!-- Value 3: Independence -->
                <div
                    class="bg-blue-800/50 backdrop-blur p-6 rounded-xl border border-blue-700 hover:bg-blue-700 transition-colors text-center group">
                    <div
                        class="bg-white text-blue-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <i data-lucide="user-check" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">{{ __('about.value_3') }}</h3>
                    <p class="text-blue-100 text-sm">{{ __('about.value_3_desc') }}</p>
                </div>

                <!-- Value 4: Confidentiality -->
                <div
                    class="bg-blue-800/50 backdrop-blur p-6 rounded-xl border border-blue-700 hover:bg-blue-700 transition-colors text-center group">
                    <div
                        class="bg-white text-blue-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <i data-lucide="lock" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">{{ __('about.value_4') }}</h3>
                    <p class="text-blue-100 text-sm">{{ __('about.value_4_desc') }}</p>
                </div>

                <!-- Value 5: Quality -->
                <div
                    class="bg-blue-800/50 backdrop-blur p-6 rounded-xl border border-blue-700 hover:bg-blue-700 transition-colors text-center group">
                    <div
                        class="bg-white text-blue-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <i data-lucide="award" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">{{ __('about.value_5') }}</h3>
                    <p class="text-blue-100 text-sm">{{ __('about.value_5_desc') }}</p>
                </div>

                <!-- Value 6: Continuous Development -->
                <div
                    class="bg-blue-800/50 backdrop-blur p-6 rounded-xl border border-blue-700 hover:bg-blue-700 transition-colors text-center group">
                    <div
                        class="bg-white text-blue-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <i data-lucide="trending-up" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">{{ __('about.value_6') }}</h3>
                    <p class="text-blue-100 text-sm">{{ __('about.value_6_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Office Experience & Achievements -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center gap-12 mb-16">
                <div class="md:w-1/2">
                    <span
                        class="text-blue-600 font-bold uppercase tracking-wider">{{ __('about.experience_title') }}</span>
                    <h2 class="text-3xl font-bold text-gray-900 mt-2 mb-4">{{ __('about.experience_subtitle') }}</h2>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        {{ __('about.experience_desc') }}
                    </p>
                    <ul class="mt-6 space-y-3">
                        <li class="flex items-center gap-3 text-gray-700 font-medium">
                            <i data-lucide="check" class="text-green-500 w-5 h-5"></i>
                            {{ __('about.achievement_1') }}
                        </li>
                        <li class="flex items-center gap-3 text-gray-700 font-medium">
                            <i data-lucide="check" class="text-green-500 w-5 h-5"></i>
                            {{ __('about.achievement_2') }}
                        </li>
                        <li class="flex items-center gap-3 text-gray-700 font-medium">
                            <i data-lucide="check" class="text-green-500 w-5 h-5"></i>
                            {{ __('about.achievement_3') }}
                        </li>
                    </ul>
                </div>
                <div class="md:w-1/2 grid grid-cols-2 gap-4">
                    <div
                        class="bg-gray-50 p-6 rounded-xl text-center border border-gray-100 hover:border-blue-200 transition-colors">
                        <h4 class="text-4xl font-extrabold text-blue-600 mb-2">500+</h4>
                        <p class="text-gray-600">{{ __('about.stat_clients') }}</p>
                    </div>
                    <div
                        class="bg-gray-50 p-6 rounded-xl text-center border border-gray-100 hover:border-blue-200 transition-colors">
                        <h4 class="text-4xl font-extrabold text-blue-600 mb-2">25+</h4>
                        <p class="text-gray-600">{{ __('about.stat_years') }}</p>
                    </div>
                    <div
                        class="bg-gray-50 p-6 rounded-xl text-center border border-gray-100 hover:border-blue-200 transition-colors">
                        <h4 class="text-4xl font-extrabold text-blue-600 mb-2">50+</h4>
                        <p class="text-gray-600">{{ __('about.stat_experts') }}</p>
                    </div>
                    <div
                        class="bg-gray-50 p-6 rounded-xl text-center border border-gray-100 hover:border-blue-200 transition-colors">
                        <h4 class="text-4xl font-extrabold text-blue-600 mb-2">100%</h4>
                        <p class="text-gray-600">{{ __('about.stat_commitment') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Organizational Structure -->
    <section class="py-20 bg-gray-50 overflow-hidden">
        <div class="container mx-auto px-4 text-center">
            <span
                class="text-blue-600 font-bold uppercase tracking-wider bg-white px-3 py-1 rounded-full text-sm border border-blue-100">{{ __('about.structure_title') }}</span>
            <h2 class="text-3xl font-bold text-gray-900 mt-4 mb-12">{{ __('about.structure_subtitle') }}</h2>

            <!-- Desktop Structure Tree Visualization -->
            <div class="hidden md:flex flex-col items-center">
                <!-- Level 1: Board/Manager -->
                <div
                    class="bg-blue-900 text-white p-6 rounded-xl shadow-lg w-64 z-10 hover:scale-105 transition-transform">
                    <i data-lucide="users" class="mx-auto mb-2 w-8 h-8"></i>
                    <h3 class="font-bold text-lg">{{ __('about.structure_top') }}</h3>
                    <p class="text-blue-200 text-sm">{{ __('about.structure_top_desc') }}</p>
                </div>

                <!-- Vertical Line -->
                <div class="h-12 w-1 bg-gray-300"></div>

                <!-- Horizontal Line -->
                <div class="h-1 w-3/4 bg-gray-300 relative">
                    <!-- Vertical Connectors -->
                    <div class="absolute top-0 left-0 h-8 w-1 bg-gray-300 transform translate-y-1"></div>
                    <div class="absolute top-0 left-1/3 h-8 w-1 bg-gray-300 transform translate-y-1"></div>
                    <div class="absolute top-0 right-1/3 h-8 w-1 bg-gray-300 transform translate-y-1"></div>
                    <div class="absolute top-0 right-0 h-8 w-1 bg-gray-300 transform translate-y-1"></div>
                </div>

                <!-- Vertical Spacing -->
                <div class="h-8"></div>

                <!-- Level 2: Departments -->
                <div class="grid grid-cols-4 gap-6 w-full max-w-5xl">
                    <!-- Dept 1 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow border border-gray-200 hover:-translate-y-2 transition-transform">
                        <div
                            class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 text-blue-600">
                            <i data-lucide="calculator" class="w-6 h-6"></i>
                        </div>
                        <h4 class="font-bold text-gray-800">{{ __('about.dept_audit') }}</h4>
                    </div>
                    <!-- Dept 2 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow border border-gray-200 hover:-translate-y-2 transition-transform">
                        <div
                            class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 text-blue-600">
                            <i data-lucide="file-text" class="w-6 h-6"></i>
                        </div>
                        <h4 class="font-bold text-gray-800">{{ __('about.dept_tax') }}</h4>
                    </div>
                    <!-- Dept 3 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow border border-gray-200 hover:-translate-y-2 transition-transform">
                        <div
                            class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 text-blue-600">
                            <i data-lucide="briefcase" class="w-6 h-6"></i>
                        </div>
                        <h4 class="font-bold text-gray-800">{{ __('about.dept_consulting') }}</h4>
                    </div>
                    <!-- Dept 4 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow border border-gray-200 hover:-translate-y-2 transition-transform">
                        <div
                            class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 text-blue-600">
                            <i data-lucide="scale" class="w-6 h-6"></i>
                        </div>
                        <h4 class="font-bold text-gray-800">{{ __('about.dept_legal') }}</h4>
                    </div>
                </div>
            </div>

            <!-- Mobile Structure Stack -->
            <div class="md:hidden space-y-4">
                <div class="bg-blue-900 text-white p-4 rounded-lg shadow">
                    <h3 class="font-bold">{{ __('about.structure_top') }}</h3>
                </div>
                <div class="flex justify-center"><i data-lucide="arrow-down" class="text-gray-400"></i></div>
                <div class="bg-white p-4 rounded-lg shadow border-r-4 border-blue-500 text-right">
                    <h4 class="font-bold">{{ __('about.dept_audit') }}</h4>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-r-4 border-blue-500 text-right">
                    <h4 class="font-bold">{{ __('about.dept_tax') }}</h4>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-r-4 border-blue-500 text-right">
                    <h4 class="font-bold">{{ __('about.dept_consulting') }}</h4>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-r-4 border-blue-500 text-right">
                    <h4 class="font-bold">{{ __('about.dept_legal') }}</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Professional Bodies -->
    <section class="py-20 bg-white border-t border-gray-100">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-2xl font-bold text-gray-800 mb-10">{{ __('about.partners_title') }}</h2>
            <p class="text-gray-500 mb-10 max-w-2xl mx-auto">{{ __('about.partners_desc') }}</p>

            <div
                class="flex flex-wrap justify-center gap-8 opacity-70 grayscale hover:grayscale-0 transition-all duration-500">
                <div
                    class="flex items-center gap-2 border border-gray-200 rounded-lg px-6 py-3 hover:shadow-md bg-gray-50 hover:bg-white transition-all">
                    <i data-lucide="building" class="w-6 h-6 text-gray-600"></i>
                    <span class="font-bold text-gray-700">{{ __('about.partner_finance') }}</span>
                </div>
                <div
                    class="flex items-center gap-2 border border-gray-200 rounded-lg px-6 py-3 hover:shadow-md bg-gray-50 hover:bg-white transition-all">
                    <i data-lucide="file-check" class="w-6 h-6 text-gray-600"></i>
                    <span class="font-bold text-gray-700">{{ __('about.partner_tax') }}</span>
                </div>
                <div
                    class="flex items-center gap-2 border border-gray-200 rounded-lg px-6 py-3 hover:shadow-md bg-gray-50 hover:bg-white transition-all">
                    <i data-lucide="award" class="w-6 h-6 text-gray-600"></i>
                    <span class="font-bold text-gray-700">{{ __('about.partner_accountants') }}</span>
                </div>
                <div
                    class="flex items-center gap-2 border border-gray-200 rounded-lg px-6 py-3 hover:shadow-md bg-gray-50 hover:bg-white transition-all">
                    <i data-lucide="globe-2" class="w-6 h-6 text-gray-600"></i>
                    <span class="font-bold text-gray-700">{{ __('about.partner_investment') }}</span>
                </div>
                <div
                    class="flex items-center gap-2 border border-gray-200 rounded-lg px-6 py-3 hover:shadow-md bg-gray-50 hover:bg-white transition-all">
                    <i data-lucide="bar-chart-3" class="w-6 h-6 text-gray-600"></i>
                    <span class="font-bold text-gray-700">{{ __('about.partner_control') }}</span>
                </div>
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