<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأسيس الشركات وإعادة الهيكلة - مكتب عناني</title>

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
            background-image: linear-gradient(rgba(37, 99, 235, 0.9), rgba(30, 58, 138, 0.85)), url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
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
                <i data-lucide="building-2" class="w-12 h-12"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">تأسيس الشركات وإعادة الهيكلة</h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">نرافقك من فكرة المشروع حتى التشغيل الكامل، ونساعدك على إعادة هيكلة أعمالك لتحقيق النمو المستدام</p>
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
                <span class="text-blue-600 font-medium">تأسيس الشركات وإعادة الهيكلة</span>
            </div>
        </div>
    </div>

    <!-- Service Overview -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center mb-12">
                <span class="text-blue-600 font-bold uppercase tracking-wider bg-blue-50 px-4 py-2 rounded-full text-sm">نظرة عامة</span>
                <h2 class="text-3xl font-bold text-gray-900 mt-6 mb-6">بناء وتطوير الكيانات المؤسسية</h2>
                <p class="text-gray-600 text-lg leading-relaxed text-justify">
                    يقدم مكتب عناني خدمات متكاملة لتأسيس الشركات بمختلف أنواعها القانونية، بدءاً من إعداد دراسات الجدوى وصياغة العقود، مروراً بإنهاء إجراءات التسجيل والترخيص، وصولاً إلى التشغيل الفعلي. كما نوفر خدمات إعادة الهيكلة المالية والإدارية للشركات القائمة لتحسين الكفاءة وتعزيز القدرة التنافسية.
                </p>
            </div>
        </div>
    </section>

    <!-- Services List -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">خدماتنا في تأسيس الشركات وإعادة الهيكلة</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">حلول شاملة لبناء وتطوير كيانك المؤسسي</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                <!-- Service 1 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="rocket" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">تأسيس الشركات بأنواعها</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        تأسيس شركات مساهمة، توصية بسيطة، ذات مسؤولية محدودة، شركات الشخص الواحد، والمنشآت الفردية مع اختيار الشكل القانوني الأنسب لنشاطك.
                    </p>
                </div>

                <!-- Service 2 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="file-signature" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">صياغة العقود والأنظمة الأساسية</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        إعداد عقود التأسيس، الأنظمة الأساسية، عقود الشراكة، اتفاقيات المساهمين، وجميع العقود اللازمة لحماية حقوق الأطراف ومنع النزاعات.
                    </p>
                </div>

                <!-- Service 3 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="clipboard-check" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">التراخيص والسجلات</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        استخراج السجل التجاري، البطاقة الضريبية، التسجيل في التأمينات الاجتماعية، الهيئة العامة للاستثمار، وجميع التراخيص الخاصة بالنشاط.
                    </p>
                </div>

                <!-- Service 4 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="play-circle" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">التشغيل الأولي</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        إنشاء الأنظمة المحاسبية، إعداد الدورة المستندية، تصميم السياسات والإجراءات، تدريب الموظفين، والإشراف على بداية النشاط الفعلي.
                    </p>
                </div>

                <!-- Service 5 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="git-merge" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">الدمج والاستحواذ</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        المشورة في عمليات الدمج والاستحواذ، تقييم الشركات المستهدفة، إعداد الدراسات المالية والقانونية، وإدارة عملية التفاوض والتنفيذ.
                    </p>
                </div>

                <!-- Service 6 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="search-check" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">العناية الواجبة (Due Diligence)</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        فحص شامل للجوانب المالية والقانونية والتشغيلية للشركات قبل الاستثمار أو الاستحواذ، وإعداد تقارير مفصلة عن المخاطر والفرص.
                    </p>
                </div>

                <!-- Service 7 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="refresh-ccw" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">إعادة الهيكلة المالية</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        إعادة هيكلة الديون، تحسين هيكل رأس المال، إعادة التفاوض مع البنوك والدائنين، وتطوير خطط إعادة التمويل لتحسين السيولة والربحية.
                    </p>
                </div>

                <!-- Service 8 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="sitemap" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">إعادة الهيكلة الإدارية</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        تصميم الهياكل التنظيمية، إعادة توزيع الصلاحيات والمسؤوليات، تطوير أنظمة الحوكمة، وتحسين العمليات لزيادة الكفاءة التشغيلية.
                    </p>
                </div>

                <!-- Service 9 -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <i data-lucide="share-2" class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">نقل وتعديل هياكل الملكية</h3>
                    <p class="text-gray-600 leading-relaxed text-justify">
                        إدارة عمليات بيع وشراء الحصص والأسهم، دخول وخروج الشركاء، التحويلات العائلية، والتخطيط للخلافة في الشركات العائلية.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Company Types -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">أنواع الشركات التي نؤسسها</h2>
                    <p class="text-gray-600">خبرة شاملة في جميع الأشكال القانونية</p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="building" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">الشركات المساهمة</h3>
                                <p class="text-gray-600 text-sm">شركات مساهمة عامة وخاصة للمشاريع الكبرى</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="users-2" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">الشركات ذات المسؤولية المحدودة</h3>
                                <p class="text-gray-600 text-sm">الشكل الأكثر شيوعاً للمشاريع المتوسطة</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="user" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">شركات الشخص الواحد</h3>
                                <p class="text-gray-600 text-sm">خيار مثالي لأصحاب المشاريع الفردية</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="handshake" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">شركات التضامن والتوصية</h3>
                                <p class="text-gray-600 text-sm">للشراكات الخاصة والعائلية</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Steps -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">خطوات التأسيس معنا</h2>
                    <p class="text-gray-600">عملية واضحة ومنظمة من البداية للنهاية</p>
                </div>

                <div class="grid md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">1</div>
                        <h3 class="font-bold text-gray-900 mb-2">الاستشارة الأولية</h3>
                        <p class="text-gray-600 text-sm">تحديد الأهداف واختيار الشكل القانوني الأنسب</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">2</div>
                        <h3 class="font-bold text-gray-900 mb-2">إعداد المستندات</h3>
                        <p class="text-gray-600 text-sm">صياغة العقود والأنظمة وتجهيز المتطلبات</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">3</div>
                        <h3 class="font-bold text-gray-900 mb-2">التسجيل والترخيص</h3>
                        <p class="text-gray-600 text-sm">إنهاء الإجراءات لدى الجهات الرسمية</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">4</div>
                        <h3 class="font-bold text-gray-900 mb-2">التشغيل</h3>
                        <p class="text-gray-600 text-sm">الإشراف على بداية النشاط الفعلي</p>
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
            <h2 class="text-3xl font-bold mb-4">هل تخطط لتأسيس شركة جديدة؟</h2>
            <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">
                دعنا نساعدك في بناء كيان مؤسسي قوي ومستدام. تواصل معنا للحصول على استشارة مجانية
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
