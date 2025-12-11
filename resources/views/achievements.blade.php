<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('achievements.title') }} - {{ __('nav.app_name') }}</title>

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
                        brand: {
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
                    },
                    boxShadow: {
                        'glow': '0 0 20px rgba(37, 99, 235, 0.3)',
                    }
                }
            }
        }
    </script>
    <style>
        .counter-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .gradient-text {
            background: linear-gradient(to right, #60a5fa, #eff6ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="font-sans bg-gray-50 text-gray-800">

    <x-navbar />

    <!-- Hero Section: Big Stats (Impact First) -->
    <div class="relative bg-brand-900 text-white py-24 overflow-hidden pt-32">
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-500 rounded-full blur-3xl opacity-20"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-brand-400 rounded-full blur-3xl opacity-20"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-16">
                <span class="inline-block py-1 px-3 rounded-full bg-brand-800 border border-brand-600 text-brand-200 text-sm font-semibold mb-4">
                    {{ __('achievements.subtitle') }}
                </span>
                <h1 class="text-4xl md:text-6xl font-extrabold mb-6">{{ __('achievements.title') }}</h1>
                <p class="text-brand-100 text-xl max-w-2xl mx-auto">
                    {{ __('achievements.hero_desc') }}
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="counter-card p-6 rounded-2xl">
                    <div class="text-4xl md:text-5xl font-bold text-brand-300 mb-2">+500</div>
                    <div class="text-sm text-brand-100">{{ __('achievements.stat_projects') }}</div>
                </div>
                <div class="counter-card p-6 rounded-2xl">
                    <div class="text-4xl md:text-5xl font-bold text-brand-300 mb-2">50M</div>
                    <div class="text-sm text-brand-100">{{ __('achievements.stat_value') }}</div>
                </div>
                <div class="counter-card p-6 rounded-2xl">
                    <div class="text-4xl md:text-5xl font-bold text-brand-300 mb-2">%98</div>
                    <div class="text-sm text-brand-100">{{ __('achievements.stat_clients') }}</div>
                </div>
                <div class="counter-card p-6 rounded-2xl">
                    <div class="text-4xl md:text-5xl font-bold text-brand-300 mb-2">+20</div>
                    <div class="text-sm text-brand-100">{{ __('achievements.stat_years') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 1: Audit Projects (Horizontal Scroll / Showcase) -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-brand-900">{{ __('achievements.audit_projects') }}</h2>
                    <p class="text-gray-500 mt-2">{{ __('achievements.audit_trusted') }}</p>
                </div>
                <!-- Controls Placeholder -->
                <div class="hidden md:flex gap-2">
                    <button class="w-10 h-10 rounded-full border border-brand-200 text-brand-600 flex items-center justify-center hover:bg-brand-50 transition"><i data-lucide="arrow-right" class="w-5 h-5 rtl:rotate-180"></i></button>
                    <button class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center hover:bg-brand-700 transition"><i data-lucide="arrow-left" class="w-5 h-5 rtl:rotate-180"></i></button>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <!-- Project 1 -->
                <div class="group relative overflow-hidden rounded-2xl border border-brand-100 hover:shadow-glow transition-all duration-300">
                    <div class="h-48 bg-brand-50 flex items-center justify-center">
                        <i data-lucide="building-2" class="w-16 h-16 text-brand-300 group-hover:text-brand-600 transition-colors"></i>
                    </div>
                    <div class="p-6">
                        <span class="text-xs font-bold text-brand-600 uppercase tracking-wider">{{ __('industries.industrial') }}</span>
                        <h3 class="text-xl font-bold text-gray-900 mt-2 mb-3">{{ __('achievements.major_engineering') }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">{{ __('achievements.audit_desc') }}</p>
                        <div class="flex items-center gap-2 text-sm font-medium text-brand-700">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            <span>{{ __('achievements.unqualified_opinion') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Project 2 -->
                <div class="group relative overflow-hidden rounded-2xl border border-brand-100 hover:shadow-glow transition-all duration-300">
                    <div class="h-48 bg-brand-50 flex items-center justify-center">
                        <i data-lucide="shopping-cart" class="w-16 h-16 text-brand-300 group-hover:text-brand-600 transition-colors"></i>
                    </div>
                    <div class="p-6">
                        <span class="text-xs font-bold text-brand-600 uppercase tracking-wider">{{ __('industries.commercial') }}</span>
                        <h3 class="text-xl font-bold text-gray-900 mt-2 mb-3">{{ __('achievements.leading_retail') }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">{{ __('achievements.retail_desc') }}</p>
                        <div class="flex items-center gap-2 text-sm font-medium text-brand-700">
                            <i data-lucide="trending-up" class="w-4 h-4"></i>
                            <span>{{ __('achievements.margin_improvement') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Project 3 -->
                <div class="group relative overflow-hidden rounded-2xl border border-brand-100 hover:shadow-glow transition-all duration-300">
                    <div class="h-48 bg-brand-50 flex items-center justify-center">
                        <i data-lucide="plane" class="w-16 h-16 text-brand-300 group-hover:text-brand-600 transition-colors"></i>
                    </div>
                    <div class="p-6">
                        <span class="text-xs font-bold text-brand-600 uppercase tracking-wider">{{ __('industries.logistics') }}</span>
                        <h3 class="text-xl font-bold text-gray-900 mt-2 mb-3">{{ __('achievements.logistics_co') }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">{{ __('achievements.logistics_desc') }}</p>
                        <div class="flex items-center gap-2 text-sm font-medium text-brand-700">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                            <span>{{ __('achievements.global_compliance') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: M&A + Feasibility (Split Design) -->
    <section class="py-20 bg-brand-50">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center">

                <!-- Left: Content -->
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white border border-brand-200 text-brand-600 text-sm font-semibold mb-6">
                        <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                        {{ __('achievements.high_value_deals') }}
                    </div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-brand-900 mb-6">{{ __('achievements.mergers') }} & {{ __('achievements.feasibility') }}</h2>
                    <p class="text-gray-600 text-lg leading-relaxed mb-8">
                        {{ __('achievements.ma_partners_desc') }}
                    </p>

                    <div class="space-y-4">
                        <!-- M&A Item -->
                        <div class="bg-white p-4 rounded-xl shadow-sm border-r-4 rtl:border-r-0 rtl:border-l-4 border-brand-500 flex gap-4">
                            <div class="shrink-0 w-12 h-12 bg-brand-100 rounded-full flex items-center justify-center text-brand-600">
                                <i data-lucide="users" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-brand-900">{{ __('achievements.food_acquisition') }}</h4>
                                <p class="text-sm text-gray-600">{{ __('achievements.food_desc') }}</p>
                            </div>
                        </div>

                        <!-- Feasibility Item -->
                        <div class="bg-white p-4 rounded-xl shadow-sm border-r-4 rtl:border-r-0 rtl:border-l-4 border-brand-500 flex gap-4">
                            <div class="shrink-0 w-12 h-12 bg-brand-100 rounded-full flex items-center justify-center text-brand-600">
                                <i data-lucide="file-bar-chart" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-brand-900">{{ __('achievements.plastics_plant') }}</h4>
                                <p class="text-sm text-gray-600">{{ __('achievements.plastics_desc') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Visual Cards Stack -->
                <div class="relative">
                    <div class="absolute inset-0 bg-brand-200 rounded-full filter blur-3xl opacity-30 transform translate-x-10"></div>

                    <!-- Card 1 -->
                    <div class="relative z-10 bg-white p-8 rounded-2xl shadow-xl mb-6 transform lg:translate-x-8 rtl:lg:-translate-x-8 border border-brand-50">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-3 bg-green-100 text-green-600 rounded-lg">
                                <i data-lucide="trending-up" class="w-6 h-6"></i>
                            </div>
                            <span class="bg-green-50 text-green-700 px-2 py-1 rounded text-xs font-bold">{{ __('achievements.roi_label') }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('achievements.production_expansion') }}</h3>
                        <p class="text-gray-500 text-sm">{{ __('achievements.production_desc') }}</p>
                    </div>

                    <!-- Card 2 -->
                    <div class="relative z-20 bg-brand-900 p-8 rounded-2xl shadow-2xl transform lg:-translate-x-4 rtl:lg:translate-x-4 text-white">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-3 bg-white/10 text-brand-300 rounded-lg">
                                <i data-lucide="handshake" class="w-6 h-6"></i>
                            </div>
                            <span class="bg-brand-700 text-white px-2 py-1 rounded text-xs font-bold">{{ __('achievements.deal_closed') }}</span>
                        </div>
                        <h3 class="text-xl font-bold mb-2">{{ __('achievements.contracting_merger') }}</h3>
                        <p class="text-brand-100 text-sm">{{ __('achievements.contracting_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Tax Settlements (Impact Focused) -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-brand-900">{{ __('achievements.tax_settlements') }}</h2>
                <p class="text-gray-500 mt-2 max-w-2xl mx-auto">{{ __('achievements.tax_expertise') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Case 1 -->
                <div class="bg-brand-50 rounded-2xl p-8 border border-brand-100 text-center relative group hover:-translate-y-2 transition-transform">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white p-3 rounded-full shadow-md border border-brand-100 group-hover:bg-brand-600 group-hover:text-white transition-colors">
                        <i data-lucide="scale" class="w-6 h-6 text-brand-600 group-hover:text-white"></i>
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-brand-900 mb-4">{{ __('achievements.general_tax_dispute') }}</h3>
                    <div class="flex justify-center items-end gap-2 mb-2">
                        <span class="text-gray-400 text-sm line-through decoration-red-500 decoration-2">2.5M</span>
                        <i data-lucide="arrow-left" class="w-4 h-4 text-gray-400 mb-1 rtl:rotate-180"></i>
                        <span class="text-2xl font-bold text-green-600">400K</span>
                    </div>
                    <p class="text-sm text-gray-500 bg-white p-2 rounded-lg inline-block shadow-sm">{{ __('achievements.final_settlement') }}</p>
                    <p class="mt-4 text-gray-600 text-sm">{{ __('achievements.tax_general_desc') }}</p>
                </div>

                <!-- Case 2 -->
                <div class="bg-brand-900 rounded-2xl p-8 border border-brand-800 text-center relative shadow-xl transform scale-105 z-10">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-brand-500 p-3 rounded-full shadow-lg border-4 border-white">
                        <i data-lucide="percent" class="w-6 h-6 text-white"></i>
                    </div>
                    <div class="absolute top-4 right-4 text-yellow-400">
                        <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-white mb-4">{{ __('achievements.vat_dispute') }}</h3>
                    <div class="flex justify-center items-end gap-2 mb-2">
                        <span class="text-brand-400 text-sm line-through decoration-red-500 decoration-2">5M</span>
                        <i data-lucide="arrow-left" class="w-4 h-4 text-brand-400 mb-1 rtl:rotate-180"></i>
                        <span class="text-3xl font-bold text-white">Zero</span>
                    </div>
                    <p class="text-xs text-brand-900 font-bold bg-brand-300 p-2 rounded-lg inline-block">{{ __('achievements.claim_dismissed') }}</p>
                    <p class="mt-4 text-brand-100 text-sm">{{ __('achievements.vat_desc') }}</p>
                </div>

                <!-- Case 3 -->
                <div class="bg-brand-50 rounded-2xl p-8 border border-brand-100 text-center relative group hover:-translate-y-2 transition-transform">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white p-3 rounded-full shadow-md border border-brand-100 group-hover:bg-brand-600 group-hover:text-white transition-colors">
                        <i data-lucide="landmark" class="w-6 h-6 text-brand-600 group-hover:text-white"></i>
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-brand-900 mb-4">{{ __('achievements.payroll_tax') }}</h3>
                    <div class="flex justify-center items-end gap-2 mb-2">
                        <span class="text-gray-400 text-sm line-through decoration-red-500 decoration-2">1.2M</span>
                        <i data-lucide="arrow-left" class="w-4 h-4 text-gray-400 mb-1 rtl:rotate-180"></i>
                        <span class="text-2xl font-bold text-green-600">300K</span>
                    </div>
                    <p class="text-sm text-gray-500 bg-white p-2 rounded-lg inline-block shadow-sm">{{ __('achievements.final_settlement') }}</p>
                    <p class="mt-4 text-gray-600 text-sm">{{ __('achievements.payroll_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 4: Legal Contracts & Arbitration (Grid) -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row gap-8 items-start">

                <div class="md:w-1/3">
                    <h2 class="text-3xl font-bold text-brand-900 mb-4">{{ __('achievements.legal_arbitration') }}</h2>
                    <p class="text-gray-600 mb-6">
                        {{ __('achievements.legal_first_defense') }}
                    </p>
                    <button class="flex items-center gap-2 text-brand-600 font-bold hover:text-brand-800 transition">
                        {{ __('achievements.consult_legal') }}
                        <i data-lucide="arrow-left" class="w-5 h-5 rtl:rotate-180"></i>
                    </button>
                </div>

                <div class="md:w-2/3 grid sm:grid-cols-2 gap-4">
                    <!-- Item -->
                    <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 rtl:border-l-0 rtl:border-r-4 border-brand-600 hover:shadow-md transition">
                        <h4 class="font-bold text-gray-900 mb-1">{{ __('achievements.franchise_contracts') }}</h4>
                        <p class="text-xs text-gray-500">{{ __('achievements.franchise_desc') }}</p>
                    </div>
                    <!-- Item -->
                    <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 rtl:border-l-0 rtl:border-r-4 border-brand-600 hover:shadow-md transition">
                        <h4 class="font-bold text-gray-900 mb-1">{{ __('achievements.jsc_incorporation') }}</h4>
                        <p class="text-xs text-gray-500">{{ __('achievements.jsc_desc') }}</p>
                    </div>
                    <!-- Item -->
                    <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 rtl:border-l-0 rtl:border-r-4 border-brand-600 hover:shadow-md transition">
                        <h4 class="font-bold text-gray-900 mb-1">{{ __('achievements.commercial_arbitration') }}</h4>
                        <p class="text-xs text-gray-500">{{ __('achievements.arbitration_desc') }}</p>
                    </div>
                    <!-- Item -->
                    <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 rtl:border-l-0 rtl:border-r-4 border-brand-600 hover:shadow-md transition">
                        <h4 class="font-bold text-gray-900 mb-1">{{ __('achievements.fidic_contracts') }}</h4>
                        <p class="text-xs text-gray-500">{{ __('achievements.fidic_desc') }}</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer CTA -->
    <section class="py-16 bg-brand-900 text-white text-center relative overflow-hidden">
        <div class="relative z-10">
            <h2 class="text-3xl font-bold mb-4">{{ __('achievements.cta_title') }}</h2>
            <p class="text-brand-100 mb-8 max-w-xl mx-auto">{{ __('achievements.cta_desc') }}</p>
            <a href="#contact" class="inline-block bg-white text-brand-900 px-8 py-3 rounded-lg font-bold hover:bg-brand-50 transition-colors">
                {{ __('achievements.cta_button') }}
            </a>
        </div>
        <!-- Abstract Shapes -->
        <div class="absolute top-0 left-0 w-full h-full opacity-10">
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-full">
                <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white" />
            </svg>
        </div>
    </section>

    <x-footer />

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
