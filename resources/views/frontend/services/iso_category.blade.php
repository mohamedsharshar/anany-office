<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Support\SiteBranding::browserTitle(__('iso.categories.' . $slug)) }}</title>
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
                        primary: { 50: '#f0f9ff', 100: '#e0f2fe', 200: '#bae6fd', 300: '#7dd3fc', 400: '#38bdf8', 500: '#0ea5e9', 600: '#0284c7', 700: '#0369a1', 800: '#075985', 900: '#0c4a6e', 950: '#082f49' },
                        secondary: { 50: '#f8fafc', 100: '#f1f5f9', 200: '#e2e8f0', 300: '#cbd5e1', 400: '#94a3b8', 500: '#64748b', 600: '#475569', 700: '#334155', 800: '#1e293b', 900: '#0f172a', 950: '#020617' },
                        gold: { 100: '#F9F1D8', 200: '#F0DEAA', 300: '#E6CB7D', 400: '#D4AF37', 500: '#AA8C2C', 600: '#806921' }
                    }
                }
            }
        }
    </script>

    <style>
        .reveal-on-scroll { opacity: 0; transform: translateY(20px); transition: all 0.6s ease-out; }
        .reveal-on-scroll.visible { opacity: 1; transform: translateY(0); }
        
        .certificate-card { background: linear-gradient(135deg, #fefefe 0%, #fffbeb 100%); position: relative; overflow: hidden; }
        .certificate-card::before { content: ''; position: absolute; inset: 8px; border: 2px solid #D4AF37; pointer-events: none; }
        .certificate-card::after { content: ''; position: absolute; inset: 12px; border: 1px dashed #AA8C2C; pointer-events: none; }
        .certificate-pattern { background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23D4AF37' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); }
        
        @keyframes spin-slow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .animate-spin-slow { animation: spin-slow 20s linear infinite; }
        
        /* Full Certificate Modal Styles - A4 Landscape */
        .certificate-container { width: 297mm; height: 210mm; margin: auto; position: relative; }
        .bg-guilloche { background-image: url('https://www.transparenttextures.com/patterns/bank-note.png'); }
        .border-gradient { background: linear-gradient(45deg, #AA8C2C 0%, #F0DEAA 25%, #D4AF37 50%, #F0DEAA 75%, #AA8C2C 100%); }
        
        /* Certificate Protection Styles */
        .certificate-protected {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            -webkit-touch-callout: none;
            pointer-events: auto;
        }
        
        .certificate-protected * {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        
        .certificate-protected img {
            -webkit-user-drag: none;
            -khtml-user-drag: none;
            -moz-user-drag: none;
            -o-user-drag: none;
            user-drag: none;
            pointer-events: none;
        }
        
        /* Blur effect when window loses focus */
        .certificate-blur {
            filter: blur(20px) !important;
            transition: filter 0.3s ease;
        }
        
        /* Dynamic watermark overlay */
        .watermark-overlay {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 50;
            overflow: hidden;
            opacity: 0.15;
        }
        
        .watermark-text {
            position: absolute;
            font-size: 14px;
            font-weight: bold;
            color: #D4AF37;
            white-space: nowrap;
            transform: rotate(-30deg);
        }
        
        @media (max-width: 1200px) {
            .certificate-container { width: 100%; height: auto; min-height: 600px; }
        }
    </style>
</head>

<body class="font-sans text-secondary-700 bg-secondary-50 antialiased selection:bg-primary-500 selection:text-white">

    <x-navbar />

    <!-- Hero Section -->
    <section class="relative min-h-[50vh] flex items-center overflow-hidden pt-24 pb-16 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #0c4a6e 50%, #075985 100%);">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=50" alt="ISO Category Background" class="w-full h-full object-cover opacity-15">
            <div class="absolute inset-0 bg-gradient-to-t from-secondary-950/80 to-transparent"></div>
        </div>
        <div class="absolute top-20 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-72 h-72 bg-primary-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 {{ app()->getLocale() == 'ar' ? 'right-20' : 'left-20' }} w-96 h-96 bg-primary-400/10 rounded-full blur-3xl"></div>

        <div class="container mx-auto px-4 md:px-6 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <nav class="flex items-center justify-center gap-2 text-primary-200 text-sm mb-6">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ __('nav.home') }}</a>
                    <i data-lucide="chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" class="w-4 h-4"></i>
                    <a href="{{ route('services.iso') }}" class="hover:text-white transition-colors">{{ __('iso.title') }}</a>
                    <i data-lucide="chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" class="w-4 h-4"></i>
                    <span class="text-white">{{ __('iso.categories.' . $slug) }}</span>
                </nav>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-500/20 border border-primary-400/30 text-primary-200 text-sm mb-6 backdrop-blur-sm reveal-on-scroll">
                    <i data-lucide="{{ $data['icon'] }}" class="w-4 h-4"></i>
                    <span>{{ app()->getLocale() == 'ar' ? 'شهادات معتمدة' : 'Certified Standards' }}</span>
                </div>
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold mb-4 leading-tight tracking-tight reveal-on-scroll" style="transition-delay: 100ms;">{{ __('iso.categories.' . $slug) }}</h1>
                <p class="text-lg text-secondary-300 max-w-2xl mx-auto reveal-on-scroll" style="transition-delay: 200ms;">{{ app()->getLocale() == 'ar' ? 'احصل على شهادات الأيزو المعتمدة دولياً مع برامج تدريبية متخصصة' : 'Get internationally accredited ISO certificates with specialized training programs' }}</p>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-12 md:h-16" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C57.1,118.92,156.63,69.08,321.39,56.44Z" fill="#f8fafc"></path>
            </svg>
        </div>
    </section>

    <!-- Certificates Section -->
    <section class="py-16 bg-secondary-50">
        <div class="container mx-auto px-4 md:px-6">
            <div class="text-center mb-12 reveal-on-scroll">
                <h2 class="text-2xl md:text-3xl font-bold text-secondary-900 mb-2">{{ __('iso.available_standards') }}</h2>
                <p class="text-secondary-600">{{ app()->getLocale() == 'ar' ? 'اختر الشهادة المناسبة لمؤسستك' : 'Choose the right certificate for your organization' }}</p>
                <div class="w-24 h-1 bg-primary-500 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($data['standards'] as $index => $standard)
                <div class="reveal-on-scroll" style="transition-delay: {{ $index * 100 }}ms;">
                    <div class="certificate-wrapper group">
                        <div class="certificate-card certificate-pattern rounded-lg shadow-xl hover:shadow-2xl transition-all duration-500 p-6 md:p-8 text-center relative">
                            <div class="absolute top-3 left-3 w-8 h-8 border-t-2 border-l-2 border-gold-400"></div>
                            <div class="absolute top-3 right-3 w-8 h-8 border-t-2 border-r-2 border-gold-400"></div>
                            <div class="absolute bottom-3 left-3 w-8 h-8 border-b-2 border-l-2 border-gold-400"></div>
                            <div class="absolute bottom-3 right-3 w-8 h-8 border-b-2 border-r-2 border-gold-400"></div>
                            
                            <div class="mb-4">
                                <div class="flex justify-center mb-3">
                                    <div class="w-12 h-12 bg-gold-100 rounded-full flex items-center justify-center">
                                        <i data-lucide="award" class="w-6 h-6 text-gold-500"></i>
                                    </div>
                                </div>
                                <p class="font-serif text-xs text-gold-600 uppercase tracking-[0.2em]">Certificate</p>
                                <h3 class="font-serif text-2xl font-bold text-gold-600 mt-1">{{ $standard }}</h3>
                            </div>
                            
                            <div class="w-1/2 h-0.5 bg-gradient-to-r from-transparent via-gold-400 to-transparent mx-auto my-4"></div>
                            
                            <div class="space-y-3 mb-4">
                                <p class="font-serif italic text-secondary-600 text-sm">{{ app()->getLocale() == 'ar' ? 'شهادة معتمدة دولياً' : 'Internationally Accredited' }}</p>
                                <div class="bg-gold-100 border border-gold-200 py-2 px-4 rounded inline-block">
                                    <p class="text-xs text-gold-600 font-medium">{{ __('iso.categories.' . $slug) }}</p>
                                </div>
                            </div>
                            
                            <div class="flex justify-center mb-4">
                                <div class="relative w-16 h-16">
                                    <svg class="absolute w-full h-full text-gold-400 animate-spin-slow" viewBox="0 0 100 100" fill="currentColor">
                                        <path d="M50 0 L53 10 L63 5 L61 16 L72 15 L66 25 L78 28 L69 36 L80 42 L69 48 L78 56 L66 59 L72 69 L61 68 L63 79 L53 74 L50 84 L47 74 L37 79 L39 68 L28 69 L34 59 L22 56 L31 48 L20 42 L31 36 L22 28 L34 25 L28 15 L39 16 L37 5 L47 10 Z"></path>
                                    </svg>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-11 h-11 bg-white rounded-full border-2 border-gold-500 flex flex-col items-center justify-center shadow-inner">
                                            <span class="text-[0.4rem] font-bold uppercase text-gold-600">ISO</span>
                                            <i data-lucide="check" class="w-3 h-3 text-gold-500"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="pt-4 border-t border-gold-200">
                                <button onclick="openCertificateModal('{{ $standard }}', '{{ __('iso.categories.' . $slug) }}')" class="w-full inline-flex items-center justify-center gap-2 bg-secondary-100 hover:bg-secondary-200 text-secondary-700 px-4 py-2 rounded-lg font-medium text-sm transition-all">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                    {{ app()->getLocale() == 'ar' ? 'عرض الشهادة' : 'View Certificate' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 md:px-6">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12 reveal-on-scroll">
                    <h2 class="text-2xl md:text-3xl font-bold text-secondary-900 mb-2">{{ app()->getLocale() == 'ar' ? 'لماذا تحصل على شهادة الأيزو؟' : 'Why Get ISO Certified?' }}</h2>
                    <div class="w-24 h-1 bg-primary-500 mx-auto mt-4 rounded-full"></div>
                </div>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="bg-secondary-50 rounded-xl p-6 text-center reveal-on-scroll hover:shadow-lg transition-all">
                        <div class="w-14 h-14 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4"><i data-lucide="globe" class="w-7 h-7 text-primary-600"></i></div>
                        <h3 class="font-bold text-secondary-900 mb-2">{{ app()->getLocale() == 'ar' ? 'اعتراف دولي' : 'Global Recognition' }}</h3>
                        <p class="text-secondary-600 text-sm">{{ app()->getLocale() == 'ar' ? 'شهادات معترف بها في جميع أنحاء العالم' : 'Certificates recognized worldwide' }}</p>
                    </div>
                    <div class="bg-secondary-50 rounded-xl p-6 text-center reveal-on-scroll hover:shadow-lg transition-all" style="transition-delay: 100ms;">
                        <div class="w-14 h-14 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4"><i data-lucide="trending-up" class="w-7 h-7 text-primary-600"></i></div>
                        <h3 class="font-bold text-secondary-900 mb-2">{{ app()->getLocale() == 'ar' ? 'تحسين الأداء' : 'Improved Performance' }}</h3>
                        <p class="text-secondary-600 text-sm">{{ app()->getLocale() == 'ar' ? 'رفع كفاءة العمليات والإنتاجية' : 'Enhanced operations and productivity' }}</p>
                    </div>
                    <div class="bg-secondary-50 rounded-xl p-6 text-center reveal-on-scroll hover:shadow-lg transition-all" style="transition-delay: 200ms;">
                        <div class="w-14 h-14 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4"><i data-lucide="shield-check" class="w-7 h-7 text-primary-600"></i></div>
                        <h3 class="font-bold text-secondary-900 mb-2">{{ app()->getLocale() == 'ar' ? 'ثقة العملاء' : 'Customer Trust' }}</h3>
                        <p class="text-secondary-600 text-sm">{{ app()->getLocale() == 'ar' ? 'بناء الثقة مع العملاء والشركاء' : 'Build trust with clients and partners' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-secondary-900 relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/diagmonds-light.png')] opacity-10"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500/10 rounded-full blur-3xl -mr-48 -mt-48"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-primary-500/10 rounded-full blur-3xl -ml-48 -mb-48"></div>
        <div class="container mx-auto px-4 md:px-6 relative z-10">
            <div class="max-w-3xl mx-auto text-center reveal-on-scroll">
                <div class="w-16 h-16 bg-primary-500/20 rounded-full flex items-center justify-center mx-auto mb-6"><i data-lucide="rocket" class="w-8 h-8 text-primary-400"></i></div>
                <h2 class="text-2xl md:text-3xl font-bold text-white mb-4">{{ __('iso.cta_title') }}</h2>
                <p class="text-secondary-300 mb-8">{{ __('iso.cta_desc') }}</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('quote.request') }}" class="inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-8 py-4 rounded-lg font-bold transition-all shadow-lg hover:shadow-xl"><i data-lucide="file-text" class="w-5 h-5"></i>{{ __('iso.request_quote') }}</a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 bg-transparent border-2 border-white/30 text-white hover:bg-white/10 px-8 py-4 rounded-lg font-bold transition-all"><i data-lucide="phone" class="w-5 h-5"></i>{{ app()->getLocale() == 'ar' ? 'تواصل معنا' : 'Contact Us' }}</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Full Certificate Modal -->
    <div id="certificateModal" class="fixed inset-0 z-[100] hidden" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm transition-opacity" id="modalBackdrop" onclick="closeCertificateModal()"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-start justify-center p-4 pt-10 pb-20">
                <div class="relative bg-gray-100 rounded-lg shadow-2xl max-w-6xl w-full p-4 md:p-6 transform transition-all" id="modalContent">
                    <!-- Close Button -->
                    <button onclick="closeCertificateModal()" class="absolute -top-3 -right-3 z-30 w-10 h-10 bg-red-500 hover:bg-red-600 rounded-full shadow-lg flex items-center justify-center text-white transition-all">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>

                    <!-- Full Certificate - A4 Landscape (Protected) -->
                    <div class="certificate-container certificate-protected bg-white shadow-2xl relative text-secondary-900 overflow-hidden" dir="ltr" id="certificateContent" oncontextmenu="return false;" ondragstart="return false;" onselectstart="return false;">
                        <!-- Dynamic Watermark Overlay -->
                        <div class="watermark-overlay" id="watermarkOverlay"></div>
                        <!-- Background Pattern/Watermark -->
                        <div class="absolute inset-0 bg-guilloche opacity-20 pointer-events-none"></div>
                        
                        <!-- Large Background Watermark Icon -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-[0.03] pointer-events-none">
                            <svg width="500" height="500" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L1 21h22L12 2zm0 3.99L19.53 19H4.47L12 5.99z"/></svg>
                        </div>
                        
                        <!-- Outer Ornamental Border (Double Gold) -->
                        <div class="absolute inset-0 p-3">
                            <div class="h-full w-full border-4 border-gold-300 relative">
                                <!-- Inner Detail Border -->
                                <div class="absolute inset-2 border-2 border-gold-500 border-dashed"></div>
                                <!-- Corner Ornaments -->
                                <div class="absolute top-0 left-0 w-16 h-16 border-t-4 border-l-4 border-gold-600"></div>
                                <div class="absolute top-0 right-0 w-16 h-16 border-t-4 border-r-4 border-gold-600"></div>
                                <div class="absolute bottom-0 left-0 w-16 h-16 border-b-4 border-l-4 border-gold-600"></div>
                                <div class="absolute bottom-0 right-0 w-16 h-16 border-b-4 border-r-4 border-gold-600"></div>
                            </div>
                        </div>
                        
                        <!-- Content Area -->
                        <div class="relative h-full flex flex-col items-center justify-between py-16 px-20 text-center z-10">
                            <!-- Header -->
                            <div class="w-full">
                                <div class="flex justify-between items-start w-full mb-2">
                                    <!-- Logo Left -->
                                    <div class="text-gold-500">
                                        <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                                        </svg>
                                    </div>
                                    <!-- Certificate Number -->
                                    <div class="text-xs font-sans text-gray-400 tracking-widest text-right">
                                        CERTIFICATE NO.<br>
                                        <span class="text-secondary-900 font-bold text-sm" id="certNumber">ISO-9821-2025</span>
                                    </div>
                                </div>
                                <h1 class="font-serif text-5xl font-bold text-gold-600 uppercase tracking-widest mb-2 mt-4">Certificate</h1>
                                <p class="font-sans text-sm text-gray-500 tracking-[0.3em] uppercase">Of Registration</p>
                            </div>
                            
                            <!-- Body Text -->
                            <div class="w-full flex-grow flex flex-col justify-center space-y-6">
                                <p class="font-serif italic text-xl text-gray-600">This is to certify that the Management System of</p>
                                
                                <!-- Company Name -->
                                <div class="relative py-2">
                                    <h2 class="font-serif text-4xl font-bold text-secondary-900 px-8">{{ app()->getLocale() == 'ar' ? 'اسم الشركة' : 'Your Company Name' }}</h2>
                                    <!-- Decorative line under name -->
                                    <div class="w-1/2 h-0.5 bg-gradient-to-r from-transparent via-gold-400 to-transparent mx-auto mt-2"></div>
                                </div>
                                
                                <p class="font-sans text-sm text-gray-500 uppercase tracking-wider">Has been assessed and found to conform to the requirements of</p>
                                
                                <!-- ISO Standard -->
                                <div class="bg-gold-100/30 border border-gold-200 py-3 px-10 rounded-lg inline-block mx-auto">
                                    <h3 class="font-sans text-3xl font-bold text-gold-600" id="certStandard">ISO 9001:2015</h3>
                                    <p class="text-xs font-serif italic text-gold-600" id="certCategory">Quality Management System</p>
                                </div>
                                
                                <!-- Scope -->
                                <div class="max-w-2xl mx-auto mt-4">
                                    <p class="text-xs text-gray-400 uppercase mb-1">Scope of Certification</p>
                                    <p class="font-serif text-lg leading-relaxed text-gray-700">Provision of professional services including consulting, training, and implementation support for management systems.</p>
                                </div>
                            </div>
                            
                            <!-- Footer / Signatures -->
                            <div class="w-full grid grid-cols-3 items-end mt-8 gap-8">
                                <!-- Date Info -->
                                <div class="text-left space-y-1">
                                    <div class="flex justify-between text-sm border-b border-gray-200 pb-1">
                                        <span class="text-gray-500 font-sans text-xs">Date of Issue:</span>
                                        <span class="font-bold">{{ date('d M, Y') }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm border-b border-gray-200 pb-1">
                                        <span class="text-gray-500 font-sans text-xs">Date of Expiry:</span>
                                        <span class="font-bold">{{ date('d M, Y', strtotime('+3 years')) }}</span>
                                    </div>
                                </div>
                                
                                <!-- Gold Seal -->
                                <div class="flex justify-center relative">
                                    <div class="relative w-32 h-32 flex items-center justify-center">
                                        <!-- Spiked Circle (SVG) -->
                                        <svg class="absolute w-full h-full text-gold-400 animate-spin-slow" viewBox="0 0 100 100" fill="currentColor">
                                            <path d="M50 0 L53 10 L63 5 L61 16 L72 15 L66 25 L78 28 L69 36 L80 42 L69 48 L78 56 L66 59 L72 69 L61 68 L63 79 L53 74 L50 84 L47 74 L37 79 L39 68 L28 69 L34 59 L22 56 L31 48 L20 42 L31 36 L22 28 L34 25 L28 15 L39 16 L37 5 L47 10 Z"></path>
                                        </svg>
                                        <!-- Inner Circle -->
                                        <div class="absolute w-24 h-24 bg-white rounded-full border-2 border-gold-500 flex flex-col items-center justify-center shadow-inner z-10">
                                            <div class="text-[0.6rem] font-bold uppercase tracking-widest text-gold-600 mb-1">Certified</div>
                                            <div class="font-serif font-bold text-2xl text-secondary-900">ISO</div>
                                            <div class="text-[0.5rem] text-gold-600">Premium Quality</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Signature -->
                                <div class="text-right">
                                    <div class="relative inline-block text-center min-w-[150px]">
                                        <!-- Fake Signature -->
                                        <div class="font-script text-3xl text-blue-900 mb-[-10px] transform -rotate-6">{{ \App\Support\SiteBranding::shortName() }}</div>
                                        <div class="h-px bg-secondary-900 mt-2 mb-1"></div>
                                        <p class="font-sans text-xs font-bold uppercase">Director General</p>
                                        <p class="font-sans text-[10px] text-gray-500">Certification Authority</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Bottom Bar -->
                            <div class="absolute bottom-4 w-full text-center">
                                <p class="text-[10px] text-gray-400 font-sans">This certificate remains the property of the issuing body and must be returned upon request. Verify at: www.anany-office.com/verify</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-footer />

    <script>
        lucide.createIcons();
        
        // Reveal on scroll
        function reveal() {
            var reveals = document.querySelectorAll(".reveal-on-scroll");
            for (var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var elementTop = reveals[i].getBoundingClientRect().top;
                if (elementTop < windowHeight - 100) {
                    reveals[i].classList.add("visible");
                }
            }
        }
        window.addEventListener("scroll", reveal);
        reveal();

        // Certificate Modal Functions
        function openCertificateModal(standard, category) {
            const modal = document.getElementById('certificateModal');
            const certStandard = document.getElementById('certStandard');
            const certCategory = document.getElementById('certCategory');
            const certNumber = document.getElementById('certNumber');
            
            // Update certificate content
            certStandard.textContent = standard;
            certCategory.textContent = category;
            certNumber.textContent = 'ISO-' + Math.floor(1000 + Math.random() * 9000) + '-2025';
            
            // Show modal
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Reinitialize icons
            lucide.createIcons();
        }

        function closeCertificateModal() {
            const modal = document.getElementById('certificateModal');
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeCertificateModal();
            }
        });

        // ============================================
        // CERTIFICATE PROTECTION SYSTEM
        // ============================================
        
        // Generate dynamic watermark
        function generateWatermark() {
            const overlay = document.getElementById('watermarkOverlay');
            if (!overlay) return;
            
            overlay.innerHTML = '';
            const timestamp = new Date().toLocaleString();
            const userInfo = 'Protected Certificate - ' + timestamp;
            
            // Create grid of watermarks
            for (let i = 0; i < 8; i++) {
                for (let j = 0; j < 6; j++) {
                    const watermark = document.createElement('div');
                    watermark.className = 'watermark-text';
                    watermark.textContent = userInfo;
                    watermark.style.left = (i * 200 - 50) + 'px';
                    watermark.style.top = (j * 100 + 20) + 'px';
                    overlay.appendChild(watermark);
                }
            }
        }

        // Prevent keyboard shortcuts for screenshots
        document.addEventListener('keydown', function(e) {
            const modal = document.getElementById('certificateModal');
            if (modal && !modal.classList.contains('hidden')) {
                // Block Print Screen
                if (e.key === 'PrintScreen') {
                    e.preventDefault();
                    alert('{{ app()->getLocale() == "ar" ? "عذراً، لا يمكن التقاط صورة للشهادة" : "Sorry, screenshots are not allowed" }}');
                    return false;
                }
                // Block Ctrl+P (Print)
                if (e.ctrlKey && e.key === 'p') {
                    e.preventDefault();
                    alert('{{ app()->getLocale() == "ar" ? "عذراً، لا يمكن طباعة الشهادة" : "Sorry, printing is not allowed" }}');
                    return false;
                }
                // Block Ctrl+S (Save)
                if (e.ctrlKey && e.key === 's') {
                    e.preventDefault();
                    return false;
                }
                // Block Ctrl+Shift+S (Save As)
                if (e.ctrlKey && e.shiftKey && e.key === 's') {
                    e.preventDefault();
                    return false;
                }
                // Block Ctrl+C (Copy)
                if (e.ctrlKey && e.key === 'c') {
                    e.preventDefault();
                    return false;
                }
                // Block Windows + Shift + S (Windows Snipping Tool)
                if (e.metaKey && e.shiftKey && e.key === 's') {
                    e.preventDefault();
                    return false;
                }
            }
        });

        // Blur certificate when window loses focus (to prevent external screenshot tools)
        let blurTimeout;
        window.addEventListener('blur', function() {
            const cert = document.getElementById('certificateContent');
            if (cert) {
                cert.classList.add('certificate-blur');
            }
        });

        window.addEventListener('focus', function() {
            const cert = document.getElementById('certificateContent');
            if (cert) {
                // Small delay before removing blur
                clearTimeout(blurTimeout);
                blurTimeout = setTimeout(() => {
                    cert.classList.remove('certificate-blur');
                }, 500);
            }
        });

        // Prevent right-click context menu on certificate
        document.addEventListener('contextmenu', function(e) {
            const modal = document.getElementById('certificateModal');
            if (modal && !modal.classList.contains('hidden')) {
                if (e.target.closest('.certificate-container')) {
                    e.preventDefault();
                    return false;
                }
            }
        });

        // Detect DevTools opening (basic detection)
        let devToolsOpen = false;
        const threshold = 160;
        
        setInterval(function() {
            const widthThreshold = window.outerWidth - window.innerWidth > threshold;
            const heightThreshold = window.outerHeight - window.innerHeight > threshold;
            
            if (widthThreshold || heightThreshold) {
                if (!devToolsOpen) {
                    devToolsOpen = true;
                    const cert = document.getElementById('certificateContent');
                    if (cert) {
                        cert.classList.add('certificate-blur');
                    }
                }
            } else {
                if (devToolsOpen) {
                    devToolsOpen = false;
                    const cert = document.getElementById('certificateContent');
                    if (cert) {
                        cert.classList.remove('certificate-blur');
                    }
                }
            }
        }, 500);

        // Update watermark when modal opens
        const originalOpenModal = openCertificateModal;
        openCertificateModal = function(standard, category) {
            originalOpenModal(standard, category);
            generateWatermark();
            // Regenerate watermark every 30 seconds
            setInterval(generateWatermark, 30000);
        };
    </script>
</body>
</html>
