<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مكتب عناني - الصفحة الرئيسية</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts (Cairo for Arabic) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">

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
                        blue: {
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
                    }
                }
            }
        }
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        .hero-bg {
            background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="font-sans text-gray-800 bg-gray-50 overflow-x-hidden">

    <!-- Navbar Component -->
    <x-navbar />

    <!-- Hero Section -->
    <header class="relative w-full h-screen min-h-[600px] flex items-center justify-center bg-blue-900 overflow-hidden"
        dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        <!-- Background Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/90 to-blue-800/70 z-10"></div>
        <!-- Background Image -->
        <div class="absolute inset-0 hero-bg opacity-90"></div>

        <div class="relative z-20 container mx-auto px-4 flex flex-col md:flex-row items-center gap-10">
            <div class="md:w-1/2 space-y-6 text-white text-center md:text-start animate-fade-in-up">
                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
                    {{ __('home.hero_title_1') }} <br /> <span
                        class="text-blue-300">{{ __('home.hero_title_2') }}</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-200 leading-relaxed">
                    {{ __('home.hero_description') }}
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start pt-4">
                    @auth
                        @if(Auth::user()->hasRole('admin'))
                            <a href="{{ route('dashboard') }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-4 rounded-lg font-bold text-lg transition-all shadow-lg flex items-center justify-center gap-2 hover:-translate-y-1">
                                {{ __('home.dashboard') }} <i
                                    data-lucide="{{ app()->getLocale() == 'ar' ? 'chevron-left' : 'chevron-right' }}"
                                    class="w-5 h-5"></i>
                            </a>
                        @else
                            <a href="#services"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-4 rounded-lg font-bold text-lg transition-all shadow-lg flex items-center justify-center gap-2 hover:-translate-y-1">
                                {{ __('home.explore_services') }} <i
                                    data-lucide="{{ app()->getLocale() == 'ar' ? 'chevron-left' : 'chevron-right' }}"
                                    class="w-5 h-5"></i>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-4 rounded-lg font-bold text-lg transition-all shadow-lg flex items-center justify-center gap-2 hover:-translate-y-1">
                            {{ __('home.start_now') }} <i
                                data-lucide="{{ app()->getLocale() == 'ar' ? 'chevron-left' : 'chevron-right' }}"
                                class="w-5 h-5"></i>
                        </a>
                        <a href="{{ route('login') }}"
                            class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-blue-900 px-8 py-4 rounded-lg font-bold text-lg transition-all hover:-translate-y-1">
                            {{ __('nav.login') }}
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Hero Decoration -->
            <div class="hidden md:block md:w-1/2 relative animate-fade-in-up" style="animation-delay: 0.2s;">
                <div
                    class="bg-white/10 backdrop-blur-md p-8 rounded-2xl border border-white/20 shadow-2xl max-w-md mx-auto transform rotate-2 hover:rotate-0 transition-transform duration-500">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="bg-green-500 p-3 rounded-full text-white shadow-lg">
                            <i data-lucide="check-circle" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-300">{{ __('home.hero_years_exp') }}</p>
                            <p class="text-xl font-bold text-white">{{ __('home.hero_trusted_solutions') }}</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="h-2 bg-white/20 rounded w-3/4"></div>
                        <div class="h-2 bg-white/20 rounded w-full"></div>
                        <div class="h-2 bg-white/20 rounded w-5/6"></div>
                    </div>
                    <div class="mt-6 pt-6 border-t border-white/20">
                        <p class="text-blue-200 text-sm">{{ __('home.hero_clients_trust') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Intro / About -->
    <section id="about" class="py-20 bg-white">
        <div class="container mx-auto px-4 grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <h4 class="text-blue-600 font-bold uppercase tracking-wider">{{ __('home.about_us') }}</h4>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">{{ __('home.about_us_title') }}</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    {{ __('home.about_us_desc') }}
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4">
                    <div class="flex items-start gap-3" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
                        <i data-lucide="check-circle" class="text-green-500 mt-1 w-5 h-5 flex-shrink-0"></i>
                        <p class="font-medium text-gray-700">{{ __('home.about_check_1') }}</p>
                    </div>
                    <div class="flex items-start gap-3" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
                        <i data-lucide="check-circle" class="text-green-500 mt-1 w-5 h-5 flex-shrink-0"></i>
                        <p class="font-medium text-gray-700">{{ __('home.about_check_2') }}</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <i data-lucide="check-circle" class="text-green-500 mt-1 w-5 h-5 flex-shrink-0"></i>
                        <p class="font-medium text-gray-700">{{ __('home.about_check_3') }}</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <i data-lucide="check-circle" class="text-green-500 mt-1 w-5 h-5 flex-shrink-0"></i>
                        <p class="font-medium text-gray-700">{{ __('home.about_check_4') }}</p>
                    </div>
                </div>
            </div>
            <div class="relative h-[400px] bg-gray-200 rounded-2xl overflow-hidden shadow-xl">
                <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1932&q=80"
                    alt="Meeting"
                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" />
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="py-16 bg-blue-900 text-white">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Vision -->
                <div class="bg-blue-800/50 p-8 rounded-2xl border border-blue-700 hover:bg-blue-800 transition-colors">
                    <div class="bg-blue-500 w-12 h-12 rounded-lg flex items-center justify-center mb-4 shadow-lg">
                        <i data-lucide="globe" class="text-white w-6 h-6"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">رؤيتنا</h3>
                    <p class="text-blue-100 leading-relaxed">
                        أن نكون الخيار الأول والشريك الموثوق للشركات والمؤسسات في تقديم الخدمات المالية والإدارية، وأن
                        نساهم بفاعلية في تطوير بيئة الأعمال.
                    </p>
                </div>
                <!-- Mission -->
                <div class="bg-blue-800/50 p-8 rounded-2xl border border-blue-700 hover:bg-blue-800 transition-colors">
                    <div class="bg-blue-500 w-12 h-12 rounded-lg flex items-center justify-center mb-4 shadow-lg">
                        <i data-lucide="trending-up" class="text-white w-6 h-6"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">رسالتنا</h3>
                    <p class="text-blue-100 leading-relaxed">
                        تقديم خدمات مهنية عالية الجودة تتسم بالنزاهة والشفافية، وتمكين عملائنا من تحقيق أهدافهم من خلال
                        تقديم استشارات دقيقة وحلول عملية.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4 text-center mb-16">
            <span
                class="text-blue-600 font-bold uppercase tracking-wider bg-blue-100 px-3 py-1 rounded-full text-sm">خدماتنا</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-4 mb-4">حلول شاملة لتنمية أعمالك</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                نقدم مجموعة متكاملة من الخدمات المصممة خصيصاً لتلبية احتياجاتك، بدءاً من التأسيس ووصولاً إلى التوسع
                والاستدامة.
            </p>
        </div>

        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div
                class="bg-white p-8 rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                <div
                    class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i data-lucide="calculator" class="w-8 h-8"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">التدقيق والمراجعة</h3>
                <p class="text-gray-600 mb-6">خدمات فحص القوائم المالية والضوابط الداخلية وإصدار تقارير مهنية معتمدة.
                </p>
            </div>

            <!-- Service 2 -->
            <div
                class="bg-white p-8 rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                <div
                    class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i data-lucide="scale" class="w-8 h-8"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">الضرائب والخدمات الضريبية</h3>
                <p class="text-gray-600 mb-6">خدمات الإقرارات الضريبية، الفحص، إدارة المنازعات، والتخطيط الضريبي.</p>
            </div>

            <!-- Service 3 -->
            <div
                class="bg-white p-8 rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                <div
                    class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i data-lucide="building-2" class="w-8 h-8"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">تأسيس الشركات</h3>
                <p class="text-gray-600 mb-6">تأسيس الشركات بجميع أنواعها، إجراءات الترخيص، وإعادة الهيكلة.</p>
            </div>

            <!-- Service 4 -->
            <div
                class="bg-white p-8 rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                <div
                    class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i data-lucide="trending-up" class="w-8 h-8"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">الاستشارات المالية</h3>
                <p class="text-gray-600 mb-6">تحليل مالي، دراسات جدوى، تقييم، موازنات، وإدارة مخاطر.</p>
            </div>

            <!-- Service 5 -->
            <div
                class="bg-white p-8 rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                <div
                    class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i data-lucide="briefcase" class="w-8 h-8"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">التحكيم والخدمات القانونية</h3>
                <p class="text-gray-600 mb-6">حل المنازعات التجارية، صياغة العقود، والدعم القانوني للأعمال.</p>
            </div>

            <!-- Service 6 -->
            <div
                class="bg-white p-8 rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                <div
                    class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i data-lucide="shield-check" class="w-8 h-8"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">التدريب وشهادات ISO</h3>
                <p class="text-gray-600 mb-6">تأهيل الشركات للحصول على شهادات الجودة والأمن السيبراني والذكاء الاصطناعي.
                </p>
            </div>
        </div>
    </section>

    <!-- Sectors Section -->
    <section id="sectors" class="py-20 bg-white relative overflow-hidden">
        <div
            class="absolute top-0 right-0 w-64 h-64 bg-blue-50 rounded-full opacity-50 -translate-y-1/2 translate-x-1/2">
        </div>
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div class="max-w-2xl">
                    <span class="text-blue-600 font-bold uppercase tracking-wider">قطاعات الأعمال</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-3">خبرة واسعة في قطاعات متعددة</h2>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 text-center">
                <!-- Sector Items -->
                <div
                    class="bg-gray-50 hover:bg-blue-600 hover:text-white p-6 rounded-xl transition-all duration-300 group cursor-pointer border border-gray-100 hover:shadow-lg">
                    <i data-lucide="building-2"
                        class="mx-auto mb-3 text-blue-600 group-hover:text-white transition-colors w-8 h-8"></i>
                    <h4 class="font-bold text-lg">القطاع الصناعي</h4>
                </div>
                <div
                    class="bg-gray-50 hover:bg-blue-600 hover:text-white p-6 rounded-xl transition-all duration-300 group cursor-pointer border border-gray-100 hover:shadow-lg">
                    <i data-lucide="shopping-bag"
                        class="mx-auto mb-3 text-blue-600 group-hover:text-white transition-colors w-8 h-8"></i>
                    <h4 class="font-bold text-lg">القطاع التجاري</h4>
                </div>
                <div
                    class="bg-gray-50 hover:bg-blue-600 hover:text-white p-6 rounded-xl transition-all duration-300 group cursor-pointer border border-gray-100 hover:shadow-lg">
                    <i data-lucide="heart-pulse"
                        class="mx-auto mb-3 text-blue-600 group-hover:text-white transition-colors w-8 h-8"></i>
                    <h4 class="font-bold text-lg">القطاع الصحي</h4>
                </div>
                <div
                    class="bg-gray-50 hover:bg-blue-600 hover:text-white p-6 rounded-xl transition-all duration-300 group cursor-pointer border border-gray-100 hover:shadow-lg">
                    <i data-lucide="graduation-cap"
                        class="mx-auto mb-3 text-blue-600 group-hover:text-white transition-colors w-8 h-8"></i>
                    <h4 class="font-bold text-lg">قطاع التعليم</h4>
                </div>
                <div
                    class="bg-gray-50 hover:bg-blue-600 hover:text-white p-6 rounded-xl transition-all duration-300 group cursor-pointer border border-gray-100 hover:shadow-lg">
                    <i data-lucide="cpu"
                        class="mx-auto mb-3 text-blue-600 group-hover:text-white transition-colors w-8 h-8"></i>
                    <h4 class="font-bold text-lg">قطاع التكنولوجيا</h4>
                </div>
                <div
                    class="bg-gray-50 hover:bg-blue-600 hover:text-white p-6 rounded-xl transition-all duration-300 group cursor-pointer border border-gray-100 hover:shadow-lg">
                    <i data-lucide="construction"
                        class="mx-auto mb-3 text-blue-600 group-hover:text-white transition-colors w-8 h-8"></i>
                    <h4 class="font-bold text-lg">قطاع المقاولات</h4>
                </div>
                <div
                    class="bg-gray-50 hover:bg-blue-600 hover:text-white p-6 rounded-xl transition-all duration-300 group cursor-pointer border border-gray-100 hover:shadow-lg">
                    <i data-lucide="truck"
                        class="mx-auto mb-3 text-blue-600 group-hover:text-white transition-colors w-8 h-8"></i>
                    <h4 class="font-bold text-lg">قطاع اللوجستيات</h4>
                </div>
                <div
                    class="bg-gray-50 hover:bg-blue-600 hover:text-white p-6 rounded-xl transition-all duration-300 group cursor-pointer border border-gray-100 hover:shadow-lg">
                    <i data-lucide="coffee"
                        class="mx-auto mb-3 text-blue-600 group-hover:text-white transition-colors w-8 h-8"></i>
                    <h4 class="font-bold text-lg">القطاع الخدمي</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- Investment Opportunities -->
    <section id="opportunities" class="py-20 bg-gray-900 text-white relative">
        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=80"
            alt="Chart" class="absolute inset-0 w-full h-full object-cover opacity-10" />
        <div class="container mx-auto px-4 relative z-10 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">اكتشف الفرص الاستثمارية الواعدة</h2>
            <p class="text-gray-300 text-lg max-w-2xl mx-auto mb-10">
                نقدم لك فرصاً استثمارية مدروسة بعناية تشمل التحليل المالي والتشغيلي لضمان أفضل العوائد. من الفرص
                الصناعية إلى التجارية، نحن بوابتك لاستثمار ناجح.
            </p>
            <div class="grid md:grid-cols-3 gap-6 text-right max-w-4xl mx-auto mb-10">
                <div
                    class="bg-white/10 backdrop-blur p-6 rounded-xl border border-white/10 hover:bg-white/20 transition-colors">
                    <h4 class="font-bold text-xl text-blue-300 mb-2">مستشفى نيو هليوبوليس</h4>
                    <p class="text-sm text-gray-300">فرصة استثمارية متميزة في القطاع الصحي مع دراسات جدوى مكتملة.</p>
                </div>
                <div
                    class="bg-white/10 backdrop-blur p-6 rounded-xl border border-white/10 hover:bg-white/20 transition-colors">
                    <h4 class="font-bold text-xl text-blue-300 mb-2">فرص صناعية</h4>
                    <p class="text-sm text-gray-300">شراكات واستحواذات في مصانع قائمة وجديدة.</p>
                </div>
                <div
                    class="bg-white/10 backdrop-blur p-6 rounded-xl border border-white/10 hover:bg-white/20 transition-colors">
                    <h4 class="font-bold text-xl text-blue-300 mb-2">التقارير والمخاطر</h4>
                    <p class="text-sm text-gray-300">تحليلات دقيقة للعائد والمخاطر لضمان أمان استثمارك.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-blue-50">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col md:flex-row">
                <!-- Info -->
                <div class="md:w-1/2 p-10 md:p-14 space-y-8">
                    <div>
                        <span class="text-blue-600 font-bold uppercase tracking-wider">تواصل معنا</span>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">نحن هنا لمساعدتك</h2>
                        <p class="text-gray-600 mt-4">هل لديك استفسار أو ترغب في بدء مشروع جديد؟ فريقنا مستعد لتقديم
                            الدعم والمشورة.</p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="bg-blue-100 p-3 rounded-full text-blue-600"><i data-lucide="phone"
                                    class="w-6 h-6"></i></div>
                            <div>
                                <h4 class="font-bold text-gray-900">اتصل بنا</h4>
                                <p class="text-gray-600">+20 123 456 7890</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="bg-blue-100 p-3 rounded-full text-blue-600"><i data-lucide="mail"
                                    class="w-6 h-6"></i></div>
                            <div>
                                <h4 class="font-bold text-gray-900">البريد الإلكتروني</h4>
                                <p class="text-gray-600">info@anani-office.com</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="bg-blue-100 p-3 rounded-full text-blue-600"><i data-lucide="map-pin"
                                    class="w-6 h-6"></i></div>
                            <div>
                                <h4 class="font-bold text-gray-900">العنوان</h4>
                                <p class="text-gray-600">القاهرة، مصر - التجمع الخامس، مبنى الأعمال</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="md:w-1/2 bg-blue-600 p-10 md:p-14 text-white flex flex-col justify-center">
                    <h3 class="text-2xl font-bold mb-6">أرسل لنا استفسارك</h3>
                    <form class="space-y-4"
                        onsubmit="event.preventDefault(); alert('تم استلام رسالتك بنجاح! سنتواصل معك قريباً.');">
                        <input type="text" placeholder="الاسم الكامل"
                            class="w-full bg-white/10 border border-white/20 rounded-lg p-3 text-white placeholder-blue-200 focus:outline-none focus:bg-white/20 transition-colors"
                            required />
                        <input type="email" placeholder="البريد الإلكتروني"
                            class="w-full bg-white/10 border border-white/20 rounded-lg p-3 text-white placeholder-blue-200 focus:outline-none focus:bg-white/20 transition-colors"
                            required />
                        <select
                            class="w-full bg-white/10 border border-white/20 rounded-lg p-3 text-white focus:outline-none focus:bg-white/20 transition-colors cursor-pointer">
                            <option class="text-gray-900" value="">اختر الخدمة المطلوبة</option>
                            <option class="text-gray-900" value="audit">التدقيق والمراجعة</option>
                            <option class="text-gray-900" value="tax">الضرائب</option>
                            <option class="text-gray-900" value="legal">استشارات قانونية</option>
                        </select>
                        <textarea rows="4" placeholder="رسالتك"
                            class="w-full bg-white/10 border border-white/20 rounded-lg p-3 text-white placeholder-blue-200 focus:outline-none focus:bg-white/20 transition-colors"
                            required></textarea>
                        <button
                            class="w-full bg-white text-blue-900 font-bold py-3 rounded-lg hover:bg-blue-50 transition-colors shadow-lg">إرسال
                            الرسالة</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Component -->
    <x-footer />

    <!-- Scripts -->
    <script>
        // Initialize Icons
        lucide.createIcons();
    </script>
</body>

</html>