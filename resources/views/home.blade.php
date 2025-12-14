<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مكتب عناني - الصفحة الرئيسية</title>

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

        .hero-bg {
            background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="font-sans text-gray-800 bg-gray-50 overflow-x-hidden">

    <!-- Navbar Component -->
    <x-navbar />

    <!-- Hero Section -->
    <header class="relative w-full h-screen min-h-[600px] flex items-center justify-center bg-blue-900 overflow-hidden"
        dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        <!-- Background Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/90 to-blue-800/70 z-10"></div>
        <!-- Background Image -->
        <div class="absolute inset-0 hero-bg opacity-90"></div>

        <div class="relative z-20 container mx-auto px-4 flex flex-col md:flex-row items-center gap-10">
            <div class="md:w-1/2 space-y-6 text-white text-center md:text-start animate-fade-in-up">
                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
                    {{ __('home.hero_title_1') }} <br /> <span
                        class="text-blue-300">{{ __('home.hero_title_2') }}</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-200 leading-relaxed">
                    {{ __('home.hero_description') }}
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start pt-4">
                    @auth
                        @if(Auth::user()->hasRole('admin'))
                            <a href="{{ route('dashboard') }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-4 rounded-lg font-bold text-lg transition-all shadow-lg flex items-center justify-center gap-2 hover:-translate-y-1">
                                {{ __('home.dashboard') }} <i
                                    data-lucide="{{ app()->getLocale() == 'ar' ? 'chevron-left' : 'chevron-right' }}"
                                    class="w-5 h-5"></i>
                            </a>
                        @else
                            <a href="#services"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-4 rounded-lg font-bold text-lg transition-all shadow-lg flex items-center justify-center gap-2 hover:-translate-y-1">
                                {{ __('home.explore_services') }} <i
                                    data-lucide="{{ app()->getLocale() == 'ar' ? 'chevron-left' : 'chevron-right' }}"
                                    class="w-5 h-5"></i>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-4 rounded-lg font-bold text-lg transition-all shadow-lg flex items-center justify-center gap-2 hover:-translate-y-1">
                            {{ __('home.start_now') }} <i
                                data-lucide="{{ app()->getLocale() == 'ar' ? 'chevron-left' : 'chevron-right' }}"
                                class="w-5 h-5"></i>
                        </a>
                        <a href="{{ route('login') }}"
                            class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-blue-900 px-8 py-4 rounded-lg font-bold text-lg transition-all hover:-translate-y-1">
                            {{ __('nav.login') }}
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Hero Decoration -->
            <div class="hidden md:block md:w-1/2 relative animate-fade-in-up" style="animation-delay: 0.2s;">
                <div
                    class="bg-white/10 backdrop-blur-md p-8 rounded-2xl border border-white/20 shadow-2xl max-w-md mx-auto transform rotate-2 hover:rotate-0 transition-transform duration-500">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="bg-green-500 p-3 rounded-full text-white shadow-lg">
                            <i data-lucide="check-circle" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-300">{{ __('home.hero_years_exp') }}</p>
                            <p class="text-xl font-bold text-white">{{ __('home.hero_trusted_solutions') }}</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="h-2 bg-white/20 rounded w-3/4"></div>
                        <div class="h-2 bg-white/20 rounded w-full"></div>
                        <div class="h-2 bg-white/20 rounded w-5/6"></div>
                    </div>
                    <div class="mt-6 pt-6 border-t border-white/20">
                        <p class="text-blue-200 text-sm">{{ __('home.hero_clients_trust') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Intro / About -->
    <section id="about" class="py-20 bg-white">
        <div class="container mx-auto px-4 grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <h4 class="text-blue-600 font-bold uppercase tracking-wider">{{ __('home.about_us') }}</h4>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">{{ __('home.about_us_title') }}</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    {{ __('home.about_us_desc') }}
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4">
                    <div class="flex items-start gap-3" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
                        <i data-lucide="check-circle" class="text-green-500 mt-1 w-5 h-5 flex-shrink-0"></i>
                        <p class="font-medium text-gray-700">{{ __('home.about_check_1') }}</p>
                    </div>
                    <div class="flex items-start gap-3" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
                        <i data-lucide="check-circle" class="text-green-500 mt-1 w-5 h-5 flex-shrink-0"></i>
                        <p class="font-medium text-gray-700">{{ __('home.about_check_2') }}</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <i data-lucide="check-circle" class="text-green-500 mt-1 w-5 h-5 flex-shrink-0"></i>
                        <p class="font-medium text-gray-700">{{ __('home.about_check_3') }}</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <i data-lucide="check-circle" class="text-green-500 mt-1 w-5 h-5 flex-shrink-0"></i>
                        <p class="font-medium text-gray-700">{{ __('home.about_check_4') }}</p>
                    </div>
                </div>
            </div>
            <div class="relative h-[400px] bg-gray-200 rounded-2xl overflow-hidden shadow-xl">
                <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1932&q=80"
                    alt="Meeting"
                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" />
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="py-16 bg-blue-900 text-white">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Vision -->
                <div class="bg-blue-800/50 p-8 rounded-2xl border border-blue-700 hover:bg-blue-800 transition-colors">
                    <div class="bg-blue-500 w-12 h-12 rounded-lg flex items-center justify-center mb-4 shadow-lg">
                        <i data-lucide="globe" class="text-white w-6 h-6"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">{{ __('home.vision_title') }}</h3>
                    <p class="text-blue-100 leading-relaxed">
                        {{ __('home.vision_desc') }}
                    </p>
                </div>
                <!-- Mission -->
                <div class="bg-blue-800/50 p-8 rounded-2xl border border-blue-700 hover:bg-blue-800 transition-colors">
                    <div class="bg-blue-500 w-12 h-12 rounded-lg flex items-center justify-center mb-4 shadow-lg">
                        <i data-lucide="trending-up" class="text-white w-6 h-6"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">{{ __('home.mission_title') }}</h3>
                    <p class="text-blue-100 leading-relaxed">
                        {{ __('home.mission_desc') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">{{ __('home.values_title') }}</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-8">
                <!-- Value 1: Integrity -->
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow text-center group">
                    <div
                        class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i data-lucide="shield-check" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">{{ __('home.value_integrity') }}</h3>
                </div>
                <!-- Value 2: Objectivity -->
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow text-center group">
                    <div
                        class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i data-lucide="scale" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">{{ __('home.value_objectivity') }}</h3>
                </div>
                <!-- Value 3: Independence -->
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow text-center group">
                    <div
                        class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i data-lucide="user-check" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">{{ __('home.value_independence') }}</h3>
                </div>
                <!-- Value 4: Confidentiality -->
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow text-center group">
                    <div
                        class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i data-lucide="lock" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">{{ __('home.value_confidentiality') }}</h3>
                </div>
                <!-- Value 5: Quality -->
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow text-center group">
                    <div
                        class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i data-lucide="award" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">{{ __('home.value_quality') }}</h3>
                </div>
                <!-- Value 6: Continuous Development -->
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow text-center group">
                    <div
                        class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i data-lucide="trending-up" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">{{ __('home.value_development') }}</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Methodology Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">{{ __('home.methodology_title') }}</h2>
            </div>

            <div class="flex flex-col md:flex-row justify-center items-center gap-8 relative">
                <!-- Line connector for desktop -->
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-1 bg-gray-100 -z-0 -translate-y-1/2"></div>

                <!-- Step 1 -->
                <div
                    class="relative bg-white p-6 rounded-xl border-2 border-blue-100 hover:border-blue-500 transition-colors w-full md:w-1/5 text-center group z-10">
                    <div
                        class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-xl mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                        1</div>
                    <h4 class="font-bold text-gray-800">{{ __('home.method_step_1') }}</h4>
                </div>

                <!-- Step 2 -->
                <div
                    class="relative bg-white p-6 rounded-xl border-2 border-blue-100 hover:border-blue-500 transition-colors w-full md:w-1/5 text-center group z-10">
                    <div
                        class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-xl mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                        2</div>
                    <h4 class="font-bold text-gray-800">{{ __('home.method_step_2') }}</h4>
                </div>

                <!-- Step 3 -->
                <div
                    class="relative bg-white p-6 rounded-xl border-2 border-blue-100 hover:border-blue-500 transition-colors w-full md:w-1/5 text-center group z-10">
                    <div
                        class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-xl mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                        3</div>
                    <h4 class="font-bold text-gray-800">{{ __('home.method_step_3') }}</h4>
                </div>

                <!-- Step 4 -->
                <div
                    class="relative bg-white p-6 rounded-xl border-2 border-blue-100 hover:border-blue-500 transition-colors w-full md:w-1/5 text-center group z-10">
                    <div
                        class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-xl mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                        4</div>
                    <h4 class="font-bold text-gray-800">{{ __('home.method_step_4') }}</h4>
                </div>

                <!-- Step 5 -->
                <div
                    class="relative bg-white p-6 rounded-xl border-2 border-blue-100 hover:border-blue-500 transition-colors w-full md:w-1/5 text-center group z-10">
                    <div
                        class="w-12 h-12 bg-green-600 text-white rounded-full flex items-center justify-center font-bold text-xl mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                        5</div>
                    <h4 class="font-bold text-gray-800">{{ __('home.method_step_5') }}</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4 text-center mb-16">
            <span
                class="text-blue-600 font-bold uppercase tracking-wider bg-blue-100 px-3 py-1 rounded-full text-sm">{{ __('home.services') }}</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-4 mb-4">{{ __('home.services_0_title') }}</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                {{ __('home.services_0_desc') }}
            </p>
        </div>

        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $service)
                <!-- Service Item -->
                <div
                    class="bg-white p-8 rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                    <div
                        class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i data-lucide="{{ $service->icon ?? 'briefcase' }}" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $service->{'name_' . app()->getLocale()} }}</h3>
                    <p class="text-gray-600 mb-6">{{ Str::limit($service->{'description_' . app()->getLocale()}, 100) }}</p>
                    <!-- Link to detail page could be added here -->
                </div>
            @endforeach
        </div>

        <!-- View All Services Button -->
        <div class="container mx-auto px-4 text-center mt-12">
            <a href="#contact"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-lg font-bold text-lg transition-all shadow-lg hover:-translate-y-1">
                {{ app()->getLocale() == 'ar' ? 'تواصل معنا لمعرفة المزيد' : 'Contact Us For More' }}
                <i data-lucide="{{ app()->getLocale() == 'ar' ? 'arrow-left' : 'arrow-right' }}" class="w-5 h-5"></i>
            </a>
        </div>
    </section>

    <!-- Sectors Section -->
    <section id="sectors" class="py-20 bg-white relative overflow-hidden">
        <div
            class="absolute top-0 right-0 w-64 h-64 bg-blue-50 rounded-full opacity-50 -translate-y-1/2 translate-x-1/2">
        </div>
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div class="max-w-2xl">
                    <span class="text-blue-600 font-bold uppercase tracking-wider">{{ __('home.sectors') }}</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-3">{{ __('home.sectors_title') }}</h2>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 text-center">
                @foreach($sectors as $sector)
                    <!-- Sector Item -->
                    <div
                        class="bg-gray-50 hover:bg-blue-600 hover:text-white p-6 rounded-xl transition-all duration-300 group cursor-pointer border border-gray-100 hover:shadow-lg">
                        <i data-lucide="{{ $sector->icon ?? 'building-2' }}"
                            class="mx-auto mb-3 text-blue-600 group-hover:text-white transition-colors w-8 h-8"></i>
                        <h4 class="font-bold text-lg">{{ $sector->{'name_' . app()->getLocale()} }}</h4>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Investment Opportunities -->
    <section id="opportunities" class="py-20 bg-gray-900 text-white relative">
        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=80"
            alt="Chart" class="absolute inset-0 w-full h-full object-cover opacity-10" />
        <div class="container mx-auto px-4 relative z-10 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">{{ __('home.opportunities_title') }}</h2>
            <p class="text-gray-300 text-lg max-w-2xl mx-auto mb-10">
                {{ __('home.opportunities_desc') }}
            </p>
            <div class="grid md:grid-cols-3 gap-6 text-right max-w-4xl mx-auto mb-10">
                @foreach($opportunities as $opportunity)
                    <div
                        class="bg-white/10 backdrop-blur p-6 rounded-xl border border-white/10 hover:bg-white/20 transition-colors">
                        <h4 class="font-bold text-xl text-blue-300 mb-2">{{ $opportunity->{'title_' . app()->getLocale()} }}
                        </h4>
                        <p class="text-sm text-gray-300">
                            {{ Str::limit($opportunity->{'description_' . app()->getLocale()}, 80) }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-blue-50">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col md:flex-row">
                <!-- Info -->
                <div class="md:w-1/2 p-10 md:p-14 space-y-8">
                    <div>
                        <span
                            class="text-blue-600 font-bold uppercase tracking-wider">{{ __('home.contact_section_title') }}</span>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">
                            {{ __('home.contact_section_heading') }}
                        </h2>
                        <p class="text-gray-600 mt-4">{{ __('home.contact_section_desc') }}</p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="bg-blue-100 p-3 rounded-full text-blue-600"><i data-lucide="phone"
                                    class="w-6 h-6"></i></div>
                            <div>
                                <h4 class="font-bold text-gray-900">{{ __('contact.phone_label') }}</h4>
                                <p class="text-gray-600" dir="ltr">{{ __('contact.phone_1') }}</p>
                                <p class="text-gray-600" dir="ltr">{{ __('contact.phone_2') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="bg-blue-100 p-3 rounded-full text-blue-600"><i data-lucide="mail"
                                    class="w-6 h-6"></i></div>
                            <div>
                                <h4 class="font-bold text-gray-900">{{ __('contact.email_label') }}</h4>
                                <p class="text-gray-600">{{ __('contact.email') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="bg-blue-100 p-3 rounded-full text-blue-600"><i data-lucide="map-pin"
                                    class="w-6 h-6"></i></div>
                            <div>
                                <h4 class="font-bold text-gray-900">{{ __('contact.address_label') }}</h4>
                                <p class="text-gray-600">{{ __('contact.address') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <!-- Form -->
                <div class="md:w-1/2 bg-blue-600 p-10 md:p-14 text-white flex flex-col justify-center">
                    <h3 class="text-2xl font-bold mb-6">{{ __('home.contact_form_title') }}</h3>

                    <div id="home-js-messages" class="hidden mb-4 rounded-lg p-4"></div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <strong class="font-bold">{{ __('contact.success_message') }}</strong>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="home-contact-form" action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="text" name="name" placeholder="{{ __('home.contact_form_name') }}"
                            class="w-full bg-white/10 border border-white/20 rounded-lg p-3 text-white placeholder-blue-200 focus:outline-none focus:bg-white/20 transition-colors"
                            value="{{ old('name') }}" />

                        <div class="grid grid-cols-2 gap-3">
                            <input type="email" name="email" placeholder="{{ __('home.contact_form_email') }}"
                                class="w-full bg-white/10 border border-white/20 rounded-lg p-3 text-white placeholder-blue-200 focus:outline-none focus:bg-white/20 transition-colors"
                                value="{{ old('email') }}" />

                            <input type="tel" name="phone" placeholder="{{ __('contact.phone_placeholder') }}"
                                class="w-full bg-white/10 border border-white/20 rounded-lg p-3 text-white placeholder-blue-200 focus:outline-none focus:bg-white/20 transition-colors"
                                value="{{ old('phone') }}" />
                        </div>

                        <select name="service_interested_in"
                            class="w-full bg-white/10 border border-white/20 rounded-lg p-3 text-white focus:outline-none focus:bg-white/20 transition-colors cursor-pointer [&>option]:text-gray-900">
                            <option value="">{{ __('home.contact_form_service') }}</option>
                            <option value="audit" {{ old('service_interested_in') == 'audit' ? 'selected' : '' }}>
                                {{ __('home.contact_service_audit') }}
                            </option>
                            <option value="tax" {{ old('service_interested_in') == 'tax' ? 'selected' : '' }}>
                                {{ __('home.contact_service_tax') }}
                            </option>
                            <option value="legal" {{ old('service_interested_in') == 'legal' ? 'selected' : '' }}>
                                {{ __('home.contact_service_legal') }}
                            </option>
                            <option value="consulting" {{ old('service_interested_in') == 'consulting' ? 'selected' : '' }}>{{ __('nav.advisory') }}</option>
                        </select>

                        <input type="text" name="subject" placeholder="{{ __('contact.subject_placeholder') }}"
                            class="w-full bg-white/10 border border-white/20 rounded-lg p-3 text-white placeholder-blue-200 focus:outline-none focus:bg-white/20 transition-colors"
                            value="{{ old('subject') }}" />

                        <textarea rows="4" name="message" placeholder="{{ __('home.contact_form_message') }}"
                            class="w-full bg-white/10 border border-white/20 rounded-lg p-3 text-white placeholder-blue-200 focus:outline-none focus:bg-white/20 transition-colors">{{ old('message') }}</textarea>

                        <button type="submit"
                            class="w-full bg-white text-blue-900 font-bold py-3 rounded-lg hover:bg-blue-50 transition-colors shadow-lg flex justify-center items-center gap-2">
                            <i data-lucide="send" class="w-4 h-4 rtl:rotate-180"></i>
                            {{ __('home.contact_form_submit') }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Map Section -->
            <div class="mt-16 bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                <div class="rounded-xl overflow-hidden h-[400px]">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d110461.34685141016!2d31.25848419688536!3d30.089868777088926!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145815f9b4b0e3f7%3A0x6b1428c830953!2sHeliopolis%2C%20Cairo%20Governorate!5e0!3m2!1sen!2seg!4v1700661138407!5m2!1sen!2seg"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Component -->
    <x-footer />

    <!-- Scripts -->
    <script>
        // Initialize Icons
        lucide.createIcons();

        document.getElementById('home-contact-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const form = this;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnContent = submitBtn.innerHTML;
            const messagesDiv = document.getElementById('home-js-messages');

            // Reset messages
            messagesDiv.classList.add('hidden');
            messagesDiv.className = 'hidden mb-4 rounded-lg p-4';
            messagesDiv.innerHTML = '';

            // Disable button
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="animate-spin inline-block mr-2">⟳</span> ' + "{{ __('home.contact_form_submit') }}...";

            try {
                const formData = new FormData(form);

                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const data = await response.json();

                messagesDiv.classList.remove('hidden');

                if (response.ok) {
                    // Success
                    form.reset();
                    messagesDiv.className = 'mb-4 rounded-lg p-4 bg-green-100 text-green-700 border border-green-400';
                    messagesDiv.innerHTML = `<strong class="font-bold">${data.message}</strong>`;
                } else {
                    // Error
                    messagesDiv.className = 'mb-4 rounded-lg p-4 bg-red-100 text-red-700 border border-red-400';

                    if (data.errors) {
                        let errorHtml = '<ul class="list-disc list-inside">';
                        for (const [key, messages] of Object.entries(data.errors)) {
                            messages.forEach(msg => {
                                errorHtml += `<li>${msg}</li>`;
                            });
                        }
                        errorHtml += '</ul>';
                        messagesDiv.innerHTML = errorHtml;
                    } else {
                        messagesDiv.innerHTML = data.message || 'Something went wrong. Please try again.';
                    }
                }

            } catch (error) {
                console.error('Error:', error);
                messagesDiv.classList.remove('hidden');
                messagesDiv.className = 'mb-4 rounded-lg p-4 bg-red-100 text-red-700 border border-red-400';
                messagesDiv.innerHTML = 'An unexpected error occurred. Please try again later.';
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnContent;
                lucide.createIcons();
            }
        });
    </script>
</body>

</html>