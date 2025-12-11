<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الخدمات المهنية المتقدمة - مكتب عناني</title>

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
            background-image: linear-gradient(rgba(37, 99, 235, 0.9), rgba(30, 58, 138, 0.85)), url('https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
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
                <i data-lucide="shield-check" class="w-12 h-12"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">الخدمات المهنية المتقدمة</h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">حلول متطورة للحوكمة، إدارة المخاطر، والامتثال للمعايير الدولية</p>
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
                <span class="text-blue-600 font-medium">الخدمات المهنية المتقدمة</span>
            </div>
        </div>
    </div>

    <!-- Service Overview -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center mb-12">
                <span class="text-blue-600 font-bold uppercase tracking-wider bg-blue-50 px-4 py-2 rounded-full text-sm">نظرة عامة</span>
                <h2 class="text-3xl font-bold text-gray-900 mt-6 mb-6">خدمات احترافية بمعايير عالمية</h2>
                <p class="text-gray-600 text-lg leading-relaxed text-justify">
                    يوفر مكتب عناني خدمات مهنية متقدمة تواكب أحدث التطورات في عالم المال والأعمال. نحن نساعد الشركات على تطبيق أفضل ممارسات الحوكمة المؤسسية، إدارة المخاطر بفعالية، والامتثال للمعايير الدولية، مما يعزز من شفافيتها وموثوقيتها ويدعم نموها المستدام.
                </p>
            </div>
        </div>
    </section>

    <!-- Services List -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">الخدمات المهنية المتقدمة</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">نرتقي بمستوى أعمالك من خلال خدمات احترافية متطورة</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                <!-- Service 1 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="shield" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">الحوكمة المؤسسية</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        تطوير أطر الحوكمة، إعداد أدلة السياسات والإجراءات، تشكيل لجان المراجعة والحوكمة، وتطبيق معايير الحوكمة المحلية والدولية لتعزيز الشفافية والمساءلة.
                    </p>
                </div>

                <!-- Service 2 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="alert-triangle" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">إدارة المخاطر المؤسسية</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        تحديد وتقييم المخاطر الاستراتيجية والتشغيلية والمالية والسمعة، تطوير استراتيجيات إدارة المخاطر، وبناء أنظمة رقابة داخلية فعالة لحماية أصول الشركة.
                    </p>
                </div>

                <!-- Service 3 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="shuffle" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">التسعير التحويلي</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        إعداد دراسات التسعير التحويلي وفقاً لمبدأ المنافسة الحرة، إعداد ملف التسعير التحويلي المحلي والرئيسي، والامتثال لمتطلبات OECD والقوانين المحلية.
                    </p>
                </div>

                <!-- Service 4 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="trending-down" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">الخسائر الائتمانية IFRS 9</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        تطبيق معيار IFRS 9 لاحتساب الخسائر الائتمانية المتوقعة، بناء نماذج ECL، تصنيف الأدوات المالية، وإعداد الإفصاحات المطلوبة في القوائم المالية.
                    </p>
                </div>

                <!-- Service 5 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="scan" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">التدقيق الرقمي</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        استخدام أدوات وتقنيات التدقيق الحديثة (Data Analytics, AI, Automation) لتحليل البيانات الضخمة، كشف الأنماط غير الطبيعية، وتحسين كفاءة وفعالية عمليات التدقيق.
                    </p>
                </div>

                <!-- Service 6 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="check-square" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">الامتثال المؤسسي</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        ضمان الامتثال لجميع القوانين والأنظمة ذات الصلة (الضرائب، العمل، البيئة، حماية البيانات)، إجراء تقييمات الامتثال الدورية، وتطوير برامج الامتثال الشاملة.
                    </p>
                </div>

                <!-- Service 7 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="book-open" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">تطوير السياسات والإجراءات</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        إعداد وتحديث أدلة السياسات والإجراءات المحاسبية والمالية والإدارية، تصميم الدورات المستندية، وبناء أنظمة رقابية فعالة تتماشى مع أفضل الممارسات.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Standards & Frameworks -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">المعايير والأطر التي نطبقها</h2>
                    <p class="text-gray-600">التزام كامل بأحدث المعايير المحلية والدولية</p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="file-check" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">المعايير الدولية</h3>
                                <p class="text-gray-600 text-sm">IFRS, IAS, ISA, COSO, ISO معايير معترف بها عالمياً</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="landmark" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">المعايير المحلية</h3>
                                <p class="text-gray-600 text-sm">الامتثال لمتطلبات الجهات الرقابية المصرية</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="shield-check" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">أطر الحوكمة</h3>
                                <p class="text-gray-600 text-sm">تطبيق أفضل ممارسات الحوكمة المؤسسية العالمية</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="lock" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">أمن المعلومات</h3>
                                <p class="text-gray-600 text-sm">معايير ISO 27001 وحماية البيانات والخصوصية</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">فوائد الخدمات المهنية المتقدمة</h2>
                    <p class="text-gray-600">كيف تساهم خدماتنا في تطوير مؤسستك</p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="flex items-start gap-4 p-6 bg-white rounded-xl border border-gray-100">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="trending-up" class="w-5 h-5 text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">تعزيز الثقة والشفافية</h3>
                            <p class="text-gray-600 text-sm">بناء الثقة مع المستثمرين والجهات التمويلية والشركاء</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-6 bg-white rounded-xl border border-gray-100">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="shield" class="w-5 h-5 text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">الحد من المخاطر</h3>
                            <p class="text-gray-600 text-sm">اكتشاف المخاطر مبكراً واتخاذ إجراءات وقائية فعالة</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-6 bg-white rounded-xl border border-gray-100">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">الامتثال التنظيمي</h3>
                            <p class="text-gray-600 text-sm">تجنب الغرامات والعقوبات من خلال الامتثال الكامل</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-6 bg-white rounded-xl border border-gray-100">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="zap" class="w-5 h-5 text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">تحسين الكفاءة التشغيلية</h3>
                            <p class="text-gray-600 text-sm">أنظمة وإجراءات محسنة تزيد من الإنتاجية</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-6 bg-white rounded-xl border border-gray-100">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="users" class="w-5 h-5 text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">تحسين سمعة الشركة</h3>
                            <p class="text-gray-600 text-sm">سمعة قوية تجذب أفضل المواهب والشراكات</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-6 bg-white rounded-xl border border-gray-100">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="target" class="w-5 h-5 text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">دعم النمو الاستراتيجي</h3>
                            <p class="text-gray-600 text-sm">بنية تحتية قوية تدعم التوسع والنمو المستدام</p>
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
                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid-pattern)" />
            </svg>
        </div>

        <div class="container mx-auto px-4 text-center relative z-10">
            <h2 class="text-3xl font-bold mb-4">هل تريد الارتقاء بمستوى مؤسستك؟</h2>
            <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">
                دعنا نساعدك على تطبيق أفضل الممارسات العالمية في الحوكمة وإدارة المخاطر. تواصل معنا للحصول على استشارة مجانية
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
