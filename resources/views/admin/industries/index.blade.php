@extends('admin.layout')

@section('header')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.industries') }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ __('admin.industries_desc') }}</p>
        </div>
        <a href="{{ route('admin.industries.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            {{ __('admin.add_industry') }}
        </a>
    </div>
@endsection

@section('content')
<div x-data="industriesPage()">
    <!-- Success Message -->
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        {{ session('success') }}
    </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" action="{{ route('admin.industries.index') }}" class="flex flex-col md:flex-row gap-4 items-center">
            <div class="flex-1 w-full">
                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="{{ __('admin.search') }}..." 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="w-full md:w-48">
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">{{ __('admin.all_statuses') }}</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('admin.active') }}</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>{{ __('admin.inactive') }}</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="p-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </button>
                @if(request('search') || request('status'))
                <a href="{{ route('admin.industries.index') }}" class="p-2.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Industries Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase">{{ __('admin.name') }}</th>
                        <th class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase">{{ __('admin.icon') }}</th>
                        <th class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase">{{ __('admin.status') }}</th>
                        <th class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase">{{ __('admin.order') }}</th>
                        <th class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase">{{ __('admin.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($industries as $industry)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $industry->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($industry->image)
                                <img src="{{ asset('storage/' . $industry->image) }}" alt="" class="w-10 h-10 rounded-lg object-cover {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}">
                                @else
                                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}">
                                    <i data-lucide="building-2" class="w-5 h-5 text-blue-600"></i>
                                </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $industry->name_ar }}</div>
                                    <div class="text-sm text-gray-500">{{ $industry->name_en }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($industry->icon)
                            <div class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center">
                                <i data-lucide="{{ $industry->icon }}" class="w-4 h-4 text-gray-600"></i>
                            </div>
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button onclick="toggleActive({{ $industry->id }}, this)" 
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium cursor-pointer transition-colors
                                    {{ $industry->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200' }}">
                                {{ $industry->is_active ? __('admin.active') : __('admin.inactive') }}
                            </button>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $industry->order }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.industries.edit', $industry) }}" class="text-blue-600 hover:text-blue-900 p-1" title="{{ __('admin.edit') }}">
                                    <i data-lucide="edit" class="w-4 h-4"></i>
                                </a>
                                <button type="button" @click="openDeleteModal({{ $industry->id }}, '{{ $industry->name_ar }}')"
                                    class="text-red-600 hover:text-red-900 p-1" title="{{ __('admin.delete') }}">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i data-lucide="building-2" class="w-12 h-12 mx-auto mb-4 text-gray-300"></i>
                            <p>{{ __('admin.no_industries') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($industries->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $industries->withQueryString()->links() }}
        </div>
        @endif
    </div>

    <!-- Delete Modal -->
    <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[200] overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-900/60" @click="showDeleteModal = false"></div>
            <div class="relative w-full max-w-md p-6 bg-white rounded-2xl shadow-2xl">
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 rounded-full bg-red-100">
                    <i data-lucide="alert-triangle" class="w-8 h-8 text-red-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 text-center mb-2">{{ __('admin.delete') }}</h3>
                <p class="text-gray-600 text-center mb-2">{{ __('admin.confirm_delete_industry') }}</p>
                <p class="text-gray-800 font-semibold text-center mb-6" x-text="deleteName"></p>
                <div class="flex items-center justify-center gap-3">
                    <button @click="showDeleteModal = false" class="px-5 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl font-medium">
                        {{ __('admin.cancel') }}
                    </button>
                    <form :action="`{{ url('admin/industries') }}/${deleteId}`" method="POST">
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
    function industriesPage() {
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

    function toggleActive(id, btn) {
        fetch(`{{ url('admin/industries') }}/${id}/toggle-active`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if (data.is_active) {
                    btn.classList.remove('bg-red-100', 'text-red-800', 'hover:bg-red-200');
                    btn.classList.add('bg-green-100', 'text-green-800', 'hover:bg-green-200');
                    btn.textContent = '{{ __('admin.active') }}';
                } else {
                    btn.classList.remove('bg-green-100', 'text-green-800', 'hover:bg-green-200');
                    btn.classList.add('bg-red-100', 'text-red-800', 'hover:bg-red-200');
                    btn.textContent = '{{ __('admin.inactive') }}';
                }
                if (window.adminApp) window.adminApp.showToast(data.message, 'success');
            }
        });
    }
</script>
@endpush
@endsection
