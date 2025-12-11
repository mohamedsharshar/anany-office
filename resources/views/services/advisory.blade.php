<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الاستشارات المالية - مكتب عناني</title>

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
        .service-header-bg {
            background-image: linear-gradient(rgba(37, 99, 235, 0.9), rgba(30, 58, 138, 0.85)), url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
    </style>
</head>
<body class="font-sans text-gray-800 bg-gray-50">

    <!-- Navbar Component -->
    <x-navbar />

    <!-- Page Header -->
    <header class="service-header-bg h-[45vh] min-h-[350px] flex items-center justify-center relative">
        <div class="container mx-auto px-4 text-center text-white z-10">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl mb-6">
                <i data-lucide="trending-up" class="w-12 h-12"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">الاستشارات المالية</h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">مشورة مالية استراتيجية تساعدك على اتخاذ قرارات مدروسة وتحقيق أهدافك المالية</p>
        </div>
    </header>

    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-200 py-4">
        <div class="container mx-auto px-4">
            <div class="flex items-center gap-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">الرئيسية</a>
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                <span>خدماتنا</span>
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                <span class="text-blue-600 font-medium">الاستشارات المالية</span>
            </div>
        </div>
    </div>

    <!-- Service Overview -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center mb-12">
                <span class="text-blue-600 font-bold uppercase tracking-wider bg-blue-50 px-4 py-2 rounded-full text-sm">نظرة عامة</span>
                <h2 class="text-3xl font-bold text-gray-900 mt-6 mb-6">شريكك في النجاح المالي</h2>
                <p class="text-gray-600 text-lg leading-relaxed text-justify">
                    يوفر مكتب عناني استشارات مالية احترافية تساعد الشركات والمستثمرين على اتخاذ قرارات مدروسة تستند إلى بيانات دقيقة وتحليلات عميقة. نحن نعمل معك لفهم أهدافك المالية والتحديات التي تواجهها، ونقدم حلولاً مخصصة تدعم نموك واستدامتك المالية على المدى الطويل.
                </p>
            </div>
        </div>
    </section>

    <!-- Services List -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">خدماتنا الاستشارية المالية</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">مجموعة متكاملة من الخدمات لدعم قراراتكم المالية</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                <!-- Service 1 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="file-bar-chart" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">دراسات الجدوى الاقتصادية</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        إعداد دراسات جدوى شاملة للمشاريع الجديدة تشمل التحليل الفني والمالي والتسويقي والاقتصادي، لتحديد مدى جدوى الاستثمار والعائد المتوقع.
                    </p>
                </div>

                <!-- Service 2 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="calculator" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">التقييم المالي للشركات</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        تقييم الشركات بأساليب مهنية متعددة (DCF, Multiples, Asset-based) لأغراض البيع والشراء، التمويل، التقاضي، أو التخطيط الاستراتيجي.
                    </p>
                </div>

                <!-- Service 3 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="target" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">الموازنات التقديرية</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        إعداد موازنات تقديرية شاملة (التشغيلية، الرأسمالية، النقدية) تساعد على التخطيط المالي الفعال، مراقبة الأداء، واتخاذ إجراءات تصحيحية سريعة.
                    </p>
                </div>

                <!-- Service 4 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="bar-chart-3" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">التحليل المالي المتعمق</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        تحليل شامل للقوائم المالية، حساب النسب المالية الرئيسية، تحليل الاتجاهات، مقارنة الأداء بالمنافسين، وتحديد نقاط القوة والضعف المالية.
                    </p>
                </div>

                <!-- Service 5 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="crystal-ball" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">التنبؤات المالية</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        إعداد توقعات مالية مستقبلية (Forecasting) بناءً على البيانات التاريخية، اتجاهات السوق، والافتراضات الواقعية لمساعدتك على التخطيط المستقبلي.
                    </p>
                </div>

                <!-- Service 6 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="alert-triangle" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">إدارة المخاطر المالية</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        تحديد وتقييم المخاطر المالية (سوق، ائتمان، سيولة، تشغيلية)، تطوير استراتيجيات للتخفيف منها، ووضع خطط طوارئ لمواجهة الأزمات.
                    </p>
                </div>

                <!-- Service 7 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="line-chart" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">التقارير الاقتصادية</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        إعداد تقارير اقتصادية متخصصة حول القطاعات، الصناعات، والأسواق، مع تحليل العوامل الاقتصادية الكلية وتأثيرها على أعمالك.
                    </p>
                </div>

                <!-- Service 8 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="banknote" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">إعادة هيكلة التمويل</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        تحسين الهيكل التمويلي للشركة، تقييم خيارات التمويل المتاحة (رأس المال، القروض، السندات)، والتفاوض مع الجهات التمويلية للحصول على أفضل شروط.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Advisory Areas -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">مجالات الاستشارات المالية</h2>
                    <p class="text-gray-600">نقدم المشورة في جميع جوانب العمل المالي</p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="flex items-start gap-4 p-6 bg-gradient-to-br from-blue-50 to-white rounded-xl border border-blue-100">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="pie-chart" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">التخطيط المالي الاستراتيجي</h3>
                            <p class="text-gray-600 text-sm">وضع خطط مالية طويلة الأجل تتماشى مع أهداف الشركة الاستراتيجية</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-6 bg-gradient-to-br from-blue-50 to-white rounded-xl border border-blue-100">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="wallet" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">إدارة رأس المال العامل</h3>
                            <p class="text-gray-600 text-sm">تحسين إدارة النقدية، المخزون، والمستحقات لزيادة السيولة</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-6 bg-gradient-to-br from-blue-50 to-white rounded-xl border border-blue-100">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="trending-up" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">استراتيجيات النمو والتوسع</h3>
                            <p class="text-gray-600 text-sm">تقييم فرص النمو، تحليل الأسواق الجديدة، وتخطيط التوسع</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-6 bg-gradient-to-br from-blue-50 to-white rounded-xl border border-blue-100">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="shield" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">تحسين الربحية</h3>
                            <p class="text-gray-600 text-sm">تحليل التكاليف، تحديد مصادر الهدر، وتطوير استراتيجيات لزيادة الأرباح</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Approach Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">منهجيتنا في الاستشارات المالية</h2>
                    <p class="text-gray-600">نتبع نهجاً منظماً لضمان تقديم قيمة حقيقية</p>
                </div>

                <div class="grid md:grid-cols-4 gap-6">
                    <div class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:shadow-md transition-shadow">
                        <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">1</div>
                        <h3 class="font-bold text-gray-900 mb-2">الفهم العميق</h3>
                        <p class="text-gray-600 text-sm">دراسة شاملة لنشاطك وأهدافك والتحديات التي تواجهها</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:shadow-md transition-shadow">
                        <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">2</div>
                        <h3 class="font-bold text-gray-900 mb-2">التحليل الدقيق</h3>
                        <p class="text-gray-600 text-sm">تحليل البيانات المالية والتشغيلية باستخدام أدوات متقدمة</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:shadow-md transition-shadow">
                        <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">3</div>
                        <h3 class="font-bold text-gray-900 mb-2">الحلول المخصصة</h3>
                        <p class="text-gray-600 text-sm">تطوير توصيات وخطط عمل عملية تناسب وضعك الخاص</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:shadow-md transition-shadow">
                        <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">4</div>
                        <h3 class="font-bold text-gray-900 mb-2">المتابعة المستمرة</h3>
                        <p class="text-gray-600 text-sm">دعم التنفيذ ومتابعة النتائج لضمان تحقيق الأهداف</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="grid-pattern" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid-pattern)" />
            </svg>
        </div>

        <div class="container mx-auto px-4 text-center relative z-10">
            <h2 class="text-3xl font-bold mb-4">هل تحتاج لمشورة مالية احترافية؟</h2>
            <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">
                دعنا نساعدك على اتخاذ قرارات مالية مدروسة تحقق أهدافك. تواصل معنا للحصول على استشارة مجانية
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#" class="bg-white text-blue-900 px-8 py-3 rounded-lg font-bold hover:bg-blue-50 transition-colors inline-flex items-center gap-2">
                    <i data-lucide="phone" class="w-5 h-5"></i>
                    اتصل بنا الآن
                </a>
                <a href="#" class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-white/10 transition-colors inline-flex items-center gap-2">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                    احجز موعد استشارة
                </a>
            </div>
        </div>
    </section>

    <!-- Footer Component -->
    <x-footer />

    <!-- Scripts -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
