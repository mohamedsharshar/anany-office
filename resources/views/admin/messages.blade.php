@extends('admin.layout')

@section('header')
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.messages') }}</h2>
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
            <i data-lucide="send" class="w-4 h-4"></i>
            {{ __('admin.new_message') }}
        </button>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                <i data-lucide="inbox" class="w-8 h-8 text-gray-400"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ __('admin.no_messages') }}</h3>
            <p class="text-gray-500">{{ __('admin.no_messages_received') }}</p>
        </div>
    </div>
@endsection
