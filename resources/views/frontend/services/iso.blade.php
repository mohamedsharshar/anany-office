<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('iso.title') }} - {{ __('nav.app_name') }}</title>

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

        .card-hover:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body class="font-sans text-secondary-700 bg-secondary-50 antialiased selection:bg-primary-500 selection:text-white">

    <x-navbar />

    <!-- Hero Section -->
    <header
        class="relative h-[50vh] min-h-[400px] flex items-center justify-center bg-iso-pattern bg-cover bg-center bg-fixed text-white overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-t from-primary-950/80 to-transparent"></div>
        <div class="container mx-auto px-6 relative z-10 text-center">
            <div dir="ltr" class="mb-4 text-primary-300 font-serif italic text-xl md:text-2xl reveal-on-scroll">
                Global Standards</div>
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight tracking-tight reveal-on-scroll"
                style="transition-delay: 100ms;">
                {{ __('iso.title') }}
            </h1>
            <p class="text-lg md:text-xl text-secondary-200 max-w-2xl mx-auto leading-relaxed reveal-on-scroll"
                style="transition-delay: 200ms;">
                {{ __('iso.hero_desc') }}
            </p>
        </div>
    </header>

    <!-- Main Content -->
    <div class="py-24 bg-white">
        <div class="container mx-auto px-6">

            <!-- Section Header -->
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-sm font-bold text-primary-600 tracking-wider uppercase mb-2">{{ __('nav.services') }}
                </h2>
                <h3 class="text-3xl md:text-4xl font-bold text-secondary-900">{{ __('iso.available_standards') }}</h3>
                <div class="w-24 h-1 bg-primary-500 mx-auto mt-6 rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($categories as $key => $category)
                    <a href="{{ route('services.iso.category', $key) }}"
                        class="group bg-white rounded-2xl p-8 border border-secondary-100 shadow-lg hover:shadow-2xl hover:border-primary-200 transition-all duration-300 card-hover reveal-on-scroll">
                        <div
                            class="w-16 h-16 bg-primary-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-primary-500 group-hover:rotate-6 transition-all duration-300">
                            <i data-lucide="{{ $category['icon'] }}"
                                class="w-8 h-8 text-primary-600 group-hover:text-white transition-colors"></i>
                        </div>

                        <h3
                            class="text-xl font-bold text-secondary-900 mb-3 group-hover:text-primary-700 transition-colors">
                            {{ __('iso.categories.' . $key) }}
                        </h3>

                        <div class="flex flex-wrap gap-2 mt-4">
                            @foreach(array_slice($category['standards'], 0, 3) as $standard)
                                <span
                                    class="px-2 py-1 bg-secondary-50 text-secondary-600 text-xs rounded-md font-medium border border-secondary-100 group-hover:border-primary-100 group-hover:bg-primary-50 group-hover:text-primary-700 transition-colors">
                                    {{ $standard }}
                                </span>
                            @endforeach
                            @if(count($category['standards']) > 3)
                                <span
                                    class="px-2 py-1 bg-secondary-50 text-secondary-500 text-xs rounded-md font-medium">+{{ count($category['standards']) - 3 }}</span>
                            @endif
                        </div>

                        <div
                            class="mt-6 flex items-center text-primary-600 font-medium text-sm group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform">
                            {{ __('iso.register_now') }}
                            <i data-lucide="arrow-right" class="w-4 h-4 ms-1 rtl:rotate-180"></i>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- CTA Section -->
            <div class="mt-24 reveal-on-scroll">
                <div
                    class="relative bg-primary-900 rounded-3xl p-10 md:p-16 text-center text-white overflow-hidden shadow-2xl">
                    <!-- Decor -->
                    <div class="absolute top-0 right-0 w-96 h-96 bg-primary-600/20 rounded-full blur-3xl -mr-32 -mt-32">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 w-96 h-96 bg-primary-500/20 rounded-full blur-3xl -ml-32 -mb-32">
                    </div>

                    <div class="relative z-10 max-w-3xl mx-auto">
                        <h2 class="text-3xl md:text-5xl font-bold mb-6 font-serif">{{ __('iso.cta_title') }}</h2>
                        <p class="text-primary-100 mb-10 text-lg leading-relaxed">{{ __('iso.cta_desc') }}</p>
                        <a href="{{ route('quote.request') }}"
                            class="inline-flex items-center gap-3 bg-white text-primary-900 px-10 py-4 rounded-xl font-bold text-lg hover:bg-primary-50 transition-all shadow-xl hover:shadow-2xl hover:-translate-y-1">
                            {{ __('iso.request_quote') }}
                            <i data-lucide="arrow-right" class="w-5 h-5 rtl:rotate-180"></i>
                        </a>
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
                var elementVisible = 150;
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