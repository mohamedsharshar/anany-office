@extends('admin.layout')

@section('header')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.manage_services') }}</h2>
        <p class="text-gray-600 text-sm mt-1">{{ __('admin.services_description') }}</p>
    </div>
    <a href="{{ route('admin.services.create') }}" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg font-medium transition-all shadow-sm hover:shadow-md">
        <i data-lucide="plus" class="w-5 h-5"></i>
        {{ __('admin.add_new_service') }}
    </a>
</div>
@endsection

@section('content')
<!-- Success/Error Messages -->
@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
    <i data-lucide="check-circle" class="w-5 h-5"></i>
    {{ session('success') }}
    <button @click="show = false" class="mr-auto"><i data-lucide="x" class="w-4 h-4"></i></button>
</div>
@endif

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" action="{{ route('admin.services.index') }}" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <div class="relative">
                <i data-lucide="search" class="w-5 h-5 absolute right-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('admin.search_services') }}" class="w-full pr-10 pl-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
            </div>
        </div>
        <div class="flex gap-3">
            <select name="status" class="px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white min-w-[140px]">
                <option value="">{{ __('admin.all_status') }}</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('admin.active') }}</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>{{ __('admin.inactive') }}</option>
            </select>
            <select name="featured" class="px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white min-w-[140px]">
                <option value="">{{ __('admin.all_services') }}</option>
                <option value="yes" {{ request('featured') == 'yes' ? 'selected' : '' }}>{{ __('admin.featured_only') }}</option>
            </select>
            <button type="submit" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-all flex items-center gap-2">
                <i data-lucide="filter" class="w-4 h-4"></i>
                {{ __('admin.filter') }}
            </button>
            @if(request()->hasAny(['search', 'status', 'featured']))
            <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg font-medium transition-all flex items-center gap-2">
                <i data-lucide="x" class="w-4 h-4"></i>
                {{ __('admin.clear') }}
            </a>
            @endif
        </div>
    </form>
</div>

<!-- Services Grid -->
@if($services->count() > 0)
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
    @foreach($services as $service)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300 group" data-service-id="{{ $service->id }}">
        <!-- Image -->
        <div class="relative h-48 bg-gradient-to-br from-blue-50 to-blue-100 overflow-hidden">
            @if($service->featured_image)
            <img src="{{ asset('storage/' . $service->featured_image) }}" alt="{{ $service->name_ar }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            @else
            <div class="w-full h-full flex items-center justify-center">
                <i data-lucide="{{ $service->icon ?: 'briefcase' }}" class="w-16 h-16 text-blue-300"></i>
            </div>
            @endif
            
            <!-- Status Badges -->
            <div class="absolute top-3 right-3 flex gap-2">
                @if($service->is_featured)
                <span class="px-2.5 py-1 bg-yellow-500 text-white text-xs font-medium rounded-full flex items-center gap-1">
                    <i data-lucide="star" class="w-3 h-3"></i>
                    {{ __('admin.featured') }}
                </span>
                @endif
                <span class="px-2.5 py-1 {{ $service->is_active ? 'bg-green-500' : 'bg-red-500' }} text-white text-xs font-medium rounded-full">
                    {{ $service->is_active ? __('admin.active') : __('admin.inactive') }}
                </span>
            </div>
            
            <!-- Order Badge -->
            <div class="absolute bottom-3 left-3">
                <span class="px-2 py-1 bg-black/50 text-white text-xs rounded backdrop-blur-sm">
                    #{{ $service->order }}
                </span>
            </div>
        </div>
        
        <!-- Content -->
        <div class="p-5">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                    <h3 class="font-bold text-gray-900 text-lg mb-1 line-clamp-1">{{ $service->name_ar }}</h3>
                    @if($service->name_en)
                    <p class="text-gray-500 text-sm">{{ $service->name_en }}</p>
                    @endif
                </div>
                @if($service->icon)
                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0 mr-3">
                    <i data-lucide="{{ $service->icon }}" class="w-5 h-5 text-blue-600"></i>
                </div>
                @endif
            </div>
            
            @if($service->description_ar)
            <p class="text-gray-600 text-sm line-clamp-2 mb-4">{{ $service->description_ar }}</p>
            @endif
            
            <!-- Actions -->
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <div class="flex items-center gap-2">
                    <!-- Toggle Active -->
                    <button onclick="toggleActive({{ $service->id }})" class="p-2 rounded-lg {{ $service->is_active ? 'bg-green-50 text-green-600 hover:bg-green-100' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} transition-all" title="{{ $service->is_active ? __('admin.deactivate') : __('admin.activate') }}">
                        <i data-lucide="{{ $service->is_active ? 'eye' : 'eye-off' }}" class="w-4 h-4"></i>
                    </button>
                    <!-- Toggle Featured -->
                    <button onclick="toggleFeatured({{ $service->id }})" class="p-2 rounded-lg {{ $service->is_featured ? 'bg-yellow-50 text-yellow-600 hover:bg-yellow-100' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} transition-all" title="{{ $service->is_featured ? __('admin.unfeature') : __('admin.feature') }}">
                        <i data-lucide="star" class="w-4 h-4"></i>
                    </button>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.services.edit', $service) }}" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-all" title="{{ __('admin.edit') }}">
                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                    </a>
                    <button onclick="confirmDelete({{ $service->id }}, '{{ $service->name_ar }}')" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-all" title="{{ __('admin.delete') }}">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
<div class="flex justify-center">
    {{ $services->withQueryString()->links() }}
</div>
@else
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <i data-lucide="briefcase" class="w-10 h-10 text-gray-400"></i>
    </div>
    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('admin.no_services') }}</h3>
    <p class="text-gray-500 mb-6">{{ __('admin.no_services_desc') }}</p>
    <a href="{{ route('admin.services.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg font-medium transition-all">
        <i data-lucide="plus" class="w-5 h-5"></i>
        {{ __('admin.add_first_service') }}
    </a>
</div>
@endif

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden" x-data="{ open: false }">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="alert-triangle" class="w-8 h-8 text-red-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('admin.confirm_delete') }}</h3>
                <p class="text-gray-500 mb-2">{{ __('admin.delete_service_confirm') }}</p>
                <p class="font-bold text-gray-900 mb-6" id="deleteServiceName"></p>
            </div>
            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-all">
                    {{ __('admin.cancel') }}
                </button>
                <form id="deleteForm" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-all">
                        {{ __('admin.delete') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleActive(id) {
    fetch(`/admin/services/${id}/toggle-active`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function toggleFeatured(id) {
    fetch(`/admin/services/${id}/toggle-featured`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function confirmDelete(id, name) {
    document.getElementById('deleteServiceName').textContent = name;
    document.getElementById('deleteForm').action = `/admin/services/${id}`;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>
@endpush
