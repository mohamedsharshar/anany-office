<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Support\SiteBranding::browserTitle(__('investment.title')) }}</title>

    {{-- SEO Meta Tags --}}
    <x-seo-meta :title="__('investment.title')" :description="__('investment.hero_description')"
        :url="route('investments')" />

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
                        'hero-pattern': "linear-gradient(to right bottom, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.9)), url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=50')",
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
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=50"
                alt="Investment Background" class="w-full h-full object-cover opacity-15">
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
                    <span class="text-white">{{ __('investment.title') }}</span>
                </nav>

                <!-- Badge -->
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-500/20 border border-primary-400/30 text-primary-200 text-sm mb-6 backdrop-blur-sm">
                    <i data-lucide="trending-up" class="w-4 h-4"></i>
                    <span>{{ __('investment.growth_prosperity') }}</span>
                </div>

                <!-- Title -->
                <h1
                    class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 leading-tight tracking-tight reveal-on-scroll">
                    {{ __('investment.title') }}
                </h1>

                <!-- Description -->
                <p class="text-lg md:text-xl text-secondary-300 leading-relaxed max-w-2xl mx-auto reveal-on-scroll mb-8"
                    style="transition-delay: 100ms;">
                    {{ __('investment.hero_desc') }}
                </p>

                <!-- Request Button -->
                <div class="reveal-on-scroll" style="transition-delay: 200ms;">
                    <button onclick="openInvestmentModal()"
                        class="px-8 py-4 bg-primary-600 hover:bg-primary-500 text-white font-bold rounded-full shadow-lg hover:shadow-primary-500/50 transition-all flex items-center justify-center gap-2 mx-auto">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                        {{ __('investment.request_file') }}
                    </button>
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

    <!-- 1. Featured Opportunity: New Heliopolis Hospital -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2 reveal-on-scroll">
                    <div class="relative rounded-sm overflow-hidden shadow-2xl border-b-8 border-primary-600 group">
                        <img src="https://www.vetogate.com/UploadCache/libfiles/420/9/800x450o/366.jpg"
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
                        <button onclick="openInvestmentModal()"
                            class="inline-flex items-center gap-2 px-8 py-3 bg-secondary-900 text-white font-bold rounded-sm hover:bg-secondary-800 transition-colors">
                            {{ __('investment.cta_button') }}
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                        </button>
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
                    <button onclick="openInvestmentModal()"
                        class="text-primary-600 font-bold hover:underline flex items-center gap-1">
                        {{ __('investment.request_file') }} <i data-lucide="file-text" class="w-4 h-4"></i>
                    </button>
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
                    <button onclick="openInvestmentModal()"
                        class="text-primary-600 font-bold hover:underline flex items-center gap-1">
                        {{ __('investment.request_file') }} <i data-lucide="file-text" class="w-4 h-4"></i>
                    </button>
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
                    <button onclick="openInvestmentModal()"
                        class="text-primary-600 font-bold hover:underline flex items-center gap-1">
                        {{ __('investment.request_file') }} <i data-lucide="file-text" class="w-4 h-4"></i>
                    </button>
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
            <button onclick="openInvestmentModal()"
                class="inline-flex items-center justify-center gap-2 px-10 py-4 bg-primary-600 text-white font-bold rounded-sm hover:bg-primary-700 transition-colors uppercase tracking-wide shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i data-lucide="file-text" class="w-5 h-5"></i>
                {{ __('investment.cta_button') }}
            </button>
        </div>
    </section>

    <x-footer />

    <!-- Investment Request Modal -->
    <div id="investmentModal" class="fixed inset-0 z-[100] hidden" aria-labelledby="modal-title" role="dialog"
        aria-modal="true">
        <!-- Background backdrop -->
        <div class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity opacity-0"
            id="investmentModalBackdrop"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <!-- Modal panel -->
                <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    id="investmentModalPanel">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-primary-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i data-lucide="file-bar-chart-2" class="h-6 w-6 text-primary-600"></i>
                            </div>
                            <div class="mt-3 text-center sm:ms-4 sm:mt-0 sm:text-start w-full">
                                <h3 class="text-xl font-semibold leading-6 text-gray-900" id="modal-title">
                                    {{ __('investment.request_modal_title') }}
                                </h3>
                                <div class="mt-4">
                                    <form id="investmentRequestForm" class="space-y-4">
                                        @csrf
                                        <div>
                                            <label for="name"
                                                class="block text-sm font-medium leading-6 text-gray-900 text-start">{{ __('investment.form_name') }}</label>
                                            <div class="mt-1">
                                                <input type="text" name="name" id="name" required
                                                    class="block w-full rounded-md border-0 py-2.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                            </div>
                                        </div>
                                        <div>
                                            <label for="email"
                                                class="block text-sm font-medium leading-6 text-gray-900 text-start">{{ __('investment.form_email') }}</label>
                                            <div class="mt-1">
                                                <input type="email" name="email" id="email" required
                                                    class="block w-full rounded-md border-0 py-2.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                            </div>
                                        </div>
                                        <div>
                                            <label for="phone"
                                                class="block text-sm font-medium leading-6 text-gray-900 text-start">{{ __('investment.form_phone') }}</label>
                                            <div class="mt-1">
                                                <input type="tel" name="phone" id="phone" required
                                                    class="block w-full rounded-md border-0 py-2.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                            </div>
                                        </div>
                                        <div>
                                            <label for="company"
                                                class="block text-sm font-medium leading-6 text-gray-900 text-start">{{ __('investment.form_company') }}</label>
                                            <div class="mt-1">
                                                <input type="text" name="company" id="company"
                                                    class="block w-full rounded-md border-0 py-2.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                            </div>
                                        </div>
                                        <div>
                                            <label for="message"
                                                class="block text-sm font-medium leading-6 text-gray-900 text-start">{{ __('contact.message_placeholder') }}</label>
                                            <div class="mt-1">
                                                <textarea name="message" id="message" rows="4"
                                                    class="block w-full rounded-md border-0 py-2.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6"
                                                    placeholder="{{ __('contact.message_details_placeholder', ['default' => 'Tell us a bit about your investment interest']) }}"></textarea>
                                            </div>
                                        </div>
                                        <div id="formFeedback" class="hidden rounded-md p-3 text-sm"></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="submit" form="investmentRequestForm" id="submitBtn"
                            class="inline-flex w-full justify-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 sm:ms-3 sm:w-auto transition-colors">
                            {{ __('investment.form_submit') }}
                        </button>
                        <button type="button" onclick="closeInvestmentModal()"
                            class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                            {{ __('investment.form_cancel') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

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

        // Modal Logic
        const modal = document.getElementById('investmentModal');
        const backdrop = document.getElementById('investmentModalBackdrop');
        const panel = document.getElementById('investmentModalPanel');

        function openInvestmentModal() {
            modal.classList.remove('hidden');
            // Small delay to allow display:block to apply before transition
            setTimeout(() => {
                backdrop.classList.remove('opacity-0');
                panel.classList.remove('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
                panel.classList.add('opacity-100', 'translate-y-0', 'sm:scale-100');
            }, 10);
            document.body.style.overflow = 'hidden';
        }

        function closeInvestmentModal() {
            backdrop.classList.add('opacity-0');
            panel.classList.remove('opacity-100', 'translate-y-0', 'sm:scale-100');
            panel.classList.add('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');

            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
                // Reset form
                document.getElementById('investmentRequestForm').reset();
                const feedback = document.getElementById('formFeedback');
                feedback.classList.add('hidden');
                feedback.innerHTML = '';
            }, 300); // Wait for transition
        }

        // Close on clicking backdrop
        backdrop.addEventListener('click', closeInvestmentModal);

        // AJAX Submission
        document.getElementById('investmentRequestForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const form = this;
            const submitBtn = document.getElementById('submitBtn');
            const originalBtnText = submitBtn.innerText;
            const feedback = document.getElementById('formFeedback');

            // Disable button
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Sending...';

            const formData = new FormData(form);

            fetch('{{ route("investment.request.store") }}', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    feedback.classList.remove('hidden');
                    if (data.status === 'success') {
                        feedback.className = 'rounded-md p-3 text-sm bg-green-50 text-green-700';
                        feedback.innerText = data.message;
                        setTimeout(() => {
                            closeInvestmentModal();
                        }, 2000);
                    } else {
                        feedback.className = 'rounded-md p-3 text-sm bg-red-50 text-red-700';
                        feedback.innerText = data.message || 'Something went wrong.';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    feedback.classList.remove('hidden');
                    feedback.className = 'rounded-md p-3 text-sm bg-red-50 text-red-700';
                    feedback.innerText = 'An error occurred. Please try again.';
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerText = originalBtnText;
                });
        });
    </script>
</body>

</html>
