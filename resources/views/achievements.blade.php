<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Support\SiteBranding::browserTitle(__('achievements.title')) }}</title>

    {{-- SEO Meta Tags --}}
    <x-seo-meta :title="__('achievements.title')" :description="__('achievements.hero_subtitle')"
        :url="route('achievements')" />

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
                        'hero-pattern': "linear-gradient(to right bottom, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.9)), url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=50')",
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
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=50"
                alt="Achievements Background" class="w-full h-full object-cover opacity-15">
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
                    <span class="text-white">{{ __('achievements.title') }}</span>
                </nav>

                <!-- Badge -->
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-500/20 border border-primary-400/30 text-primary-200 text-sm mb-6 backdrop-blur-sm">
                    <i data-lucide="trophy" class="w-4 h-4"></i>
                    <span>{{ __('achievements.success_stories') }}</span>
                </div>

                <!-- Title -->
                <h1
                    class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 leading-tight tracking-tight reveal-on-scroll">
                    {{ __('achievements.title') }}
                </h1>

                <!-- Description -->
                <p class="text-lg md:text-xl text-secondary-300 leading-relaxed max-w-2xl mx-auto reveal-on-scroll"
                    style="transition-delay: 100ms;">
                    {{ __('achievements.hero_desc') }}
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

    <!-- Stats Grid -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4 md:px-6">
            <div class="flex flex-wrap justify-center items-center gap-8 md:gap-16">
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold text-primary-600">+500</div>
                    <div class="text-secondary-600 text-sm uppercase tracking-wide">
                        {{ __('achievements.stat_projects') }}</div>
                </div>
                <div class="w-px h-12 bg-secondary-200 hidden md:block"></div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold text-primary-600">50M</div>
                    <div class="text-secondary-600 text-sm uppercase tracking-wide">{{ __('achievements.stat_value') }}
                    </div>
                </div>
                <div class="w-px h-12 bg-secondary-200 hidden md:block"></div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold text-primary-600">98%</div>
                    <div class="text-secondary-600 text-sm uppercase tracking-wide">
                        {{ __('achievements.stat_clients') }}</div>
                </div>
                <div class="w-px h-12 bg-secondary-200 hidden md:block"></div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold text-primary-600">+48</div>
                    <div class="text-secondary-600 text-sm uppercase tracking-wide">{{ __('achievements.stat_years') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 1: Audit Projects -->
    <section class="py-24 bg-secondary-50">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row items-end justify-between mb-16 reveal-on-scroll">
                <div>
                    <h2 class="text-primary-600 font-bold uppercase tracking-widest text-sm mb-4">
                        {{ __('achievements.portfolio') }}
                    </h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-secondary-900">
                        {{ __('achievements.audit_projects') }}
                    </h3>
                </div>
                <p class="text-secondary-600 max-w-lg mt-4 md:mt-0 text-justify">
                    {{ __('achievements.audit_trusted') }}
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($auditProjects as $project)
                    <div
                        class="group bg-white rounded-sm shadow-sm hover:shadow-xl transition-all duration-300 reveal-on-scroll">
                        <div
                            class="h-48 bg-secondary-100 relative overflow-hidden group-hover:opacity-90 transition-opacity">
                            @if($project->image)
                                <img src="{{ Storage::url($project->image) }}" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full text-secondary-300">
                                    <i data-lucide="building-2" class="w-16 h-16"></i>
                                </div>
                            @endif
                            <!-- Overlay -->
                            <div
                                class="absolute inset-0 bg-primary-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span
                                    class="px-4 py-2 border border-white text-white font-bold uppercase text-sm tracking-wide">{{ __('achievements.view_case') }}</span>
                            </div>
                        </div>
                        <div class="p-8">
                            @if($project->industry)
                                <div class="text-xs font-bold text-primary-600 uppercase tracking-widest mb-3">
                                    {{ $project->industry->{'name_' . app()->getLocale()} }}
                                </div>
                            @endif
                            <h3
                                class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-600 transition-colors">
                                {{ $project->{'title_' . app()->getLocale()} }}
                            </h3>
                            <p class="text-secondary-600 text-sm leading-relaxed mb-6 line-clamp-3">
                                {{ $project->{'description_' . app()->getLocale()} }}
                            </p>
                            <div
                                class="flex items-center gap-3 text-sm font-bold text-secondary-900 pt-4 border-t border-secondary-100">
                                <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
                                <span>{{ $project->{'results_' . app()->getLocale()} }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Section 2: M&A + Feasibility -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <!-- Left: Content -->
                <div class="reveal-on-scroll">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-sm bg-primary-50 text-primary-700 text-xs font-bold uppercase tracking-wider mb-6">
                        <span class="w-2 h-2 rounded-full bg-primary-600 animate-pulse"></span>
                        {{ __('achievements.high_value_deals') }}
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-6">
                        {{ __('achievements.mergers') }} & {{ __('achievements.feasibility') }}
                    </h2>
                    <p class="text-secondary-600 text-lg leading-relaxed mb-10 text-justify">
                        {{ __('achievements.ma_partners_desc') }}
                    </p>

                    <div class="space-y-6">
                        @foreach($maProjects as $project)
                            <div
                                class="bg-secondary-50 p-6 rounded-sm border-l-4 rtl:border-l-0 rtl:border-r-4 border-primary-600 flex gap-6 hover:shadow-md transition-shadow">
                                <div
                                    class="shrink-0 w-12 h-12 bg-white rounded-full flex items-center justify-center text-primary-600 shadow-sm">
                                    @if($project->type == 'mergers') <i data-lucide="users" class="w-6 h-6"></i>
                                    @else <i data-lucide="file-bar-chart" class="w-6 h-6"></i> @endif
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-secondary-900 mb-2">
                                        {{ $project->{'title_' . app()->getLocale()} }}
                                    </h4>
                                    <p class="text-sm text-secondary-600 leading-relaxed">
                                        {{ $project->{'description_' . app()->getLocale()} }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right: Visual Cards -->
                <div class="relative reveal-on-scroll" style="transition-delay: 200ms;">
                    <!-- Card 1 -->
                    <div
                        class="relative z-10 bg-white p-10 rounded-sm shadow-2xl mb-8 transform lg:translate-x-8 rtl:lg:-translate-x-8 border-t-4 border-green-500">
                        <div class="flex justify-between items-start mb-6">
                            <i data-lucide="trending-up" class="w-10 h-10 text-green-600"></i>
                            <span
                                class="bg-green-50 text-green-700 px-3 py-1 rounded-full text-xs font-bold uppercase">{{ __('achievements.roi_label') }}</span>
                        </div>
                        <h3 class="text-2xl font-bold text-secondary-900 mb-3">
                            {{ __('achievements.production_expansion') }}
                        </h3>
                        <p class="text-secondary-600">{{ __('achievements.production_desc') }}</p>
                    </div>

                    <!-- Card 2 -->
                    <div
                        class="relative z-20 bg-primary-900 p-10 rounded-sm shadow-2xl transform lg:-translate-x-4 rtl:lg:translate-x-4 text-white border-t-4 border-primary-400">
                        <div class="flex justify-between items-start mb-6">
                            <i data-lucide="handshake" class="w-10 h-10 text-primary-300"></i>
                            <span
                                class="bg-primary-700 text-white px-3 py-1 rounded-full text-xs font-bold uppercase">{{ __('achievements.deal_closed') }}</span>
                        </div>
                        <h3 class="text-2xl font-bold mb-3">{{ __('achievements.contracting_merger') }}</h3>
                        <p class="text-primary-100">{{ __('achievements.contracting_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Tax Settlements -->
    <section class="py-24 bg-secondary-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5">
        </div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-primary-400 font-bold uppercase tracking-widest text-sm mb-4">
                    {{ __('achievements.impact') }}
                </h2>
                <h3 class="text-3xl md:text-5xl font-bold mb-6">{{ __('achievements.tax_settlements') }}</h3>
                <p class="text-secondary-300 max-w-2xl mx-auto">{{ __('achievements.tax_expertise') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($taxSettlements as $project)
                    @if($loop->iteration % 2 == 0)
                        <!-- Highlight Card -->
                        <div
                            class="bg-primary-600 rounded-sm p-10 text-center shadow-2xl transform md:scale-105 z-10 reveal-on-scroll">
                            <div class="inline-flex p-3 rounded-full bg-primary-500 mb-6 text-white shadow-inner">
                                <i data-lucide="percent" class="w-8 h-8"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-4">{{ $project->{'title_' . app()->getLocale()} }}</h3>
                            <div class="flex justify-center items-end gap-3 mb-4">
                                <span
                                    class="text-3xl font-bold text-white">{{ $project->{'results_' . app()->getLocale()} }}</span>
                            </div>
                            <span
                                class="inline-block px-3 py-1 bg-primary-700/50 rounded-full text-xs font-bold uppercase tracking-wide mb-6">
                                {{ __('achievements.case_resolved') }}
                            </span>
                            <p class="text-primary-100 text-sm leading-relaxed">
                                {{ $project->{'description_' . app()->getLocale()} }}
                            </p>
                        </div>
                    @else
                        <!-- Regular Card -->
                        <div
                            class="bg-white/5 backdrop-blur-sm rounded-sm p-10 text-center border border-white/10 hover:bg-white/10 transition-colors reveal-on-scroll">
                            <div class="inline-flex p-3 rounded-full bg-white/10 mb-6 text-primary-300">
                                <i data-lucide="scale" class="w-8 h-8"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-4">{{ $project->{'title_' . app()->getLocale()} }}</h3>
                            <div class="flex justify-center items-end gap-3 mb-4">
                                <span
                                    class="text-2xl font-bold text-green-400">{{ $project->{'results_' . app()->getLocale()} }}</span>
                            </div>
                            <span
                                class="inline-block px-3 py-1 bg-white/10 rounded-full text-xs font-bold uppercase tracking-wide text-secondary-300 mb-6">
                                {{ __('achievements.final_settlement') }}
                            </span>
                            <p class="text-secondary-300 text-sm leading-relaxed">
                                {{ $project->{'description_' . app()->getLocale()} }}
                            </p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <!-- Section 4: Legal Contracts & Arbitration -->
    <section class="py-24 bg-gradient-to-b from-white to-secondary-50">
        <div class="container mx-auto px-6">
            <!-- Header -->
            <div class="text-center mb-16 reveal-on-scroll">
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-sm bg-primary-50 text-primary-700 text-xs font-bold uppercase tracking-wider mb-6">
                    <i data-lucide="scale" class="w-4 h-4"></i>
                    {{ __('achievements.legal_arbitration') }}
                </div>
                <h2 class="text-3xl md:text-5xl font-bold text-secondary-900 mb-6">
                    {{ __('achievements.legal_title') }}
                </h2>
                <p class="text-secondary-600 text-lg max-w-3xl mx-auto leading-relaxed">
                    {{ __('achievements.legal_first_defense') }}
                </p>
            </div>

            <!-- Legal Cases Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                @foreach($legalCases as $index => $project)
                    <div class="reveal-on-scroll" style="transition-delay: {{ $index * 100 }}ms;">
                        <div
                            class="bg-white rounded-sm shadow-sm hover:shadow-2xl transition-all duration-300 h-full group border-t-4 border-primary-600">
                            <!-- Icon Header -->
                            <div class="p-8 pb-0">
                                <div
                                    class="w-16 h-16 bg-primary-50 rounded-sm flex items-center justify-center mb-6 group-hover:bg-primary-600 transition-colors">
                                    <i data-lucide="gavel"
                                        class="w-8 h-8 text-primary-600 group-hover:text-white transition-colors"></i>
                                </div>
                                <h3
                                    class="text-xl font-bold text-secondary-900 mb-4 group-hover:text-primary-700 transition-colors">
                                    {{ $project->{'title_' . app()->getLocale()} }}
                                </h3>
                            </div>

                            <!-- Content -->
                            <div class="p-8 pt-4">
                                <p class="text-secondary-600 leading-relaxed mb-6">
                                    {{ $project->{'description_' . app()->getLocale()} }}
                                </p>

                                <!-- Status Badge -->
                                <div class="flex items-center gap-2 pt-6 border-t border-secondary-100">
                                    <div class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full"></div>
                                    <span class="text-xs font-bold text-green-700 uppercase tracking-wide">
                                        {{ __('achievements.case_resolved') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- CTA Banner -->
            <div class="relative overflow-hidden rounded-sm shadow-xl reveal-on-scroll">
                <div class="absolute inset-0">
                    <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=50"
                        alt="Legal Excellence" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-secondary-900/95 to-primary-900/95"></div>
                </div>

                <div
                    class="relative z-10 py-16 px-8 md:px-16 flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="flex-1 text-white">
                        <h3 class="text-2xl md:text-3xl font-bold mb-4">
                            {{ __('achievements.consult_legal') }}
                        </h3>
                        <p class="text-primary-100 text-lg leading-relaxed max-w-2xl">
                            {{ __('achievements.legal_team_desc') }}
                        </p>
                    </div>

                    <a href="{{ route('contact') }}"
                        class="flex-shrink-0 inline-flex items-center gap-3 px-8 py-4 bg-white text-primary-900 font-bold rounded-sm hover:bg-primary-50 transition-all duration-300 transform hover:scale-105 shadow-lg group">
                        <span>{{ __('achievements.book_legal_consultation') }}</span>
                        <i data-lucide="arrow-left"
                            class="w-5 h-5 rtl:rotate-180 group-hover:-translate-x-1 rtl:group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer CTA -->
    <section id="contact" class="py-20 bg-primary-900 relative overflow-hidden">
        <div
            class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/diagmonds-light.png')] opacity-10">
        </div>

        <!-- Decorative Elements -->
        <div
            class="absolute top-10 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-64 h-64 bg-primary-500/20 rounded-full blur-3xl">
        </div>
        <div
            class="absolute bottom-10 {{ app()->getLocale() == 'ar' ? 'right-10' : 'left-10' }} w-48 h-48 bg-primary-400/20 rounded-full blur-3xl">
        </div>

        <div class="container mx-auto px-6 relative z-10 reveal-on-scroll">
            <div class="max-w-3xl mx-auto text-center">
                <!-- Icon -->
                <div
                    class="w-20 h-20 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-8 backdrop-blur-sm border border-white/20">
                    <i data-lucide="rocket" class="w-10 h-10 text-primary-300"></i>
                </div>

                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">{{ __('achievements.cta_title') }}</h2>
                <p class="text-primary-200 text-lg mb-10 max-w-xl mx-auto">{{ __('achievements.cta_desc') }}</p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white text-primary-900 font-bold rounded-sm hover:bg-primary-50 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i data-lucide="mail" class="w-5 h-5"></i>
                        {{ __('home.contact_us') }}
                    </a>
                    <a href="{{ route('quote.request') }}"
                        class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-transparent border-2 border-white/30 text-white font-bold rounded-sm hover:bg-white/10 transition-all">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                        {{ __('services.audit.cta_button') }}
                    </a>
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
