<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Support\SiteBranding::browserTitle(__('faq.title', ['default' => 'FAQ'])) }}</title>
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
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        .faq-item.active .faq-answer {
            max-height: 1000px;
            /* Arbitrary large height */
            transition: max-height 0.5s ease-in;
        }

        .faq-item.active .faq-icon {
            transform: rotate(180deg);
        }
    </style>
</head>

<body class="font-sans text-gray-800 bg-gray-50">

    <x-navbar />

    <!-- Hero Section -->
    <section class="relative min-h-[55vh] flex items-center overflow-hidden pt-24 pb-16 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #0c4a6e 50%, #075985 100%);">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=50"
                alt="FAQ Background" class="w-full h-full object-cover opacity-15">
            <div class="absolute inset-0 bg-gradient-to-t from-secondary-950/80 to-transparent"></div>
        </div>

        <!-- Decorative Elements -->
        <div class="absolute top-20 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-72 h-72 bg-primary-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 {{ app()->getLocale() == 'ar' ? 'right-20' : 'left-20' }} w-96 h-96 bg-primary-400/10 rounded-full blur-3xl"></div>

        <div class="container mx-auto px-4 md:px-6 relative z-10">
            <div class="max-w-3xl mx-auto text-center">
                <!-- Breadcrumb -->
                <nav class="flex items-center justify-center gap-2 text-primary-200 text-sm mb-8">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ __('nav.home') }}</a>
                    <i data-lucide="chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" class="w-4 h-4"></i>
                    <span class="text-white">{{ __('faq.page_title', ['default' => 'الأسئلة الشائعة']) }}</span>
                </nav>

                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-500/20 border border-primary-400/30 text-primary-200 text-sm mb-8 backdrop-blur-sm">
                    <i data-lucide="help-circle" class="w-4 h-4"></i>
                    <span>{{ app()->getLocale() == 'ar' ? 'نجيب على استفساراتك' : 'We answer your questions' }}</span>
                </div>

                <!-- Title -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-8 leading-tight tracking-tight">
                    {{ __('faq.page_title', ['default' => 'الأسئلة الشائعة']) }}
                </h1>

                <!-- Description -->
                <p class="text-lg md:text-xl text-secondary-300 leading-relaxed max-w-2xl mx-auto">
                    {{ __('faq.page_subtitle', ['default' => 'اعثر على إجابات لأسئلتك حول خدماتنا، الضرائب، التدقيق، والمزيد.']) }}
                </p>
            </div>
        </div>

        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-12 md:h-16" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C57.1,118.92,156.63,69.08,321.39,56.44Z" fill="#f9fafb"></path>
            </svg>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row gap-8">

                <!-- Sidebar (Categories) -->
                <aside class="lg:w-1/4">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
                        <h3 class="font-bold text-xl mb-4 text-gray-900 border-b pb-2">
                            {{ __('faq.categories', ['default' => 'التصنيفات']) }}</h3>
                        <nav class="space-y-2">
                            <button onclick="filterFaq('all')"
                                class="w-full text-start px-4 py-2 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition-colors font-medium text-gray-700 category-btn active"
                                data-category="all">
                                {{ __('faq.all_questions', ['default' => 'كل الأسئلة']) }}
                            </button>
                            @foreach($categories as $key => $category)
                                <button onclick="filterFaq('{{ $key }}')"
                                    class="w-full text-start px-4 py-2 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition-colors font-medium text-gray-700 category-btn"
                                    data-category="{{ $key }}">
                                    {{ $category[app()->getLocale()] }}
                                </button>
                            @endforeach
                        </nav>
                    </div>
                </aside>

                <!-- FAQ List -->
                <main class="lg:w-3/4">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8">

                        <!-- Search (Optional) -->
                        <div class="mb-8 relative">
                            <input type="text" id="faqSearch"
                                placeholder="{{ __('faq.search_placeholder', ['default' => 'ابحث عن سؤال...']) }}"
                                class="w-full px-5 py-3 rounded-lg border border-gray-200 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-all pl-10">
                            <i data-lucide="search"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5 left-auto"></i>
                        </div>

                        <div id="faqContainer" class="space-y-4">
                            @forelse($faqs as $catKey => $questions)
                                <div class="faq-category-group" data-category="{{ $catKey }}">
                                    <h4 class="text-xl font-bold text-primary-700 mb-4 mt-8 pb-2 border-b border-gray-100">
                                        {{ $categories[$catKey][app()->getLocale()] ?? $catKey }}
                                    </h4>

                                    <div class="space-y-4">
                                        @foreach($questions as $faq)
                                            <div
                                                class="faq-item border border-gray-200 rounded-lg overflow-hidden transition-all hover:shadow-md bg-white">
                                                <button
                                                    class="w-full flex justify-between items-center p-4 md:p-5 text-start font-bold text-gray-800 bg-gray-50 focus:outline-none"
                                                    onclick="toggleFaq(this)">
                                                    <span
                                                        class="faq-question-text">{{ $faq->{'question_' . app()->getLocale()} }}</span>
                                                    <i data-lucide="chevron-down"
                                                        class="faq-icon w-5 h-5 text-gray-500 transition-transform duration-300"></i>
                                                </button>
                                                <div class="faq-answer bg-white text-gray-600 leading-relaxed px-5">
                                                    <div class="py-5 border-t border-gray-100">
                                                        {!! nl2br(e($faq->{'answer_' . app()->getLocale()})) !!}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <p class="text-gray-500">
                                        {{ __('faq.no_questions', ['default' => 'لا توجد أسئلة مضافة حالياً.']) }}</p>
                                </div>
                            @endforelse
                        </div>

                        <div id="noResults" class="hidden text-center py-12">
                            <p class="text-gray-500">
                                {{ __('faq.no_search_results', ['default' => 'لا توجد نتائج مطابقة لبحثك.']) }}</p>
                        </div>

                    </div>
                </main>
            </div>
        </div>
    </section>

    <!-- Still need help? -->
    <section class="bg-primary-50 py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-2xl font-bold mb-4">
                {{ __('faq.still_have_questions', ['default' => 'لا تزال لديك أسئلة؟']) }}</h2>
            <p class="text-gray-600 mb-8">
                {{ __('faq.contact_support_desc', ['default' => 'فريقنا جاهز للإجابة على جميع استفساراتك. تواصل معنا الآن.']) }}
            </p>
            <a href="{{ route('contact') }}"
                class="inline-block bg-primary-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-primary-700 transition-colors shadow-lg">
                {{ __('faq.contact_us', ['default' => 'تواصل معنا']) }}
            </a>
        </div>
    </section>

    <x-footer />

    <script>
        lucide.createIcons();

        function toggleFaq(button) {
            const item = button.parentElement;
            const isActive = item.classList.contains('active');

            // Close all others (optional - standard accordion behavior)
            // document.querySelectorAll('.faq-item').forEach(el => el.classList.remove('active'));

            if (!isActive) {
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
        }

        function filterFaq(category) {
            // Update buttons
            document.querySelectorAll('.category-btn').forEach(btn => {
                if (btn.dataset.category === category) {
                    btn.classList.add('bg-primary-50', 'text-primary-600');
                    btn.classList.remove('text-gray-700');
                } else {
                    btn.classList.remove('bg-primary-50', 'text-primary-600');
                    btn.classList.add('text-gray-700');
                }
            });

            const groups = document.querySelectorAll('.faq-category-group');
            groups.forEach(group => {
                if (category === 'all' || group.dataset.category === category) {
                    group.style.display = 'block';
                } else {
                    group.style.display = 'none';
                }
            });
        }

        // Simple Search Filter
        const searchInput = document.getElementById('faqSearch');
        searchInput.addEventListener('input', function (e) {
            const term = e.target.value.toLowerCase();
            const items = document.querySelectorAll('.faq-item');
            let foundAny = false;

            items.forEach(item => {
                const text = item.querySelector('.faq-question-text').innerText.toLowerCase();
                const parentGroup = item.closest('.faq-category-group');

                // Only search within visible categories if a category is selected? 
                // Currently search overrides category filter or works within it?
                // usage: Search searches EVERYTHING.

                if (text.includes(term)) {
                    item.style.display = 'block';
                    foundAny = true;
                    // Ensure the parent group is visible if it was hidden by category filter?
                    // For simplicity, let's reset category filter to 'all' on search or just search within visible.
                    // Let's search within all.
                    if (parentGroup) parentGroup.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });

            // Hide empty groups?
            document.querySelectorAll('.faq-category-group').forEach(group => {
                const visibleChildren = Array.from(group.querySelectorAll('.faq-item')).filter(el => el.style.display !== 'none');
                if (visibleChildren.length === 0 && term !== '') {
                    group.style.display = 'none';
                } else if (term === '') {
                    // Reset, check active category
                    // Re-run filterFaq for current active category?
                    const activeBtn = document.querySelector('.category-btn.bg-primary-50'); // simple check
                    if (activeBtn) filterFaq(activeBtn.dataset.category);
                }
            });

            document.getElementById('noResults').classList.toggle('hidden', foundAny || term === '');
        });

    </script>
</body>

</html>
