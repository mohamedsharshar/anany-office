<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('about.title') }} - {{ __('nav.app_name') }}</title>

    {{-- SEO Meta Tags --}}
    <x-seo-meta :title="__('about.title')" :description="__('about.hero_subtitle')" :url="route('about')" />

    {{-- Structured Data --}}
    <x-structured-data :data="[
        '@type' => 'AboutPage',
        'mainEntity' => [
            '@type' => 'Organization',
            'name' => app()->getLocale() == 'ar' ? 'مكتب عناني' : 'Anani Office',
            'description' => __('about.hero_subtitle'),
            'foundingDate' => '1998',
            'numberOfEmployees' => '50+'
        ]
    ]" />

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://images.unsplash.com">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                            950: '#082f49',
                        },
                        secondary: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                            950: '#020617',
                        }
                    },
                    backgroundImage: {
                        'hero-pattern': "linear-gradient(to right bottom, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.9)), url('https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80')",
                    }
                }
            }
        }
    </script>

    <style>
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease-out;
        }

        .reveal-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body class="font-sans text-secondary-700 bg-white antialiased selection:bg-primary-500 selection:text-white">

    <!-- Navbar Component -->
    <x-navbar />

    <!-- Hero Section -->
    <section class="relative min-h-[60vh] flex items-center overflow-hidden pt-24 pb-16 text-white"
        style="background: linear-gradient(135deg, #0f172a 0%, #0c4a6e 50%, #075985 100%);">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80"
                alt="About Background" class="w-full h-full object-cover opacity-15">
            <div class="absolute inset-0 bg-gradient-to-t from-secondary-950/80 to-transparent"></div>
        </div>

        <!-- Decorative Elements -->
        <div
            class="absolute top-20 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-72 h-72 bg-primary-500/10 rounded-full blur-3xl">
        </div>
        <div
            class="absolute bottom-10 {{ app()->getLocale() == 'ar' ? 'right-20' : 'left-20' }} w-96 h-96 bg-primary-400/10 rounded-full blur-3xl">
        </div>

        <div class="container mx-auto px-4 md:px-6 relative z-10 py-16">
            <div class="max-w-3xl mx-auto text-center">
                <!-- Breadcrumb -->
                <nav class="flex items-center justify-center gap-2 text-primary-200 text-sm mb-6">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ __('nav.home') }}</a>
                    <i data-lucide="chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" class="w-4 h-4"></i>
                    <span class="text-white">{{ __('about.title') }}</span>
                </nav>

                <!-- Badge -->
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-500/20 border border-primary-400/30 text-primary-200 text-sm mb-6 backdrop-blur-sm">
                    <i data-lucide="building-2" class="w-4 h-4"></i>
                    <span>{{ __('about.who_we_are') }}</span>
                </div>

                <!-- Title -->
                <h1
                    class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 leading-tight tracking-tight reveal-on-scroll">
                    {{ __('about.hero_title') }}
                </h1>

                <!-- Description -->
                <p class="text-lg md:text-xl text-secondary-300 leading-relaxed max-w-2xl mx-auto reveal-on-scroll"
                    style="transition-delay: 100ms;">
                    {{ __('about.hero_subtitle') }}
                </p>
            </div>
        </div>

        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-12 md:h-16" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C57.1,118.92,156.63,69.08,321.39,56.44Z"
                    fill="#ffffff"></path>
            </svg>
        </div>
    </section>

    <!-- 1. Definition Section -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2 reveal-on-scroll">
                    <div class="relative">
                        <div class="absolute -top-4 -right-4 w-32 h-32 bg-primary-100 rounded-sm -z-10"></div>
                        <div class="absolute -bottom-4 -left-4 w-32 h-32 bg-secondary-100 rounded-sm -z-10"></div>
                        <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1632&q=80"
                            alt="About Anani Office"
                            class="rounded-sm shadow-2xl w-full object-cover h-[500px] grayscale hover:grayscale-0 transition-all duration-700">

                        <div
                            class="absolute bottom-8 left-8 bg-white p-6 rounded-sm shadow-xl z-20 hidden md:block border-l-4 border-primary-600">
                            <p class="text-4xl font-bold text-primary-700 mb-1">+48</p>
                            <p class="text-sm font-bold text-secondary-600 uppercase tracking-wide">
                                {{ __('home.stats_experience') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 space-y-8 reveal-on-scroll" style="transition-delay: 200ms;">
                    <div>
                        <h2 class="text-primary-600 font-bold uppercase tracking-widest text-sm mb-4">
                            {{ __('about.hero_title') }}
                        </h2>
                        <h3 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-6 leading-snug">
                            {{ __('about.hero_subtitle') }}
                        </h3>
                    </div>
                    <div class="prose prose-lg text-secondary-600 text-justify">
                        <p>
                            {{ __('about.story_desc_1') }}
                        </p>
                        <p>
                            {{ __('about.story_desc_2') }}
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <a href="#teams"
                            class="px-8 py-3 bg-secondary-900 text-white font-bold rounded-sm hover:bg-secondary-800 transition-colors text-center">
                            {{ __('about.team_title') }}
                        </a>
                        <a href="#partners"
                            class="px-8 py-3 bg-white border border-secondary-200 text-secondary-700 font-bold rounded-sm hover:bg-secondary-50 transition-colors text-center">
                            {{ __('about.partners_title') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Vision & Mission -->
    <section class="py-24 bg-secondary-50">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-8 lg:gap-12">
                <!-- Vision -->
                <div
                    class="bg-white p-10 rounded-sm shadow-lg border-t-4 border-primary-600 transition-transform hover:-translate-y-2 reveal-on-scroll">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="bg-primary-50 p-4 rounded-full text-primary-600">
                            <i data-lucide="telescope" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-secondary-900">{{ __('about.vision_title') }}</h3>
                    </div>
                    <p class="text-secondary-600 leading-relaxed text-lg">
                        {{ __('about.vision_desc') }}
                    </p>
                </div>

                <!-- Mission -->
                <div class="bg-white p-10 rounded-sm shadow-lg border-t-4 border-secondary-600 transition-transform hover:-translate-y-2 reveal-on-scroll"
                    style="transition-delay: 100ms;">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="bg-secondary-100 p-4 rounded-full text-secondary-700">
                            <i data-lucide="target" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-secondary-900">{{ __('about.mission_title') }}</h3>
                    </div>
                    <p class="text-secondary-600 leading-relaxed text-lg">
                        {{ __('about.mission_desc') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Deep Experience & Wide Coverage Section -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-4">
                    {{ __('about.deep_experience_title') }}
                </h2>
                <div class="w-24 h-1 bg-primary-600 mx-auto"></div>
            </div>

            <!-- Features Grid -->
            <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <!-- Founding -->
                <div class="flex items-start gap-5 reveal-on-scroll">
                    <div class="flex-shrink-0 w-14 h-14 bg-primary-50 rounded-lg flex items-center justify-center text-primary-600">
                        <i data-lucide="calendar" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-secondary-900 mb-2">{{ __('about.deep_experience_founding') }}</h3>
                        <p class="text-secondary-600 leading-relaxed">{{ __('about.deep_experience_founding_desc') }}</p>
                    </div>
                </div>

                <!-- Professional Expertise -->
                <div class="flex items-start gap-5 reveal-on-scroll" style="transition-delay: 100ms;">
                    <div class="flex-shrink-0 w-14 h-14 bg-primary-50 rounded-lg flex items-center justify-center text-primary-600">
                        <i data-lucide="briefcase" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-secondary-900 mb-2">{{ __('about.deep_experience_expertise') }}</h3>
                        <p class="text-secondary-600 leading-relaxed">{{ __('about.deep_experience_expertise_desc') }}</p>
                    </div>
                </div>

                <!-- Team Size -->
                <div class="flex items-start gap-5 reveal-on-scroll" style="transition-delay: 200ms;">
                    <div class="flex-shrink-0 w-14 h-14 bg-primary-50 rounded-lg flex items-center justify-center text-primary-600">
                        <i data-lucide="users" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-secondary-900 mb-2">{{ __('about.deep_experience_team') }}</h3>
                        <p class="text-secondary-600 leading-relaxed">{{ __('about.deep_experience_team_desc') }}</p>
                    </div>
                </div>

                <!-- Coverage in Egypt -->
                <div class="flex items-start gap-5 reveal-on-scroll" style="transition-delay: 300ms;">
                    <div class="flex-shrink-0 w-14 h-14 bg-primary-50 rounded-lg flex items-center justify-center text-primary-600">
                        <i data-lucide="map-pin" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-secondary-900 mb-2">{{ __('about.deep_experience_coverage') }}</h3>
                        <p class="text-secondary-600 leading-relaxed">{{ __('about.deep_experience_coverage_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Structure & Specialized Competencies Section -->
    <section class="py-24 bg-secondary-50">
        <div class="container mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-4">
                    {{ __('about.team_structure_title') }}
                </h2>
                <div class="w-24 h-1 bg-primary-600 mx-auto"></div>
            </div>

            <!-- Team Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-5xl mx-auto">
                <!-- Partners -->
                <div class="bg-white p-6 rounded-lg shadow-sm text-center hover:shadow-lg transition-shadow reveal-on-scroll">
                    <div class="text-4xl md:text-5xl font-bold text-primary-600 mb-2">4</div>
                    <div class="text-secondary-700 font-medium">{{ __('about.team_partners') }}</div>
                </div>

                <!-- Managers -->
                <div class="bg-white p-6 rounded-lg shadow-sm text-center hover:shadow-lg transition-shadow reveal-on-scroll" style="transition-delay: 50ms;">
                    <div class="text-4xl md:text-5xl font-bold text-primary-600 mb-2">7</div>
                    <div class="text-secondary-700 font-medium">{{ __('about.team_managers') }}</div>
                </div>

                <!-- Auditors -->
                <div class="bg-white p-6 rounded-lg shadow-sm text-center hover:shadow-lg transition-shadow reveal-on-scroll" style="transition-delay: 100ms;">
                    <div class="text-4xl md:text-5xl font-bold text-primary-600 mb-2">80</div>
                    <div class="text-secondary-700 font-medium">{{ __('about.team_auditors') }}</div>
                </div>

                <!-- Tax Experts -->
                <div class="bg-white p-6 rounded-lg shadow-sm text-center hover:shadow-lg transition-shadow reveal-on-scroll" style="transition-delay: 150ms;">
                    <div class="text-4xl md:text-5xl font-bold text-primary-600 mb-2">7</div>
                    <div class="text-secondary-700 font-medium">{{ __('about.team_tax_experts') }}</div>
                </div>

                <!-- Legal Consultant -->
                <div class="bg-white p-6 rounded-lg shadow-sm text-center hover:shadow-lg transition-shadow reveal-on-scroll" style="transition-delay: 200ms;">
                    <div class="text-4xl md:text-5xl font-bold text-primary-600 mb-2">1</div>
                    <div class="text-secondary-700 font-medium">{{ __('about.team_legal_consultant') }}</div>
                </div>

                <!-- Insurance Consultant -->
                <div class="bg-white p-6 rounded-lg shadow-sm text-center hover:shadow-lg transition-shadow reveal-on-scroll" style="transition-delay: 250ms;">
                    <div class="text-4xl md:text-5xl font-bold text-primary-600 mb-2">1</div>
                    <div class="text-secondary-700 font-medium">{{ __('about.team_insurance_consultant') }}</div>
                </div>

                <!-- Lawyers -->
                <div class="bg-white p-6 rounded-lg shadow-sm text-center hover:shadow-lg transition-shadow reveal-on-scroll" style="transition-delay: 300ms;">
                    <div class="text-4xl md:text-5xl font-bold text-primary-600 mb-2">2</div>
                    <div class="text-secondary-700 font-medium">{{ __('about.team_lawyers') }}</div>
                </div>

                <!-- Admin & Support -->
                <div class="bg-white p-6 rounded-lg shadow-sm text-center hover:shadow-lg transition-shadow reveal-on-scroll" style="transition-delay: 350ms;">
                    <div class="text-4xl md:text-5xl font-bold text-primary-600 mb-2">5</div>
                    <div class="text-secondary-700 font-medium">{{ __('about.team_admin_support') }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Commitment: Quality, Efficiency & Independence Section -->
    <section class="py-24 bg-white relative overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 opacity-10">
            <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80"
                alt="Background" class="w-full h-full object-cover">
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-12 reveal-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-4">
                    {{ __('about.commitment_title') }}
                </h2>
                <div class="w-24 h-1 bg-primary-600 mx-auto mb-8"></div>
                <p class="text-lg text-secondary-700 max-w-3xl mx-auto">
                    <span class="font-bold text-primary-600">{{ __('about.commitment_subtitle') }}</span>
                    {{ __('about.commitment_desc') }}
                </p>
            </div>

            <!-- Commitment Grid -->
            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <!-- Confidentiality -->
                <div class="bg-white p-8 rounded-lg shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow reveal-on-scroll">
                    <div class="flex items-start gap-5">
                        <div class="flex-shrink-0 w-14 h-14 bg-primary-50 rounded-lg flex items-center justify-center text-primary-600">
                            <i data-lucide="lock" class="w-7 h-7"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-secondary-900 mb-2">{{ __('about.commitment_confidentiality') }}</h3>
                            <p class="text-secondary-600 leading-relaxed">{{ __('about.commitment_confidentiality_desc') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Independence -->
                <div class="bg-white p-8 rounded-lg shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow reveal-on-scroll" style="transition-delay: 100ms;">
                    <div class="flex items-start gap-5">
                        <div class="flex-shrink-0 w-14 h-14 bg-primary-50 rounded-lg flex items-center justify-center text-primary-600">
                            <i data-lucide="scale" class="w-7 h-7"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-secondary-900 mb-2">{{ __('about.commitment_independence') }}</h3>
                            <p class="text-secondary-600 leading-relaxed">{{ __('about.commitment_independence_desc') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Efficiency -->
                <div class="bg-white p-8 rounded-lg shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow reveal-on-scroll" style="transition-delay: 200ms;">
                    <div class="flex items-start gap-5">
                        <div class="flex-shrink-0 w-14 h-14 bg-primary-50 rounded-lg flex items-center justify-center text-primary-600">
                            <i data-lucide="settings" class="w-7 h-7"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-secondary-900 mb-2">{{ __('about.commitment_efficiency') }}</h3>
                            <p class="text-secondary-600 leading-relaxed">{{ __('about.commitment_efficiency_desc') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Professional Commitment -->
                <div class="bg-white p-8 rounded-lg shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow reveal-on-scroll" style="transition-delay: 300ms;">
                    <div class="flex items-start gap-5">
                        <div class="flex-shrink-0 w-14 h-14 bg-primary-50 rounded-lg flex items-center justify-center text-primary-600">
                            <i data-lucide="handshake" class="w-7 h-7"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-secondary-900 mb-2">{{ __('about.commitment_professional') }}</h3>
                            <p class="text-secondary-600 leading-relaxed">{{ __('about.commitment_professional_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Values -->
    <section class="py-24 bg-primary-900 text-white relative overflow-hidden">
        <!-- Decoration BG -->
        <div
            class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10">
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-primary-400 font-bold uppercase tracking-widest text-sm mb-4">
                    {{ __('about.values_title') }}
                </h2>
                <h3 class="text-3xl md:text-5xl font-bold text-white mb-6">{{ __('about.identity_desc') }}</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Value 1: Integrity -->
                <div
                    class="bg-white/5 backdrop-blur-sm p-8 rounded-sm border border-white/10 hover:bg-white/10 transition-colors group reveal-on-scroll">
                    <i data-lucide="shield-check"
                        class="w-10 h-10 text-primary-400 mb-6 group-hover:scale-110 transition-transform"></i>
                    <h3 class="text-xl font-bold mb-3">{{ __('about.value_1') }}</h3>
                    <p class="text-secondary-300 leading-relaxed">{{ __('about.value_1_desc') }}</p>
                </div>

                <!-- Value 2: Objectivity -->
                <div class="bg-white/5 backdrop-blur-sm p-8 rounded-sm border border-white/10 hover:bg-white/10 transition-colors group reveal-on-scroll"
                    style="transition-delay: 100ms;">
                    <i data-lucide="scale"
                        class="w-10 h-10 text-primary-400 mb-6 group-hover:scale-110 transition-transform"></i>
                    <h3 class="text-xl font-bold mb-3">{{ __('about.value_2') }}</h3>
                    <p class="text-secondary-300 leading-relaxed">{{ __('about.value_2_desc') }}</p>
                </div>

                <!-- Value 3: Independence -->
                <div class="bg-white/5 backdrop-blur-sm p-8 rounded-sm border border-white/10 hover:bg-white/10 transition-colors group reveal-on-scroll"
                    style="transition-delay: 200ms;">
                    <i data-lucide="user-check"
                        class="w-10 h-10 text-primary-400 mb-6 group-hover:scale-110 transition-transform"></i>
                    <h3 class="text-xl font-bold mb-3">{{ __('about.value_3') }}</h3>
                    <p class="text-secondary-300 leading-relaxed">{{ __('about.value_3_desc') }}</p>
                </div>

                <!-- Value 4: Confidentiality -->
                <div class="bg-white/5 backdrop-blur-sm p-8 rounded-sm border border-white/10 hover:bg-white/10 transition-colors group reveal-on-scroll"
                    style="transition-delay: 300ms;">
                    <i data-lucide="lock"
                        class="w-10 h-10 text-primary-400 mb-6 group-hover:scale-110 transition-transform"></i>
                    <h3 class="text-xl font-bold mb-3">{{ __('about.value_4') }}</h3>
                    <p class="text-secondary-300 leading-relaxed">{{ __('about.value_4_desc') }}</p>
                </div>

                <!-- Value 5: Quality -->
                <div class="bg-white/5 backdrop-blur-sm p-8 rounded-sm border border-white/10 hover:bg-white/10 transition-colors group reveal-on-scroll"
                    style="transition-delay: 400ms;">
                    <i data-lucide="award"
                        class="w-10 h-10 text-primary-400 mb-6 group-hover:scale-110 transition-transform"></i>
                    <h3 class="text-xl font-bold mb-3">{{ __('about.value_5') }}</h3>
                    <p class="text-secondary-300 leading-relaxed">{{ __('about.value_5_desc') }}</p>
                </div>

                <!-- Value 6: Continuous Development -->
                <div class="bg-white/5 backdrop-blur-sm p-8 rounded-sm border border-white/10 hover:bg-white/10 transition-colors group reveal-on-scroll"
                    style="transition-delay: 500ms;">
                    <i data-lucide="trending-up"
                        class="w-10 h-10 text-primary-400 mb-6 group-hover:scale-110 transition-transform"></i>
                    <h3 class="text-xl font-bold mb-3">{{ __('about.value_6') }}</h3>
                    <p class="text-secondary-300 leading-relaxed">{{ __('about.value_6_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Office Experience & Achievements -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2 reveal-on-scroll">
                    <h2 class="text-primary-600 font-bold uppercase tracking-widest text-sm mb-4">
                        {{ __('about.experience_title') }}
                    </h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-6">
                        {{ __('about.experience_subtitle') }}
                    </h3>
                    <p class="text-secondary-600 leading-relaxed text-justify mb-8 text-lg">
                        {{ __('about.experience_desc') }}
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="mt-1 bg-primary-50 p-1 rounded-full text-primary-600">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            <span class="text-secondary-700 font-medium">{{ __('about.achievement_1') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="mt-1 bg-primary-50 p-1 rounded-full text-primary-600">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            <span class="text-secondary-700 font-medium">{{ __('about.achievement_2') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="mt-1 bg-primary-50 p-1 rounded-full text-primary-600">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            <span class="text-secondary-700 font-medium">{{ __('about.achievement_3') }}</span>
                        </li>
                    </ul>
                </div>

                <div class="lg:w-1/2 grid grid-cols-2 gap-6 reveal-on-scroll" style="transition-delay: 200ms;">
                    <div
                        class="bg-secondary-50 p-8 rounded-sm text-center border border-secondary-100 hover:border-primary-200 hover:bg-white hover:shadow-lg transition-all duration-300">
                        <h4 class="text-4xl md:text-5xl font-bold text-primary-600 mb-2">500+</h4>
                        <p class="text-secondary-500 font-bold uppercase tracking-wider text-sm">
                            {{ __('about.stat_clients') }}
                        </p>
                    </div>
                    <div
                        class="bg-secondary-50 p-8 rounded-sm text-center border border-secondary-100 hover:border-primary-200 hover:bg-white hover:shadow-lg transition-all duration-300">
                        <h4 class="text-4xl md:text-5xl font-bold text-primary-600 mb-2">48+</h4>
                        <p class="text-secondary-500 font-bold uppercase tracking-wider text-sm">
                            {{ __('about.stat_years') }}
                        </p>
                    </div>
                    <div
                        class="bg-secondary-50 p-8 rounded-sm text-center border border-secondary-100 hover:border-primary-200 hover:bg-white hover:shadow-lg transition-all duration-300">
                        <h4 class="text-4xl md:text-5xl font-bold text-primary-600 mb-2">50+</h4>
                        <p class="text-secondary-500 font-bold uppercase tracking-wider text-sm">
                            {{ __('about.stat_experts') }}
                        </p>
                    </div>
                    <div
                        class="bg-secondary-50 p-8 rounded-sm text-center border border-secondary-100 hover:border-primary-200 hover:bg-white hover:shadow-lg transition-all duration-300">
                        <h4 class="text-4xl md:text-5xl font-bold text-primary-600 mb-2">100%</h4>
                        <p class="text-secondary-500 font-bold uppercase tracking-wider text-sm">
                            {{ __('about.stat_commitment') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-24 bg-secondary-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-4">
                    {{ __('about.why_choose_us_title') }}
                </h2>
                <div class="w-24 h-1 bg-primary-600 mx-auto"></div>
            </div>

            <div class="space-y-6 max-w-4xl mx-auto">
                <!-- Experience -->
                <div class="bg-white p-6 rounded-lg shadow-sm flex items-start gap-5 reveal-on-scroll">
                    <div class="flex-shrink-0 w-14 h-14 bg-primary-600 rounded-lg flex items-center justify-center text-white">
                        <i data-lucide="award" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-secondary-900 mb-1">{{ __('about.why_experience_title') }}</h3>
                        <p class="text-secondary-600">{{ __('about.why_experience_desc') }}</p>
                    </div>
                </div>

                <!-- Team -->
                <div class="bg-white p-6 rounded-lg shadow-sm flex items-start gap-5 reveal-on-scroll" style="transition-delay: 100ms;">
                    <div class="flex-shrink-0 w-14 h-14 bg-primary-600 rounded-lg flex items-center justify-center text-white">
                        <i data-lucide="users" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-secondary-900 mb-1">{{ __('about.why_team_title') }}</h3>
                        <p class="text-secondary-600">{{ __('about.why_team_desc') }}</p>
                    </div>
                </div>

                <!-- Standards -->
                <div class="bg-white p-6 rounded-lg shadow-sm flex items-start gap-5 reveal-on-scroll" style="transition-delay: 200ms;">
                    <div class="flex-shrink-0 w-14 h-14 bg-primary-600 rounded-lg flex items-center justify-center text-white">
                        <i data-lucide="check-circle" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-secondary-900 mb-1">{{ __('about.why_standards_title') }}</h3>
                        <p class="text-secondary-600">{{ __('about.why_standards_desc') }}</p>
                    </div>
                </div>

                <!-- Coverage -->
                <div class="bg-white p-6 rounded-lg shadow-sm flex items-start gap-5 reveal-on-scroll" style="transition-delay: 300ms;">
                    <div class="flex-shrink-0 w-14 h-14 bg-primary-600 rounded-lg flex items-center justify-center text-white">
                        <i data-lucide="globe" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-secondary-900 mb-1">{{ __('about.why_coverage_title') }}</h3>
                        <p class="text-secondary-600">{{ __('about.why_coverage_desc') }}</p>
                    </div>
                </div>

                <!-- Tools -->
                <div class="bg-white p-6 rounded-lg shadow-sm flex items-start gap-5 reveal-on-scroll" style="transition-delay: 400ms;">
                    <div class="flex-shrink-0 w-14 h-14 bg-primary-600 rounded-lg flex items-center justify-center text-white">
                        <i data-lucide="wrench" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-secondary-900 mb-1">{{ __('about.why_tools_title') }}</h3>
                        <p class="text-secondary-600">{{ __('about.why_tools_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Organizational Structure -->
    <section id="teams" class="py-24 bg-secondary-50 overflow-hidden">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-primary-600 font-bold uppercase tracking-widest text-sm mb-4 reveal-on-scroll">
                {{ __('about.structure_title') }}
            </h2>
            <h3 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-16 reveal-on-scroll">
                {{ __('about.structure_subtitle') }}
            </h3>

            <!-- Desktop Structure Tree Visualization -->
            <div class="hidden md:flex flex-col items-center reveal-on-scroll">
                <!-- Level 1: Board/Manager -->
                <div
                    class="bg-primary-900 text-white p-6 rounded-sm shadow-xl w-72 z-10 transition-transform hover:scale-105 border-b-4 border-primary-500">
                    <i data-lucide="users" class="mx-auto mb-3 w-8 h-8 text-primary-300"></i>
                    <h3 class="font-bold text-lg mb-1">{{ __('about.structure_top') }}</h3>
                    <p class="text-primary-200 text-sm">{{ __('about.structure_top_desc') }}</p>
                </div>

                <!-- Vertical Line -->
                <div class="h-16 w-0.5 bg-secondary-300"></div>

                <!-- Horizontal Line -->
                <div class="h-0.5 w-[80%] bg-secondary-300 relative">
                    <!-- Vertical Connectors -->
                    <div class="absolute top-0 left-0 h-10 w-0.5 bg-secondary-300 transform translate-y-0"></div>
                    <div class="absolute top-0 left-[33%] h-10 w-0.5 bg-secondary-300 transform translate-y-0"></div>
                    <div class="absolute top-0 right-[33%] h-10 w-0.5 bg-secondary-300 transform translate-y-0"></div>
                    <div class="absolute top-0 right-0 h-10 w-0.5 bg-secondary-300 transform translate-y-0"></div>
                </div>

                <!-- Vertical Spacing -->
                <div class="h-10"></div>

                <!-- Level 2: Departments -->
                <div class="grid grid-cols-4 gap-8 w-full max-w-6xl">
                    <!-- Dept 1 -->
                    <div
                        class="bg-white p-6 rounded-sm shadow-lg border-t-4 border-secondary-400 hover:border-primary-500 hover:-translate-y-2 transition-all">
                        <div
                            class="w-14 h-14 bg-secondary-50 rounded-full flex items-center justify-center mx-auto mb-4 text-primary-600">
                            <i data-lucide="calculator" class="w-7 h-7"></i>
                        </div>
                        <h4 class="font-bold text-secondary-900">{{ __('about.dept_audit') }}</h4>
                    </div>
                    <!-- Dept 2 -->
                    <div
                        class="bg-white p-6 rounded-sm shadow-lg border-t-4 border-secondary-400 hover:border-primary-500 hover:-translate-y-2 transition-all">
                        <div
                            class="w-14 h-14 bg-secondary-50 rounded-full flex items-center justify-center mx-auto mb-4 text-primary-600">
                            <i data-lucide="file-text" class="w-7 h-7"></i>
                        </div>
                        <h4 class="font-bold text-secondary-900">{{ __('about.dept_tax') }}</h4>
                    </div>
                    <!-- Dept 3 -->
                    <div
                        class="bg-white p-6 rounded-sm shadow-lg border-t-4 border-secondary-400 hover:border-primary-500 hover:-translate-y-2 transition-all">
                        <div
                            class="w-14 h-14 bg-secondary-50 rounded-full flex items-center justify-center mx-auto mb-4 text-primary-600">
                            <i data-lucide="briefcase" class="w-7 h-7"></i>
                        </div>
                        <h4 class="font-bold text-secondary-900">{{ __('about.dept_consulting') }}</h4>
                    </div>
                    <!-- Dept 4 -->
                    <div
                        class="bg-white p-6 rounded-sm shadow-lg border-t-4 border-secondary-400 hover:border-primary-500 hover:-translate-y-2 transition-all">
                        <div
                            class="w-14 h-14 bg-secondary-50 rounded-full flex items-center justify-center mx-auto mb-4 text-primary-600">
                            <i data-lucide="scale" class="w-7 h-7"></i>
                        </div>
                        <h4 class="font-bold text-secondary-900">{{ __('about.dept_legal') }}</h4>
                    </div>
                </div>
            </div>

            <!-- Mobile Structure Stack -->
            <div class="md:hidden space-y-4">
                <div class="bg-primary-900 text-white p-6 rounded-sm shadow-lg border-l-4 border-primary-500">
                    <h3 class="font-bold text-xl mb-1">{{ __('about.structure_top') }}</h3>
                    <p class="text-primary-200 text-sm">{{ __('about.structure_top_desc') }}</p>
                </div>
                <div class="flex justify-center"><i data-lucide="arrow-down" class="text-secondary-400 h-8 w-8"></i>
                </div>

                <div class="bg-white p-4 rounded-sm shadow-md border-r-4 border-primary-500 text-right">
                    <h4 class="font-bold text-secondary-800">{{ __('about.dept_audit') }}</h4>
                </div>
                <div class="bg-white p-4 rounded-sm shadow-md border-r-4 border-primary-500 text-right">
                    <h4 class="font-bold text-secondary-800">{{ __('about.dept_tax') }}</h4>
                </div>
                <div class="bg-white p-4 rounded-sm shadow-md border-r-4 border-primary-500 text-right">
                    <h4 class="font-bold text-secondary-800">{{ __('about.dept_consulting') }}</h4>
                </div>
                <div class="bg-white p-4 rounded-sm shadow-md border-r-4 border-primary-500 text-right">
                    <h4 class="font-bold text-secondary-800">{{ __('about.dept_legal') }}</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Professional Bodies -->
    <section id="partners" class="py-24 bg-white border-t border-secondary-100">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-secondary-900 mb-6 reveal-on-scroll text-2xl md:text-3xl">
                {{ __('about.partners_title') }}
            </h2>
            <p class="text-secondary-500 mb-12 max-w-2xl mx-auto reveal-on-scroll">{{ __('about.partners_desc') }}</p>

            <div class="flex flex-wrap justify-center gap-8 reveal-on-scroll">
                <div
                    class="flex items-center gap-3 border border-secondary-200 rounded-sm px-8 py-4 hover:shadow-lg bg-white hover:border-primary-300 transition-all duration-300 group">
                    <i data-lucide="building"
                        class="w-6 h-6 text-secondary-400 group-hover:text-primary-600 transition-colors"></i>
                    <span
                        class="font-bold text-secondary-700 group-hover:text-secondary-900 transition-colors">{{ __('about.partner_finance') }}</span>
                </div>
                <div
                    class="flex items-center gap-3 border border-secondary-200 rounded-sm px-8 py-4 hover:shadow-lg bg-white hover:border-primary-300 transition-all duration-300 group">
                    <i data-lucide="file-check"
                        class="w-6 h-6 text-secondary-400 group-hover:text-primary-600 transition-colors"></i>
                    <span
                        class="font-bold text-secondary-700 group-hover:text-secondary-900 transition-colors">{{ __('about.partner_tax') }}</span>
                </div>
                <div
                    class="flex items-center gap-3 border border-secondary-200 rounded-sm px-8 py-4 hover:shadow-lg bg-white hover:border-primary-300 transition-all duration-300 group">
                    <i data-lucide="award"
                        class="w-6 h-6 text-secondary-400 group-hover:text-primary-600 transition-colors"></i>
                    <span
                        class="font-bold text-secondary-700 group-hover:text-secondary-900 transition-colors">{{ __('about.partner_accountants') }}</span>
                </div>
                <div
                    class="flex items-center gap-3 border border-secondary-200 rounded-sm px-8 py-4 hover:shadow-lg bg-white hover:border-primary-300 transition-all duration-300 group">
                    <i data-lucide="globe-2"
                        class="w-6 h-6 text-secondary-400 group-hover:text-primary-600 transition-colors"></i>
                    <span
                        class="font-bold text-secondary-700 group-hover:text-secondary-900 transition-colors">{{ __('about.partner_investment') }}</span>
                </div>
                <div
                    class="flex items-center gap-3 border border-secondary-200 rounded-sm px-8 py-4 hover:shadow-lg bg-white hover:border-primary-300 transition-all duration-300 group">
                    <i data-lucide="bar-chart-3"
                        class="w-6 h-6 text-secondary-400 group-hover:text-primary-600 transition-colors"></i>
                    <span
                        class="font-bold text-secondary-700 group-hover:text-secondary-900 transition-colors">{{ __('about.partner_control') }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Component -->
    <x-footer />

    <!-- Scripts -->
    <script>
        lucide.createIcons();

        // Reveal on scroll
        const observeElements = () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.1
            });

            document.querySelectorAll('.reveal-on-scroll').forEach((el) => {
                observer.observe(el);
            });
        };

        document.addEventListener('DOMContentLoaded', observeElements);
    </script>
</body>

</html>