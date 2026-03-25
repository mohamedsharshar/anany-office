<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Support\SiteBranding::pageTitle(__('home.hero_title_1')) }}</title>

    {{-- SEO Meta Tags --}}
    <x-seo-meta
        :title="__('home.hero_title_1')"
        :description="__('home.hero_description')"
    />

    {{-- Structured Data --}}
    <x-structured-data />

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://unpkg.com">
    <link rel="preconnect" href="https://images.unsplash.com">

    <!-- DNS Prefetch -->
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://images.unsplash.com">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts with display swap -->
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
                    }
                }
            }
        }
    </script>

    <style>
        html { scroll-behavior: smooth; }

        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .reveal-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .hero-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #0c4a6e 50%, #075985 100%);
        }
    </style>
</head>

<body class="font-sans text-secondary-700 bg-white antialiased selection:bg-primary-500 selection:text-white">

    <x-navbar />

    <!-- Hero Section -->
    <header class="relative min-h-screen flex items-center hero-gradient text-white overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=50"
                alt="Hero Background" class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-t from-secondary-950/90 via-secondary-900/50 to-transparent"></div>
        </div>

        <!-- Decorative Elements -->
        <div class="absolute top-40 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-96 h-96 bg-primary-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 {{ app()->getLocale() == 'ar' ? 'right-20' : 'left-20' }} w-72 h-72 bg-primary-400/10 rounded-full blur-3xl"></div>

        <div class="container mx-auto px-4 md:px-6 relative z-10 pt-20">
            <div class="grid lg:grid-cols-2 gap-12 items-center min-h-[80vh]">
                <!-- Content -->
                <div class="space-y-8 text-center lg:text-start">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-500/20 border border-primary-400/30 text-primary-200 text-sm backdrop-blur-sm reveal-on-scroll">
                        <span class="w-2 h-2 rounded-full bg-primary-400 animate-pulse"></span>
                        <span>{{ __('home.hero_years_exp') }}</span>
                    </div>

                    <h1 class="text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-extrabold leading-tight tracking-tight reveal-on-scroll" style="transition-delay: 100ms;">
                        {{ __('home.hero_title_1') }}
                        <span class="block text-primary-400 mt-2">{{ __('home.hero_title_2') }}</span>
                    </h1>

                    <p class="text-lg md:text-xl text-secondary-300 leading-relaxed max-w-xl mx-auto lg:mx-0 reveal-on-scroll" style="transition-delay: 200ms;">
                        {{ __('home.hero_description') }}
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start reveal-on-scroll" style="transition-delay: 300ms;">
                        @auth
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('dashboard') }}" class="px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white font-semibold tracking-wide transition-all shadow-lg shadow-primary-600/25 hover:shadow-xl flex items-center justify-center gap-2">
                                    {{ __('home.dashboard') }}
                                    <i data-lucide="{{ app()->getLocale() == 'ar' ? 'arrow-left' : 'arrow-right' }}" class="w-5 h-5"></i>
                                </a>
                            @else
                                <a href="#services" class="px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white font-semibold tracking-wide transition-all shadow-lg shadow-primary-600/25 hover:shadow-xl flex items-center justify-center gap-2">
                                    {{ __('home.explore_services') }}
                                    <i data-lucide="{{ app()->getLocale() == 'ar' ? 'arrow-left' : 'arrow-right' }}" class="w-5 h-5"></i>
                                </a>
                            @endif
                        @else
                            <a href="{{ route('quote.request') }}" class="px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white font-semibold tracking-wide transition-all shadow-lg shadow-primary-600/25 hover:shadow-xl flex items-center justify-center gap-2">
                                {{ __('services.audit.cta_button') }}
                                <i data-lucide="{{ app()->getLocale() == 'ar' ? 'arrow-left' : 'arrow-right' }}" class="w-5 h-5"></i>
                            </a>
                            <a href="{{ route('login') }}" class="px-8 py-4 bg-transparent border-2 border-white/30 text-white hover:bg-white hover:text-secondary-900 font-semibold tracking-wide transition-all flex items-center justify-center gap-2">
                                {{ __('nav.login') }}
                            </a>
                        @endauth
                    </div>

                    <!-- Stats -->
                    <div class="flex flex-wrap justify-center lg:justify-start gap-8 pt-8 border-t border-white/10 reveal-on-scroll" style="transition-delay: 400ms;">
                        <div class="text-center">
                            <div class="text-3xl md:text-4xl font-bold text-white">48+</div>
                            <div class="text-secondary-400 text-sm uppercase tracking-wide">{{ app()->getLocale() == 'ar' ? 'سنة خبرة' : 'Years Experience' }}</div>
                        </div>
                        <div class="w-px bg-white/20 hidden sm:block"></div>
                        <div class="text-center">
                            <div class="text-3xl md:text-4xl font-bold text-white">500+</div>
                            <div class="text-secondary-400 text-sm uppercase tracking-wide">{{ app()->getLocale() == 'ar' ? 'عميل' : 'Clients' }}</div>
                        </div>
                        <div class="w-px bg-white/20 hidden sm:block"></div>
                        <div class="text-center">
                            <div class="text-3xl md:text-4xl font-bold text-white">100%</div>
                            <div class="text-secondary-400 text-sm uppercase tracking-wide">{{ app()->getLocale() == 'ar' ? 'رضا العملاء' : 'Satisfaction' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Hero Card -->
                <div class="hidden lg:block reveal-on-scroll" style="transition-delay: 300ms;">
                    <div class="relative">
                        <div class="bg-white/5 backdrop-blur-xl p-8 rounded-2xl border border-white/10 shadow-2xl">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="w-14 h-14 bg-primary-600 rounded-xl flex items-center justify-center shadow-lg">
                                    <i data-lucide="shield-check" class="w-7 h-7 text-white"></i>
                                </div>
                                <div>
                                    <p class="text-secondary-400 text-sm">{{ __('home.hero_trusted_solutions') }}</p>
                                    <p class="text-xl font-bold text-white">{{ app()->getLocale() == 'ar' ? 'خدمات موثوقة' : 'Trusted Services' }}</p>
                                </div>
                            </div>

                            <div class="space-y-4 mb-6">
                                <div class="flex items-center gap-3">
                                    <i data-lucide="check-circle" class="w-5 h-5 text-primary-400"></i>
                                    <span class="text-secondary-300">{{ app()->getLocale() == 'ar' ? 'مراجعة وتدقيق الحسابات' : 'Audit & Assurance' }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <i data-lucide="check-circle" class="w-5 h-5 text-primary-400"></i>
                                    <span class="text-secondary-300">{{ app()->getLocale() == 'ar' ? 'الاستشارات الضريبية' : 'Tax Consulting' }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <i data-lucide="check-circle" class="w-5 h-5 text-primary-400"></i>
                                    <span class="text-secondary-300">{{ app()->getLocale() == 'ar' ? 'الخدمات القانونية' : 'Legal Services' }}</span>
                                </div>
                            </div>

                            <div class="pt-6 border-t border-white/10">
                                <p class="text-primary-300 text-sm">{{ __('home.hero_clients_trust') }}</p>
                            </div>
                        </div>

                        <!-- Floating Badge -->
                        <div class="absolute -bottom-4 {{ app()->getLocale() == 'ar' ? '-left-4' : '-right-4' }} bg-primary-600 text-white px-4 py-2 rounded-lg shadow-lg">
                            <div class="flex items-center gap-2">
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                <span class="font-bold">4.9/5</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
            <a href="#about" class="text-white/50 hover:text-white transition-colors">
                <i data-lucide="chevron-down" class="w-8 h-8"></i>
            </a>
        </div>
    </header>

    <!-- About Section -->
    <section id="about" class="py-24 bg-white">
        <div class="container mx-auto px-4 md:px-6">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="reveal-on-scroll">
                    <h2 class="text-primary-600 font-bold uppercase tracking-widest text-sm mb-4">{{ __('home.about_us') }}</h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-6 leading-snug">{{ __('home.about_us_title') }}</h3>
                    <p class="text-secondary-600 text-lg leading-relaxed mb-8">{{ __('home.about_us_desc') }}</p>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="text-primary-600 mt-1 w-5 h-5 flex-shrink-0"></i>
                            <p class="font-medium text-secondary-700">{{ __('home.about_check_1') }}</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="text-primary-600 mt-1 w-5 h-5 flex-shrink-0"></i>
                            <p class="font-medium text-secondary-700">{{ __('home.about_check_2') }}</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="text-primary-600 mt-1 w-5 h-5 flex-shrink-0"></i>
                            <p class="font-medium text-secondary-700">{{ __('home.about_check_3') }}</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="text-primary-600 mt-1 w-5 h-5 flex-shrink-0"></i>
                            <p class="font-medium text-secondary-700">{{ __('home.about_check_4') }}</p>
                        </div>
                    </div>
                </div>
                <div class="relative reveal-on-scroll max-w-[26rem] sm:max-w-[30rem] lg:max-w-[32rem] mx-auto" style="transition-delay: 200ms;">
                    <img src="{{ \App\Support\SiteBranding::assetUrl('anany_about_img.jpeg') }}"
                        alt="About Us" class="w-full h-[420px] sm:h-[500px] lg:h-[560px] rounded-sm shadow-2xl object-cover object-top grayscale hover:grayscale-0 transition-all duration-700">
                    <div class="absolute -bottom-6 -right-6 w-full h-full border-2 border-primary-100 -z-10 hidden lg:block"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Commitment Section -->
    <section class="py-20 bg-secondary-50">
        <div class="container mx-auto px-4 md:px-6">
            <!-- Section Header -->
            <div class="text-center mb-12 reveal-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-4">
                    {{ __('about.commitment_title') }}
                </h2>
                <div class="w-24 h-1 bg-primary-600 mx-auto mb-6"></div>
                <p class="text-lg text-secondary-600 max-w-3xl mx-auto">
                    <span class="font-bold text-primary-600">{{ __('about.commitment_subtitle') }}</span>
                    {{ __('about.commitment_desc') }}
                </p>
            </div>

            <!-- Commitment Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-6xl mx-auto">
                <!-- Confidentiality -->
                <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-xl transition-shadow reveal-on-scroll">
                    <div class="w-14 h-14 bg-primary-50 rounded-full flex items-center justify-center text-primary-600 mx-auto mb-4">
                        <i data-lucide="lock" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-lg font-bold text-secondary-900 mb-2">{{ __('about.commitment_confidentiality') }}</h3>
                    <p class="text-secondary-600 text-sm leading-relaxed">{{ __('about.commitment_confidentiality_desc') }}</p>
                </div>

                <!-- Independence -->
                <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-xl transition-shadow reveal-on-scroll" style="transition-delay: 100ms;">
                    <div class="w-14 h-14 bg-primary-50 rounded-full flex items-center justify-center text-primary-600 mx-auto mb-4">
                        <i data-lucide="scale" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-lg font-bold text-secondary-900 mb-2">{{ __('about.commitment_independence') }}</h3>
                    <p class="text-secondary-600 text-sm leading-relaxed">{{ __('about.commitment_independence_desc') }}</p>
                </div>

                <!-- Efficiency -->
                <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-xl transition-shadow reveal-on-scroll" style="transition-delay: 200ms;">
                    <div class="w-14 h-14 bg-primary-50 rounded-full flex items-center justify-center text-primary-600 mx-auto mb-4">
                        <i data-lucide="settings" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-lg font-bold text-secondary-900 mb-2">{{ __('about.commitment_efficiency') }}</h3>
                    <p class="text-secondary-600 text-sm leading-relaxed">{{ __('about.commitment_efficiency_desc') }}</p>
                </div>

                <!-- Professional Commitment -->
                <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-xl transition-shadow reveal-on-scroll" style="transition-delay: 300ms;">
                    <div class="w-14 h-14 bg-primary-50 rounded-full flex items-center justify-center text-primary-600 mx-auto mb-4">
                        <i data-lucide="handshake" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-lg font-bold text-secondary-900 mb-2">{{ __('about.commitment_professional') }}</h3>
                    <p class="text-secondary-600 text-sm leading-relaxed">{{ __('about.commitment_professional_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="py-20 bg-secondary-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10"></div>
        <div class="container mx-auto px-4 md:px-6 relative z-10">
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-secondary-800/50 p-8 rounded-sm border border-secondary-700 hover:bg-secondary-800 transition-colors reveal-on-scroll">
                    <div class="w-14 h-14 bg-primary-600 rounded-sm flex items-center justify-center mb-6 shadow-lg">
                        <i data-lucide="globe" class="text-white w-7 h-7"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">{{ __('home.vision_title') }}</h3>
                    <p class="text-secondary-300 leading-relaxed">{{ __('home.vision_desc') }}</p>
                </div>
                <div class="bg-secondary-800/50 p-8 rounded-sm border border-secondary-700 hover:bg-secondary-800 transition-colors reveal-on-scroll" style="transition-delay: 100ms;">
                    <div class="w-14 h-14 bg-primary-600 rounded-sm flex items-center justify-center mb-6 shadow-lg">
                        <i data-lucide="target" class="text-white w-7 h-7"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">{{ __('home.mission_title') }}</h3>
                    <p class="text-secondary-300 leading-relaxed">{{ __('home.mission_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-24 bg-secondary-50">
        <div class="container mx-auto px-4 md:px-6">
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900">{{ __('home.values_title') }}</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                @php
                    $values = [
                        ['icon' => 'shield-check', 'title' => __('home.value_integrity')],
                        ['icon' => 'scale', 'title' => __('home.value_objectivity')],
                        ['icon' => 'user-check', 'title' => __('home.value_independence')],
                        ['icon' => 'lock', 'title' => __('home.value_confidentiality')],
                        ['icon' => 'award', 'title' => __('home.value_quality')],
                        ['icon' => 'trending-up', 'title' => __('home.value_development')],
                    ];
                @endphp
                @foreach($values as $index => $value)
                    <div class="bg-white p-6 rounded-sm shadow-sm hover:shadow-lg transition-all text-center group reveal-on-scroll" style="transition-delay: {{ $index * 50 }}ms;">
                        <div class="w-14 h-14 bg-primary-50 text-primary-600 rounded-sm flex items-center justify-center mx-auto mb-4 group-hover:bg-primary-600 group-hover:text-white transition-colors">
                            <i data-lucide="{{ $value['icon'] }}" class="w-7 h-7"></i>
                        </div>
                        <h3 class="font-bold text-secondary-900">{{ $value['title'] }}</h3>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-24 bg-white">
        <div class="container mx-auto px-4 md:px-6">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal-on-scroll">
                <span class="text-primary-600 font-bold uppercase tracking-widest text-sm">{{ __('home.services') }}</span>
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mt-4 mb-4">{{ __('home.services_0_title') }}</h2>
                <p class="text-secondary-600 text-lg">{{ __('home.services_0_desc') }}</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $index => $service)
                    <div class="group bg-secondary-50 p-8 hover:shadow-xl transition-all duration-300 border-t-4 border-transparent hover:border-primary-600 reveal-on-scroll" style="transition-delay: {{ $index * 100 }}ms;">
                        <div class="w-14 h-14 bg-primary-50 text-primary-600 flex items-center justify-center mb-6 rounded-sm group-hover:bg-primary-600 group-hover:text-white transition-colors">
                            <i data-lucide="{{ $service->icon ?? 'briefcase' }}" class="w-7 h-7"></i>
                        </div>
                        <h3 class="text-xl font-bold text-secondary-900 mb-3 group-hover:text-primary-700 transition-colors">{{ $service->{'name_' . app()->getLocale()} }}</h3>
                        <p class="text-secondary-600 leading-relaxed">{{ Str::limit($service->{'description_' . app()->getLocale()}, 120) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12 reveal-on-scroll">
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white font-semibold transition-all shadow-lg">
                    {{ app()->getLocale() == 'ar' ? 'تواصل معنا لمعرفة المزيد' : 'Contact Us For More' }}
                    <i data-lucide="{{ app()->getLocale() == 'ar' ? 'arrow-left' : 'arrow-right' }}" class="w-5 h-5"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Sectors Section -->
    <section id="sectors" class="py-24 bg-secondary-50">
        <div class="container mx-auto px-4 md:px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 reveal-on-scroll">
                <div class="max-w-2xl">
                    <span class="text-primary-600 font-bold uppercase tracking-widest text-sm">{{ __('home.sectors') }}</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mt-3">{{ __('home.sectors_title') }}</h2>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                @foreach($sectors as $index => $sector)
                    <div class="bg-white hover:bg-primary-600 p-6 transition-all duration-300 group cursor-pointer border-t-4 border-transparent hover:border-primary-400 hover:shadow-lg reveal-on-scroll" style="transition-delay: {{ $index * 50 }}ms;">
                        <i data-lucide="{{ $sector->icon ?? 'building-2' }}" class="mx-auto mb-3 text-primary-600 group-hover:text-white transition-colors w-8 h-8"></i>
                        <h4 class="font-bold text-lg text-center text-secondary-900 group-hover:text-white transition-colors">{{ $sector->{'name_' . app()->getLocale()} }}</h4>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Investment Opportunities -->
    <section id="opportunities" class="py-24 bg-secondary-900 text-white relative overflow-hidden">
        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=50"
            alt="Chart" class="absolute inset-0 w-full h-full object-cover opacity-10">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/diagmonds-light.png')] opacity-10"></div>

        <div class="container mx-auto px-4 md:px-6 relative z-10 text-center">
            <div class="reveal-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">{{ __('home.opportunities_title') }}</h2>
                <p class="text-secondary-300 text-lg max-w-2xl mx-auto mb-12">{{ __('home.opportunities_desc') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6 max-w-5xl mx-auto mb-12">
                @foreach($opportunities as $index => $opportunity)
                    <div class="bg-white/5 backdrop-blur p-6 border border-white/10 hover:bg-white/10 transition-colors reveal-on-scroll" style="transition-delay: {{ $index * 100 }}ms;">
                        <h4 class="font-bold text-xl text-primary-400 mb-3">{{ $opportunity->{'title_' . app()->getLocale()} }}</h4>
                        <p class="text-sm text-secondary-300">{{ Str::limit($opportunity->{'description_' . app()->getLocale()}, 100) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="reveal-on-scroll" style="transition-delay: 300ms;">
                <a href="{{ route('investments') }}"
                    class="inline-flex items-center gap-2 px-8 py-4 bg-primary-600 hover:bg-primary-500 text-white font-bold rounded-sm shadow-lg hover:shadow-xl transition-all">
                    <i data-lucide="trending-up" class="w-5 h-5"></i>
                    {{ __('investment.title') }}
                    <i data-lucide="{{ app()->getLocale() == 'ar' ? 'arrow-left' : 'arrow-right' }}" class="w-5 h-5"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-24 bg-primary-50">
        <div class="container mx-auto px-4 md:px-6">
            <div class="bg-white rounded-sm shadow-xl overflow-hidden">
                <div class="grid lg:grid-cols-2">
                    <!-- Info -->
                    <div class="p-10 md:p-14 space-y-8 reveal-on-scroll">
                        <div>
                            <span class="text-primary-600 font-bold uppercase tracking-widest text-sm">{{ __('home.contact_section_title') }}</span>
                            <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mt-2">{{ __('home.contact_section_heading') }}</h2>
                            <p class="text-secondary-600 mt-4">{{ __('home.contact_section_desc') }}</p>
                        </div>

                        <div class="space-y-6">
                            <!-- Phone Numbers -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-primary-100 rounded-sm flex items-center justify-center text-primary-600 flex-shrink-0">
                                    <i data-lucide="phone" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-secondary-900">{{ __('contact.phone_label') }}</h4>
                                    <div class="text-secondary-600 text-sm" dir="ltr">
                                        <p>{{ __('contact.phone_main_1') }}</p>
                                        <p>{{ __('contact.mobile_1') }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Email & Website -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-primary-100 rounded-sm flex items-center justify-center text-primary-600 flex-shrink-0">
                                    <i data-lucide="mail" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-secondary-900">{{ __('contact.email_label') }}</h4>
                                    <p class="text-secondary-600"><a href="mailto:{{ __('contact.email') }}" class="hover:text-primary-600 transition-colors">{{ __('contact.email') }}</a></p>
                                    <p class="text-secondary-500 text-sm"><a href="https://{{ __('contact.website') }}" target="_blank" class="hover:text-primary-600 transition-colors">{{ __('contact.website') }}</a></p>
                                </div>
                            </div>
                            <!-- Main Office Address -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-primary-100 rounded-sm flex items-center justify-center text-primary-600 flex-shrink-0">
                                    <i data-lucide="map-pin" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-secondary-900">{{ __('contact.main_office_label') }}</h4>
                                    <p class="text-secondary-600 text-sm">{{ __('contact.main_office_address') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form -->
                    <div class="bg-primary-900 p-10 md:p-14 text-white reveal-on-scroll" style="transition-delay: 200ms;">
                        <h3 class="text-2xl font-bold mb-6">{{ __('home.contact_form_title') }}</h3>

                        <div id="home-js-messages" class="hidden mb-4 rounded-sm p-4"></div>

                        @if(session('success'))
                            <div class="bg-green-500/20 border border-green-400/30 text-green-200 px-4 py-3 rounded-sm mb-4">
                                <strong class="font-bold">{{ __('contact.success_message') }}</strong>
                            </div>
                        @endif

                        <form id="home-contact-form" action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="text" name="name" id="home-name" placeholder="{{ __('home.contact_form_name') }}"
                                class="w-full bg-white/10 border border-white/20 rounded-sm p-3 text-white placeholder-primary-200 focus:outline-none focus:bg-white/20 transition-colors">

                            <div class="grid grid-cols-2 gap-4">
                                <input type="email" name="email" id="home-email" placeholder="{{ __('home.contact_form_email') }}"
                                    class="w-full bg-white/10 border border-white/20 rounded-sm p-3 text-white placeholder-primary-200 focus:outline-none focus:bg-white/20 transition-colors">
                                <input type="tel" name="phone" id="home-phone" placeholder="{{ __('contact.phone_placeholder') }}"
                                    class="w-full bg-white/10 border border-white/20 rounded-sm p-3 text-white placeholder-primary-200 focus:outline-none focus:bg-white/20 transition-colors">
                            </div>

                            <select name="service_interested_in"
                                class="w-full bg-white/10 border border-white/20 rounded-sm p-3 text-white focus:outline-none focus:bg-white/20 transition-colors cursor-pointer [&>option]:text-secondary-900">
                                <option value="">{{ __('home.contact_form_service') }}</option>
                                <option value="audit">{{ __('home.contact_service_audit') }}</option>
                                <option value="tax">{{ __('home.contact_service_tax') }}</option>
                                <option value="legal">{{ __('home.contact_service_legal') }}</option>
                                <option value="consulting">{{ __('nav.advisory') }}</option>
                            </select>

                            <input type="text" name="subject" placeholder="{{ __('contact.subject_placeholder') }}"
                                class="w-full bg-white/10 border border-white/20 rounded-sm p-3 text-white placeholder-primary-200 focus:outline-none focus:bg-white/20 transition-colors">

                            <textarea rows="4" name="message" id="home-message" placeholder="{{ __('home.contact_form_message') }}"
                                class="w-full bg-white/10 border border-white/20 rounded-sm p-3 text-white placeholder-primary-200 focus:outline-none focus:bg-white/20 transition-colors resize-none"></textarea>

                            <button type="submit"
                                class="w-full bg-white text-primary-900 font-bold py-4 rounded-sm hover:bg-primary-50 transition-colors flex items-center justify-center gap-2">
                                <i data-lucide="send" class="w-5 h-5 rtl:rotate-180"></i>
                                {{ __('home.contact_form_submit') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-footer />

    <script>
        const safeCreateIcons = () => {
            if (window.lucide && typeof window.lucide.createIcons === 'function') {
                window.lucide.createIcons();
            }
        };

        // Reveal on scroll
        const observeElements = () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.reveal-on-scroll').forEach((el) => {
                observer.observe(el);
            });
        };

        document.addEventListener('DOMContentLoaded', () => {
            safeCreateIcons();
            observeElements();
        });

        // Custom Validation Function
        function validateHomeForm() {
            const name = document.getElementById('home-name').value.trim();
            const email = document.getElementById('home-email').value.trim();
            const phone = document.getElementById('home-phone').value.trim();
            const message = document.getElementById('home-message').value.trim();
            const errors = [];
            const isAr = '{{ app()->getLocale() }}' === 'ar';

            if (!name) {
                errors.push(isAr ? 'الاسم مطلوب' : 'Name is required');
            }
            if (!email) {
                errors.push(isAr ? 'البريد الإلكتروني مطلوب' : 'Email is required');
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                errors.push(isAr ? 'البريد الإلكتروني غير صالح' : 'Invalid email format');
            }
            if (!phone) {
                errors.push(isAr ? 'رقم الهاتف مطلوب' : 'Phone is required');
            }
            if (!message) {
                errors.push(isAr ? 'الرسالة مطلوبة' : 'Message is required');
            }

            return errors;
        }

        // Home Contact Form AJAX Submission
        const homeForm = document.getElementById('home-contact-form');
        if (homeForm) {
            homeForm.addEventListener('submit', async function(e) {
                e.preventDefault();

                const form = this;
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalBtnContent = submitBtn.innerHTML;
                const messagesDiv = document.getElementById('home-js-messages');

                // Reset messages
                if (messagesDiv) {
                    messagesDiv.classList.add('hidden');
                    messagesDiv.className = 'hidden mb-4 rounded-sm p-4';
                    messagesDiv.innerHTML = '';
                }

                // Custom Validation
                const validationErrors = validateHomeForm();
                if (validationErrors.length > 0) {
                    if (messagesDiv) {
                        messagesDiv.classList.remove('hidden');
                        messagesDiv.className = 'mb-4 rounded-sm p-4 bg-red-500/20 text-red-200 border border-red-400/30';
                        let errorHtml = '<ul class="list-disc list-inside">';
                        validationErrors.forEach(err => { errorHtml += `<li>${err}</li>`; });
                        errorHtml += '</ul>';
                        messagesDiv.innerHTML = errorHtml;
                    }
                    return;
                }

                // Disable button and show loading
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <svg class="animate-spin h-5 w-5 text-primary-900" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>{{ app()->getLocale() == 'ar' ? 'جاري الإرسال...' : 'Sending...' }}</span>
                `;

                try {
                    const formData = new FormData(form);
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                        body: formData
                    });

                    const data = await response.json();

                    if (messagesDiv) {
                        messagesDiv.classList.remove('hidden');

                        if (response.ok) {
                            form.reset();
                            messagesDiv.className = 'mb-4 rounded-sm p-4 bg-green-500/20 text-green-200 border border-green-400/30';
                            messagesDiv.innerHTML = `<strong class="font-bold">{{ app()->getLocale() == 'ar' ? 'تم بنجاح!' : 'Success!' }}</strong> ${data.message}`;
                        } else {
                            messagesDiv.className = 'mb-4 rounded-sm p-4 bg-red-500/20 text-red-200 border border-red-400/30';
                            if (data.errors) {
                                let errorHtml = '<ul class="list-disc list-inside">';
                                for (const [key, messages] of Object.entries(data.errors)) {
                                    messages.forEach(msg => { errorHtml += `<li>${msg}</li>`; });
                                }
                                errorHtml += '</ul>';
                                messagesDiv.innerHTML = errorHtml;
                            } else {
                                messagesDiv.innerHTML = data.message || '{{ app()->getLocale() == "ar" ? "حدث خطأ" : "Something went wrong" }}';
                            }
                        }
                    }

                } catch (error) {
                    console.error('Error:', error);
                    if (messagesDiv) {
                        messagesDiv.classList.remove('hidden');
                        messagesDiv.className = 'mb-4 rounded-sm p-4 bg-red-500/20 text-red-200 border border-red-400/30';
                        messagesDiv.innerHTML = '{{ app()->getLocale() == "ar" ? "حدث خطأ غير متوقع" : "An unexpected error occurred" }}';
                    }
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnContent;
                    safeCreateIcons();
                }
            });
        }

    </script>
</body>

</html>
