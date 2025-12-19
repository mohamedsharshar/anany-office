@extends('admin.layout')

@section('title', __('admin.knowledge_center'))

@section('header')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">{{ __('admin.knowledge_center') }}</h1>
        <p class="text-gray-600 mt-1">{{ __('admin.knowledge_center_desc') }}</p>
    </div>
    <a href="{{ route('admin.knowledge-center.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
        <i data-lucide="plus" class="w-5 h-5"></i>
        {{ __('admin.add_new_content') }}
    </a>
</div>
@endsection

@section('content')
<!-- Filters -->
<div class="bg-white rounded-lg shadow mb-6 p-4">
    <form method="GET" class="flex flex-col md:flex-row gap-4">
        <!-- Search -->
        <div class="flex-1">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('admin.search_by_title') }}" class="w-full {{ app()->getLocale() == 'ar' ? 'pr-10 pl-4' : 'pl-10 pr-4' }} py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <i data-lucide="search" class="w-5 h-5 text-gray-400 absolute {{ app()->getLocale() == 'ar' ? 'right-3' : 'left-3' }} top-1/2 -translate-y-1/2"></i>
            </div>
        </div>
        
        <!-- Type Filter -->
        <select name="type" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <option value="">{{ __('admin.all_types') }}</option>
            @foreach($types as $key => $type)
                <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>{{ $type[app()->getLocale()] ?? $type['ar'] }}</option>
            @endforeach
        </select>
        
        <!-- Status Filter -->
        <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <option value="">{{ __('admin.all_statuses') }}</option>
            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>{{ __('admin.published') }}</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>{{ __('admin.draft') }}</option>
        </select>
        
        <button type="submit" class="px-6 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition-colors">
            {{ __('admin.filter') }}
        </button>
        
        @if(request()->hasAny(['search', 'type', 'status']))
            <a href="{{ route('admin.knowledge-center.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                {{ __('admin.reset') }}
            </a>
        @endif
    </form>
</div>

<!-- Success Message -->
@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
    <i data-lucide="check-circle" class="w-5 h-5"></i>
    {{ session('success') }}
</div>
@endif

<!-- Articles Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }} text-sm font-semibold text-gray-900">{{ __('admin.content') }}</th>
                    <th class="px-6 py-4 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }} text-sm font-semibold text-gray-900">{{ __('admin.type') }}</th>
                    <th class="px-6 py-4 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }} text-sm font-semibold text-gray-900">{{ __('admin.status') }}</th>
                    <th class="px-6 py-4 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }} text-sm font-semibold text-gray-900">{{ __('admin.views') }}</th>
                    <th class="px-6 py-4 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }} text-sm font-semibold text-gray-900">{{ __('admin.downloads') }}</th>
                    <th class="px-6 py-4 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }} text-sm font-semibold text-gray-900">{{ __('admin.date') }}</th>
                    <th class="px-6 py-4 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }} text-sm font-semibold text-gray-900">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($articles as $article)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            @if($article->featured_image)
                                <img src="{{ asset('storage/' . $article->featured_image) }}" alt="" class="w-16 h-12 object-cover rounded-lg">
                            @else
                                <div class="w-16 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <i data-lucide="image" class="w-6 h-6 text-gray-400"></i>
                                </div>
                            @endif
                            <div>
                                <h3 class="font-semibold text-gray-900 line-clamp-1">{{ app()->getLocale() == 'ar' ? $article->title_ar : ($article->title_en ?: $article->title_ar) }}</h3>
                                @if($article->title_en && app()->getLocale() == 'ar')
                                    <p class="text-sm text-gray-500 line-clamp-1">{{ $article->title_en }}</p>
                                @elseif($article->title_ar && app()->getLocale() == 'en')
                                    <p class="text-sm text-gray-500 line-clamp-1">{{ $article->title_ar }}</p>
                                @endif
                                @if($article->is_featured)
                                    <span class="inline-flex items-center gap-1 text-xs text-yellow-600 mt-1">
                                        <i data-lucide="star" class="w-3 h-3 fill-current"></i> {{ __('admin.featured') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-3 py-1 text-xs font-medium rounded-full {{ $article->type_color }} text-white">
                            {{ $article->type_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <button onclick="togglePublish({{ $article->id }})" class="publish-btn-{{ $article->id }} inline-flex items-center gap-1 px-3 py-1 text-xs font-medium rounded-full transition-colors {{ $article->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            <i data-lucide="{{ $article->is_published ? 'check-circle' : 'circle' }}" class="w-3 h-3"></i>
                            {{ $article->is_published ? __('admin.published') : __('admin.draft') }}
                        </button>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        <div class="flex items-center gap-1">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                            {{ number_format($article->views_count) }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        @if($article->is_downloadable)
                            <div class="flex items-center gap-1 text-blue-600">
                                <i data-lucide="download" class="w-4 h-4"></i>
                                {{ number_format($article->download_count) }}
                            </div>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-600 text-sm">
                        {{ $article->created_at->format('Y/m/d') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <button onclick="toggleFeatured({{ $article->id }})" class="featured-btn-{{ $article->id }} p-2 rounded-lg transition-colors {{ $article->is_featured ? 'text-yellow-500 bg-yellow-50' : 'text-gray-400 hover:bg-gray-100' }}" title="{{ __('admin.featured') }}">
                                <i data-lucide="star" class="w-4 h-4 {{ $article->is_featured ? 'fill-current' : '' }}"></i>
                            </button>
                            <a href="{{ route('admin.knowledge-center.edit', $article) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="{{ __('admin.edit') }}">
                                <i data-lucide="edit" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.knowledge-center.destroy', $article) }}" method="POST" class="inline"
                                data-confirm="{{ __('admin.confirm_delete_content') }}"
                                data-confirm-title="{{ __('admin.delete_content') }}"
                                data-confirm-btn="{{ __('admin.delete') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="{{ __('admin.delete') }}">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        <i data-lucide="file-text" class="w-12 h-12 mx-auto mb-4 text-gray-300"></i>
                        <p>{{ __('admin.no_content') }}</p>
                        <a href="{{ route('admin.knowledge-center.create') }}" class="inline-flex items-center gap-2 mt-4 text-blue-600 hover:text-blue-700">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            {{ __('admin.add_new_content') }}
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($articles->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $articles->links() }}
    </div>
    @endif
</div>

@push('scripts')
<script>
function togglePublish(id) {
    fetch(`/admin/knowledge-center/${id}/toggle-publish`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function toggleFeatured(id) {
    fetch(`/admin/knowledge-center/${id}/toggle-featured`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endpush
@endsection
