<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>مكتب عناني - {{ $title ?? 'تسجيل الدخول' }}</title>

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.tailwindcss.com">

    <!-- Google Fonts (Cairo) with display swap -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com" defer></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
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

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .auth-bg {
            background: linear-gradient(135deg, #0f172a 0%, #0c4a6e 50%, #075985 100%);
        }
        .auth-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            opacity: 0.15;
        }
    </style>
</head>

<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex relative">
        <!-- Right Side - Image Background -->
        <div class="hidden lg:block lg:w-1/2 auth-bg relative">
            <div class="relative z-10 flex flex-col justify-center h-full px-12 text-white">
                <a href="/" class="flex items-center gap-3 mb-8">
                    <div class="w-14 h-14 bg-white rounded-sm flex items-center justify-center text-primary-900 font-bold text-2xl shadow-lg">
                        ع
                    </div>
                    <span class="text-3xl font-bold">مكتب عناني</span>
                </a>
                <h1 class="text-4xl font-bold mb-4">{{ __('admin.strategic_partner') }}<br />{{ __('admin.financial_success') }}</h1>
                <p class="text-xl text-primary-100 leading-relaxed max-w-lg">
                    {{ __('admin.guest_tagline') }}
                </p>
                <div class="mt-12 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-primary-500/30 rounded-sm flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="text-lg">{{ __('admin.certified_services') }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-primary-500/30 rounded-sm flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                </path>
                            </svg>
                        </div>
                        <span class="text-lg">{{ __('admin.expert_team') }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-primary-500/30 rounded-sm flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <span class="text-lg">{{ __('admin.fast_solutions') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Left Side - Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-secondary-50">
            <div class="w-full max-w-md">
                <!-- Mobile Logo -->
                <div class="lg:hidden text-center mb-8">
                    <a href="/" class="inline-flex items-center gap-2 mb-4">
                        <div class="w-12 h-12 bg-primary-600 rounded-sm flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            ع
                        </div>
                        <span class="text-2xl font-bold text-secondary-900">مكتب عناني</span>
                    </a>
                </div>

                <div class="bg-white rounded-sm shadow-xl p-8 border border-secondary-100">
                    {{ $slot }}
                </div>

                <!-- Back to Home -->
                <div class="text-center mt-6">
                    <a href="/"
                        class="text-secondary-600 hover:text-primary-600 transition-colors text-sm font-medium inline-flex items-center gap-2">
                        <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        {{ __('admin.back_to_home') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
