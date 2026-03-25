<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Support\SiteBranding::pageTitle(__('industries.title_main')) }}</title>

    {{-- SEO Meta Tags --}}
    <x-seo-meta :title="__('industries.title_main')" :description="__('industries.hero_subtitle')"
        :url="route('industries')" />

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://images.unsplash.com">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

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
                            50: '#f0f9ff', 100: '#e0f2fe', 200: '#bae6fd', 300: '#7dd3fc',
                            400: '#38bdf8', 500: '#0ea5e9', 600: '#0284c7', 700: '#0369a1',
                            800: '#075985', 900: '#0c4a6e', 950: '#082f49',
                        },
                        secondary: {
                            50: '#f8fafc', 100: '#f1f5f9', 200: '#e2e8f0', 300: '#cbd5e1',
                            400: '#94a3b8', 500: '#64748b', 600: '#475569', 700: '#334155',
                            800: '#1e293b', 900: '#0f172a', 950: '#020617',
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

        .industry-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .industry-card:hover {
            transform: translateY(-8px);
        }

        .industry-card:hover .industry-overlay {
            opacity: 0.95;
        }

        .industry-card:hover .industry-bg-img {
            transform: scale(1.1);
        }

        .industry-card:hover .industry-content {
            transform: translateY(0);
        }

        .industry-card:hover .industry-desc {
            opacity: 1;
            max-height: 100px;
        }

        .industry-card:hover .industry-cta {
            opacity: 1;
            transform: translateY(0);
        }

        .industry-overlay {
            background: linear-gradient(to top, rgba(30, 58, 138, 0.95) 0%, rgba(30, 58, 138, 0.7) 40%, rgba(30, 58, 138, 0.3) 100%);
            transition: all 0.4s ease;
        }

        .industry-bg-img {
            transition: transform 0.6s ease;
        }

        .industry-desc {
            opacity: 0;
            max-height: 0;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .industry-cta {
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.4s ease 0.1s;
        }

        /* Animation for cards on scroll */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body class="font-sans bg-gray-50 text-gray-800">

    <x-navbar />

    <!-- Hero Section -->
    <section class="relative min-h-[65vh] flex items-center overflow-hidden pt-24 pb-16 text-white"
        style="background: linear-gradient(135deg, #0f172a 0%, #0c4a6e 50%, #075985 100%);">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=50"
                alt="Industries Background" class="w-full h-full object-cover opacity-15">
            <div class="absolute inset-0 bg-gradient-to-t from-secondary-950/80 to-transparent"></div>
        </div>

        <!-- Decorative Elements -->
        <div
            class="absolute top-20 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-72 h-72 bg-primary-500/10 rounded-full blur-3xl">
        </div>
        <div
            class="absolute bottom-10 {{ app()->getLocale() == 'ar' ? 'right-20' : 'left-20' }} w-96 h-96 bg-primary-400/10 rounded-full blur-3xl">
        </div>

        <div class="container mx-auto px-4 relative z-10 py-16">
            <div class="max-w-3xl">
                <!-- Breadcrumb -->
                <nav class="flex items-center gap-2 text-primary-200 text-sm mb-6">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ __('nav.home') }}</a>
                    <i data-lucide="chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" class="w-4 h-4"></i>
                    <span class="text-white">{{ __('industries.title') }}</span>
                </nav>

                <!-- Badge -->
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-500/20 border border-primary-400/30 text-primary-200 text-sm mb-6 backdrop-blur-sm">
                    <span class="w-2 h-2 rounded-full bg-primary-400 animate-pulse"></span>
                    <span>{{ __('industries.subtitle') }}</span>
                </div>

                <!-- Title -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 leading-tight">
                    {{ __('industries.title') }}
                </h1>

                <!-- Description -->
                <p class="text-lg md:text-xl text-secondary-300 leading-relaxed max-w-2xl">
                    {{ __('industries.hero_desc') }}
                </p>

                <!-- Stats -->
                <div class="flex flex-wrap gap-8 mt-10">
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold text-white">{{ count($industries) }}+</div>
                        <div class="text-secondary-400 text-sm mt-1 uppercase tracking-wide">
                            {{ app()->getLocale() == 'ar' ? 'قطاع' : 'Sectors' }}</div>
                    </div>
                    <div class="w-px bg-white/20 hidden sm:block"></div>
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold text-white">500+</div>
                        <div class="text-secondary-400 text-sm mt-1 uppercase tracking-wide">
                            {{ app()->getLocale() == 'ar' ? 'عميل' : 'Clients' }}</div>
                    </div>
                    <div class="w-px bg-white/20 hidden sm:block"></div>
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold text-white">48+</div>
                        <div class="text-secondary-400 text-sm mt-1 uppercase tracking-wide">
                            {{ app()->getLocale() == 'ar' ? 'سنة خبرة' : 'Years Experience' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-12 md:h-16" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C57.1,118.92,156.63,69.08,321.39,56.44Z"
                    fill="#f9fafb"></path>
            </svg>
        </div>
    </section>

    <!-- Industries Grid Section -->
    <section class="py-16 md:py-24 bg-secondary-50">
        <div class="container mx-auto px-4">
            <!-- Section Header -->
            <div class="text-center mb-12 md:mb-16">
                <span class="inline-block text-primary-600 font-bold uppercase tracking-wider text-sm mb-4">
                    {{ __('industries.subtitle') }}
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-4">{{ __('industries.services_title') }}
                </h2>
                <p class="text-secondary-600 max-w-2xl mx-auto">
                    {{ app()->getLocale() == 'ar' ? 'نقدم خدماتنا المتخصصة لمختلف القطاعات الاقتصادية بخبرة واحترافية عالية' : 'We provide specialized services to various economic sectors with high expertise and professionalism' }}
                </p>
            </div>

            <!-- Industries Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                @foreach($industries as $index => $industry)
                    <div class="industry-card fade-up group relative h-[380px] md:h-[420px] overflow-hidden shadow-lg cursor-pointer bg-secondary-200"
                        style="transition-delay: {{ $index * 100 }}ms">
                        <!-- Image Background -->
                        <img src="{{ $industry->image_url }}"
                            class="industry-bg-img absolute inset-0 w-full h-full object-cover" alt="{{ $industry->name }}"
                            loading="lazy">

                        <!-- Overlay -->
                        <div class="industry-overlay absolute inset-0"
                            style="background: linear-gradient(to top, rgba(12, 74, 110, 0.95) 0%, rgba(12, 74, 110, 0.7) 40%, rgba(12, 74, 110, 0.3) 100%);">
                        </div>

                        <!-- Content -->
                        <div class="industry-content absolute inset-0 flex flex-col justify-end p-6 md:p-8 text-white z-10">
                            <!-- Icon -->
                            <div
                                class="w-14 h-14 bg-white/10 backdrop-blur-md rounded-sm flex items-center justify-center mb-4 border border-white/20 group-hover:bg-primary-600 group-hover:border-primary-500 transition-all duration-300">
                                <i data-lucide="{{ $industry->icon ?? 'briefcase' }}" class="w-7 h-7 text-white"></i>
                            </div>

                            <!-- Title -->
                            <h3 class="text-xl md:text-2xl font-bold mb-2 leading-tight">
                                {{ $industry->name }}
                            </h3>

                            <!-- Description (Hidden by default, shown on hover) -->
                            <p class="industry-desc text-primary-100 text-sm leading-relaxed mb-4">
                                {{ Str::limit($industry->description, 120) }}
                            </p>

                            <!-- CTA Button -->
                            <a href="{{ route('quote.request') }}?industry={{ $industry->id }}"
                                class="industry-cta inline-flex items-center gap-2 text-primary-300 font-semibold group-hover:text-white text-sm hover:underline">
                                <span>{{ __('industries.cta_button') }}</span>
                                <i data-lucide="arrow-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"
                                    class="w-4 h-4 group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform"></i>
                            </a>
                        </div>

                        <!-- Number Badge -->
                        <div
                            class="absolute top-4 {{ app()->getLocale() == 'ar' ? 'left-4' : 'right-4' }} w-10 h-10 bg-white/10 backdrop-blur-md rounded-sm flex items-center justify-center text-white font-bold text-sm border border-white/20">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-16 md:py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Content -->
                <div class="fade-up">
                    <span class="inline-block text-primary-600 font-bold uppercase tracking-wider text-sm mb-4">
                        {{ app()->getLocale() == 'ar' ? 'لماذا نحن' : 'Why Choose Us' }}
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-6">
                        {{ app()->getLocale() == 'ar' ? 'خبرة متخصصة في جميع القطاعات' : 'Specialized Expertise Across All Sectors' }}
                    </h2>
                    <p class="text-secondary-600 mb-8 leading-relaxed">
                        {{ app()->getLocale() == 'ar' ? 'نمتلك فريقاً من الخبراء المتخصصين في مختلف القطاعات الاقتصادية، مما يمكننا من تقديم حلول مخصصة تلبي احتياجات كل قطاع بدقة واحترافية.' : 'We have a team of experts specialized in various economic sectors, enabling us to provide customized solutions that meet the needs of each sector with precision and professionalism.' }}
                    </p>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3 p-4 bg-primary-50 rounded-sm">
                            <div
                                class="w-10 h-10 bg-primary-600 rounded-sm flex items-center justify-center flex-shrink-0">
                                <i data-lucide="check" class="w-5 h-5 text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-secondary-900">
                                    {{ app()->getLocale() == 'ar' ? 'فريق متخصص' : 'Specialized Team' }}</h4>
                                <p class="text-secondary-600 text-sm">
                                    {{ app()->getLocale() == 'ar' ? 'خبراء في كل قطاع' : 'Experts in every sector' }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 bg-primary-50 rounded-sm">
                            <div
                                class="w-10 h-10 bg-primary-600 rounded-sm flex items-center justify-center flex-shrink-0">
                                <i data-lucide="check" class="w-5 h-5 text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-secondary-900">
                                    {{ app()->getLocale() == 'ar' ? 'حلول مخصصة' : 'Custom Solutions' }}</h4>
                                <p class="text-secondary-600 text-sm">
                                    {{ app()->getLocale() == 'ar' ? 'تناسب احتياجاتك' : 'Tailored to your needs' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 bg-primary-50 rounded-sm">
                            <div
                                class="w-10 h-10 bg-primary-600 rounded-sm flex items-center justify-center flex-shrink-0">
                                <i data-lucide="check" class="w-5 h-5 text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-secondary-900">
                                    {{ app()->getLocale() == 'ar' ? 'دعم مستمر' : 'Ongoing Support' }}</h4>
                                <p class="text-secondary-600 text-sm">
                                    {{ app()->getLocale() == 'ar' ? 'متابعة دائمة' : 'Continuous follow-up' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 bg-primary-50 rounded-sm">
                            <div
                                class="w-10 h-10 bg-primary-600 rounded-sm flex items-center justify-center flex-shrink-0">
                                <i data-lucide="check" class="w-5 h-5 text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-secondary-900">
                                    {{ app()->getLocale() == 'ar' ? 'جودة عالية' : 'High Quality' }}</h4>
                                <p class="text-secondary-600 text-sm">
                                    {{ app()->getLocale() == 'ar' ? 'معايير دولية' : 'International standards' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Image -->
                <div class="relative fade-up" style="transition-delay: 200ms;">
                    <div class="relative overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=50"
                            alt="Team Meeting"
                            class="w-full h-[400px] object-cover grayscale hover:grayscale-0 transition-all duration-700">
                    </div>
                    <div
                        class="absolute -bottom-6 -right-6 w-full h-full border-2 border-primary-100 -z-10 hidden lg:block">
                    </div>
                    <!-- Floating Card -->
                    <div
                        class="absolute -bottom-6 {{ app()->getLocale() == 'ar' ? '-right-6 md:right-auto md:-left-6' : '-left-6 md:left-auto md:-right-6' }} bg-white p-6 shadow-xl max-w-[200px]">
                        <div class="text-4xl font-bold text-primary-600 mb-1">48+</div>
                        <div class="text-secondary-600 text-sm">
                            {{ app()->getLocale() == 'ar' ? 'سنة من الخبرة في السوق' : 'Years of Market Experience' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 md:py-20 bg-primary-900 relative overflow-hidden" id="contact">
        <div
            class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/diagmonds-light.png')] opacity-10">
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl mx-auto text-center fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">{{ __('industries.cta_title') }}</h2>
                <p class="text-primary-100 text-lg mb-10 leading-relaxed">{{ __('industries.cta_desc') }}</p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center gap-2 bg-white hover:bg-primary-50 text-primary-900 px-8 py-4 font-bold transition-all shadow-lg">
                        <i data-lucide="mail" class="w-5 h-5"></i>
                        {{ app()->getLocale() == 'ar' ? 'تواصل معنا' : 'Contact Us' }}
                    </a>
                    <a href="tel:+966123456789"
                        class="inline-flex items-center justify-center gap-2 bg-transparent border-2 border-white text-white hover:bg-white hover:text-primary-900 px-8 py-4 font-bold transition-all">
                        <i data-lucide="phone" class="w-5 h-5"></i>
                        {{ app()->getLocale() == 'ar' ? 'اتصل الآن' : 'Call Now' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <x-footer />

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Fade up animation on scroll
        const fadeElements = document.querySelectorAll('.fade-up');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        fadeElements.forEach(el => observer.observe(el));
    </script>
</body>

</html>
