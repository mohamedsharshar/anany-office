<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الضرائب والخدمات الضريبية - مكتب عناني</title>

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
            background-image: linear-gradient(rgba(37, 99, 235, 0.9), rgba(30, 58, 138, 0.85)), url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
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
                <i data-lucide="receipt" class="w-12 h-12"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
                الضرائب والخدمات الضريبية
                <span class="block text-2xl md:text-3xl font-light text-blue-200 mt-2">Tax Services</span>
            </h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">حلول ضريبية شاملة تضمن الامتثال الكامل وتحقق أقصى استفادة
                من التخطيط الضريبي</p>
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
                <span class="text-blue-600 font-medium">الضرائب والخدمات الضريبية</span>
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
                <h2 class="text-3xl font-bold text-gray-900 mt-6 mb-6">خبراء في الشؤون الضريبية</h2>
                <p class="text-gray-600 text-lg leading-relaxed text-justify">
                    يوفر مكتب عناني خدمات ضريبية متكاملة تساعد الشركات والأفراد على الامتثال للقوانين الضريبية المحلية
                    والدولية، وتحسين المراكز الضريبية، وتجنب المخاطر والغرامات. فريقنا من المستشارين الضريبيين المعتمدين
                    يمتلك خبرة واسعة في التعامل مع مصلحة الضرائب المصرية وحل النزاعات الضريبية بكفاءة عالية.
                </p>
            </div>
        </div>
    </section>

    <!-- Tax Compliance Process Flow (Replaces Grid) -->
    <section class="py-20 bg-gray-50 overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="text-center mb-20 relative">
                <span class="text-blue-600 font-bold uppercase tracking-wider bg-blue-100 px-4 py-1 rounded-full text-sm">رحلة الامتثال</span>
                <h2 class="text-4xl font-bold text-gray-900 mt-4 mb-4">دورة حياة الخدمات الضريبية</h2>
                <p class="text-gray-600 max-w-2xl mx-auto text-lg">نرافقك في كل خطوة لضمان سلامة موقفك الضريبي من الإقرار إلى التسوية</p>
            </div>

            <div class="space-y-24 relative">
                <!-- Vertical Line for Desktop -->
                <div class="hidden lg:block absolute left-1/2 top-0 bottom-0 w-0.5 bg-gradient-to-b from-blue-200 via-blue-400 to-blue-200 -translate-x-1/2 z-0"></div>

                <!-- Item 1: Returns (Right) -->
                <div class="relative z-10 flex flex-col lg:flex-row items-center gap-10 lg:gap-20">
                    <div class="lg:w-1/2 lg:text-left order-2 lg:order-1">
                         <div class="bg-white p-8 rounded-2xl shadow-lg border-r-4 border-blue-500 relative transform hover:-translate-y-2 transition-transform duration-300">
                             <div class="absolute -right-3 top-8 w-6 h-6 bg-blue-500 transform rotate-45"></div>
                             <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6 text-blue-600">
                                 <i data-lucide="file-text" class="w-8 h-8"></i>
                             </div>
                             <h3 class="text-2xl font-bold text-gray-900 mb-3">1. الإقرارات الضريبية</h3>
                             <p class="text-gray-600 leading-relaxed">
                                 نحن نتولى العبء عنك. نقوم بإعداد وتقديم جميع إقراراتك الضريبية (قيمة مضافة، دخل، مرتبات) بدقة متناهية، مع مراجعة كافة الفواتير والخصومات لضمان عدم دفع مليم إضافي بالخطأ.
                             </p>
                         </div>
                    </div>
                    <div class="lg:w-1/2 flex justify-center lg:justify-start order-1 lg:order-2">
                        <div class="w-12 h-12 bg-blue-600 rounded-full border-4 border-white shadow-xl flex items-center justify-center text-white font-bold text-xl relative z-10">1</div>
                    </div>
                </div>

                <!-- Item 2: Examination (Left) -->
                 <div class="relative z-10 flex flex-col lg:flex-row items-center gap-10 lg:gap-20">
                    <div class="lg:w-1/2 flex justify-center lg:justify-end order-1">
                        <div class="w-12 h-12 bg-blue-600 rounded-full border-4 border-white shadow-xl flex items-center justify-center text-white font-bold text-xl relative z-10">2</div>
                    </div>
                    <div class="lg:w-1/2 order-2">
                         <div class="bg-white p-8 rounded-2xl shadow-lg border-l-4 border-green-500 relative transform hover:-translate-y-2 transition-transform duration-300">
                             <div class="absolute -left-3 top-8 w-6 h-6 bg-green-500 transform rotate-45"></div>
                             <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-6 text-green-600">
                                 <i data-lucide="search" class="w-8 h-8"></i>
                             </div>
                             <h3 class="text-2xl font-bold text-gray-900 mb-3">2. الفحص الضريبي</h3>
                             <p class="text-gray-600 leading-relaxed">
                                 عندما يأتي موعد الفحص، نكون خط دفاعك الأول. نجهز الملفات، نستقبل المأمورين، وندير النقاشات الفنية بمهارة لضمان عدم فرض تقديرات جزافية.
                             </p>
                         </div>
                    </div>
                </div>

                <!-- Item 3: Committees (Right) -->
                 <div class="relative z-10 flex flex-col lg:flex-row items-center gap-10 lg:gap-20">
                    <div class="lg:w-1/2 lg:text-left order-2 lg:order-1">
                         <div class="bg-white p-8 rounded-2xl shadow-lg border-r-4 border-red-500 relative transform hover:-translate-y-2 transition-transform duration-300">
                             <div class="absolute -right-3 top-8 w-6 h-6 bg-red-500 transform rotate-45"></div>
                             <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-6 text-red-600">
                                 <i data-lucide="scale" class="w-8 h-8"></i>
                             </div>
                             <h3 class="text-2xl font-bold text-gray-900 mb-3">3. لجان الطعن والمنازعات</h3>
                             <p class="text-gray-600 leading-relaxed">
                                 في حال وجود خلاف، لا نستسلم. نصعد الأمر للجان الطعن ونقدم مذكرات قانونية ومحاسبية قوية مدعومة بالمستندات لاسترداد حقوقك كاملة.
                             </p>
                         </div>
                    </div>
                    <div class="lg:w-1/2 flex justify-center lg:justify-start order-1 lg:order-2">
                        <div class="w-12 h-12 bg-blue-600 rounded-full border-4 border-white shadow-xl flex items-center justify-center text-white font-bold text-xl relative z-10">3</div>
                    </div>
                </div>

                <!-- Item 4: E-Systems (Left) -->
                 <div class="relative z-10 flex flex-col lg:flex-row items-center gap-10 lg:gap-20">
                    <div class="lg:w-1/2 flex justify-center lg:justify-end order-1">
                        <div class="w-12 h-12 bg-blue-600 rounded-full border-4 border-white shadow-xl flex items-center justify-center text-white font-bold text-xl relative z-10">4</div>
                    </div>
                    <div class="lg:w-1/2 order-2">
                         <div class="bg-white p-8 rounded-2xl shadow-lg border-l-4 border-indigo-500 relative transform hover:-translate-y-2 transition-transform duration-300">
                             <div class="absolute -left-3 top-8 w-6 h-6 bg-indigo-500 transform rotate-45"></div>
                             <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mb-6 text-indigo-600">
                                 <i data-lucide="smartphone" class="w-8 h-8"></i>
                             </div>
                             <h3 class="text-2xl font-bold text-gray-900 mb-3">4. الفاتورة والإيصال الإلكتروني</h3>
                             <p class="text-gray-600 leading-relaxed">
                                 التحول الرقمي أصبح إلزامياً. نساعدك في التسجيل، التكويد، والربط مع المنظومة، وندرب موظفيك لتجنب أخطاء الإرسال التي قد تكلفك غرامات ضخمة.
                             </p>
                         </div>
                    </div>
                </div>

                <!-- Item 5: Planning (Right) -->
                 <div class="relative z-10 flex flex-col lg:flex-row items-center gap-10 lg:gap-20">
                    <div class="lg:w-1/2 lg:text-left order-2 lg:order-1">
                         <div class="bg-white p-8 rounded-2xl shadow-lg border-r-4 border-yellow-500 relative transform hover:-translate-y-2 transition-transform duration-300">
                             <div class="absolute -right-3 top-8 w-6 h-6 bg-yellow-500 transform rotate-45"></div>
                             <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mb-6 text-yellow-600">
                                 <i data-lucide="lightbulb" class="w-8 h-8"></i>
                             </div>
                             <h3 class="text-2xl font-bold text-gray-900 mb-3">5. التخطيط الضريبي الذكي</h3>
                             <p class="text-gray-600 leading-relaxed">
                                 لا تدفع ضرائب أكثر مما يجب. ندرس نشاطك ونقدم حلولاً قانونية لتقليل الوعاء الضريبي والاستفادة من كافة الإعفاءات والمزايا المتاحة في القانون.
                             </p>
                         </div>
                    </div>
                    <div class="lg:w-1/2 flex justify-center lg:justify-start order-1 lg:order-2">
                        <div class="w-12 h-12 bg-blue-600 rounded-full border-4 border-white shadow-xl flex items-center justify-center text-white font-bold text-xl relative z-10">5</div>
                    </div>
                </div>

                <!-- Item 6 & 7: Grid for Remaining (Full Width) -->
                 <div class="relative z-10 pt-10">
                    <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                        <div class="bg-blue-900 text-white p-8 rounded-2xl hover:bg-blue-800 transition-colors">
                            <i data-lucide="handshake" class="w-10 h-10 mb-4 text-blue-300"></i>
                            <h3 class="text-xl font-bold mb-3">التسويات الضريبية</h3>
                            <p class="text-blue-100 text-sm">إنهاء الملفات القديمة المعلقة لسنوات، وتصفية الديون الضريبية بأفضل الشروط الممكنة.</p>
                        </div>
                        <div class="bg-gray-800 text-white p-8 rounded-2xl hover:bg-gray-700 transition-colors">
                            <i data-lucide="check-circle" class="w-10 h-10 mb-4 text-green-400"></i>
                            <h3 class="text-xl font-bold mb-3">الامتثال والتشريعات</h3>
                            <p class="text-gray-300 text-sm">تحديثات دورية وفورية لأي تغيير في القوانين لضمان بقاء شركتك في المنطقة الآمنة دائماً.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Tax Types Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">أنواع الضرائب التي نتعامل معها</h2>
                    <p class="text-gray-600">خبرة شاملة في جميع أنواع الضرائب</p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="flex items-start gap-4 p-6 bg-gray-50 rounded-xl border border-gray-100">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="percent" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">ضريبة القيمة المضافة</h3>
                            <p class="text-gray-600 text-sm">إعداد الإقرارات الشهرية، المطابقات، التسجيل، الخصم والتحصيل
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-6 bg-gray-50 rounded-xl border border-gray-100">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="briefcase" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">ضريبة الدخل</h3>
                            <p class="text-gray-600 text-sm">ضريبة الشركات، المهن الحرة، الثروة العقارية، التوزيعات</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-6 bg-gray-50 rounded-xl border border-gray-100">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="users" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">ضريبة المرتبات والأجور</h3>
                            <p class="text-gray-600 text-sm">إعداد نماذج 4 و 6، الخصم الشهري، التسويات السنوية</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-6 bg-gray-50 rounded-xl border border-gray-100">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="stamp" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">ضريبة الدمغة والرسوم</h3>
                            <p class="text-gray-600 text-sm">العقود والمحررات، الإعلانات، التوريدات، الرسوم التنموية</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">لماذا تختار مكتب عناني للخدمات الضريبية؟</h2>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div
                        class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:border-blue-200 transition-colors">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="award" class="w-8 h-8 text-blue-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">خبرة 25+ عاماً</h3>
                        <p class="text-gray-600 text-sm">تاريخ طويل في التعامل مع مصلحة الضرائب المصرية</p>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:border-blue-200 transition-colors">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="shield-check" class="w-8 h-8 text-blue-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">نسبة نجاح عالية</h3>
                        <p class="text-gray-600 text-sm">سجل حافل بالتسويات الناجحة والطعون المقبولة</p>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl text-center border border-gray-100 hover:border-blue-200 transition-colors">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="clock" class="w-8 h-8 text-blue-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">استجابة سريعة</h3>
                        <p class="text-gray-600 text-sm">دعم فوري ومتابعة مستمرة لجميع القضايا الضريبية</p>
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
            <h2 class="text-3xl font-bold mb-4">لديك مشكلة ضريبية؟</h2>
            <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">
                تواصل معنا الآن للحصول على استشارة ضريبية مجانية وحلول فعالة لجميع القضايا الضريبية
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#"
                    class="bg-white text-blue-900 px-8 py-3 rounded-lg font-bold hover:bg-blue-50 transition-colors inline-flex items-center gap-2">
                    <i data-lucide="phone" class="w-5 h-5"></i>
                    اتصل بنا الآن
                </a>
                <a href="#"
                    class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-white/10 transition-colors inline-flex items-center gap-2">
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