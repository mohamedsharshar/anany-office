@extends('admin.layout')

@section('header')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.faqs') }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ __('admin.faqs_desc') }}</p>
        </div>
        <a href="{{ route('admin.faqs.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            {{ __('admin.add_faq') }}
        </a>
    </div>
@endsection

@section('content')
<div x-data="faqsPage()">
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        {{ session('success') }}
    </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" action="{{ route('admin.faqs.index') }}" class="flex flex-col md:flex-row gap-4 items-center">
            <div class="flex-1 w-full">
                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="{{ __('admin.search_faqs') }}..." 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="w-full md:w-48">
                <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">{{ __('admin.all_categories') }}</option>
                    @foreach($categories as $key => $cat)
                        <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>
                            {{ app()->getLocale() == 'ar' ? $cat['ar'] : $cat['en'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="w-full md:w-48">
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">{{ __('admin.all_statuses') }}</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('admin.active') }}</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>{{ __('admin.inactive') }}</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="p-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </button>
                @if(request('search') || request('status') || request('category'))
                <a href="{{ route('admin.faqs.index') }}" class="p-2.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- FAQs Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.order') }}</th>
                        <th class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.question') }}</th>
                        <th class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.category') }}</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.status') }}</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($faqs as $faq)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-gray-900">{{ $faq->order }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900 line-clamp-1">{{ $faq->question_ar }}</div>
                            <div class="text-sm text-gray-500 line-clamp-1">{{ $faq->question_en }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($faq->category_id && isset($categories[$faq->category_id]))
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i data-lucide="{{ $categories[$faq->category_id]['icon'] }}" class="w-3 h-3"></i>
                                    {{ app()->getLocale() == 'ar' ? $categories[$faq->category_id]['ar'] : $categories[$faq->category_id]['en'] }}
                                </span>
                            @else
                                <span class="text-gray-400 text-sm">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <button onclick="toggleActive({{ $faq->id }}, this)" 
                                class="px-3 py-1 rounded-full text-xs font-medium {{ $faq->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $faq->is_active ? __('admin.active') : __('admin.inactive') }}
                            </button>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.faqs.edit', $faq) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
                                    <i data-lucide="edit" class="w-4 h-4"></i>
                                </a>
                                <button @click="openDeleteModal({{ $faq->id }}, '{{ addslashes($faq->question_ar) }}')" class="p-2 text-red-600 hover:bg-red-50 rounded-lg">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <i data-lucide="help-circle" class="w-12 h-12 mx-auto mb-4 text-gray-300"></i>
                            <p class="text-gray-500">{{ __('admin.no_faqs') }}</p>
                            <a href="{{ route('admin.faqs.create') }}" class="inline-flex items-center gap-2 mt-4 text-blue-600 hover:underline">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                {{ __('admin.add_faq') }}
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($faqs->hasPages())
    <div class="mt-6">
        {{ $faqs->withQueryString()->links() }}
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
                <p class="text-gray-600 text-center mb-2">{{ __('admin.confirm_delete_faq') }}</p>
                <p class="text-gray-800 font-semibold text-center mb-6 line-clamp-2" x-text="deleteName"></p>
                <div class="flex items-center justify-center gap-3">
                    <button @click="showDeleteModal = false" class="px-5 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl font-medium">
                        {{ __('admin.cancel') }}
                    </button>
                    <form :action="`{{ url('admin/faqs') }}/${deleteId}`" method="POST">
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
    function faqsPage() {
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
        fetch(`{{ url('admin/faqs') }}/${id}/toggle-active`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if (data.is_active) {
                    btn.classList.remove('bg-gray-100', 'text-gray-800');
                    btn.classList.add('bg-green-100', 'text-green-800');
                    btn.textContent = '{{ __("admin.active") }}';
                } else {
                    btn.classList.remove('bg-green-100', 'text-green-800');
                    btn.classList.add('bg-gray-100', 'text-gray-800');
                    btn.textContent = '{{ __("admin.inactive") }}';
                }
                if (window.adminApp) window.adminApp.showToast(data.message, 'success');
            }
        });
    }
</script>
@endpush
@endsection
