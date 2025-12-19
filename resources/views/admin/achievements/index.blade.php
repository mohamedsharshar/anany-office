@extends('admin.layout')

@section('header')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.achievements') }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ __('admin.achievements_desc') }}</p>
        </div>
        <a href="{{ route('admin.achievements.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            {{ __('admin.add_achievement') }}
        </a>
    </div>
@endsection

@section('content')
<div x-data="achievementsPage()">
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        {{ session('success') }}
    </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" action="{{ route('admin.achievements.index') }}" class="flex flex-col md:flex-row gap-4 items-center">
            <div class="flex-1 w-full">
                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="{{ __('admin.search') }}..." 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="w-full md:w-48">
                <select name="industry" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">{{ __('admin.all_services') }}</option>
                    @foreach($industries as $industry)
                        <option value="{{ $industry->id }}" {{ request('industry') == $industry->id ? 'selected' : '' }}>
                            {{ $industry->name_ar }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="w-full md:w-48">
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">{{ __('admin.all_statuses') }}</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>{{ __('admin.published') }}</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>{{ __('admin.draft') }}</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="p-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </button>
                @if(request('search') || request('status') || request('industry'))
                <a href="{{ route('admin.achievements.index') }}" class="p-2.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Achievements Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($achievements as $achievement)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
            <!-- Image -->
            <div class="relative h-48 bg-gray-100">
                @if($achievement->image)
                <img src="{{ asset('storage/' . $achievement->image) }}" alt="" class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-500 to-blue-700">
                    <i data-lucide="trophy" class="w-16 h-16 text-white/50"></i>
                </div>
                @endif
                
                <!-- Badges -->
                <div class="absolute top-3 {{ app()->getLocale() == 'ar' ? 'right-3' : 'left-3' }} flex gap-2">
                    @if($achievement->is_featured)
                    <span class="px-2 py-1 bg-amber-500 text-white text-xs rounded-full font-medium">
                        {{ __('admin.featured') }}
                    </span>
                    @endif
                    <span class="px-2 py-1 {{ $achievement->is_published ? 'bg-green-500' : 'bg-gray-500' }} text-white text-xs rounded-full font-medium">
                        {{ $achievement->is_published ? __('admin.published') : __('admin.draft') }}
                    </span>
                </div>
            </div>

            <!-- Content -->
            <div class="p-4">
                <h3 class="font-bold text-gray-800 mb-1 line-clamp-1">{{ $achievement->title_ar }}</h3>
                <p class="text-sm text-gray-500 mb-2 line-clamp-1">{{ $achievement->title_en }}</p>
                
                @if($achievement->client_name)
                <p class="text-sm text-blue-600 mb-2">
                    <i data-lucide="building" class="w-4 h-4 inline"></i>
                    {{ $achievement->client_name }}
                </p>
                @endif

                @if($achievement->industry)
                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">
                    {{ $achievement->industry->name_ar }}
                </span>
                @endif
            </div>

            <!-- Actions -->
            <div class="px-4 py-3 bg-gray-50 border-t flex items-center justify-between">
                <div class="flex items-center gap-1">
                    <button onclick="togglePublish({{ $achievement->id }}, this)" 
                        class="p-2 {{ $achievement->is_published ? 'text-green-600 hover:bg-green-50' : 'text-gray-400 hover:bg-gray-100' }} rounded-lg transition-colors"
                        title="{{ $achievement->is_published ? __('admin.published') : __('admin.draft') }}">
                        <i data-lucide="{{ $achievement->is_published ? 'eye' : 'eye-off' }}" class="w-4 h-4"></i>
                    </button>
                    <button onclick="toggleFeatured({{ $achievement->id }}, this)" 
                        class="p-2 {{ $achievement->is_featured ? 'text-amber-500 hover:bg-amber-50' : 'text-gray-400 hover:bg-gray-100' }} rounded-lg transition-colors"
                        title="{{ __('admin.featured') }}">
                        <i data-lucide="star" class="w-4 h-4 {{ $achievement->is_featured ? 'fill-current' : '' }}"></i>
                    </button>
                </div>
                <div class="flex items-center gap-1">
                    <a href="{{ route('admin.achievements.edit', $achievement) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
                        <i data-lucide="edit" class="w-4 h-4"></i>
                    </a>
                    <button @click="openDeleteModal({{ $achievement->id }}, '{{ $achievement->title_ar }}')" class="p-2 text-red-600 hover:bg-red-50 rounded-lg">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <i data-lucide="trophy" class="w-16 h-16 mx-auto mb-4 text-gray-300"></i>
                <p class="text-gray-500">{{ __('admin.no_achievements') }}</p>
                <a href="{{ route('admin.achievements.create') }}" class="inline-flex items-center gap-2 mt-4 text-blue-600 hover:underline">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    {{ __('admin.add_achievement') }}
                </a>
            </div>
        </div>
        @endforelse
    </div>

    @if($achievements->hasPages())
    <div class="mt-6">
        {{ $achievements->withQueryString()->links() }}
    </div>
    @endif

    <!-- Delete Modal -->
    <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[200] overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-900/60" @click="showDeleteModal = false"></div>
            <div class="relative w-full max-w-md p-6 bg-white rounded-2xl shadow-2xl">
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 rounded-full bg-red-100">
                    <i data-lucide="alert-triangle" class="w-8 h-8 text-red-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 text-center mb-2">{{ __('admin.delete') }}</h3>
                <p class="text-gray-600 text-center mb-2">{{ __('admin.confirm_delete_achievement') }}</p>
                <p class="text-gray-800 font-semibold text-center mb-6" x-text="deleteName"></p>
                <div class="flex items-center justify-center gap-3">
                    <button @click="showDeleteModal = false" class="px-5 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl font-medium">
                        {{ __('admin.cancel') }}
                    </button>
                    <form :action="`{{ url('admin/achievements') }}/${deleteId}`" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-5 py-2.5 text-white bg-red-600 hover:bg-red-700 rounded-xl font-medium">
                            {{ __('admin.delete') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function achievementsPage() {
        return {
            showDeleteModal: false,
            deleteId: null,
            deleteName: '',
            openDeleteModal(id, name) {
                this.deleteId = id;
                this.deleteName = name;
                this.showDeleteModal = true;
            }
        }
    }

    function togglePublish(id, btn) {
        fetch(`{{ url('admin/achievements') }}/${id}/toggle-publish`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const icon = btn.querySelector('i');
                if (data.is_published) {
                    btn.classList.remove('text-gray-400', 'hover:bg-gray-100');
                    btn.classList.add('text-green-600', 'hover:bg-green-50');
                    icon.setAttribute('data-lucide', 'eye');
                } else {
                    btn.classList.remove('text-green-600', 'hover:bg-green-50');
                    btn.classList.add('text-gray-400', 'hover:bg-gray-100');
                    icon.setAttribute('data-lucide', 'eye-off');
                }
                lucide.createIcons();
                if (window.adminApp) window.adminApp.showToast(data.message, 'success');
            }
        });
    }

    function toggleFeatured(id, btn) {
        fetch(`{{ url('admin/achievements') }}/${id}/toggle-featured`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const icon = btn.querySelector('i');
                if (data.is_featured) {
                    btn.classList.remove('text-gray-400', 'hover:bg-gray-100');
                    btn.classList.add('text-amber-500', 'hover:bg-amber-50');
                    icon.classList.add('fill-current');
                } else {
                    btn.classList.remove('text-amber-500', 'hover:bg-amber-50');
                    btn.classList.add('text-gray-400', 'hover:bg-gray-100');
                    icon.classList.remove('fill-current');
                }
                if (window.adminApp) window.adminApp.showToast(data.message, 'success');
            }
        });
    }
</script>
@endpush
@endsection
