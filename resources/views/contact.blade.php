<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Support\SiteBranding::browserTitle(__('contact.title')) }}</title>

    {{-- SEO Meta Tags --}}
    <x-seo-meta :title="__('contact.title')" :description="__('contact.hero_subtitle')" :url="route('contact')" />

    {{-- Structured Data (ContactPage) --}}
    <x-structured-data :data="[
        '@type' => 'ContactPage',
        'mainEntity' => [
            '@type' => 'Organization',
            'name' => \App\Support\SiteBranding::siteName(),
            'telephone' => ['+20 2 38958522', '+20 11 25350555', '+20 10 99664443'],
            'email' => 'anany_a@ananygroup.org',
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+20 2 38958522',
                'contactType' => 'customer service',
                'areaServed' => 'EG',
                'availableLanguage' => ['Arabic', 'English']
            ]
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

        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .reveal-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .form-input:focus {
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
        }

        .hero-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #0c4a6e 50%, #075985 100%);
        }
    </style>
</head>

<body class="font-sans text-secondary-700 bg-white antialiased selection:bg-primary-500 selection:text-white">

    <x-navbar />

    <!-- Hero Section -->
    <section class="relative min-h-[60vh] flex items-center hero-gradient text-white overflow-hidden pt-24 pb-16">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=50"
                alt="{{ app()->getLocale() == 'ar' ? 'خلفية صفحة التواصل' : 'Contact Background' }}" 
                class="w-full h-full object-cover opacity-15"
                loading="eager"
                decoding="async"
                fetchpriority="high">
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
                    @if(app()->getLocale() == 'ar')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                    @endif
                    <span class="text-white">{{ __('contact.title') }}</span>
                </nav>

                <!-- Badge -->
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-500/20 border border-primary-400/30 text-primary-200 text-sm mb-6 backdrop-blur-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
                    <span>{{ app()->getLocale() == 'ar' ? 'نحن هنا لمساعدتك' : 'We are here to help' }}</span>
                </div>

                <!-- Title -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 leading-tight tracking-tight">
                    {{ __('contact.hero_title') }}
                </h1>

                <!-- Description -->
                <p class="text-lg md:text-xl text-secondary-300 leading-relaxed max-w-2xl mx-auto">
                    {{ __('contact.hero_desc') }}
                </p>
            </div>
        </div>

        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-12 md:h-16" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C57.1,118.92,156.63,69.08,321.39,56.44Z"
                    fill="#f8fafc"></path>
            </svg>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-16 md:py-20 bg-secondary-50">
        <div class="container mx-auto px-4 md:px-6">
            <div class="grid lg:grid-cols-3 gap-8 max-w-7xl mx-auto">

                <!-- Contact Info Sidebar -->
                <div class="lg:col-span-1 space-y-6 reveal-on-scroll">
                    <!-- Addresses Card -->
                    <div class="bg-white rounded-sm shadow-lg p-6 border-t-4 border-primary-600">
                        <h3 class="text-xl font-bold text-secondary-900 mb-6">{{ __('contact.get_in_touch') }}</h3>

                        <div class="space-y-5">
                            <!-- Addresses -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-primary-100 rounded-sm flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-secondary-900 mb-2">{{ __('contact.addresses_label') }}</h4>
                                    <div class="space-y-2 text-sm">
                                        <div>
                                            <span class="text-primary-600 font-medium">{{ __('contact.main_office_label') }}:</span>
                                            <p class="text-secondary-600">{{ __('contact.main_office_address') }}</p>
                                        </div>
                                        <div>
                                            <span class="text-primary-600 font-medium">{{ __('contact.mohandessin_branch_label') }}:</span>
                                            <p class="text-secondary-600">{{ __('contact.mohandessin_branch_address') }}</p>
                                        </div>
                                        <div>
                                            <span class="text-primary-600 font-medium">{{ __('contact.mansoura_branch_label') }}:</span>
                                            <p class="text-secondary-600">{{ __('contact.mansoura_branch_address') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Phone Numbers -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-primary-100 rounded-sm flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.82a16 16 0 0 0 6.29 6.29l.96-.96a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-secondary-900 mb-2">{{ __('contact.phone_label') }}</h4>
                                    <div class="space-y-2 text-sm">
                                        <div>
                                            <span class="text-primary-600 font-medium">{{ __('contact.main_phones_label') }}:</span>
                                            <div class="text-secondary-600" dir="ltr">
                                                <p>{{ __('contact.phone_main_1') }}</p>
                                                <p>{{ __('contact.phone_main_2') }}</p>
                                                <p>{{ __('contact.phone_main_3') }}</p>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="text-primary-600 font-medium">{{ __('contact.branch_phones_label') }}:</span>
                                            <div class="text-secondary-600" dir="ltr">
                                                <p>{{ __('contact.phone_mohandessin') }} <span class="text-secondary-400">{{ __('contact.phone_mohandessin_label') }}</span></p>
                                                <p>{{ __('contact.phone_mansoura') }} <span class="text-secondary-400">{{ __('contact.phone_mansoura_label') }}</span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Mobile Phones -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-primary-100 rounded-sm flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-secondary-900 mb-2">{{ __('contact.mobile_phones_label') }}</h4>
                                    <div class="text-secondary-600 text-sm" dir="ltr">
                                        <p>{{ __('contact.mobile_1') }}</p>
                                        <p>{{ __('contact.mobile_2') }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Email & Website -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-primary-100 rounded-sm flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-secondary-900 mb-2">{{ __('contact.email_website_label') }}</h4>
                                    <div class="text-sm space-y-1">
                                        <p><a href="mailto:{{ __('contact.email') }}" class="text-primary-600 hover:text-primary-700 transition-colors">{{ __('contact.email') }}</a></p>
                                        <p><a href="https://{{ __('contact.website') }}" target="_blank" class="text-secondary-600 hover:text-primary-600 transition-colors">{{ __('contact.website') }}</a></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Working Hours -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-primary-100 rounded-sm flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-secondary-900 mb-1">{{ __('contact.working_hours_label') }}</h4>
                                    <p class="text-secondary-600 text-sm">{{ __('contact.working_hours') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-secondary-900 rounded-sm shadow-lg p-6 text-white">
                        <h3 class="text-lg font-bold mb-4">{{ app()->getLocale() == 'ar' ? 'تابعنا على' : 'Follow Us' }}</h3>
                        <div class="flex gap-3">
                            {{-- Facebook --}}
                            <a href="#" class="w-10 h-10 bg-white/10 rounded-sm flex items-center justify-center hover:bg-primary-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="white" viewBox="0 0 24 24">
                                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                                </svg>
                            </a>
                            {{-- LinkedIn --}}
                            <a href="#" class="w-10 h-10 bg-white/10 rounded-sm flex items-center justify-center hover:bg-primary-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>
                                </svg>
                            </a>
                            {{-- Twitter/X --}}
                            <a href="#" class="w-10 h-10 bg-white/10 rounded-sm flex items-center justify-center hover:bg-primary-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="white" viewBox="0 0 24 24">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.737-8.835L1.254 2.25H8.08l4.253 5.622 5.911-5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                            </a>
                            {{-- Instagram --}}
                            <a href="#" class="w-10 h-10 bg-white/10 rounded-sm flex items-center justify-center hover:bg-primary-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-2 reveal-on-scroll" style="transition-delay: 100ms;">
                    <div class="bg-white rounded-sm shadow-xl overflow-hidden">
                        <!-- Form Header -->
                        <div class="bg-gradient-to-r from-primary-600 to-primary-700 p-6 md:p-8">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-14 h-14 bg-white/20 backdrop-blur rounded-sm flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                </div>
                                <div>
                                    <h2 class="text-2xl font-bold text-white">{{ __('contact.form_title') }}</h2>
                                    <p class="text-primary-100 text-sm">{{ __('contact.form_desc') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Form Body -->
                        <div class="p-6 md:p-8">
                            <div id="js-messages" class="hidden mb-6 rounded-sm p-4"></div>

                            @if(session('success'))
                                <div
                                    class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-sm mb-6 flex items-start gap-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                    <div>
                                        <strong
                                            class="font-bold block">{{ app()->getLocale() == 'ar' ? 'تم بنجاح!' : 'Success!' }}</strong>
                                        <span>{{ __('contact.success_message') }}</span>
                                    </div>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-sm mb-6">
                                    <ul class="list-disc list-inside space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form id="contact-form" action="{{ route('contact.submit') }}" method="POST"
                                class="space-y-6">
                                @csrf

                                <div class="grid md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label
                                            class="block text-sm font-medium text-secondary-700">{{ __('contact.name_placeholder') }}
                                            <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-secondary-400" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                            </div>
                                            <input type="text" name="name" id="contact-name" value="{{ old('name') }}"
                                                class="form-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3.5 rounded-sm border border-secondary-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                                                placeholder="{{ __('contact.name_placeholder') }}">
                                        </div>
                                    </div>
                                    <div class="space-y-2">
                                        <label
                                            class="block text-sm font-medium text-secondary-700">{{ __('contact.phone_placeholder') }}
                                            <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-secondary-400" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.82a16 16 0 0 0 6.29 6.29l.96-.96a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                            </div>
                                            <input type="tel" name="phone" id="contact-phone" value="{{ old('phone') }}"
                                                class="form-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3.5 rounded-sm border border-secondary-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                                                placeholder="{{ __('contact.phone_placeholder') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label
                                        class="block text-sm font-medium text-secondary-700">{{ __('contact.email_placeholder') }}
                                        <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-secondary-400" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                        </div>
                                        <input type="email" name="email" id="contact-email" value="{{ old('email') }}"
                                            class="form-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3.5 rounded-sm border border-secondary-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                                            placeholder="{{ __('contact.email_placeholder') }}">
                                    </div>
                                </div>

                                <div class="grid md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label
                                            class="block text-sm font-medium text-secondary-700">{{ __('home.contact_form_service') }}</label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-secondary-400" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                            </div>
                                            <select name="service_interested_in"
                                                class="form-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3.5 rounded-sm border border-secondary-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all cursor-pointer bg-white appearance-none">
                                                <option value="">{{ __('home.contact_form_service') }}</option>
                                                <option value="audit" {{ old('service_interested_in') == 'audit' ? 'selected' : '' }}>{{ __('home.contact_service_audit') }}</option>
                                                <option value="tax" {{ old('service_interested_in') == 'tax' ? 'selected' : '' }}>{{ __('home.contact_service_tax') }}</option>
                                                <option value="legal" {{ old('service_interested_in') == 'legal' ? 'selected' : '' }}>{{ __('home.contact_service_legal') }}</option>
                                                <option value="consulting" {{ old('service_interested_in') == 'consulting' ? 'selected' : '' }}>{{ __('nav.advisory') }}</option>
                                            </select>
                                            <div
                                                class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'left-0 pl-4' : 'right-0 pr-4' }} flex items-center pointer-events-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-secondary-400" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="space-y-2">
                                        <label
                                            class="block text-sm font-medium text-secondary-700">{{ __('contact.subject_placeholder') }}</label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-secondary-400" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                                            </div>
                                            <input type="text" name="subject" value="{{ old('subject') }}"
                                                class="form-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3.5 rounded-sm border border-secondary-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                                                placeholder="{{ __('contact.subject_placeholder') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label
                                        class="block text-sm font-medium text-secondary-700">{{ __('contact.message_placeholder') }}
                                        <span class="text-red-500">*</span></label>
                                    <textarea rows="5" name="message" id="contact-message"
                                        class="form-input w-full px-4 py-3.5 rounded-sm border border-secondary-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all resize-none"
                                        placeholder="{{ __('contact.message_placeholder') }}">{{ old('message') }}</textarea>
                                </div>

                                <button type="submit" id="submit-btn"
                                    class="w-full bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-bold py-4 px-6 rounded-sm transition-all shadow-lg shadow-primary-600/25 flex items-center justify-center gap-3">
                                    <span>{{ __('contact.submit_btn') }}</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 md:px-6">
            <div class="bg-secondary-50 p-4 rounded-sm shadow-lg reveal-on-scroll">
                <div class="rounded-sm overflow-hidden h-[400px]">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d55251.37669486128!2d30.9636!3d30.0131!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14585a9b0a0a0a0a%3A0x0!2sZayed%20Dunes%2C%20Sheikh%20Zayed%20City!5e0!3m2!1sen!2seg!4v1700661138407!5m2!1sen!2seg"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

    <x-footer />

    <script>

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

        document.addEventListener('DOMContentLoaded', observeElements);

        // Custom Validation Function
        function validateContactForm() {
            const name = document.getElementById('contact-name').value.trim();
            const email = document.getElementById('contact-email').value.trim();
            const phone = document.getElementById('contact-phone').value.trim();
            const message = document.getElementById('contact-message').value.trim();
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

        // Form submission
        document.getElementById('contact-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const form = this;
            const messagesDiv = document.getElementById('js-messages');

            // Custom Validation
            const validationErrors = validateContactForm();
            if (validationErrors.length > 0) {
                messagesDiv.classList.remove('hidden');
                messagesDiv.className = 'mb-6 rounded-sm p-4 bg-red-50 text-red-700 border border-red-200';
                let errorHtml = '<ul class="list-disc list-inside space-y-1">';
                validationErrors.forEach(err => { errorHtml += `<li>${err}</li>`; });
                errorHtml += '</ul>';
                messagesDiv.innerHTML = errorHtml;
                window.scrollTo({ top: messagesDiv.offsetTop - 100, behavior: 'smooth' });
                return;
            }

            const submitBtn = document.getElementById('submit-btn');
            const originalBtnContent = submitBtn.innerHTML;

            messagesDiv.classList.add('hidden');
            messagesDiv.className = 'hidden mb-6 rounded-sm p-4';
            messagesDiv.innerHTML = '';

            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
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
                messagesDiv.classList.remove('hidden');

                if (response.ok) {
                    form.reset();
                    messagesDiv.className = 'mb-6 rounded-sm p-4 bg-green-50 text-green-700 border border-green-200 flex items-start gap-3';
                    messagesDiv.innerHTML = `
                        <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <strong class="font-bold block">{{ app()->getLocale() == 'ar' ? 'تم بنجاح!' : 'Success!' }}</strong>
                            <span>${data.message}</span>
                        </div>
                    `;
                } else {
                    messagesDiv.className = 'mb-6 rounded-sm p-4 bg-red-50 text-red-700 border border-red-200';
                    if (data.errors) {
                        let errorHtml = '<ul class="list-disc list-inside space-y-1">';
                        for (const [key, messages] of Object.entries(data.errors)) {
                            messages.forEach(msg => { errorHtml += `<li>${msg}</li>`; });
                        }
                        errorHtml += '</ul>';
                        messagesDiv.innerHTML = errorHtml;
                    } else {
                        messagesDiv.innerHTML = data.message || '{{ app()->getLocale() == "ar" ? "حدث خطأ. يرجى المحاولة مرة أخرى." : "Something went wrong." }}';
                    }
                }
                window.scrollTo({ top: messagesDiv.offsetTop - 100, behavior: 'smooth' });

            } catch (error) {
                console.error('Error:', error);
                messagesDiv.classList.remove('hidden');
                messagesDiv.className = 'mb-6 rounded-sm p-4 bg-red-50 text-red-700 border border-red-200';
                messagesDiv.innerHTML = '{{ app()->getLocale() == "ar" ? "حدث خطأ غير متوقع." : "An unexpected error occurred." }}';
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnContent;
            }
        });
    </script>
</body>

</html>
