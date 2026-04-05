<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Support\SiteBranding::browserTitle($article->title) }}</title>

    {{-- SEO Meta Tags --}}
    <x-seo-meta :title="$article->title" :description="$article->meta_description ?? Str::limit(strip_tags($article->content), 150)" :keywords="$article->meta_keywords" :image="$article->image_url"
        type="article" :url="route('knowledge-center.show', $article->slug)" />

    {{-- Structured Data (Article) --}}
    <x-structured-data :data="[
        '@type' => 'Article',
        'headline' => $article->title,
        'image' => $article->image_url,
        'datePublished' => $article->published_at ? $article->published_at->toIso8601String() : $article->created_at->toIso8601String(),
        'author' => [
            '@type' => 'Person',
            'name' => $article->author ? $article->author->name : \App\Support\SiteBranding::shortName()
        ]
    ]" />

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

    <!-- Highlight.js for code syntax highlighting -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>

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
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease-out;
        }

        .reveal-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .article-content {
            line-height: 1.9;
        }

        .article-content p {
            margin-bottom: 1.5rem;
        }

        .article-content h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 2rem 0 1rem;
            color: #0f172a;
        }

        .article-content h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 1.5rem 0 0.75rem;
            color: #1e293b;
        }

        .article-content ul,
        .article-content ol {
            margin: 1rem 0;
            padding-right: 1.5rem;
        }

        .article-content li {
            margin-bottom: 0.5rem;
        }

        .article-content blockquote {
            border-right: 4px solid #0ea5e9;
            padding: 1rem 1.5rem;
            background: #f0f9ff;
            margin: 1.5rem 0;
            border-radius: 0.5rem;
        }

        .article-content a {
            color: #0284c7;
            text-decoration: underline;
        }

        .article-content a:hover {
            color: #0369a1;
        }

        .article-content img {
            border-radius: 0.75rem;
            margin: 1.5rem 0;
            max-width: 100%;
        }

        .article-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
        }

        .article-content th,
        .article-content td {
            border: 1px solid #e2e8f0;
            padding: 0.75rem;
            text-align: right;
        }

        .article-content th {
            background: #f8fafc;
            font-weight: 600;
        }

        .article-content pre {
            background: #1e293b;
            color: #e2e8f0;
            padding: 1rem 1.25rem;
            border-radius: 0.75rem;
            overflow-x: auto;
            margin: 1.5rem 0;
            direction: ltr;
            text-align: left;
        }

        .article-content code {
            background: #f1f5f9;
            color: #0f172a;
            padding: 0.125rem 0.375rem;
            border-radius: 0.25rem;
            font-size: 0.875em;
            font-family: 'Consolas', 'Monaco', monospace;
        }

        .article-content pre code {
            background: transparent;
            color: inherit;
            padding: 0;
        }

        .article-content input[type="checkbox"] {
            margin-left: 0.5rem;
            accent-color: #0284c7;
        }

        .article-content hr {
            border: none;
            border-top: 2px solid #e2e8f0;
            margin: 2rem 0;
        }

        [dir="ltr"] .article-content ul,
        [dir="ltr"] .article-content ol {
            padding-left: 1.5rem;
            padding-right: 0;
        }

        [dir="ltr"] .article-content th,
        [dir="ltr"] .article-content td {
            text-align: left;
        }

        [dir="ltr"] .article-content blockquote {
            border-left: 4px solid #0ea5e9;
            border-right: none;
        }
    </style>
</head>

<body class="font-sans text-secondary-700 bg-white antialiased selection:bg-primary-500 selection:text-white">

    <x-navbar />

    <!-- Hero Section -->
    <section class="relative min-h-[50vh] flex items-center overflow-hidden pt-24 pb-16 text-white"
        style="background: linear-gradient(135deg, #0f172a 0%, #0c4a6e 50%, #075985 100%);">
        <div class="absolute inset-0">
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-t from-secondary-950/90 to-secondary-900/70"></div>
        </div>

        <div
            class="absolute top-20 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-72 h-72 bg-primary-500/10 rounded-full blur-3xl">
        </div>
        <div
            class="absolute bottom-10 {{ app()->getLocale() == 'ar' ? 'right-20' : 'left-20' }} w-96 h-96 bg-primary-400/10 rounded-full blur-3xl">
        </div>

        <div class="container mx-auto px-4 md:px-6 relative z-10 py-8">
            <div class="max-w-4xl mx-auto">
                <!-- Breadcrumb -->
                <nav class="flex items-center gap-2 text-primary-200 text-sm mb-6 reveal-on-scroll">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ __('nav.home') }}</a>
                    <i data-lucide="chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" class="w-4 h-4"></i>
                    <a href="{{ route('knowledge-center') }}"
                        class="hover:text-white transition-colors">{{ __('knowledge.title') }}</a>
                    <i data-lucide="chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}" class="w-4 h-4"></i>
                    <span class="text-white line-clamp-1">{{ $article->title }}</span>
                </nav>

                <!-- Type Badge -->
                <span
                    class="inline-block {{ $article->type_color }} text-white text-sm font-bold px-4 py-1.5 rounded-lg mb-4 reveal-on-scroll"
                    style="transition-delay: 50ms;">
                    {{ $article->type_label }}
                </span>

                <!-- Title -->
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold mb-6 leading-tight tracking-tight reveal-on-scroll"
                    style="transition-delay: 100ms;">
                    {{ $article->title }}
                </h1>

                <!-- Meta Info -->
                <div class="flex flex-wrap items-center gap-6 text-secondary-300 text-sm reveal-on-scroll"
                    style="transition-delay: 150ms;">
                    @if($article->author)
                        <div class="flex items-center gap-2">
                            <div
                                class="w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                {{ substr($article->author->name, 0, 1) }}
                            </div>
                            <span>{{ $article->author->name }}</span>
                        </div>
                    @endif
                    <div class="flex items-center gap-2">
                        <i data-lucide="calendar" class="w-4 h-4"></i>
                        <span>{{ $article->published_at ? $article->published_at->format('Y/m/d') : $article->created_at->format('Y/m/d') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                        <span>{{ number_format($article->views_count) }}
                            {{ app()->getLocale() == 'ar' ? 'مشاهدة' : 'views' }}</span>
                    </div>
                    @if($article->is_downloadable)
                        <div class="flex items-center gap-2 text-primary-300">
                            <i data-lucide="download" class="w-4 h-4"></i>
                            <span>{{ number_format($article->download_count) }}
                                {{ app()->getLocale() == 'ar' ? 'تحميل' : 'downloads' }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-12 md:h-16" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C57.1,118.92,156.63,69.08,321.39,56.44Z"
                    fill="#ffffff"></path>
            </svg>
        </div>
    </section>

    <!-- Article Content -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 md:px-6">
            <div class="max-w-4xl mx-auto">
                <div class="grid lg:grid-cols-4 gap-8">
                    <!-- Main Content -->
                    <div class="lg:col-span-3">
                        <!-- Featured Image -->
                        @if($article->featured_image)
                            <div class="mb-8 reveal-on-scroll">
                                <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                                    class="w-full h-auto rounded-2xl shadow-lg">
                            </div>
                        @endif

                        <!-- Download Box (if downloadable) -->
                        @if($article->is_downloadable)
                            <div
                                class="bg-primary-50 border border-primary-200 rounded-xl p-6 mb-8 flex flex-col sm:flex-row items-center justify-between gap-4 reveal-on-scroll">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center">
                                        <i data-lucide="file-text" class="w-7 h-7 text-primary-600"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-secondary-900">
                                            {{ $article->file_name ?: (app()->getLocale() == 'ar' ? 'ملف للتحميل' : 'Downloadable File') }}
                                        </h3>
                                        <p class="text-sm text-secondary-500">{{ number_format($article->download_count) }}
                                            {{ app()->getLocale() == 'ar' ? 'تحميل' : 'downloads' }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('knowledge-center.download', $article->slug) }}"
                                    class="inline-flex items-center gap-2 px-6 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-colors font-bold">
                                    <i data-lucide="download" class="w-5 h-5"></i>
                                    {{ app()->getLocale() == 'ar' ? 'تحميل الملف' : 'Download File' }}
                                </a>
                            </div>
                        @endif

                        <!-- Article Body -->
                        <div class="article-content text-secondary-700 reveal-on-scroll">
                            {!! $article->content !!}
                        </div>

                        <!-- Share Buttons -->
                        <div class="mt-12 pt-8 border-t border-secondary-200 reveal-on-scroll">
                            <h3 class="font-bold text-secondary-900 mb-4">
                                {{ app()->getLocale() == 'ar' ? 'شارك المقال' : 'Share Article' }}</h3>
                            <div class="flex items-center gap-3">
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($article->title) }}"
                                    target="_blank"
                                    class="w-10 h-10 bg-secondary-100 hover:bg-blue-500 hover:text-white rounded-lg flex items-center justify-center transition-all">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                    </svg>
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                                    target="_blank"
                                    class="w-10 h-10 bg-secondary-100 hover:bg-blue-600 hover:text-white rounded-lg flex items-center justify-center transition-all">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                    </svg>
                                </a>
                                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->url()) }}&title={{ urlencode($article->title) }}"
                                    target="_blank"
                                    class="w-10 h-10 bg-secondary-100 hover:bg-blue-700 hover:text-white rounded-lg flex items-center justify-center transition-all">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                    </svg>
                                </a>
                                <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . request()->url()) }}"
                                    target="_blank"
                                    class="w-10 h-10 bg-secondary-100 hover:bg-green-500 hover:text-white rounded-lg flex items-center justify-center transition-all">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                    </svg>
                                </a>
                                <button
                                    onclick="navigator.clipboard.writeText(window.location.href); alert('{{ app()->getLocale() == 'ar' ? 'تم نسخ الرابط!' : 'Link copied!' }}')"
                                    class="w-10 h-10 bg-secondary-100 hover:bg-secondary-800 hover:text-white rounded-lg flex items-center justify-center transition-all">
                                    <i data-lucide="link" class="w-5 h-5"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="sticky top-24 space-y-6">
                            <!-- Back to List -->
                            <a href="{{ route('knowledge-center') }}"
                                class="flex items-center gap-2 text-primary-600 hover:text-primary-700 font-medium">
                                <i data-lucide="arrow-right" class="w-4 h-4 rtl:rotate-180"></i>
                                {{ app()->getLocale() == 'ar' ? 'العودة للمركز المعرفي' : 'Back to Knowledge Center' }}
                            </a>

                            <!-- Table of Contents (placeholder) -->
                            <div class="bg-secondary-50 rounded-xl p-6">
                                <h3 class="font-bold text-secondary-900 mb-4 flex items-center gap-2">
                                    <i data-lucide="list" class="w-5 h-5 text-primary-500"></i>
                                    {{ app()->getLocale() == 'ar' ? 'معلومات المقال' : 'Article Info' }}
                                </h3>
                                <ul class="space-y-3 text-sm text-secondary-600">
                                    <li class="flex items-center gap-2">
                                        <i data-lucide="tag" class="w-4 h-4 text-secondary-400"></i>
                                        {{ $article->type_label }}
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <i data-lucide="calendar" class="w-4 h-4 text-secondary-400"></i>
                                        {{ $article->published_at ? $article->published_at->format('Y/m/d') : $article->created_at->format('Y/m/d') }}
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <i data-lucide="eye" class="w-4 h-4 text-secondary-400"></i>
                                        {{ number_format($article->views_count) }}
                                        {{ app()->getLocale() == 'ar' ? 'مشاهدة' : 'views' }}
                                    </li>
                                    @if($article->is_downloadable)
                                        <li class="flex items-center gap-2">
                                            <i data-lucide="download" class="w-4 h-4 text-secondary-400"></i>
                                            {{ number_format($article->download_count) }}
                                            {{ app()->getLocale() == 'ar' ? 'تحميل' : 'downloads' }}
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Articles -->
    @if($relatedArticles->count() > 0)
        <section class="py-16 bg-secondary-50">
            <div class="container mx-auto px-4 md:px-6">
                <div class="max-w-6xl mx-auto">
                    <h2 class="text-2xl font-bold text-secondary-900 mb-8 reveal-on-scroll">
                        {{ app()->getLocale() == 'ar' ? 'مقالات ذات صلة' : 'Related Articles' }}
                    </h2>

                    <div class="grid md:grid-cols-3 gap-6">
                        @foreach($relatedArticles as $index => $related)
                            <article
                                class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group reveal-on-scroll"
                                style="transition-delay: {{ $index * 100 }}ms;">
                                <div class="relative overflow-hidden h-40 rounded-t-xl">
                                    <span
                                        class="absolute top-3 {{ app()->getLocale() == 'ar' ? 'right-3' : 'left-3' }} z-10 {{ $related->type_color }} text-white text-xs font-bold px-2 py-1 rounded">
                                        {{ $related->type_label }}
                                    </span>
                                    <img src="{{ $related->image_url }}"
                                        class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                                        alt="{{ $related->title }}">
                                </div>
                                <div class="p-5">
                                    <h3
                                        class="font-bold text-secondary-900 mb-2 group-hover:text-primary-700 transition-colors line-clamp-2">
                                        {{ $related->title }}
                                    </h3>
                                    <a href="{{ route('knowledge-center.show', $related->slug) }}"
                                        class="inline-flex items-center gap-1 text-primary-600 font-medium text-sm hover:text-primary-800 transition-colors">
                                        {{ __('knowledge.read_more') }}
                                        <i data-lucide="arrow-right" class="w-4 h-4 rtl:rotate-180"></i>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <x-footer />

    <script>
        lucide.createIcons();
        
        // Initialize syntax highlighting
        hljs.highlightAll();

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
