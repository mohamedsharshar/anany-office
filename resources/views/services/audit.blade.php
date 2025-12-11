<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التدقيق والمراجعة - مكتب عناني</title>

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
            background-image: linear-gradient(rgba(37, 99, 235, 0.9), rgba(30, 58, 138, 0.85)), url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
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
            <div
                class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl mb-6">
                <i data-lucide="file-check" class="w-12 h-12"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
                التدقيق والمراجعة
                <span class="block text-2xl md:text-3xl font-light text-blue-200 mt-2">Audit & Assurance</span>
            </h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">نقدم خدمات تدقيق ومراجعة احترافية تضمن دقة وشفافية
                القوائم المالية وفقاً لأعلى المعايير المهنية</p>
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
                <span class="text-blue-600 font-medium">التدقيق والمراجعة</span>
            </div>
        </div>
    </div>

    <!-- Service Overview -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center mb-12">
                <span
                    class="text-blue-600 font-bold uppercase tracking-wider bg-blue-50 px-4 py-2 rounded-full text-sm">نظرة
                    عامة</span>
                <h2 class="text-3xl font-bold text-gray-900 mt-6 mb-6">خدمات تدقيق ومراجعة شاملة</h2>
                <p class="text-gray-600 text-lg leading-relaxed text-justify">
                    يقدم مكتب عناني خدمات التدقيق والمراجعة المتخصصة للشركات والمؤسسات من مختلف الأحجام والقطاعات. نحن
                    نلتزم بأعلى معايير الجودة والنزاهة المهنية، ونعمل على ضمان موثوقية المعلومات المالية وتعزيز ثقة
                    أصحاب المصلحة. فريقنا من المراجعين المعتمدين يمتلك خبرة واسعة في تطبيق المعايير الدولية والمحلية
                    للمراجعة.
                </p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-10 bg-blue-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10">
        </div>
        <div class="container mx-auto px-4 relative z-10">
            <div
                class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-blue-800 rtl:divide-x-reverse">
                <div class="p-4">
                    <h3 class="text-4xl font-bold text-blue-300 mb-2">+25</h3>
                    <p class="text-blue-100/80">عاماً من الخبرة</p>
                </div>
                <div class="p-4">
                    <h3 class="text-4xl font-bold text-blue-300 mb-2">100%</h3>
                    <p class="text-blue-100/80">نسبة الامتثال</p>
                </div>
                <div class="p-4">
                    <h3 class="text-4xl font-bold text-blue-300 mb-2">+500</h3>
                    <p class="text-blue-100/80">عملية تدقيق</p>
                </div>
                <div class="p-4">
                    <h3 class="text-4xl font-bold text-blue-300 mb-2">ISO</h3>
                    <p class="text-blue-100/80">معايير الجودة</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Bento Grid -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">منظومة التدقيق المتكاملة</h2>
                <p class="text-gray-600 max-w-2xl mx-auto text-lg">هيكلية دقيقة لخدمات المراجعة تغطي كافة جوانب العمل
                    المالي</p>
            </div>

            <!-- Bento Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 auto-rows-[minmax(250px,auto)]">

                <!-- Main Service: Financial Audit (Large Tile) -->
                <div
                    class="md:col-span-2 lg:col-span-2 row-span-2 bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 relative group overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-full h-full bg-gradient-to-br from-blue-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                    </div>
                    <div class="relative z-10 h-full flex flex-col">
                        <div
                            class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg rotate-3 group-hover:rotate-0 transition-transform duration-500">
                            <i data-lucide="file-check" class="w-8 h-8 text-white"></i>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-4">مراجعة القوائم المالية</h3>
                        <p class="text-gray-600 text-lg leading-relaxed mb-6 flex-grow">
                            الركيزة الأساسية لخدماتنا. نقدم رأياً فنياً محايداً حول عدالة القوائم المالية، مما يعزز
                            الثقة لدى المساهمين والمستثمرين والجهات الرقابية. نستخدم منهجية مبنية على المخاطر لتركيز
                            جهودنا على المجالات الأكثر أهمية.
                        </p>
                        <a href="#contact"
                            class="inline-flex items-center text-blue-600 font-bold hover:gap-2 transition-all">
                            اطلب الخدمة <i data-lucide="arrow-left" class="w-5 h-5 mr-2"></i>
                        </a>
                    </div>
                </div>

                <!-- Internal Control (Tall Tile) -->
                <div
                    class="md:col-span-1 lg:col-span-1 row-span-2 bg-blue-900 text-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 relative overflow-hidden group">
                    <div
                        class="absolute -bottom-10 -left-10 w-40 h-40 bg-blue-700 rounded-full blur-3xl opacity-50 group-hover:opacity-75 transition-opacity">
                    </div>
                    <div class="relative z-10 flex flex-col h-full">
                        <div
                            class="w-12 h-12 bg-white/10 backdrop-blur rounded-xl flex items-center justify-center mb-6">
                            <i data-lucide="shield-check" class="w-6 h-6 text-blue-300"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">فحص الضوابط الداخلية</h3>
                        <p class="text-blue-100 leading-relaxed text-sm flex-grow">
                            نغوص في عمق العمليات لنقيم كفاءة نظم الرقابة. نحدد الثغرات قبل أن تتحول إلى مخاطر، ونضع
                            خارطة طريق لتحصين أصول المنشأة.
                        </p>
                        <div class="mt-6 pt-6 border-t border-white/10">
                            <ul class="space-y-3 text-sm text-blue-200">
                                <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4"></i> تقييم
                                    المخاطر</li>
                                <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4"></i> حوكمة
                                    الشركات</li>
                                <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4"></i> كفاءة
                                    التشغيل</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Investigative Audit -->
                <div
                    class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-md transition-all border border-gray-100 group">
                    <div class="flex items-center gap-4 mb-4">
                        <div
                            class="w-10 h-10 bg-red-50 rounded-lg flex items-center justify-center group-hover:bg-red-500 transition-colors">
                            <i data-lucide="search"
                                class="w-5 h-5 text-red-500 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">المراجعة الاستقصائية</h3>
                    </div>
                    <p class="text-gray-600 text-sm">كشف الاحتيال والتحقيق في المعاملات المالية المشبوهة بدقة جنائية.
                    </p>
                </div>

                <!-- Internal Audit -->
                <div
                    class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-md transition-all border border-gray-100 group">
                    <div class="flex items-center gap-4 mb-4">
                        <div
                            class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center group-hover:bg-green-500 transition-colors">
                            <i data-lucide="refresh-cw"
                                class="w-5 h-5 text-green-500 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">المراجعة الداخلية</h3>
                    </div>
                    <p class="text-gray-600 text-sm">شريكك الاستراتيجي لتحسين العمليات وضمان الامتثال المستمر للسياسات.
                    </p>
                </div>

                <!-- Periodic Review (Wide) -->
                <div
                    class="md:col-span-2 lg:col-span-2 bg-gray-100 rounded-3xl p-8 flex flex-col md:flex-row items-center gap-6 group hover:bg-gray-200 transition-colors">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-md">
                            <i data-lucide="calendar-check" class="w-8 h-8 text-gray-700"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">المراجعة الدورية (ربع/نصف سنوية)</h3>
                        <p class="text-gray-600">لا تنتظر حتى نهاية العام. تمنحك مراجعاتنا الدورية رؤية استباقية للوضع
                            المالي، مما يسمح بتصحيح المسار فوراً واتخاذ قرارات مدروسة.</p>
                    </div>
                </div>

                <!-- Credit/Investment Reports -->
                <div
                    class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-md transition-all border border-gray-100 group">
                    <div class="flex items-center gap-4 mb-4">
                        <div
                            class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center group-hover:bg-purple-500 transition-colors">
                            <i data-lucide="building-2"
                                class="w-5 h-5 text-purple-500 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">تقارير الاعتماد</h3>
                    </div>
                    <p class="text-gray-600 text-sm">تقارير موثوقة للبنوك والمستثمرين تدعم ملفك الائتماني والتمويلي.</p>
                </div>

                <!-- Quality Assurance -->
                <div
                    class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-md transition-all border border-gray-100 group">
                    <div class="flex items-center gap-4 mb-4">
                        <div
                            class="w-10 h-10 bg-orange-50 rounded-lg flex items-center justify-center group-hover:bg-orange-500 transition-colors">
                            <i data-lucide="award"
                                class="w-5 h-5 text-orange-500 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">جودة التقارير</h3>
                    </div>
                    <p class="text-gray-600 text-sm">مراجعة ثانية لضمان أعلى معايير الإفصاح والشفافية المهنية.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">لماذا تختار مكتب عناني؟</h2>
                    <p class="text-gray-600">نحن نجمع بين الخبرة العميقة والتقنيات الحديثة لتقديم خدمات تدقيق استثنائية
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="flex gap-4 p-6 bg-blue-50 rounded-xl">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                                <i data-lucide="users" class="w-6 h-6 text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">فريق من الخبراء المعتمدين</h3>
                            <p class="text-gray-600 text-sm">مراجعون قانونيون حاصلون على شهادات مهنية دولية (CPA, CIA,
                                ACCA) مع خبرة تتجاوز 25 عاماً</p>
                        </div>
                    </div>

                    <div class="flex gap-4 p-6 bg-blue-50 rounded-xl">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                                <i data-lucide="globe" class="w-6 h-6 text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">التزام بالمعايير الدولية</h3>
                            <p class="text-gray-600 text-sm">تطبيق صارم لمعايير المراجعة الدولية (ISA) ومعايير المحاسبة
                                (IFRS) وأفضل الممارسات العالمية</p>
                        </div>
                    </div>

                    <div class="flex gap-4 p-6 bg-blue-50 rounded-xl">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                                <i data-lucide="lock" class="w-6 h-6 text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">السرية والاستقلالية التامة</h3>
                            <p class="text-gray-600 text-sm">نحافظ على سرية المعلومات بأعلى المستويات، ونلتزم
                                بالاستقلالية والموضوعية في جميع أعمالنا</p>
                        </div>
                    </div>

                    <div class="flex gap-4 p-6 bg-blue-50 rounded-xl">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                                <i data-lucide="zap" class="w-6 h-6 text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">تقنيات تدقيق متقدمة</h3>
                            <p class="text-gray-600 text-sm">استخدام أدوات التحليل الرقمي والذكاء الاصطناعي لتعزيز دقة
                                وكفاءة عمليات المراجعة</p>
                        </div>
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
                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid-pattern)" />
            </svg>
        </div>

        <div class="container mx-auto px-4 text-center relative z-10">
            <h2 class="text-3xl font-bold mb-4">هل تحتاج إلى خدمات تدقيق احترافية؟</h2>
            <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">
                تواصل معنا اليوم للحصول على استشارة مجانية وتقييم احتياجاتك من خدمات التدقيق والمراجعة
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#"
                    class="bg-white text-blue-900 px-8 py-3 rounded-lg font-bold hover:bg-blue-50 transition-colors inline-flex items-center gap-2">
                    <i data-lucide="phone" class="w-5 h-5"></i>
                    اتصل بنا الآن
                </a>
                <a href="#"
                    class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-white/10 transition-colors inline-flex items-center gap-2">
                    <i data-lucide="mail" class="w-5 h-5"></i>
                    راسلنا عبر البريد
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