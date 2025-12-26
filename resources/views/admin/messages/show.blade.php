@extends('admin.layout')

@section('header')
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.messages.index') }}" class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
            <i data-lucide="arrow-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}" class="w-6 h-6"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.view_message') }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ $message->created_at->format('Y/m/d H:i') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @php
        $typeColors = [
            'contact' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-600', 'badge' => 'bg-purple-100 text-purple-700'],
            'quote' => ['bg' => 'bg-green-100', 'text' => 'text-green-600', 'badge' => 'bg-green-100 text-green-700'],
            'investment' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-600', 'badge' => 'bg-amber-100 text-amber-700'],
        ];
        $typeIcons = [
            'contact' => 'message-square',
            'quote' => 'file-text',
            'investment' => 'trending-up',
        ];
        $typeLabels = [
            'contact' => __('admin.contact_message'),
            'quote' => __('admin.quote_request'),
            'investment' => __('admin.investment_request'),
        ];
        $colors = $typeColors[$type] ?? $typeColors['contact'];
        $icon = $typeIcons[$type] ?? 'message-square';
        $label = $typeLabels[$type] ?? __('admin.message');
    @endphp

    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Message Header -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-start gap-6">
                <div class="w-20 h-20 rounded-full {{ $colors['bg'] }} {{ $colors['text'] }} flex items-center justify-center font-bold text-3xl">
                    {{ mb_substr($message->name, 0, 1) }}
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <h3 class="text-2xl font-bold text-gray-900">{{ $message->name }}</h3>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $colors['badge'] }}">
                            <i data-lucide="{{ $icon }}" class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                            {{ $label }}
                        </span>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 text-gray-600">
                        <a href="mailto:{{ $message->email }}" class="flex items-center gap-2 hover:text-blue-600 transition-colors">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                            {{ $message->email }}
                        </a>
                        @if($message->phone)
                        <a href="tel:{{ $message->phone }}" class="flex items-center gap-2 hover:text-blue-600 transition-colors">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                            {{ $message->phone }}
                        </a>
                        @endif
                        @if($message->company ?? false)
                        <span class="flex items-center gap-2">
                            <i data-lucide="building" class="w-5 h-5"></i>
                            {{ $message->company }}
                        </span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="toggleReadStatus()" id="read-btn"
                        class="px-4 py-2 rounded-lg flex items-center gap-2 transition-colors {{ $message->is_read ? 'bg-gray-100 text-gray-700 hover:bg-gray-200' : 'bg-blue-100 text-blue-700 hover:bg-blue-200' }}">
                        <i data-lucide="{{ $message->is_read ? 'mail' : 'mail-open' }}" class="w-5 h-5"></i>
                        <span id="read-text">{{ $message->is_read ? __('admin.mark_unread') : __('admin.mark_read') }}</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Message Details -->
        @if($message->subject || ($message->service_type ?? $message->service_interested_in))
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @if($message->subject)
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('admin.subject') }}</label>
                    <p class="text-gray-900 font-medium">{{ $message->subject }}</p>
                </div>
                @endif
                @if($message->service_type ?? $message->service_interested_in)
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('admin.service_interested') }}</label>
                    <p class="text-blue-600 font-medium">{{ $message->service_type ?? $message->service_interested_in }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Message Content -->
        @if($message->message)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h4 class="font-semibold text-gray-800 flex items-center gap-2">
                    <i data-lucide="message-circle" class="w-5 h-5 text-blue-600"></i>
                    {{ __('admin.message_content') }}
                </h4>
            </div>
            <div class="p-6">
                <div class="prose max-w-none text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $message->message }}</div>
            </div>
        </div>
        @endif

        <!-- File Attachment (for quote requests) -->
        @if($type == 'quote' && $message->file_path)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h4 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i data-lucide="paperclip" class="w-5 h-5 text-blue-600"></i>
                {{ __('admin.attachments') }}
            </h4>
            <a href="{{ $message->file_path }}" target="_blank" download
                class="inline-flex items-center gap-3 px-4 py-3 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    @php
                        $extension = pathinfo($message->file_path, PATHINFO_EXTENSION);
                        $icon = match(strtolower($extension)) {
                            'pdf' => 'file-text',
                            'doc', 'docx' => 'file-text',
                            'jpg', 'jpeg', 'png' => 'image',
                            default => 'file'
                        };
                    @endphp
                    <i data-lucide="{{ $icon }}" class="w-5 h-5 text-blue-600"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-900">{{ basename($message->file_path) }}</p>
                    <p class="text-sm text-gray-500">{{ strtoupper($extension) }} {{ __('admin.click_to_download') }}</p>
                </div>
                <i data-lucide="download" class="w-5 h-5 text-gray-400"></i>
            </a>
        </div>
        @endif

        <!-- Meta Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h4 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i data-lucide="info" class="w-5 h-5 text-blue-600"></i>
                {{ __('admin.additional_info') }}
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center p-4 bg-gray-50 rounded-xl">
                    <div class="w-10 h-10 mx-auto mb-2 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i data-lucide="calendar" class="w-5 h-5 text-blue-600"></i>
                    </div>
                    <p class="text-sm text-gray-500">{{ __('admin.received_at') }}</p>
                    <p class="font-semibold text-gray-800">{{ $message->created_at->format('Y/m/d H:i') }}</p>
                </div>
                @if($message->ip_address)
                <div class="text-center p-4 bg-gray-50 rounded-xl">
                    <div class="w-10 h-10 mx-auto mb-2 bg-gray-100 rounded-lg flex items-center justify-center">
                        <i data-lucide="globe" class="w-5 h-5 text-gray-600"></i>
                    </div>
                    <p class="text-sm text-gray-500">{{ __('admin.ip_address') }}</p>
                    <p class="font-semibold text-gray-800">{{ $message->ip_address }}</p>
                </div>
                @endif
                <div class="text-center p-4 bg-gray-50 rounded-xl">
                    <div class="w-10 h-10 mx-auto mb-2 {{ $message->is_read ? 'bg-green-100' : 'bg-yellow-100' }} rounded-lg flex items-center justify-center">
                        <i data-lucide="{{ $message->is_read ? 'check-circle' : 'clock' }}" class="w-5 h-5 {{ $message->is_read ? 'text-green-600' : 'text-yellow-600' }}"></i>
                    </div>
                    <p class="text-sm text-gray-500">{{ __('admin.status') }}</p>
                    <p class="font-semibold {{ $message->is_read ? 'text-green-600' : 'text-yellow-600' }}">
                        {{ $message->is_read ? __('admin.read') : __('admin.unread') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <a href="{{ route('admin.messages.index') }}" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors flex items-center gap-2 font-medium">
                <i data-lucide="arrow-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}" class="w-5 h-5"></i>
                {{ __('admin.back_to_messages') }}
            </a>
            <div class="flex items-center gap-3">
                <a href="mailto:{{ $message->email }}" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-colors flex items-center gap-2 font-medium">
                    <i data-lucide="reply" class="w-5 h-5"></i>
                    {{ __('admin.reply_email') }}
                </a>
                <form action="{{ route('admin.messages.destroy', ['type' => $type, 'id' => $message->id]) }}" method="POST" class="inline"
                    onsubmit="return confirm('{{ __('admin.confirm_delete_message') }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-6 py-3 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl transition-colors flex items-center gap-2 font-medium">
                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                        {{ __('admin.delete') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function toggleReadStatus() {
            fetch('{{ route('admin.messages.toggle-read', ['type' => $type, 'id' => $message->id]) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    </script>
    @endpush
@endsection
