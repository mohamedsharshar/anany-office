<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Support\SiteBranding::browserTitle(__('contact.quote_title', ['default' => 'Request a Quote'])) }}</title>
    <link rel="icon" href="{{ \App\Support\SiteBranding::faviconUrl() }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ \App\Support\SiteBranding::logoUrl() }}">

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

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
        html { scroll-behavior: smooth; }
        .form-input:focus { box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        .step-item.active .step-number { background: #2563eb; color: white; }
        .step-item.completed .step-number { background: #10b981; color: white; }
        .step-item.completed .step-number i { display: block; }
        .step-item.completed .step-number span { display: none; }
    </style>
</head>

<body class="font-sans bg-gray-50 text-gray-800">

    <x-navbar />

    <!-- Hero Section -->
    <section class="relative min-h-[60vh] flex items-center overflow-hidden pt-24 pb-16 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #0c4a6e 50%, #075985 100%);">
        <!-- Background -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=50"
                alt="Quote Background" class="w-full h-full object-cover opacity-15">
            <div class="absolute inset-0 bg-gradient-to-t from-secondary-950/80 to-transparent"></div>
        </div>

        <!-- Decorative Elements -->
        <div class="absolute top-20 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-72 h-72 bg-primary-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 {{ app()->getLocale() == 'ar' ? 'right-20' : 'left-20' }} w-96 h-96 bg-primary-400/10 rounded-full blur-3xl"></div>

        <div class="container mx-auto px-4 relative z-10 py-16">
            <div class="max-w-3xl mx-auto text-center">
                <!-- Breadcrumb -->
                <nav class="flex items-center justify-center gap-2 text-primary-200 text-sm mb-6">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ __('nav.home') }}</a>
                    <i data-lucide="chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" class="w-4 h-4"></i>
                    <span class="text-white">{{ __('services.audit.cta_button') }}</span>
                </nav>

                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-500/20 border border-primary-400/30 text-primary-200 text-sm mb-6 backdrop-blur-sm">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    <span>{{ app()->getLocale() == 'ar' ? 'احصل على عرض سعر مخصص' : 'Get a Custom Quote' }}</span>
                </div>

                <!-- Title -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 leading-tight">
                    {{ __('services.audit.cta_button') }}
                </h1>

                <!-- Description -->
                <p class="text-lg md:text-xl text-secondary-300 leading-relaxed max-w-2xl mx-auto">
                    {{ __('contact.quote_hero_desc', ['default' => 'Get a tailored price offer for your specific needs. Fill out the form below and our team will contact you shortly.']) }}
                </p>
            </div>
        </div>

        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-12 md:h-16" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C57.1,118.92,156.63,69.08,321.39,56.44Z" fill="#f8fafc"></path>
            </svg>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-16 md:py-20 bg-secondary-50">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
                
                <!-- Sidebar - Why Choose Us -->
                <div class="lg:col-span-1 order-2 lg:order-1">
                    <div class="sticky top-24 space-y-6">
                        <!-- Info Card -->
                        <div class="bg-white rounded-sm shadow-lg p-6 border-t-4 border-primary-600">
                            <h3 class="text-xl font-bold text-secondary-900 mb-4 flex items-center gap-2">
                                <i data-lucide="shield-check" class="w-6 h-6 text-primary-600"></i>
                                {{ app()->getLocale() == 'ar' ? 'لماذا تختارنا؟' : 'Why Choose Us?' }}
                            </h3>
                            <ul class="space-y-4">
                                <li class="flex items-start gap-3">
                                    <div class="w-8 h-8 bg-green-100 rounded-sm flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <i data-lucide="check" class="w-4 h-4 text-green-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-secondary-900">{{ app()->getLocale() == 'ar' ? 'استجابة سريعة' : 'Fast Response' }}</h4>
                                        <p class="text-secondary-600 text-sm">{{ app()->getLocale() == 'ar' ? 'نرد خلال 24 ساعة' : 'We respond within 24 hours' }}</p>
                                    </div>
                                </li>
                                <li class="flex items-start gap-3">
                                    <div class="w-8 h-8 bg-primary-100 rounded-sm flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <i data-lucide="check" class="w-4 h-4 text-primary-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-secondary-900">{{ app()->getLocale() == 'ar' ? 'أسعار تنافسية' : 'Competitive Prices' }}</h4>
                                        <p class="text-secondary-600 text-sm">{{ app()->getLocale() == 'ar' ? 'أفضل قيمة مقابل المال' : 'Best value for money' }}</p>
                                    </div>
                                </li>
                                <li class="flex items-start gap-3">
                                    <div class="w-8 h-8 bg-purple-100 rounded-sm flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <i data-lucide="check" class="w-4 h-4 text-purple-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-secondary-900">{{ app()->getLocale() == 'ar' ? 'خبرة واسعة' : 'Extensive Experience' }}</h4>
                                        <p class="text-secondary-600 text-sm">{{ app()->getLocale() == 'ar' ? '+48 سنة في السوق' : '48+ years in the market' }}</p>
                                    </div>
                                </li>
                                <li class="flex items-start gap-3">
                                    <div class="w-8 h-8 bg-orange-100 rounded-sm flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <i data-lucide="check" class="w-4 h-4 text-orange-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-secondary-900">{{ app()->getLocale() == 'ar' ? 'دعم متواصل' : 'Continuous Support' }}</h4>
                                        <p class="text-secondary-600 text-sm">{{ app()->getLocale() == 'ar' ? 'فريق متخصص لخدمتك' : 'Dedicated team to serve you' }}</p>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <!-- Contact Info Card -->
                        <div class="bg-secondary-900 rounded-sm shadow-lg p-6 text-white">
                            <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
                                <i data-lucide="headphones" class="w-6 h-6"></i>
                                {{ app()->getLocale() == 'ar' ? 'تحتاج مساعدة؟' : 'Need Help?' }}
                            </h3>
                            <p class="text-secondary-300 text-sm mb-6">
                                {{ app()->getLocale() == 'ar' ? 'فريقنا جاهز للإجابة على استفساراتك' : 'Our team is ready to answer your questions' }}
                            </p>
                            <div class="space-y-3">
                                <a href="tel:+966123456789" class="flex items-center gap-3 text-secondary-300 hover:text-white transition-colors">
                                    <div class="w-10 h-10 bg-white/10 rounded-sm flex items-center justify-center">
                                        <i data-lucide="phone" class="w-5 h-5"></i>
                                    </div>
                                    <span dir="ltr">{{ __('contact.phone_1') }}</span>
                                </a>
                                <a href="mailto:info@example.com" class="flex items-center gap-3 text-secondary-300 hover:text-white transition-colors">
                                    <div class="w-10 h-10 bg-white/10 rounded-sm flex items-center justify-center">
                                        <i data-lucide="mail" class="w-5 h-5"></i>
                                    </div>
                                    <span>{{ __('contact.email') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Form -->
                <div class="lg:col-span-2 order-1 lg:order-2">
                    <div class="bg-white rounded-sm shadow-xl overflow-hidden">
                        <!-- Form Header -->
                        <div class="bg-gradient-to-r from-primary-600 to-primary-700 p-6 md:p-8">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 bg-white/20 backdrop-blur rounded-sm flex items-center justify-center">
                                    <i data-lucide="file-text" class="w-7 h-7 text-white"></i>
                                </div>
                                <div>
                                    <h2 class="text-2xl font-bold text-white">{{ __('contact.form_title') }}</h2>
                                    <p class="text-primary-100 text-sm">{{ __('contact.form_desc') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Form Body -->
                        <div class="p-6 md:p-8">
                            <!-- Messages -->
                            <div id="js-messages" class="hidden mb-6 rounded-sm p-4"></div>

                            @if(session('success'))
                                <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-sm mb-6 flex items-start gap-3">
                                    <i data-lucide="check-circle" class="w-6 h-6 text-green-500 flex-shrink-0 mt-0.5"></i>
                                    <div>
                                        <strong class="font-bold block">{{ app()->getLocale() == 'ar' ? 'تم بنجاح!' : 'Success!' }}</strong>
                                        <span>{{ __('contact.quote_success_message', ['default' => 'Your quote request has been sent successfully.']) }}</span>
                                    </div>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-sm mb-6">
                                    <div class="flex items-start gap-3">
                                        <i data-lucide="alert-circle" class="w-6 h-6 text-red-500 flex-shrink-0 mt-0.5"></i>
                                        <ul class="list-disc list-inside space-y-1">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif

                            <form id="quote-form" action="{{ route('quote.request') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                                @csrf
                                
                                <!-- Personal Info Section -->
                                <div class="space-y-4">
                                    <h3 class="text-lg font-bold text-secondary-900 flex items-center gap-2 pb-2 border-b border-secondary-100">
                                        <span class="w-8 h-8 bg-primary-100 text-primary-600 rounded-sm flex items-center justify-center text-sm font-bold">1</span>
                                        {{ app()->getLocale() == 'ar' ? 'المعلومات الشخصية' : 'Personal Information' }}
                                    </h3>
                                    
                                    <div class="grid md:grid-cols-2 gap-4">
                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-secondary-700">
                                                {{ __('contact.name_placeholder') }} <span class="text-red-500">*</span>
                                            </label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                                    <i data-lucide="user" class="w-5 h-5 text-secondary-400"></i>
                                                </div>
                                                <input type="text" name="name" id="quote-name" value="{{ old('name') }}"
                                                    class="form-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3.5 rounded-sm border border-secondary-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                                                    placeholder="{{ __('contact.name_placeholder') }}">
                                            </div>
                                        </div>
                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-secondary-700">
                                                {{ __('contact.phone_placeholder') }} <span class="text-red-500">*</span>
                                            </label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                                    <i data-lucide="phone" class="w-5 h-5 text-secondary-400"></i>
                                                </div>
                                                <input type="tel" name="phone" id="quote-phone" value="{{ old('phone') }}"
                                                    class="form-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3.5 rounded-sm border border-secondary-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                                                    placeholder="{{ __('contact.phone_placeholder') }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="grid md:grid-cols-2 gap-4">
                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-secondary-700">
                                                {{ __('contact.email_placeholder') }} <span class="text-red-500">*</span>
                                            </label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                                    <i data-lucide="mail" class="w-5 h-5 text-secondary-400"></i>
                                                </div>
                                                <input type="email" name="email" id="quote-email" value="{{ old('email') }}"
                                                    class="form-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3.5 rounded-sm border border-secondary-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                                                    placeholder="{{ __('contact.email_placeholder') }}">
                                            </div>
                                        </div>
                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-secondary-700">
                                                {{ __('contact.company_placeholder', ['default' => 'Company Name']) }}
                                            </label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                                    <i data-lucide="building-2" class="w-5 h-5 text-secondary-400"></i>
                                                </div>
                                                <input type="text" name="company" value="{{ old('company') }}"
                                                    class="form-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3.5 rounded-sm border border-secondary-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                                                    placeholder="{{ __('contact.company_placeholder', ['default' => 'Company Name']) }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Service Details Section -->
                                <div class="space-y-4 pt-4">
                                    <h3 class="text-lg font-bold text-secondary-900 flex items-center gap-2 pb-2 border-b border-secondary-100">
                                        <span class="w-8 h-8 bg-primary-100 text-primary-600 rounded-sm flex items-center justify-center text-sm font-bold">2</span>
                                        {{ app()->getLocale() == 'ar' ? 'تفاصيل الخدمة' : 'Service Details' }}
                                    </h3>

                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-secondary-700">
                                            {{ __('home.contact_form_service') }}
                                        </label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                                <i data-lucide="briefcase" class="w-5 h-5 text-secondary-400"></i>
                                            </div>
                                            <select name="service_type"
                                                class="form-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3.5 rounded-sm border border-secondary-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all cursor-pointer bg-white appearance-none">
                                                <option value="">{{ __('home.contact_form_service') }}</option>
                                                <option value="audit" {{ old('service_type') == 'audit' ? 'selected' : '' }}>{{ __('home.contact_service_audit') }}</option>
                                                <option value="tax" {{ old('service_type') == 'tax' ? 'selected' : '' }}>{{ __('home.contact_service_tax') }}</option>
                                                <option value="legal" {{ old('service_type') == 'legal' ? 'selected' : '' }}>{{ __('home.contact_service_legal') }}</option>
                                                <option value="consulting" {{ old('service_type') == 'consulting' ? 'selected' : '' }}>{{ __('nav.advisory') }}</option>
                                                <option value="corporate" {{ old('service_type') == 'corporate' ? 'selected' : '' }}>{{ __('nav.corporate') }}</option>
                                                <option value="iso" {{ old('service_type') == 'iso' ? 'selected' : '' }}>{{ __('nav.iso_training') }}</option>
                                            </select>
                                            <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'left-0 pl-4' : 'right-0 pr-4' }} flex items-center pointer-events-none">
                                                <i data-lucide="chevron-down" class="w-5 h-5 text-secondary-400"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- File Upload -->
                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-secondary-700">
                                            {{ __('contact.file_upload_label', ['default' => 'Attach File (optional)']) }}
                                        </label>
                                        <div class="relative">
                                            <input type="file" name="file" id="file-input" class="hidden" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                            <label for="file-input" class="flex items-center justify-center gap-3 w-full py-8 px-4 border-2 border-dashed border-secondary-200 rounded-sm cursor-pointer hover:border-primary-400 hover:bg-primary-50/50 transition-all group">
                                                <div class="text-center">
                                                    <div class="w-12 h-12 bg-primary-100 rounded-sm flex items-center justify-center mx-auto mb-3 group-hover:bg-primary-200 transition-colors">
                                                        <i data-lucide="upload-cloud" class="w-6 h-6 text-primary-600"></i>
                                                    </div>
                                                    <p class="text-secondary-700 font-medium" id="file-label">
                                                        {{ app()->getLocale() == 'ar' ? 'اضغط لرفع ملف أو اسحب الملف هنا' : 'Click to upload or drag and drop' }}
                                                    </p>
                                                    <p class="text-xs text-secondary-500 mt-1">{{ __('contact.file_upload_help', ['default' => 'Max 10MB. PDF, DOC, Images.']) }}</p>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Message -->
                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-secondary-700">
                                            {{ __('contact.message_placeholder') }}
                                        </label>
                                        <div class="relative">
                                            <textarea rows="5" name="message"
                                                class="form-input w-full px-4 py-3.5 rounded-sm border border-secondary-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all resize-none"
                                                placeholder="{{ __('contact.message_details_placeholder', ['default' => 'Please describe your request details...']) }}">{{ old('message') }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="pt-4">
                                    <button type="submit" id="submit-btn"
                                        class="w-full bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-bold py-4 px-6 rounded-sm transition-all shadow-lg shadow-primary-600/25 flex items-center justify-center gap-3 group">
                                        <span>{{ __('contact.submit_quote_btn', ['default' => 'Submit Quote Request']) }}</span>
                                        <i data-lucide="send" class="w-5 h-5 group-hover:translate-x-1 transition-transform rtl:rotate-180 rtl:group-hover:-translate-x-1"></i>
                                    </button>
                                </div>

                                <!-- Privacy Note -->
                                <p class="text-center text-secondary-500 text-sm">
                                    <i data-lucide="lock" class="w-4 h-4 inline-block"></i>
                                    {{ app()->getLocale() == 'ar' ? 'معلوماتك آمنة ولن يتم مشاركتها مع أي طرف ثالث' : 'Your information is secure and will not be shared with third parties' }}
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Badges Section -->
    <section class="py-12 bg-white border-t border-secondary-100">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap justify-center items-center gap-8 md:gap-16">
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold text-primary-600">500+</div>
                    <div class="text-secondary-600 text-sm uppercase tracking-wide">{{ app()->getLocale() == 'ar' ? 'عميل راضٍ' : 'Happy Clients' }}</div>
                </div>
                <div class="w-px h-12 bg-secondary-200 hidden md:block"></div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold text-primary-600">48+</div>
                    <div class="text-secondary-600 text-sm uppercase tracking-wide">{{ app()->getLocale() == 'ar' ? 'سنة خبرة' : 'Years Experience' }}</div>
                </div>
                <div class="w-px h-12 bg-secondary-200 hidden md:block"></div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold text-primary-600">24h</div>
                    <div class="text-secondary-600 text-sm uppercase tracking-wide">{{ app()->getLocale() == 'ar' ? 'وقت الاستجابة' : 'Response Time' }}</div>
                </div>
                <div class="w-px h-12 bg-secondary-200 hidden md:block"></div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold text-primary-600">100%</div>
                    <div class="text-secondary-600 text-sm uppercase tracking-wide">{{ app()->getLocale() == 'ar' ? 'ضمان الجودة' : 'Quality Guarantee' }}</div>
                </div>
            </div>
        </div>
    </section>

    <x-footer />

    <script>
        lucide.createIcons();

        // File input label update
        document.getElementById('file-input').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            const label = document.getElementById('file-label');
            if (fileName) {
                label.innerHTML = '<span class="text-blue-600 font-semibold">' + fileName + '</span>';
            } else {
                label.textContent = "{{ app()->getLocale() == 'ar' ? 'اضغط لرفع ملف أو اسحب الملف هنا' : 'Click to upload or drag and drop' }}";
            }
        });

        // Custom Validation Function
        function validateQuoteForm() {
            const name = document.getElementById('quote-name').value.trim();
            const email = document.getElementById('quote-email').value.trim();
            const phone = document.getElementById('quote-phone').value.trim();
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

            return errors;
        }

        // Form submission
        document.getElementById('quote-form').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = this;
            const submitBtn = document.getElementById('submit-btn');
            const originalBtnContent = submitBtn.innerHTML;
            const messagesDiv = document.getElementById('js-messages');

            // Reset messages
            messagesDiv.classList.add('hidden');
            messagesDiv.className = 'hidden mb-6 rounded-xl p-4';
            messagesDiv.innerHTML = '';

            // Custom Validation
            const validationErrors = validateQuoteForm();
            if (validationErrors.length > 0) {
                messagesDiv.classList.remove('hidden');
                messagesDiv.className = 'mb-6 rounded-xl p-4 bg-red-50 text-red-700 border border-red-200';
                let errorHtml = '<div class="flex items-start gap-3"><svg class="w-6 h-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><ul class="list-disc list-inside space-y-1">';
                validationErrors.forEach(err => { errorHtml += `<li>${err}</li>`; });
                errorHtml += '</ul></div>';
                messagesDiv.innerHTML = errorHtml;
                window.scrollTo({ top: messagesDiv.offsetTop - 100, behavior: 'smooth' });
                return;
            }

            // Disable button and show loading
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
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const data = await response.json();

                messagesDiv.classList.remove('hidden');

                if (response.ok) {
                    form.reset();
                    document.getElementById('file-label').textContent = "{{ app()->getLocale() == 'ar' ? 'اضغط لرفع ملف أو اسحب الملف هنا' : 'Click to upload or drag and drop' }}";
                    messagesDiv.className = 'mb-6 rounded-xl p-4 bg-green-50 text-green-700 border border-green-200 flex items-start gap-3';
                    messagesDiv.innerHTML = `
                        <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <strong class="font-bold block">{{ app()->getLocale() == 'ar' ? 'تم بنجاح!' : 'Success!' }}</strong>
                            <span>${data.message}</span>
                        </div>
                    `;
                    window.scrollTo({ top: messagesDiv.offsetTop - 100, behavior: 'smooth' });
                } else {
                    messagesDiv.className = 'mb-6 rounded-xl p-4 bg-red-50 text-red-700 border border-red-200';
                    
                    if (data.errors) {
                        let errorHtml = '<div class="flex items-start gap-3"><svg class="w-6 h-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><ul class="list-disc list-inside space-y-1">';
                        for (const [key, messages] of Object.entries(data.errors)) {
                            messages.forEach(msg => {
                                errorHtml += `<li>${msg}</li>`;
                            });
                        }
                        errorHtml += '</ul></div>';
                        messagesDiv.innerHTML = errorHtml;
                    } else {
                        messagesDiv.innerHTML = data.message || '{{ app()->getLocale() == "ar" ? "حدث خطأ. يرجى المحاولة مرة أخرى." : "Something went wrong. Please try again." }}';
                    }
                    window.scrollTo({ top: messagesDiv.offsetTop - 100, behavior: 'smooth' });
                }

            } catch (error) {
                console.error('Error:', error);
                messagesDiv.classList.remove('hidden');
                messagesDiv.className = 'mb-6 rounded-xl p-4 bg-red-50 text-red-700 border border-red-200';
                messagesDiv.innerHTML = '{{ app()->getLocale() == "ar" ? "حدث خطأ غير متوقع. يرجى المحاولة لاحقاً." : "An unexpected error occurred. Please try again later." }}';
                window.scrollTo({ top: messagesDiv.offsetTop - 100, behavior: 'smooth' });
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnContent;
                lucide.createIcons();
            }
        });
    </script>
</body>

</html>
