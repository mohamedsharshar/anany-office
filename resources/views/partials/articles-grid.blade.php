@if($articles->count() > 0)
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
    @foreach($articles as $index => $article)
    @if($article->is_downloadable && $article->type == 'guide')
    <!-- Downloadable Guide Card -->
    <article class="bg-primary-900 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group flex flex-col h-full items-center justify-center text-center p-10 reveal-on-scroll relative overflow-hidden" style="transition-delay: {{ ($index % 3) * 100 }}ms;">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/diagmonds-light.png')] opacity-10"></div>
        <div class="relative z-10">
            <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center mb-6 mx-auto group-hover:bg-white/20 transition-colors">
                <i data-lucide="download" class="w-8 h-8 text-white"></i>
            </div>
            <span class="inline-block px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full mb-4">
                {{ $article->type_label }}
            </span>
            <h3 class="text-xl font-bold text-white mb-4 line-clamp-2">
                {{ $article->title }}
            </h3>
            @if($article->excerpt)
            <p class="text-white/70 text-sm mb-6 line-clamp-2">{{ $article->excerpt }}</p>
            @endif
            <div class="flex flex-col gap-3">
                <a href="{{ route('knowledge-center.download', $article->slug) }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white text-primary-900 font-bold rounded-lg hover:bg-primary-50 transition-colors">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    {{ app()->getLocale() == 'ar' ? 'تحميل الدليل' : 'Download Guide' }}
                </a>
                <span class="text-white/50 text-xs">
                    <i data-lucide="download" class="w-3 h-3 inline"></i>
                    {{ number_format($article->download_count) }} {{ app()->getLocale() == 'ar' ? 'تحميل' : 'downloads' }}
                </span>
            </div>
        </div>
    </article>
    @else
    <!-- Regular Article Card -->
    <article class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group flex flex-col h-full reveal-on-scroll" style="transition-delay: {{ ($index % 3) * 100 }}ms;">
        <a href="{{ route('knowledge-center.show', $article->slug) }}" class="block relative overflow-hidden h-48 rounded-t-xl">
            <div class="absolute top-4 {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} z-10 {{ $article->type_color }} text-white text-xs font-bold px-3 py-1 rounded-lg">
                {{ $article->type_label }}
            </div>
            @if($article->is_downloadable)
            <div class="absolute top-4 {{ app()->getLocale() == 'ar' ? 'left-4' : 'right-4' }} z-10 bg-white/90 text-primary-600 text-xs font-bold px-2 py-1 rounded-lg flex items-center gap-1">
                <i data-lucide="download" class="w-3 h-3"></i>
            </div>
            @endif
            <img src="{{ $article->image_url }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" alt="{{ $article->title }}">
        </a>
        <div class="p-6 flex-1 flex flex-col">
            <div class="mb-3 text-xs text-secondary-400 font-medium flex items-center gap-4">
                <span class="flex items-center gap-1">
                    <i data-lucide="calendar" class="w-3 h-3"></i>
                    {{ $article->published_at ? $article->published_at->format('Y/m/d') : $article->created_at->format('Y/m/d') }}
                </span>
                <span class="flex items-center gap-1">
                    <i data-lucide="eye" class="w-3 h-3"></i>
                    {{ number_format($article->views_count) }}
                </span>
            </div>
            <a href="{{ route('knowledge-center.show', $article->slug) }}">
                <h3 class="text-lg font-bold text-secondary-900 mb-3 group-hover:text-primary-700 transition-colors leading-snug line-clamp-2">
                    {{ $article->title }}
                </h3>
            </a>
            @if($article->excerpt)
            <p class="text-secondary-600 text-sm leading-relaxed mb-4 flex-1 line-clamp-3">
                {{ $article->excerpt }}
            </p>
            @endif
            <div class="flex items-center justify-between mt-auto pt-4 border-t border-secondary-100">
                <a href="{{ route('knowledge-center.show', $article->slug) }}" class="inline-flex items-center gap-2 text-primary-600 font-bold hover:text-primary-800 transition-colors text-sm">
                    {{ __('knowledge.read_more') }}
                    <i data-lucide="arrow-right" class="w-4 h-4 rtl:rotate-180"></i>
                </a>
                @if($article->is_downloadable)
                <a href="{{ route('knowledge-center.download', $article->slug) }}" class="inline-flex items-center gap-1 text-secondary-500 hover:text-primary-600 transition-colors text-sm" title="{{ app()->getLocale() == 'ar' ? 'تحميل' : 'Download' }}">
                    <i data-lucide="download" class="w-4 h-4"></i>
                </a>
                @endif
            </div>
        </div>
    </article>
    @endif
    @endforeach
</div>

<!-- Pagination -->
@if($articles->hasPages())
<div class="mt-12 flex justify-center">
    {{ $articles->links() }}
</div>
@endif
@else
<!-- Empty State -->
<div class="text-center py-16">
    <div class="w-20 h-20 bg-secondary-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <i data-lucide="file-text" class="w-10 h-10 text-secondary-400"></i>
    </div>
    <h3 class="text-xl font-bold text-secondary-900 mb-2">
        {{ app()->getLocale() == 'ar' ? 'لا توجد مقالات' : 'No articles found' }}
    </h3>
    <p class="text-secondary-600 mb-6">
        {{ app()->getLocale() == 'ar' ? 'لم نتمكن من العثور على مقالات تطابق بحثك' : 'We couldn\'t find any articles matching your search' }}
    </p>
</div>
@endif
