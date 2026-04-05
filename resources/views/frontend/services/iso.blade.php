<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Support\SiteBranding::browserTitle(__('iso.title')) }}</title>
    <link rel="icon" href="{{ \App\Support\SiteBranding::faviconUrl() }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ \App\Support\SiteBranding::logoUrl() }}">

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
                        script: ['"Pinyon Script"', 'cursive'],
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
                        },
                        gold: {
                            100: '#F9F1D8',
                            200: '#F0DEAA',
                            300: '#E6CB7D',
                            400: '#D4AF37',
                            500: '#AA8C2C',
                            600: '#806921',
                        }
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
        
        .category-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .category-card:hover {
            transform: translateY(-8px);
        }
        .category-card:hover .card-icon {
            transform: rotate(6deg) scale(1.1);
        }
        
        /* Certificate Preview */
        .cert-preview {
            background: linear-gradient(135deg, #fefefe 0%, #fffbeb 100%);
            position: relative;
        }
        .cert-preview::before {
            content: '';
            position: absolute;
            inset: 4px;
            border: 1px solid #D4AF37;
            pointer-events: none;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
    </style>
</head>

<body class="font-sans text-secondary-700 bg-white antialiased selection:bg-primary-500 selection:text-white">

    <x-navbar />

    <!-- Hero Section -->
    <section class="relative min-h-[70vh] flex items-center overflow-hidden pt-24 pb-20 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #0c4a6e 50%, #075985 100%);">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=50"
                alt="ISO Background" class="w-full h-full object-cover opacity-15">
            <div class="absolute inset-0 bg-gradient-to-t from-secondary-950/80 to-transparent"></div>
        </div>

        <!-- Decorative Elements -->
        <div class="absolute top-20 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-72 h-72 bg-primary-400/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 {{ app()->getLocale() == 'ar' ? 'right-20' : 'left-20' }} w-96 h-96 bg-primary-400/10 rounded-full blur-3xl"></div>

        <div class="container mx-auto px-4 md:px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Content -->
                <div class="text-center lg:text-start">
                    <!-- Breadcrumb -->
                    <nav class="flex items-center justify-center lg:justify-start gap-2 text-primary-200 text-sm mb-6">
                        <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ __('nav.home') }}</a>
                        <i data-lucide="chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" class="w-4 h-4"></i>
                        <span class="text-white">{{ __('iso.title') }}</span>
                    </nav>

                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-gold-400/20 border border-gold-400/30 text-gold-200 text-sm mb-6 backdrop-blur-sm reveal-on-scroll">
                        <i data-lucide="award" class="w-4 h-4"></i>
                        <span>{{ app()->getLocale() == 'ar' ? 'شهادات معتمدة دولياً' : 'Internationally Accredited' }}</span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 leading-tight tracking-tight reveal-on-scroll" style="transition-delay: 100ms;">
                        {{ __('iso.title') }}
                    </h1>

                    <!-- Description -->
                    <p class="text-lg md:text-xl text-secondary-300 leading-relaxed max-w-xl mx-auto lg:mx-0 mb-8 reveal-on-scroll" style="transition-delay: 200ms;">
                        {{ __('iso.hero_desc') }}
                    </p>

                    <!-- Stats -->
                    <div class="flex flex-wrap justify-center lg:justify-start gap-8 reveal-on-scroll" style="transition-delay: 300ms;">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-gold-400">50+</div>
                            <div class="text-secondary-400 text-sm">{{ app()->getLocale() == 'ar' ? 'شهادة متاحة' : 'Certificates' }}</div>
                        </div>
                        <div class="w-px bg-white/20 hidden sm:block"></div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-gold-400">500+</div>
                            <div class="text-secondary-400 text-sm">{{ app()->getLocale() == 'ar' ? 'شركة معتمدة' : 'Certified Companies' }}</div>
                        </div>
                        <div class="w-px bg-white/20 hidden sm:block"></div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-gold-400">100%</div>
                            <div class="text-secondary-400 text-sm">{{ app()->getLocale() == 'ar' ? 'نسبة النجاح' : 'Success Rate' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Certificate Preview -->
                <div class="hidden lg:flex justify-center reveal-on-scroll" style="transition-delay: 400ms;">
                    <div class="cert-preview rounded-lg shadow-2xl p-8 w-80 text-center animate-float">
                        <div class="absolute top-2 left-2 w-6 h-6 border-t-2 border-l-2 border-gold-400"></div>
                        <div class="absolute top-2 right-2 w-6 h-6 border-t-2 border-r-2 border-gold-400"></div>
                        <div class="absolute bottom-2 left-2 w-6 h-6 border-b-2 border-l-2 border-gold-400"></div>
                        <div class="absolute bottom-2 right-2 w-6 h-6 border-b-2 border-r-2 border-gold-400"></div>
                        
                        <div class="flex justify-center mb-4">
                            <div class="w-12 h-12 bg-gold-100 rounded-full flex items-center justify-center">
                                <i data-lucide="award" class="w-6 h-6 text-gold-500"></i>
                            </div>
                        </div>
                        <p class="font-serif text-xs text-gold-600 uppercase tracking-[0.2em]">Certificate</p>
                        <h3 class="font-serif text-xl font-bold text-gold-500 mt-1 mb-3">ISO 9001:2015</h3>
                        <div class="w-1/2 h-0.5 bg-gradient-to-r from-transparent via-gold-400 to-transparent mx-auto mb-3"></div>
                        <p class="font-serif italic text-secondary-600 text-xs mb-4">Quality Management System</p>
                        
                        <!-- Mini Seal -->
                        <div class="flex justify-center">
                            <div class="w-14 h-14 bg-gold-100 rounded-full border-2 border-gold-400 flex items-center justify-center">
                                <span class="text-gold-600 font-bold text-xs">ISO</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-12 md:h-16" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C57.1,118.92,156.63,69.08,321.39,56.44Z" fill="#ffffff"></path>
            </svg>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4 md:px-6">
            <!-- Section Header -->
            <div class="text-center mb-16 reveal-on-scroll">
                <span class="inline-block text-primary-500 font-bold uppercase tracking-wider text-sm mb-2">{{ __('nav.services') }}</span>
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-4">{{ __('iso.available_standards') }}</h2>
                <p class="text-secondary-600 max-w-2xl mx-auto">
                    {{ app()->getLocale() == 'ar' ? 'اختر من بين مجموعة واسعة من شهادات الأيزو المعتمدة دولياً' : 'Choose from a wide range of internationally accredited ISO certificates' }}
                </p>
                <div class="w-24 h-1 bg-primary-400 mx-auto mt-6 rounded-full"></div>
            </div>

            <!-- Categories Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($categories as $key => $category)
                <a href="{{ route('services.iso.category', $key) }}" class="category-card group reveal-on-scroll" style="transition-delay: {{ $loop->index * 100 }}ms;">
                    <div class="bg-white rounded-2xl p-6 border border-secondary-100 shadow-lg hover:shadow-2xl hover:border-primary-200 transition-all h-full">
                        <!-- Icon -->
                        <div class="card-icon w-14 h-14 bg-gradient-to-br from-primary-100 to-primary-200 rounded-xl flex items-center justify-center mb-5 transition-all duration-300">
                            <i data-lucide="{{ $category['icon'] }}" class="w-7 h-7 text-primary-600"></i>
                        </div>

                        <!-- Title -->
                        <h3 class="text-lg font-bold text-secondary-900 mb-3 group-hover:text-primary-600 transition-colors">
                            {{ __('iso.categories.' . $key) }}
                        </h3>

                        <!-- Standards Tags -->
                        <div class="flex flex-wrap gap-1.5 mb-4">
                            @foreach(array_slice($category['standards'], 0, 3) as $standard)
                            <span class="px-2 py-0.5 bg-secondary-50 text-secondary-600 text-xs rounded font-medium border border-secondary-100 group-hover:border-primary-200 group-hover:bg-primary-50 group-hover:text-primary-700 transition-colors">
                                {{ $standard }}
                            </span>
                            @endforeach
                            @if(count($category['standards']) > 3)
                            <span class="px-2 py-0.5 bg-primary-50 text-primary-600 text-xs rounded font-medium">
                                +{{ count($category['standards']) - 3 }}
                            </span>
                            @endif
                        </div>

                        <!-- CTA -->
                        <div class="flex items-center text-primary-600 font-medium text-sm group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform">
                            {{ __('iso.register_now') }}
                            <i data-lucide="arrow-right" class="w-4 h-4 ms-1 rtl:rotate-180"></i>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="py-20 bg-secondary-50">
        <div class="container mx-auto px-4 md:px-6">
            <div class="text-center mb-16 reveal-on-scroll">
                <span class="inline-block text-primary-600 font-bold uppercase tracking-wider text-sm mb-2">
                    {{ app()->getLocale() == 'ar' ? 'كيف نعمل' : 'How We Work' }}
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-4">
                    {{ app()->getLocale() == 'ar' ? 'خطوات الحصول على الشهادة' : 'Steps to Get Certified' }}
                </h2>
                <div class="w-24 h-1 bg-primary-500 mx-auto mt-6 rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-4 gap-6">
                @php
                $steps = [
                    ['icon' => 'clipboard-list', 'title_ar' => 'التقييم المبدئي', 'title_en' => 'Initial Assessment', 'desc_ar' => 'تحليل وضع المؤسسة الحالي', 'desc_en' => 'Analyze current status'],
                    ['icon' => 'book-open', 'title_ar' => 'التدريب', 'title_en' => 'Training', 'desc_ar' => 'برامج تدريبية متخصصة', 'desc_en' => 'Specialized training programs'],
                    ['icon' => 'settings', 'title_ar' => 'التطبيق', 'title_en' => 'Implementation', 'desc_ar' => 'تطبيق نظم الجودة', 'desc_en' => 'Implement quality systems'],
                    ['icon' => 'award', 'title_ar' => 'الاعتماد', 'title_en' => 'Certification', 'desc_ar' => 'الحصول على الشهادة', 'desc_en' => 'Get certified'],
                ];
                @endphp
                
                @foreach($steps as $index => $step)
                <div class="relative reveal-on-scroll" style="transition-delay: {{ $index * 100 }}ms;">
                    <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-xl transition-all h-full">
                        <!-- Step Number -->
                        <div class="absolute -top-3 {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} w-8 h-8 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold text-sm">
                            {{ $index + 1 }}
                        </div>
                        
                        <div class="w-14 h-14 bg-primary-50 rounded-full flex items-center justify-center mx-auto mb-4 mt-2">
                            <i data-lucide="{{ $step['icon'] }}" class="w-7 h-7 text-primary-600"></i>
                        </div>
                        <h3 class="font-bold text-secondary-900 mb-2">
                            {{ app()->getLocale() == 'ar' ? $step['title_ar'] : $step['title_en'] }}
                        </h3>
                        <p class="text-secondary-600 text-sm">
                            {{ app()->getLocale() == 'ar' ? $step['desc_ar'] : $step['desc_en'] }}
                        </p>
                    </div>
                    
                    <!-- Connector Arrow -->
                    @if($index < 3)
                    <div class="hidden md:block absolute top-1/2 {{ app()->getLocale() == 'ar' ? '-left-3' : '-right-3' }} transform -translate-y-1/2 z-10">
                        <i data-lucide="chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" class="w-6 h-6 text-primary-300"></i>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-secondary-900 relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/diagmonds-light.png')] opacity-10"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500/10 rounded-full blur-3xl -mr-48 -mt-48"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-primary-500/10 rounded-full blur-3xl -ml-48 -mb-48"></div>
        
        <div class="container mx-auto px-4 md:px-6 relative z-10">
            <div class="max-w-4xl mx-auto">
                <div class="bg-gradient-to-br from-primary-500/20 to-primary-600/10 backdrop-blur-sm rounded-3xl p-10 md:p-16 border border-primary-400/20 reveal-on-scroll">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-primary-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i data-lucide="trophy" class="w-10 h-10 text-primary-400"></i>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">{{ __('iso.cta_title') }}</h2>
                        <p class="text-secondary-300 text-lg mb-10 max-w-2xl mx-auto">{{ __('iso.cta_desc') }}</p>
                        
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{ route('quote.request') }}" class="inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-10 py-4 rounded-xl font-bold text-lg transition-all shadow-xl hover:shadow-2xl hover:-translate-y-1">
                                {{ __('iso.request_quote') }}
                                <i data-lucide="arrow-right" class="w-5 h-5 rtl:rotate-180"></i>
                            </a>
                            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 bg-transparent border-2 border-white/30 text-white hover:bg-white/10 px-10 py-4 rounded-xl font-bold text-lg transition-all">
                                <i data-lucide="phone" class="w-5 h-5"></i>
                                {{ app()->getLocale() == 'ar' ? 'تواصل معنا' : 'Contact Us' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-footer />

    <script>
        lucide.createIcons();
        
        function reveal() {
            var reveals = document.querySelectorAll(".reveal-on-scroll");
            for (var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var elementTop = reveals[i].getBoundingClientRect().top;
                var elementVisible = 100;
                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("visible");
                }
            }
        }
        window.addEventListener("scroll", reveal);
        reveal();
    </script>
</body>

</html>
