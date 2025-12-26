@extends('admin.layout')

@section('title', __('admin.messages'))

@section('header')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.messages') }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ __('admin.manage_messages_desc') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="markAllAsRead(this)" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg flex items-center gap-2 transition-colors">
                <i data-lucide="check-check" class="w-4 h-4"></i>
                {{ __('admin.mark_all_read') }}
            </button>
        </div>
    </div>
@endsection

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">{{ __('admin.total_messages') }}</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total'] }}</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="mail" class="w-7 h-7 text-blue-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">{{ __('admin.unread_messages') }}</p>
                    <p class="text-3xl font-bold text-red-600">{{ $stats['unread'] }}</p>
                </div>
                <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="mail-warning" class="w-7 h-7 text-red-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">{{ __('admin.contact_messages') }}</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $stats['contacts'] }}</p>
                </div>
                <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="message-square" class="w-7 h-7 text-purple-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">{{ __('admin.quote_requests') }}</p>
                    <p class="text-3xl font-bold text-green-600">{{ $stats['quotes'] }}</p>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="file-text" class="w-7 h-7 text-green-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">{{ __('admin.investment_requests') }}</p>
                    <p class="text-3xl font-bold text-amber-600">{{ $stats['investments'] }}</p>
                </div>
                <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-7 h-7 text-amber-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" action="{{ route('admin.messages.index') }}" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                        <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" 
                        placeholder="{{ __('admin.search_messages') }}" 
                        class="w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            <div class="w-full md:w-48">
                <select name="type" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="all" {{ $type == 'all' ? 'selected' : '' }}>{{ __('admin.all_types') }}</option>
                    <option value="contact" {{ $type == 'contact' ? 'selected' : '' }}>{{ __('admin.contact_messages') }}</option>
                    <option value="quote" {{ $type == 'quote' ? 'selected' : '' }}>{{ __('admin.quote_requests') }}</option>
                    <option value="investment" {{ $type == 'investment' ? 'selected' : '' }}>{{ __('admin.investment_requests') }}</option>
                </select>
            </div>
            <div class="w-full md:w-48">
                <select name="status" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="all" {{ $status == 'all' ? 'selected' : '' }}>{{ __('admin.all_statuses') }}</option>
                    <option value="unread" {{ $status == 'unread' ? 'selected' : '' }}>{{ __('admin.unread') }}</option>
                    <option value="read" {{ $status == 'read' ? 'selected' : '' }}>{{ __('admin.read') }}</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-colors">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </button>
                <a href="{{ route('admin.messages.index') }}" class="px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Messages List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @if($messages->count() > 0)
        <div class="divide-y divide-gray-100">
            @foreach($messages as $message)
            <div class="p-5 transition-all duration-200 {{ !$message->is_read ? 'bg-gradient-to-r from-blue-50 to-indigo-50 border-r-4 border-blue-500 hover:from-blue-100 hover:to-indigo-100' : 'hover:bg-gray-50' }}">
                <div class="flex items-start gap-4">
                    <!-- Avatar -->
                    <div class="flex-shrink-0 relative">
                        @php
                            $avatarColors = [
                                'contact' => 'bg-purple-100 text-purple-600',
                                'quote' => 'bg-green-100 text-green-600',
                                'investment' => 'bg-amber-100 text-amber-600',
                            ];
                        @endphp
                        <div class="w-12 h-12 rounded-full {{ $avatarColors[$message->message_type] ?? 'bg-gray-100 text-gray-600' }} flex items-center justify-center font-bold text-lg shadow-sm">
                            {{ mb_substr($message->name, 0, 1) }}
                        </div>
                        @if(!$message->is_read)
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-blue-500 rounded-full border-2 border-white animate-pulse"></span>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 mb-1 flex-wrap">
                            <h4 class="text-gray-900 {{ !$message->is_read ? 'font-bold text-blue-900' : 'font-semibold' }}">
                                {{ $message->name }}
                            </h4>
                            @php
                                $badgeColors = [
                                    'contact' => 'bg-purple-100 text-purple-700',
                                    'quote' => 'bg-green-100 text-green-700',
                                    'investment' => 'bg-amber-100 text-amber-700',
                                ];
                                $badgeLabels = [
                                    'contact' => __('admin.contact'),
                                    'quote' => __('admin.quote'),
                                    'investment' => __('admin.investment'),
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeColors[$message->message_type] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $badgeLabels[$message->message_type] ?? $message->message_type }}
                            </span>
                            @if(!$message->is_read)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-500 text-white shadow-sm">
                                <span class="w-1.5 h-1.5 bg-white rounded-full {{ app()->getLocale() == 'ar' ? 'ml-1.5' : 'mr-1.5' }} animate-pulse"></span>
                                {{ __('admin.new') }}
                            </span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-500 mb-2">{{ $message->email }} @if($message->phone) • {{ $message->phone }} @endif</p>
                        @if($message->subject)
                        <p class="text-sm font-medium text-gray-700 mb-1">{{ $message->subject }}</p>
                        @endif
                        @if($message->company)
                        <p class="text-sm text-blue-600 mb-1">
                            <i data-lucide="building" class="w-4 h-4 inline"></i>
                            {{ $message->company }}
                        </p>
                        @endif
                        @if($message->service_type ?? $message->service_interested_in)
                        <p class="text-sm text-blue-600 mb-1">
                            <i data-lucide="briefcase" class="w-4 h-4 inline"></i>
                            {{ $message->service_type ?? $message->service_interested_in }}
                        </p>
                        @endif
                        @if($message->message_type == 'quote' && $message->file_path)
                        <p class="text-sm text-green-600 mb-1">
                            <i data-lucide="paperclip" class="w-4 h-4 inline"></i>
                            {{ __('admin.has_attachment') }}
                        </p>
                        @endif
                        @if($message->message)
                        <p class="text-gray-600 text-sm line-clamp-2">{{ Str::limit($message->message, 150) }}</p>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="flex-shrink-0 flex flex-col items-end gap-2">
                        <span class="text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</span>
                        <div class="flex items-center gap-1">
                            <button onclick="toggleRead('{{ $message->message_type }}', {{ $message->id }}, this)" 
                                class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                title="{{ $message->is_read ? __('admin.mark_unread') : __('admin.mark_read') }}">
                                <i data-lucide="{{ $message->is_read ? 'mail' : 'mail-open' }}" class="w-5 h-5"></i>
                            </button>
                            <a href="{{ route('admin.messages.show', ['type' => $message->message_type, 'id' => $message->id]) }}" 
                                class="p-2 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                title="{{ __('admin.view') }}">
                                <i data-lucide="eye" class="w-5 h-5"></i>
                            </a>
                            <form action="{{ route('admin.messages.destroy', ['type' => $message->message_type, 'id' => $message->id]) }}" method="POST" class="inline"
                                data-confirm="{{ __('admin.confirm_delete_message') }}"
                                data-confirm-title="{{ __('admin.delete_message') }}"
                                data-confirm-btn="{{ __('admin.delete') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                    title="{{ __('admin.delete') }}">
                                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="p-12 text-center">
            <div class="w-20 h-20 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                <i data-lucide="inbox" class="w-10 h-10 text-gray-400"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ __('admin.no_messages') }}</h3>
            <p class="text-gray-500">{{ __('admin.no_messages_received') }}</p>
        </div>
        @endif
    </div>

    @if($messages->hasPages())
    <div class="mt-6">
        {{ $messages->withQueryString()->links() }}
    </div>
    @endif

    @push('scripts')
    <script>
        // Helper to show toast
        function showToast(message, type = 'success') {
            if (window.adminApp) {
                window.adminApp.showToast(message, type);
            }
        }
        
        async function toggleRead(type, id, btn) {
            btn.disabled = true;
            
            try {
                const res = await fetch(`{{ url('admin/messages') }}/${type}/${id}/toggle-read`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await res.json();
                
                if (data.success) {
                    const row = btn.closest('.p-5');
                    const icon = btn.querySelector('i');
                    
                    if (data.is_read) {
                        row.classList.remove('bg-gradient-to-r', 'from-blue-50', 'to-indigo-50', 'border-r-4', 'border-blue-500', 'hover:from-blue-100', 'hover:to-indigo-100');
                        row.classList.add('hover:bg-gray-50');
                        icon.setAttribute('data-lucide', 'mail');
                        row.querySelectorAll('.animate-pulse').forEach(el => el.remove());
                        row.querySelectorAll('.bg-red-500.text-white').forEach(el => el.remove());
                    } else {
                        row.classList.add('bg-gradient-to-r', 'from-blue-50', 'to-indigo-50', 'border-r-4', 'border-blue-500', 'hover:from-blue-100', 'hover:to-indigo-100');
                        row.classList.remove('hover:bg-gray-50');
                        icon.setAttribute('data-lucide', 'mail-open');
                    }
                    lucide.createIcons();
                    showToast(data.message);
                }
            } catch (e) {
                console.error('Toggle read error:', e);
            }
            btn.disabled = false;
        }

        async function markAllAsRead(btn) {
            const originalHTML = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>';
            
            try {
                const res = await fetch('{{ route('admin.messages.mark-all-read') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await res.json();
                
                if (data.success) {
                    document.querySelectorAll('.p-5.bg-gradient-to-r').forEach(row => {
                        row.classList.remove('bg-gradient-to-r', 'from-blue-50', 'to-indigo-50', 'border-r-4', 'border-blue-500', 'hover:from-blue-100', 'hover:to-indigo-100');
                        row.classList.add('hover:bg-gray-50');
                        row.querySelectorAll('.animate-pulse').forEach(el => el.remove());
                        row.querySelectorAll('.bg-red-500.text-white').forEach(el => el.remove());
                    });
                    document.querySelectorAll('[data-lucide="mail-open"]').forEach(icon => {
                        icon.setAttribute('data-lucide', 'mail');
                    });
                    lucide.createIcons();
                    
                    const unreadStat = document.querySelector('.text-red-600.text-3xl');
                    if (unreadStat) unreadStat.textContent = '0';
                    
                    showToast('{{ __("admin.all_marked_read") }}');
                }
            } catch (e) {
                console.error('Mark all read error:', e);
            }
            btn.disabled = false;
            btn.innerHTML = originalHTML;
            lucide.createIcons();
        }
    </script>
    @endpush
@endsection
