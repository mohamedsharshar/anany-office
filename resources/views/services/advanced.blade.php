<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Support\SiteBranding::pageTitle(__('services.advanced.title')) }}</title>

    {{-- SEO Meta Tags --}}
    <x-seo-meta :title="__('services.advanced.title')" :description="__('services.advanced.desc')"
        :url="route('services.advanced')" />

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
                        'hero-pattern': "linear-gradient(to right bottom, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.9)), url('https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=50')",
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
    <section class="relative min-h-[65vh] flex items-center overflow-hidden pt-24 pb-20 text-white"
        style="background: linear-gradient(135deg, #0f172a 0%, #0c4a6e 50%, #075985 100%);">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=50"
                alt="Advanced Services Background" class="w-full h-full object-cover opacity-15">
            <div class="absolute inset-0 bg-gradient-to-t from-secondary-950/80 to-transparent"></div>
        </div>

        <!-- Decorative Elements -->
        <div
            class="absolute top-20 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-72 h-72 bg-primary-500/10 rounded-full blur-3xl">
        </div>
        <div
            class="absolute bottom-10 {{ app()->getLocale() == 'ar' ? 'right-20' : 'left-20' }} w-96 h-96 bg-primary-400/10 rounded-full blur-3xl">
        </div>

        <div class="container mx-auto px-4 md:px-6 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <!-- Breadcrumb -->
                <nav class="flex items-center justify-center gap-2 text-primary-200 text-sm mb-8">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ __('nav.home') }}</a>
                    <i data-lucide="chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" class="w-4 h-4"></i>
                    <span class="text-white">{{ __('services.advanced.title') }}</span>
                </nav>

                <!-- Badge -->
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-500/20 border border-primary-400/30 text-primary-200 text-sm mb-8 backdrop-blur-sm reveal-on-scroll">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                    <span>{{ __('services.advanced.hero_subtitle') }}</span>
                </div>

                <!-- Title -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-8 leading-tight tracking-tight reveal-on-scroll"
                    style="transition-delay: 100ms;">
                    {{ __('services.advanced.title') }}
                </h1>

                <!-- Description -->
                <p class="text-lg md:text-xl text-secondary-300 leading-relaxed max-w-3xl mx-auto mb-12 reveal-on-scroll"
                    style="transition-delay: 200ms;">
                    {{ __('services.advanced.hero_desc') }}
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center reveal-on-scroll"
                    style="transition-delay: 300ms;">
                    <a href="{{ route('quote.request') }}"
                        class="px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white rounded-sm transition-all font-semibold tracking-wide shadow-lg shadow-primary-600/25 flex items-center justify-center gap-2">
                        {{ __('services.advanced.cta_button') }}
                        <i data-lucide="{{ app()->getLocale() == 'ar' ? 'arrow-left' : 'arrow-right' }}"
                            class="w-5 h-5"></i>
                    </a>
                    <a href="#services"
                        class="px-8 py-4 bg-transparent hover:bg-white/10 text-white rounded-sm border-2 border-white/30 transition-all font-semibold tracking-wide flex items-center justify-center gap-2">
                        {{ __('services.advanced.services_title') }}
                    </a>
                </div>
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

    <!-- Overview Section -->
    <section class="py-24 bg-white relative">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row gap-16 items-start">
                <div class="lg:w-1/2 reveal-on-scroll">
                    <h2 class="text-primary-600 font-bold uppercase tracking-widest text-sm mb-4">
                        {{ __('services.advanced.overview_badge') }}
                    </h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-8 leading-snug">
                        {{ __('services.advanced.overview_title') }}
                    </h3>
                    <div class="prose prose-lg text-secondary-600 text-justify">
                        <p>
                            {{ __('services.advanced.overview_text') }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-8 mt-12 border-t border-secondary-100 pt-8">
                        <div>
                            <div class="text-4xl font-bold text-primary-700 mb-1">ISO</div>
                            <div class="text-sm text-secondary-500 uppercase tracking-wide">
                                {{ __('services.advanced.stats_standards') }}
                            </div>
                        </div>
                        <div>
                            <div class="text-4xl font-bold text-primary-700 mb-1">360°</div>
                            <div class="text-sm text-secondary-500 uppercase tracking-wide">
                                {{ __('services.advanced.stats_risk_coverage') }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 relative reveal-on-scroll" style="transition-delay: 200ms;">
                    <div class="relative z-10">
                        <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1744&q=50"
                            alt="Advanced Services"
                            class="rounded-sm shadow-2xl grayscale hover:grayscale-0 transition-all duration-700">
                    </div>
                    <div
                        class="absolute -bottom-10 -right-10 w-full h-full border-2 border-primary-100 -z-10 hidden lg:block">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Specialized Services Section -->
    <section class="py-24 bg-white border-t border-secondary-100">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-4">
                    {{ __('about.specialized_services_title') }}
                </h2>
                <div class="w-24 h-1 bg-primary-600 mx-auto"></div>
            </div>

            <div class="grid lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Capital Market & Corporate Services -->
                <div class="bg-secondary-50 rounded-lg p-8 reveal-on-scroll">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-primary-600 rounded-lg flex items-center justify-center text-white">
                            <i data-lucide="trending-up" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-lg font-bold text-secondary-900">{{ __('about.capital_market_title') }}</h3>
                    </div>
                    
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0"></i>
                            <span class="text-secondary-700 text-sm">{{ __('about.capital_market_registration') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0"></i>
                            <span class="text-secondary-700 text-sm">{{ __('about.capital_market_transfer_pricing') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0"></i>
                            <span class="text-secondary-700 text-sm">{{ __('about.capital_market_governance') }}</span>
                        </li>
                    </ul>
                </div>

                <!-- Specialized Accounting Services -->
                <div class="bg-secondary-50 rounded-lg p-8 reveal-on-scroll" style="transition-delay: 100ms;">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-primary-600 rounded-lg flex items-center justify-center text-white">
                            <i data-lucide="calculator" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-lg font-bold text-secondary-900">{{ __('about.accounting_services_title') }}</h3>
                    </div>
                    
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0"></i>
                            <span class="text-secondary-700 text-sm">{{ __('about.accounting_ecl') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0"></i>
                            <span class="text-secondary-700 text-sm">{{ __('about.accounting_investments') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0"></i>
                            <span class="text-secondary-700 text-sm">{{ __('about.accounting_actuarial') }}</span>
                        </li>
                    </ul>
                </div>

                <!-- HR & Expatriate Services -->
                <div class="bg-secondary-50 rounded-lg p-8 reveal-on-scroll" style="transition-delay: 200ms;">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-primary-600 rounded-lg flex items-center justify-center text-white">
                            <i data-lucide="users" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-lg font-bold text-secondary-900">{{ __('about.hr_services_title') }}</h3>
                    </div>
                    
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0"></i>
                            <span class="text-secondary-700 text-sm">{{ __('about.hr_qualification') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0"></i>
                            <span class="text-secondary-700 text-sm">{{ __('about.hr_permits') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0"></i>
                            <span class="text-secondary-700 text-sm">{{ __('about.hr_patents') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Grid -->
    <section id="services" class="py-24 bg-secondary-50">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-20 reveal-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-6">
                    {{ __('services.advanced.services_title') }}
                </h2>
                <p class="text-secondary-600 text-lg">{{ __('services.advanced.services_desc') }}</p>
            </div>

            {{-- Dynamic Services from Database --}}
            @if(isset($services) && $services->count() > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($services as $index => $service)
                        <div class="group bg-white p-10 hover:shadow-xl transition-all duration-300 border-t-4 border-transparent hover:border-primary-600 reveal-on-scroll"
                            style="transition-delay: {{ ($index % 3) * 100 }}ms;">
                            @if($service->featured_image)
                                <div class="mb-6 -mx-10 -mt-10">
                                    <img src="{{ asset('storage/' . $service->featured_image) }}" alt="{{ $service->name }}"
                                        class="w-full h-48 object-cover rounded-t-sm">
                                </div>
                            @endif
                            <div
                                class="w-14 h-14 bg-primary-50 text-primary-600 flex items-center justify-center mb-8 rounded-sm group-hover:bg-primary-600 group-hover:text-white transition-colors">
                                <i data-lucide="{{ $service->icon ?: 'briefcase' }}" class="w-7 h-7"></i>
                            </div>
                            <h3
                                class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors">
                                {{ $service->name }}
                            </h3>
                            <p class="text-secondary-600 leading-relaxed mb-6">
                                {{ $service->description }}
                            </p>
                            @if($service->is_featured)
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-100 text-yellow-700 text-xs font-medium rounded-full">
                                    <i data-lucide="star" class="w-3 h-3"></i>
                                    {{ app()->getLocale() == 'ar' ? 'مميز' : 'Featured' }}
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Fallback to static services --}}
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Service 1 -->
                    <div
                        class="group bg-white p-10 hover:shadow-xl transition-all duration-300 border-t-4 border-transparent hover:border-primary-600 reveal-on-scroll">
                        <div
                            class="w-14 h-14 bg-primary-50 text-primary-600 flex items-center justify-center mb-8 rounded-sm group-hover:bg-primary-600 group-hover:text-white transition-colors">
                            <i data-lucide="shield" class="w-7 h-7"></i>
                        </div>
                        <h3
                            class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors">
                            {{ __('services.advanced.governance') }}
                        </h3>
                        <p class="text-secondary-600 leading-relaxed mb-6">
                            {{ __('services.advanced.governance_desc') }}
                        </p>
                    </div>

                    <!-- Service 2 -->
                    <div class="group bg-white p-10 hover:shadow-xl transition-all duration-300 border-t-4 border-transparent hover:border-primary-600 reveal-on-scroll"
                        style="transition-delay: 100ms;">
                        <div
                            class="w-14 h-14 bg-primary-50 text-primary-600 flex items-center justify-center mb-8 rounded-sm group-hover:bg-primary-600 group-hover:text-white transition-colors">
                            <i data-lucide="alert-triangle" class="w-7 h-7"></i>
                        </div>
                        <h3
                            class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors">
                            {{ __('services.advanced.risk_management') }}
                        </h3>
                        <p class="text-secondary-600 leading-relaxed mb-6">
                            {{ __('services.advanced.risk_management_desc') }}
                        </p>
                    </div>

                    <!-- Service 3 -->
                    <div class="group bg-white p-10 hover:shadow-xl transition-all duration-300 border-t-4 border-transparent hover:border-primary-600 reveal-on-scroll"
                        style="transition-delay: 200ms;">
                        <div
                            class="w-14 h-14 bg-primary-50 text-primary-600 flex items-center justify-center mb-8 rounded-sm group-hover:bg-primary-600 group-hover:text-white transition-colors">
                            <i data-lucide="shuffle" class="w-7 h-7"></i>
                        </div>
                        <h3
                            class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors">
                            {{ __('services.advanced.transfer_pricing') }}
                        </h3>
                        <p class="text-secondary-600 leading-relaxed mb-6">
                            {{ __('services.advanced.transfer_pricing_desc') }}
                        </p>
                    </div>

                    <!-- Service 4 -->
                    <div
                        class="group bg-white p-10 hover:shadow-xl transition-all duration-300 border-t-4 border-transparent hover:border-primary-600 reveal-on-scroll">
                        <div
                            class="w-14 h-14 bg-primary-50 text-primary-600 flex items-center justify-center mb-8 rounded-sm group-hover:bg-primary-600 group-hover:text-white transition-colors">
                            <i data-lucide="trending-down" class="w-7 h-7"></i>
                        </div>
                        <h3
                            class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors">
                            {{ __('services.advanced.ifrs9') }}
                        </h3>
                        <p class="text-secondary-600 leading-relaxed mb-6">
                            {{ __('services.advanced.ifrs9_desc') }}
                        </p>
                    </div>

                    <!-- Service 5 -->
                    <div class="group bg-white p-10 hover:shadow-xl transition-all duration-300 border-t-4 border-transparent hover:border-primary-600 reveal-on-scroll"
                        style="transition-delay: 100ms;">
                        <div
                            class="w-14 h-14 bg-primary-50 text-primary-600 flex items-center justify-center mb-8 rounded-sm group-hover:bg-primary-600 group-hover:text-white transition-colors">
                            <i data-lucide="scan" class="w-7 h-7"></i>
                        </div>
                        <h3
                            class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors">
                            {{ __('services.advanced.digital_audit') }}
                        </h3>
                        <p class="text-secondary-600 leading-relaxed mb-6">
                            {{ __('services.advanced.digital_audit_desc') }}
                        </p>
                    </div>

                    <!-- Service 6 -->
                    <div class="group bg-white p-10 hover:shadow-xl transition-all duration-300 border-t-4 border-transparent hover:border-primary-600 reveal-on-scroll"
                        style="transition-delay: 200ms;">
                        <div
                            class="w-14 h-14 bg-primary-50 text-primary-600 flex items-center justify-center mb-8 rounded-sm group-hover:bg-primary-600 group-hover:text-white transition-colors">
                            <i data-lucide="check-square" class="w-7 h-7"></i>
                        </div>
                        <h3
                            class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors">
                            {{ __('services.advanced.compliance') }}
                        </h3>
                        <p class="text-secondary-600 leading-relaxed mb-6">
                            {{ __('services.advanced.compliance_desc') }}
                        </p>
                    </div>

                    <!-- Service 7 -->
                    <div class="group bg-white p-10 hover:shadow-xl transition-all duration-300 border-t-4 border-transparent hover:border-primary-600 reveal-on-scroll"
                        style="transition-delay: 300ms;">
                        <div
                            class="w-14 h-14 bg-primary-50 text-primary-600 flex items-center justify-center mb-8 rounded-sm group-hover:bg-primary-600 group-hover:text-white transition-colors">
                            <i data-lucide="book-open" class="w-7 h-7"></i>
                        </div>
                        <h3
                            class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors">
                            {{ __('services.advanced.policies') }}
                        </h3>
                        <p class="text-secondary-600 leading-relaxed mb-6">
                            {{ __('services.advanced.policies_desc') }}
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Standards & Benefits (Why Us Style) -->
    <section class="py-24 bg-secondary-50">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="reveal-on-scroll" style="transition-delay: 200ms;">
                    <h2 class="text-3xl font-bold text-secondary-900 mb-8">{{ __('services.advanced.standards_title') }}
                    </h2>
                    <div class="space-y-6">
                        <div class="flex gap-6">
                            <div class="flex-shrink-0 mt-1">
                                <i data-lucide="file-check" class="w-6 h-6 text-primary-600"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-secondary-900 mb-2">
                                    {{ __('services.advanced.intl_standards') }}
                                </h4>
                                <p class="text-secondary-600">{{ __('services.advanced.intl_standards_desc') }}</p>
                            </div>
                        </div>

                        <div class="flex gap-6">
                            <div class="flex-shrink-0 mt-1">
                                <i data-lucide="landmark" class="w-6 h-6 text-primary-600"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-secondary-900 mb-2">
                                    {{ __('services.advanced.local_standards') }}
                                </h4>
                                <p class="text-secondary-600">{{ __('services.advanced.local_standards_desc') }}</p>
                            </div>
                        </div>

                        <div class="flex gap-6">
                            <div class="flex-shrink-0 mt-1">
                                <i data-lucide="shield-check" class="w-6 h-6 text-primary-600"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-secondary-900 mb-2">
                                    {{ __('services.advanced.governance_frameworks') }}
                                </h4>
                                <p class="text-secondary-600">{{ __('services.advanced.governance_frameworks_desc') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-6">
                            <div class="flex-shrink-0 mt-1">
                                <i data-lucide="lock" class="w-6 h-6 text-primary-600"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-secondary-900 mb-2">
                                    {{ __('services.advanced.security') }}
                                </h4>
                                <p class="text-secondary-600">{{ __('services.advanced.security_desc') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="reveal-on-scroll">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=50"
                            alt="Standards"
                            class="rounded-sm shadow-2xl grayscale hover:grayscale-0 transition-all duration-700">
                        <div class="absolute -top-6 -right-6 w-24 h-24 bg-primary-600 z-[-1]"></div>
                        <div class="absolute -bottom-6 -left-6 w-24 h-24 bg-secondary-200 z-[-1]"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="contact" class="py-20 bg-primary-900 relative overflow-hidden">
        <div
            class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/diagmonds-light.png')] opacity-10">
        </div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">{{ __('services.advanced.cta_title') }}</h2>
            <p class="text-primary-100 text-lg mb-10 max-w-2xl mx-auto">{{ __('services.advanced.cta_desc') }}</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('contact') }}"
                    class="px-8 py-4 bg-white text-primary-900 font-bold rounded-sm hover:bg-primary-50 transition-colors uppercase tracking-wide">
                    {{ __('services.advanced.cta_contact') }}
                </a>
                <a href="{{ route('quote.request') }}"
                    class="px-8 py-4 bg-transparent border border-white text-white font-bold rounded-sm hover:bg-white/10 transition-colors uppercase tracking-wide">
                    {{ __('services.advanced.cta_button') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Footer Component -->
    <x-footer />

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
