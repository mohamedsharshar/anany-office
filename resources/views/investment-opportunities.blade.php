<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('investment.title') }} - {{ __('app.name') }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap"
        rel="stylesheet">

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
                        'hero-pattern': "linear-gradient(to right bottom, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.9)), url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=80')",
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
    <section class="relative min-h-[60vh] flex items-center overflow-hidden pt-24 pb-16 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #0c4a6e 50%, #075985 100%);">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=80"
                alt="Investment Background" class="w-full h-full object-cover opacity-15">
            <div class="absolute inset-0 bg-gradient-to-t from-secondary-950/80 to-transparent"></div>
        </div>

        <!-- Decorative Elements -->
        <div class="absolute top-20 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-72 h-72 bg-primary-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 {{ app()->getLocale() == 'ar' ? 'right-20' : 'left-20' }} w-96 h-96 bg-primary-400/10 rounded-full blur-3xl"></div>

        <div class="container mx-auto px-4 md:px-6 relative z-10 py-16">
            <div class="max-w-3xl mx-auto text-center">
                <!-- Breadcrumb -->
                <nav class="flex items-center justify-center gap-2 text-primary-200 text-sm mb-6">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ __('nav.home') }}</a>
                    <i data-lucide="chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" class="w-4 h-4"></i>
                    <span class="text-white">{{ __('investment.title') }}</span>
                </nav>

                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-500/20 border border-primary-400/30 text-primary-200 text-sm mb-6 backdrop-blur-sm">
                    <i data-lucide="trending-up" class="w-4 h-4"></i>
                    <span>{{ __('investment.growth_prosperity') }}</span>
                </div>

                <!-- Title -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 leading-tight tracking-tight reveal-on-scroll">
                    {{ __('investment.title') }}
                </h1>

                <!-- Description -->
                <p class="text-lg md:text-xl text-secondary-300 leading-relaxed max-w-2xl mx-auto reveal-on-scroll" style="transition-delay: 100ms;">
                    {{ __('investment.hero_desc') }}
                </p>
            </div>
        </div>

        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-12 md:h-16" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C57.1,118.92,156.63,69.08,321.39,56.44Z" fill="#ffffff"></path>
            </svg>
        </div>
    </section>

    <!-- 1. Featured Opportunity: New Heliopolis Hospital -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2 reveal-on-scroll">
                    <div class="relative rounded-sm overflow-hidden shadow-2xl border-b-8 border-primary-600 group">
                        <img src="https://images.unsplash.com/photo-1587351021759-3e566b9af923?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80"
                            alt="{{ __('investment.hospital_name') }}"
                            class="w-full h-[400px] object-cover transform group-hover:scale-110 transition-transform duration-700">
                        <div
                            class="absolute top-4 left-4 bg-primary-600 text-white px-4 py-2 font-bold uppercase tracking-wider text-xs">
                            {{ __('investment.hospital_status') }}
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 space-y-6 reveal-on-scroll" style="transition-delay: 200ms;">
                    <h2 class="text-primary-600 font-bold uppercase tracking-widest text-sm">
                        {{ __('investment.featured_title') }}
                    </h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-secondary-900">
                        {{ __('investment.hospital_name') }}
                    </h3>
                    <p class="text-secondary-600 text-lg leading-relaxed text-justify">
                        {{ __('investment.hospital_desc') }}
                    </p>

                    <div class="grid grid-cols-2 gap-6 pt-4">
                        <div class="flex items-center gap-3">
                            <i data-lucide="map-pin" class="text-primary-500 w-6 h-6"></i>
                            <span class="text-secondary-800 font-bold">{{ __('investment.hospital_location') }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i data-lucide="trending-up" class="text-green-600 w-6 h-6"></i>
                            <span class="text-secondary-800 font-bold">{{ __('investment.hospital_roi') }}</span>
                        </div>
                    </div>

                    <div class="pt-6">
                        <a href="{{ route('contact') }}"
                            class="inline-flex items-center gap-2 px-8 py-3 bg-secondary-900 text-white font-bold rounded-sm hover:bg-secondary-800 transition-colors">
                            {{ __('investment.cta_button') }}
                            <i data-lucide="arrow-right" class="w-5 h-5 rtl:rotate-180"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Sector Opportunities -->
    <section class="py-24 bg-secondary-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 reveal-on-scroll">
                <h3 class="text-3xl font-bold text-secondary-900 mb-4">{{ __('investment.hero_title') }}</h3>
                <div class="h-1 w-20 bg-primary-500 mx-auto"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Industrial -->
                <div
                    class="bg-white p-8 rounded-sm shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-t-4 border-secondary-300 hover:border-primary-600 group reveal-on-scroll">
                    <div
                        class="w-16 h-16 bg-secondary-50 rounded-full flex items-center justify-center mb-6 text-primary-600 group-hover:bg-primary-600 group-hover:text-white transition-colors">
                        <i data-lucide="factory" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary-900 mb-4">{{ __('investment.industrial_title') }}</h3>
                    <p class="text-secondary-600 leading-relaxed mb-6">{{ __('investment.industrial_desc') }}</p>
                    <a href="{{ route('contact') }}"
                        class="text-primary-600 font-bold hover:underline flex items-center gap-1">
                        {{ __('home.more_details') }} <i data-lucide="chevron-right" class="w-4 h-4 rtl:rotate-180"></i>
                    </a>
                </div>

                <!-- Commercial -->
                <div class="bg-white p-8 rounded-sm shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-t-4 border-secondary-300 hover:border-primary-600 group reveal-on-scroll"
                    style="transition-delay: 100ms;">
                    <div
                        class="w-16 h-16 bg-secondary-50 rounded-full flex items-center justify-center mb-6 text-primary-600 group-hover:bg-primary-600 group-hover:text-white transition-colors">
                        <i data-lucide="shopping-bag" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary-900 mb-4">{{ __('investment.commercial_title') }}</h3>
                    <p class="text-secondary-600 leading-relaxed mb-6">{{ __('investment.commercial_desc') }}</p>
                    <a href="{{ route('contact') }}"
                        class="text-primary-600 font-bold hover:underline flex items-center gap-1">
                        {{ __('home.more_details') }} <i data-lucide="chevron-right" class="w-4 h-4 rtl:rotate-180"></i>
                    </a>
                </div>

                <!-- Service -->
                <div class="bg-white p-8 rounded-sm shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-t-4 border-secondary-300 hover:border-primary-600 group reveal-on-scroll"
                    style="transition-delay: 200ms;">
                    <div
                        class="w-16 h-16 bg-secondary-50 rounded-full flex items-center justify-center mb-6 text-primary-600 group-hover:bg-primary-600 group-hover:text-white transition-colors">
                        <i data-lucide="truck" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary-900 mb-4">{{ __('investment.service_title') }}</h3>
                    <p class="text-secondary-600 leading-relaxed mb-6">{{ __('investment.service_desc') }}</p>
                    <a href="{{ route('contact') }}"
                        class="text-primary-600 font-bold hover:underline flex items-center gap-1">
                        {{ __('home.more_details') }} <i data-lucide="chevron-right" class="w-4 h-4 rtl:rotate-180"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Financial Analysis & Risk -->
    <section class="py-24 bg-primary-900 text-white relative overflow-hidden">
        <div
            class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-20">
        </div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid md:grid-cols-2 gap-16">
                <div class="reveal-on-scroll">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="bg-primary-800 p-3 rounded-sm text-primary-300">
                            <i data-lucide="file-bar-chart" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-2xl font-bold">{{ __('investment.analysis_title') }}</h3>
                    </div>
                    <p class="text-primary-100 text-lg leading-relaxed mb-8">
                        {{ __('investment.analysis_desc') }}
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-primary-200">
                            <i data-lucide="check" class="text-primary-400 w-5 h-5"></i> {{ __('investment.dcf_npv') }}
                        </li>
                        <li class="flex items-center gap-3 text-primary-200">
                            <i data-lucide="check" class="text-primary-400 w-5 h-5"></i>
                            {{ __('investment.sensitivity_analysis') }}
                        </li>
                        <li class="flex items-center gap-3 text-primary-200">
                            <i data-lucide="check" class="text-primary-400 w-5 h-5"></i>
                            {{ __('investment.break_even') }}
                        </li>
                    </ul>
                </div>

                <div class="reveal-on-scroll" style="transition-delay: 200ms;">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="bg-primary-800 p-3 rounded-sm text-primary-300">
                            <i data-lucide="shield-alert" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-2xl font-bold">{{ __('investment.risk_title') }}</h3>
                    </div>
                    <p class="text-primary-100 text-lg leading-relaxed mb-8">
                        {{ __('investment.risk_desc') }}
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-primary-200">
                            <i data-lucide="check" class="text-primary-400 w-5 h-5"></i>
                            {{ __('investment.market_risk') }}
                        </li>
                        <li class="flex items-center gap-3 text-primary-200">
                            <i data-lucide="check" class="text-primary-400 w-5 h-5"></i>
                            {{ __('investment.operational_mitigation') }}
                        </li>
                        <li class="flex items-center gap-3 text-primary-200">
                            <i data-lucide="check" class="text-primary-400 w-5 h-5"></i>
                            {{ __('investment.regulatory_compliance') }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer CTA -->
    <section id="contact" class="py-20 bg-white border-t border-gray-100">
        <div class="container mx-auto px-6 text-center reveal-on-scroll">
            <h2 class="text-3xl font-bold text-secondary-900 mb-6">{{ __('investment.cta_title') }}</h2>
            <p class="text-secondary-600 text-lg mb-10 max-w-2xl mx-auto">{{ __('investment.cta_desc') }}</p>
            <a href="{{ route('contact') }}"
                class="inline-block px-10 py-4 bg-primary-600 text-white font-bold rounded-sm hover:bg-primary-700 transition-colors uppercase tracking-wide shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                {{ __('investment.cta_button') }}
            </a>
        </div>
    </section>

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