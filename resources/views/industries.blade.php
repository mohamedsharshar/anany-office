<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('industries.title') }} - {{ __('nav.app_name') }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts (Cairo) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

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
        .industry-card {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .industry-card:hover {
            transform: translateY(-5px);
        }

        .industry-card:hover .industry-content {
            transform: translateY(0);
        }

        /* Blue-900 based overlay */
        .industry-overlay {
            background: linear-gradient(to top, rgba(30, 58, 138, 0.95) 0%, rgba(30, 58, 138, 0.6) 50%, rgba(30, 58, 138, 0.3) 100%);
            transition: all 0.5s ease;
        }

        .industry-card:hover .industry-overlay {
            background: linear-gradient(to top, rgba(30, 58, 138, 0.98) 0%, rgba(30, 58, 138, 0.8) 100%);
        }

        .industry-bg-img {
            transition: transform 0.7s ease;
        }

        .industry-card:hover .industry-bg-img {
            transform: scale(1.1);
        }
    </style>
</head>

<body class="font-sans bg-gray-50 text-gray-800">

    <x-navbar />

    <!-- Modern Dark Hero Section -->
    <div class="relative bg-blue-900 text-white min-h-[50vh] flex items-center overflow-hidden pt-20">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80"
                alt="Industries Background" class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-blue-900/80 to-transparent"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-200 text-sm mb-6 backdrop-blur-sm">
                    <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                    <span>{{ __('industries.subtitle') }}</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight">
                    {{ __('industries.title') }}
                </h1>
                <p class="text-xl text-blue-100 leading-relaxed border-s-4 border-blue-500 ps-6">
                    {{ __('industries.hero_desc') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="py-20 bg-white">
        <div class="container mx-auto px-4">

            <div class="text-center mb-16">
                <span
                    class="text-blue-600 font-bold uppercase tracking-wider text-sm">{{ __('industries.subtitle') }}</span>
                <h2 class="text-4xl font-bold text-gray-900 mt-2 mb-4">{{ __('industries.services_title') }}</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto rounded-full"></div>
            </div>

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                @foreach($industries as $industry)
                    <div
                        class="industry-card group relative h-[450px] rounded-3xl overflow-hidden shadow-lg cursor-pointer bg-gray-100">
                        <!-- Image Background -->
                        <img src="{{ $industry->image ?? 'https://via.placeholder.com/800' }}"
                            class="industry-bg-img absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                            alt="{{ $industry->{'name_' . app()->getLocale()} }}">

                        <!-- Overlay -->
                        <div
                            class="industry-overlay absolute inset-0 bg-gradient-to-t from-blue-900 via-blue-900/80 to-transparent opacity-90 transition-opacity duration-300">
                        </div>

                        <!-- Content -->
                        <div
                            class="absolute inset-0 flex flex-col justify-end p-8 text-white z-10 transition-transform duration-500 translate-y-4 group-hover:translate-y-0">
                            <div
                                class="w-14 h-14 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center mb-6 border border-white/20 group-hover:bg-blue-600 group-hover:border-blue-500 transition-colors duration-300">
                                <i data-lucide="{{ $industry->icon ?? 'briefcase' }}" class="w-7 h-7 text-white"></i>
                            </div>

                            <h3 class="text-2xl font-bold mb-3 leading-tight">
                                {{ $industry->{'name_' . app()->getLocale()} }}</h3>

                            <p
                                class="text-blue-100 text-sm leading-relaxed line-clamp-3 mb-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                {{ $industry->{'description_' . app()->getLocale()} }}
                            </p>

                            <div
                                class="flex items-center gap-3 opacity-0 group-hover:opacity-100 transition-all duration-500 delay-200 transform translate-y-4 group-hover:translate-y-0 text-blue-300 font-semibold group-hover:text-white">
                                <span>{{ __('industries.cta_button') }}</span>
                                <i data-lucide="arrow-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"
                                    class="w-5 h-5"></i>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>

    <!-- Minimal CTA -->
    <div class="bg-gray-50 border-t border-gray-200 py-20" id="contact">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold text-blue-900 mb-8">{{ __('industries.cta_title') }}</h2>
            <p class="text-gray-600 mb-8 max-w-xl mx-auto">{{ __('industries.cta_desc') }}</p>
            <a href="#contact"
                class="inline-flex items-center gap-3 bg-blue-900 text-white px-10 py-4 rounded-full font-bold hover:bg-blue-800 transition-all shadow-lg hover:shadow-xl hover:-translate-y-1">
                {{ __('industries.cta_button') }}
                <i data-lucide="arrow-right" class="w-5 h-5 rtl:rotate-180"></i>
            </a>
        </div>
    </div>

    <x-footer />

    <script>
        lucide.createIcons();
    </script>
</body>

</html>