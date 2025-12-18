<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('iso.categories.' . $slug) }} - {{ __('nav.app_name') }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap"
        rel="stylesheet">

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
                        }
                    },
                    backgroundImage: {
                        'iso-pattern': "linear-gradient(to right bottom, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.8)), url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')",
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
    </style>
</head>

<body class="font-sans text-secondary-700 bg-secondary-50 antialiased selection:bg-primary-500 selection:text-white">

    <x-navbar />

    <!-- Hero Section -->
    <header
        class="relative h-[40vh] min-h-[350px] flex items-center justify-center bg-iso-pattern bg-cover bg-center bg-fixed text-white overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-t from-primary-950/80 to-transparent"></div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <div
                class="inline-flex items-center justify-center p-5 bg-white/10 rounded-2xl mb-8 backdrop-blur-md border border-white/10 shadow-xl reveal-on-scroll">
                <i data-lucide="{{ $data['icon'] }}" class="w-10 h-10 text-primary-300"></i>
            </div>

            <h1 class="text-3xl md:text-5xl font-bold mb-6 leading-tight font-serif tracking-tight reveal-on-scroll"
                style="transition-delay: 100ms;">
                {{ __('iso.categories.' . $slug) }}
            </h1>

            <nav class="flex justify-center reveal-on-scroll" style="transition-delay: 200ms;" aria-label="Breadcrumb">
                <ol
                    class="inline-flex items-center space-x-1 md:space-x-3 rtl:space-x-reverse bg-white/5 px-6 py-2 rounded-full backdrop-blur-sm border border-white/10">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center text-sm font-medium text-primary-200 hover:text-white transition-colors">
                            {{ __('nav.home') }}
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400 rtl:rotate-180"></i>
                            <a href="{{ route('services.iso') }}"
                                class="ms-1 text-sm font-medium text-primary-200 hover:text-white md:ms-2 transition-colors">{{ __('iso.title') }}</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400 rtl:rotate-180"></i>
                            <span
                                class="ms-1 text-sm font-medium text-white md:ms-2">{{ __('iso.categories.' . $slug) }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <div class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-5xl mx-auto">
                <!-- Standards Grid -->
                <div class="bg-white rounded-3xl p-8 md:p-12 shadow-xl border border-secondary-100 reveal-on-scroll">
                    <div class="flex items-center gap-4 mb-10 border-b border-secondary-100 pb-6">
                        <div class="w-1.5 h-10 bg-primary-600 rounded-full"></div>
                        <h2 class="text-2xl md:text-3xl font-bold text-secondary-900">
                            {{ __('iso.available_standards') }}
                        </h2>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach($data['standards'] as $standard)
                            <div
                                class="flex items-start gap-4 p-6 rounded-2xl bg-secondary-50 hover:bg-white border border-transparent hover:border-primary-100 hover:shadow-lg transition-all duration-300 group">
                                <div
                                    class="bg-white text-primary-600 w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm group-hover:bg-primary-600 group-hover:text-white transition-colors duration-300">
                                    <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                                </div>
                                <div class="space-y-1">
                                    <h3
                                        class="font-bold text-secondary-900 text-lg group-hover:text-primary-700 transition-colors">
                                        {{ $standard }}
                                    </h3>
                                    <p class="text-sm text-secondary-500 font-medium">{{ __('iso.standard_cert_desc') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- CTA Section -->
                <div class="mt-16 reveal-on-scroll">
                    <div
                        class="relative bg-gradient-to-br from-primary-900 to-primary-800 rounded-3xl p-10 md:p-16 text-center text-white overflow-hidden shadow-2xl">
                        <!-- Abstract Background -->
                        <div class="absolute inset-0">
                            <svg class="absolute w-full h-full opacity-10" viewBox="0 0 100 100"
                                preserveAspectRatio="none">
                                <path d="M0 0 L100 100 M100 0 L0 100" stroke="white" stroke-width="0.5" />
                            </svg>
                        </div>
                        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -mr-16 -mt-16">
                        </div>
                        <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -ml-16 -mb-16">
                        </div>

                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-10">
                            <div class="text-start space-y-3">
                                <h2 class="text-2xl md:text-3xl font-bold font-serif">{{ __('iso.cta_title') }}</h2>
                                <p class="text-primary-100 text-lg">{{ __('iso.cta_desc') }}</p>
                            </div>
                            <a href="{{ route('quote.request') }}"
                                class="flex-shrink-0 inline-flex items-center gap-3 bg-white text-primary-700 px-8 py-4 rounded-xl font-bold hover:bg-primary-50 hover:text-primary-800 transition-all shadow-lg hover:shadow-xl hover:-translate-y-1">
                                {{ __('iso.request_quote') }}
                                <i data-lucide="arrow-right" class="w-5 h-5 rtl:rotate-180"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Component -->
    <x-footer />

    <!-- Scripts -->
    <script>
        // Initialize Icons
        lucide.createIcons();

        // Reveal on Scroll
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
        reveal(); // Trigger once on load
    </script>
</body>

</html>