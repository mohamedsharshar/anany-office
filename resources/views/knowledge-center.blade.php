<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('knowledge.title') }} - {{ __('app.name') }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">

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
        .reveal-on-scroll { opacity: 0; transform: translateY(20px); transition: all 0.6s ease-out; }
        .reveal-on-scroll.visible { opacity: 1; transform: translateY(0); }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .filter-btn.active { background: #0284c7; color: white; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
        #articles-container { min-height: 400px; }
        .loading-spinner { border: 3px solid #f3f3f3; border-top: 3px solid #0284c7; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>

<body class="font-sans text-secondary-700 bg-white antialiased selection:bg-primary-500 selection:text-white">

    <x-navbar />

    <!-- Hero Section -->
    <section class="relative min-h-[60vh] flex items-center overflow-hidden pt-24 pb-16 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #0c4a6e 50%, #075985 100%);">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1532619675605-1ede6c2ed2b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Knowledge Center Background" class="w-full h-full object-cover opacity-15">
            <div class="absolute inset-0 bg-gradient-to-t from-secondary-950/80 to-transparent"></div>
        </div>

        <div class="absolute top-20 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-72 h-72 bg-primary-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 {{ app()->getLocale() == 'ar' ? 'right-20' : 'left-20' }} w-96 h-96 bg-primary-400/10 rounded-full blur-3xl"></div>

        <div class="container mx-auto px-4 md:px-6 relative z-10 py-16">
            <div class="max-w-3xl mx-auto text-center">
                <nav class="flex items-center justify-center gap-2 text-primary-200 text-sm mb-6">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ __('nav.home') }}</a>
                    <i data-lucide="chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" class="w-4 h-4"></i>
                    <span class="text-white">{{ __('knowledge.title') }}</span>
                </nav>

                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-500/20 border border-primary-400/30 text-primary-200 text-sm mb-6 backdrop-blur-sm">
                    <i data-lucide="book-open" class="w-4 h-4"></i>
                    <span>{{ app()->getLocale() == 'ar' ? 'مقالات ومصادر تعليمية' : 'Articles & Resources' }}</span>
                </div>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 leading-tight tracking-tight reveal-on-scroll">
                    {{ __('knowledge.title') }}
                </h1>

                <p class="text-lg md:text-xl text-secondary-300 leading-relaxed max-w-2xl mx-auto reveal-on-scroll" style="transition-delay: 100ms;">
                    {{ __('knowledge.hero_desc') }}
                </p>

                <!-- Search Box -->
                <div class="mt-8 max-w-xl mx-auto reveal-on-scroll" style="transition-delay: 200ms;">
                    <div class="relative">
                        <input type="text" id="search-input" value="{{ request('search') }}" placeholder="{{ app()->getLocale() == 'ar' ? 'ابحث في المقالات...' : 'Search articles...' }}" class="w-full px-6 py-4 pr-14 bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent">
                        <button type="button" onclick="filterArticles()" class="absolute {{ app()->getLocale() == 'ar' ? 'left-4' : 'right-4' }} top-1/2 -translate-y-1/2 text-white/60 hover:text-white transition-colors">
                            <i data-lucide="search" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-12 md:h-16" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C57.1,118.92,156.63,69.08,321.39,56.44Z" fill="#f8fafc"></path>
            </svg>
        </div>
    </section>

    <!-- Categories Filter -->
    <section class="py-8 bg-white border-b border-secondary-100 shadow-sm sticky top-0 z-30">
        <div class="container mx-auto px-4 md:px-6 overflow-x-auto">
            <div class="flex flex-nowrap md:justify-center gap-3 min-w-max pb-2 md:pb-0" id="filter-buttons">
                <button type="button" data-type="all" class="filter-btn px-6 py-2.5 rounded-lg font-medium text-sm transition-all whitespace-nowrap bg-secondary-50 text-secondary-600 hover:bg-primary-50 hover:text-primary-600 border border-secondary-200 {{ !request('type') || request('type') == 'all' ? 'active' : '' }}">
                    {{ __('home.all') }}
                </button>
                @foreach($types as $key => $type)
                <button type="button" data-type="{{ $key }}" class="filter-btn px-6 py-2.5 rounded-lg font-medium text-sm transition-all whitespace-nowrap bg-secondary-50 text-secondary-600 hover:bg-primary-50 hover:text-primary-600 border border-secondary-200 {{ request('type') == $key ? 'active' : '' }}">
                    {{ app()->getLocale() == 'ar' ? $type['ar'] : $type['en'] }}
                </button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Main Content Grid -->
    <section class="py-20 bg-secondary-50">
        <div class="container mx-auto px-6">
            <!-- Search Results Info -->
            <div id="search-info" class="mb-8 flex items-center justify-between {{ request('search') ? '' : 'hidden' }}">
                <p class="text-secondary-600">
                    {{ app()->getLocale() == 'ar' ? 'نتائج البحث عن:' : 'Search results for:' }} 
                    <span class="font-bold text-secondary-900" id="search-term">"{{ request('search') }}"</span>
                    <span class="text-sm" id="results-count">({{ $articles->total() }} {{ app()->getLocale() == 'ar' ? 'نتيجة' : 'results' }})</span>
                </p>
                <button type="button" onclick="clearSearch()" class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                    {{ app()->getLocale() == 'ar' ? 'مسح البحث' : 'Clear search' }}
                </button>
            </div>

            <h2 class="text-2xl font-bold text-secondary-900 mb-12 border-b-2 border-primary-500 inline-block pb-2">
                {{ __('knowledge.latest_insights') }}
            </h2>

            <!-- Loading Indicator -->
            <div id="loading-indicator" class="hidden flex justify-center items-center py-20">
                <div class="loading-spinner"></div>
            </div>

            <!-- Articles Container -->
            <div id="articles-container">
                @include('partials.articles-grid', ['articles' => $articles])
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-20 bg-white border-t border-gray-100">
        <div class="container mx-auto px-6">
            <div class="bg-primary-50 rounded-2xl p-12 lg:p-20 text-center relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-64 h-64 bg-primary-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 group-hover:scale-110 transition-transform duration-700"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 group-hover:scale-110 transition-transform duration-700"></div>

                <div class="relative z-10 max-w-2xl mx-auto reveal-on-scroll">
                    <h2 class="text-3xl font-bold text-secondary-900 mb-4">{{ __('knowledge.newsletter_title') }}</h2>
                    <p class="text-secondary-600 mb-8 text-lg">{{ __('knowledge.newsletter_desc') }}</p>

                    <form class="flex flex-col sm:flex-row gap-4" id="newsletter-form">
                        @csrf
                        <input type="email" name="email" placeholder="{{ app()->getLocale() == 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}" required class="flex-1 px-6 py-4 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all">
                        <button type="submit" class="px-8 py-4 bg-secondary-900 text-white font-bold rounded-xl hover:bg-secondary-800 transition-colors">
                            {{ __('knowledge.newsletter_btn') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <x-footer />

    <script>
        lucide.createIcons();

        let currentType = '{{ request('type', 'all') }}';
        let currentSearch = '{{ request('search', '') }}';

        // Filter buttons click handler
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const type = this.dataset.type;
                
                // Update active state
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                currentType = type;
                filterArticles();
            });
        });

        // Search on Enter key
        document.getElementById('search-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                filterArticles();
            }
        });

        function filterArticles() {
            const search = document.getElementById('search-input').value;
            currentSearch = search;
            
            // Show loading
            document.getElementById('loading-indicator').classList.remove('hidden');
            document.getElementById('articles-container').style.opacity = '0.5';
            
            // Build URL
            let url = '{{ route('knowledge-center') }}?';
            if (currentType && currentType !== 'all') {
                url += `type=${currentType}&`;
            }
            if (search) {
                url += `search=${encodeURIComponent(search)}&`;
            }
            url += 'ajax=1';
            
            // Update browser URL without reload
            const displayUrl = url.replace('&ajax=1', '').replace('?ajax=1', '');
            window.history.pushState({}, '', displayUrl || '{{ route('knowledge-center') }}');
            
            // Fetch articles
            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                document.getElementById('articles-container').innerHTML = html;
                document.getElementById('loading-indicator').classList.add('hidden');
                document.getElementById('articles-container').style.opacity = '1';
                
                // Update search info
                const searchInfo = document.getElementById('search-info');
                if (search) {
                    searchInfo.classList.remove('hidden');
                    document.getElementById('search-term').textContent = `"${search}"`;
                } else {
                    searchInfo.classList.add('hidden');
                }
                
                // Reinitialize icons
                lucide.createIcons();
                
                // Trigger reveal animations
                observeElements();
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('loading-indicator').classList.add('hidden');
                document.getElementById('articles-container').style.opacity = '1';
            });
        }

        function clearSearch() {
            document.getElementById('search-input').value = '';
            currentSearch = '';
            filterArticles();
        }

        const observeElements = () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.reveal-on-scroll').forEach((el) => {
                observer.observe(el);
            });
        };

        document.addEventListener('DOMContentLoaded', observeElements);
    </script>
</body>
</html>
