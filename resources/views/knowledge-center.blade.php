<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('knowledge.title') }} - {{ __('app.name') }}</title>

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
                        'hero-pattern': "linear-gradient(to right bottom, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.8)), url('https://images.unsplash.com/photo-1532619675605-1ede6c2ed2b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')",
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
            <img src="https://images.unsplash.com/photo-1532619675605-1ede6c2ed2b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80"
                alt="Knowledge Center Background" class="w-full h-full object-cover opacity-15">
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
                    <span class="text-white">{{ __('knowledge.title') }}</span>
                </nav>

                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-500/20 border border-primary-400/30 text-primary-200 text-sm mb-6 backdrop-blur-sm">
                    <i data-lucide="book-open" class="w-4 h-4"></i>
                    <span>{{ app()->getLocale() == 'ar' ? 'مقالات ومصادر تعليمية' : 'Articles & Resources' }}</span>
                </div>

                <!-- Title -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 leading-tight tracking-tight reveal-on-scroll">
                    {{ __('knowledge.title') }}
                </h1>

                <!-- Description -->
                <p class="text-lg md:text-xl text-secondary-300 leading-relaxed max-w-2xl mx-auto reveal-on-scroll" style="transition-delay: 100ms;">
                    {{ __('knowledge.hero_desc') }}
                </p>
            </div>
        </div>

        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-12 md:h-16" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C57.1,118.92,156.63,69.08,321.39,56.44Z" fill="#f8fafc"></path>
            </svg>
        </div>
    </section>

    <!-- Categories Filter -->
    <section class="py-8 bg-white border-b border-secondary-100 shadow-sm">
        <div class="container mx-auto px-4 md:px-6 overflow-x-auto">
            <div class="flex flex-nowrap md:justify-center gap-3 min-w-max pb-2 md:pb-0">
                <button class="px-6 py-2.5 bg-primary-600 text-white rounded-sm font-bold text-sm shadow-md transition-all hover:bg-primary-700">
                    {{ __('home.all') }}
                </button>
                <button class="px-6 py-2.5 bg-secondary-50 text-secondary-600 hover:bg-primary-50 hover:text-primary-600 rounded-sm font-medium text-sm transition-colors whitespace-nowrap border border-secondary-200">
                    {{ __('knowledge.cat_articles') }}
                </button>
                <button class="px-6 py-2.5 bg-secondary-50 text-secondary-600 hover:bg-primary-50 hover:text-primary-600 rounded-sm font-medium text-sm transition-colors whitespace-nowrap border border-secondary-200">
                    {{ __('knowledge.cat_tax') }}
                </button>
                <button class="px-6 py-2.5 bg-secondary-50 text-secondary-600 hover:bg-primary-50 hover:text-primary-600 rounded-sm font-medium text-sm transition-colors whitespace-nowrap border border-secondary-200">
                    {{ __('knowledge.cat_financial') }}
                </button>
                <button class="px-6 py-2.5 bg-secondary-50 text-secondary-600 hover:bg-primary-50 hover:text-primary-600 rounded-sm font-medium text-sm transition-colors whitespace-nowrap border border-secondary-200">
                    {{ __('knowledge.cat_economic') }}
                </button>
                <button class="px-6 py-2.5 bg-secondary-50 text-secondary-600 hover:bg-primary-50 hover:text-primary-600 rounded-sm font-medium text-sm transition-colors whitespace-nowrap border border-secondary-200">
                    {{ __('knowledge.cat_awareness') }}
                </button>
                <button class="px-6 py-2.5 bg-secondary-50 text-secondary-600 hover:bg-primary-50 hover:text-primary-600 rounded-sm font-medium text-sm transition-colors whitespace-nowrap border border-secondary-200">
                    {{ __('knowledge.cat_guides') }}
                </button>
            </div>
        </div>
    </section>

    <!-- Main Content Grid -->
    <section class="py-20 bg-secondary-50">
        <div class="container mx-auto px-6">
            <h2 class="text-2xl font-bold text-secondary-900 mb-12 border-b-2 border-primary-500 inline-block pb-2">
                {{ __('knowledge.latest_insights') }}
            </h2>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- Article 1: Professional -->
                <article
                    class="bg-white rounded-sm shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group flex flex-col h-full reveal-on-scroll">
                    <div class="relative overflow-hidden h-48">
                        <div
                            class="absolute top-4 left-4 z-10 bg-primary-600 text-white text-xs font-bold px-3 py-1 rounded-sm uppercase">
                            {{ __('knowledge.cat_articles') }}</div>
                        <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                            alt="IFRS">
                    </div>
                    <div class="p-8 flex-1 flex flex-col">
                        <div class="mb-4 text-xs text-secondary-400 font-bold flex items-center gap-2">
                            <i data-lucide="calendar" class="w-3 h-3"></i> Dec 12, 2024
                        </div>
                        <h3
                            class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors leading-snug">
                            {{ __('knowledge.article_1_title') }}
                        </h3>
                        <p class="text-secondary-600 text-sm leading-relaxed mb-6 flex-1">
                            {{ __('knowledge.article_1_desc') }}
                        </p>
                        <a href="#"
                            class="inline-flex items-center gap-2 text-primary-600 font-bold hover:text-primary-800 transition-colors text-sm mt-auto">
                            {{ __('knowledge.read_more') }} <i data-lucide="arrow-right"
                                class="w-4 h-4 rtl:rotate-180"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 2: Tax -->
                <article
                    class="bg-white rounded-sm shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group flex flex-col h-full reveal-on-scroll"
                    style="transition-delay: 100ms;">
                    <div class="relative overflow-hidden h-48">
                        <div
                            class="absolute top-4 left-4 z-10 bg-secondary-800 text-white text-xs font-bold px-3 py-1 rounded-sm uppercase">
                            {{ __('knowledge.cat_tax') }}</div>
                        <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                            alt="Tax">
                    </div>
                    <div class="p-8 flex-1 flex flex-col">
                        <div class="mb-4 text-xs text-secondary-400 font-bold flex items-center gap-2">
                            <i data-lucide="calendar" class="w-3 h-3"></i> Dec 10, 2024
                        </div>
                        <h3
                            class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors leading-snug">
                            {{ __('knowledge.tax_1_title') }}
                        </h3>
                        <p class="text-secondary-600 text-sm leading-relaxed mb-6 flex-1">
                            {{ __('knowledge.tax_1_desc') }}
                        </p>
                        <a href="#"
                            class="inline-flex items-center gap-2 text-primary-600 font-bold hover:text-primary-800 transition-colors text-sm mt-auto">
                            {{ __('knowledge.read_more') }} <i data-lucide="arrow-right"
                                class="w-4 h-4 rtl:rotate-180"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 3: Financial -->
                <article
                    class="bg-white rounded-sm shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group flex flex-col h-full reveal-on-scroll"
                    style="transition-delay: 200ms;">
                    <div class="relative overflow-hidden h-48">
                        <div
                            class="absolute top-4 left-4 z-10 bg-green-600 text-white text-xs font-bold px-3 py-1 rounded-sm uppercase">
                            {{ __('knowledge.cat_financial') }}</div>
                        <img src="https://images.unsplash.com/photo-1611974765270-ca12586343bb?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                            alt="Financial">
                    </div>
                    <div class="p-8 flex-1 flex flex-col">
                        <div class="mb-4 text-xs text-secondary-400 font-bold flex items-center gap-2">
                            <i data-lucide="calendar" class="w-3 h-3"></i> Dec 08, 2024
                        </div>
                        <h3
                            class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors leading-snug">
                            {{ __('knowledge.financial_1_title') }}
                        </h3>
                        <p class="text-secondary-600 text-sm leading-relaxed mb-6 flex-1">
                            {{ __('knowledge.financial_1_desc') }}
                        </p>
                        <a href="#"
                            class="inline-flex items-center gap-2 text-primary-600 font-bold hover:text-primary-800 transition-colors text-sm mt-auto">
                            {{ __('knowledge.read_more') }} <i data-lucide="arrow-right"
                                class="w-4 h-4 rtl:rotate-180"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 4: Economic -->
                <article
                    class="bg-white rounded-sm shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group flex flex-col h-full reveal-on-scroll">
                    <div class="relative overflow-hidden h-48">
                        <div
                            class="absolute top-4 left-4 z-10 bg-blue-800 text-white text-xs font-bold px-3 py-1 rounded-sm uppercase">
                            {{ __('knowledge.cat_economic') }}</div>
                        <img src="https://images.unsplash.com/photo-1526304640152-d4646bd4b5e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                            alt="Economic">
                    </div>
                    <div class="p-8 flex-1 flex flex-col">
                        <div class="mb-4 text-xs text-secondary-400 font-bold flex items-center gap-2">
                            <i data-lucide="calendar" class="w-3 h-3"></i> Dec 05, 2024
                        </div>
                        <h3
                            class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors leading-snug">
                            {{ __('knowledge.economic_1_title') }}
                        </h3>
                        <p class="text-secondary-600 text-sm leading-relaxed mb-6 flex-1">
                            {{ __('knowledge.economic_1_desc') }}
                        </p>
                        <a href="#"
                            class="inline-flex items-center gap-2 text-primary-600 font-bold hover:text-primary-800 transition-colors text-sm mt-auto">
                            {{ __('knowledge.read_more') }} <i data-lucide="arrow-right"
                                class="w-4 h-4 rtl:rotate-180"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 5: Awareness -->
                <article
                    class="bg-white rounded-sm shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group flex flex-col h-full reveal-on-scroll"
                    style="transition-delay: 100ms;">
                    <div class="relative overflow-hidden h-48">
                        <div
                            class="absolute top-4 left-4 z-10 bg-orange-600 text-white text-xs font-bold px-3 py-1 rounded-sm uppercase">
                            {{ __('knowledge.cat_awareness') }}</div>
                        <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                            alt="Awareness">
                    </div>
                    <div class="p-8 flex-1 flex flex-col">
                        <div class="mb-4 text-xs text-secondary-400 font-bold flex items-center gap-2">
                            <i data-lucide="calendar" class="w-3 h-3"></i> Dec 01, 2024
                        </div>
                        <h3
                            class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors leading-snug">
                            {{ __('knowledge.awareness_1_title') }}
                        </h3>
                        <p class="text-secondary-600 text-sm leading-relaxed mb-6 flex-1">
                            {{ __('knowledge.awareness_1_desc') }}
                        </p>
                        <a href="#"
                            class="inline-flex items-center gap-2 text-primary-600 font-bold hover:text-primary-800 transition-colors text-sm mt-auto">
                            {{ __('knowledge.read_more') }} <i data-lucide="arrow-right"
                                class="w-4 h-4 rtl:rotate-180"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 6: Guides -->
                <article
                    class="bg-primary-900 rounded-sm shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group flex flex-col h-full items-center justify-center text-center p-10 reveal-on-scroll relative overflow-hidden"
                    style="transition-delay: 200ms;">
                    <div
                        class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/diagmonds-light.png')] opacity-10">
                    </div>
                    <div class="relative z-10">
                        <div
                            class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center mb-6 mx-auto group-hover:bg-white/20 transition-colors">
                            <i data-lucide="download" class="w-8 h-8 text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-4">
                            {{ __('knowledge.guide_1_title') }}
                        </h3>
                        <a href="#"
                            class="inline-block px-6 py-3 bg-white text-primary-900 font-bold rounded-sm hover:bg-primary-50 transition-colors mt-4">
                            {{ __('knowledge.guide_1_btn') }}
                        </a>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-20 bg-white border-t border-gray-100">
        <div class="container mx-auto px-6">
            <div class="bg-primary-50 rounded-sm p-12 lg:p-20 text-center relative overflow-hidden group">
                <div
                    class="absolute top-0 right-0 w-64 h-64 bg-primary-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 group-hover:scale-110 transition-transform duration-700">
                </div>
                <div
                    class="absolute bottom-0 left-0 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 group-hover:scale-110 transition-transform duration-700">
                </div>

                <div class="relative z-10 max-w-2xl mx-auto reveal-on-scroll">
                    <h2 class="text-3xl font-bold text-secondary-900 mb-4">{{ __('knowledge.newsletter_title') }}</h2>
                    <p class="text-secondary-600 mb-8 text-lg">{{ __('knowledge.newsletter_desc') }}</p>

                    <form class="flex flex-col sm:flex-row gap-4">
                        <input type="email" placeholder="Email Address"
                            class="flex-1 px-6 py-4 bg-white border border-gray-200 rounded-sm focus:outline-none focus:border-primary-500 transition-colors">
                        <button type="submit"
                            class="px-8 py-4 bg-secondary-900 text-white font-bold rounded-sm hover:bg-secondary-800 transition-colors">
                            {{ __('knowledge.newsletter_btn') }}
                        </button>
                    </form>
                </div>
            </div>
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