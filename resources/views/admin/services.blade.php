@extends('admin.layout')

@section('header')
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">{{ __('admin.manage_services') }}</h2>
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
            <i data-lucide="plus" class="w-4 h-4"></i>
            {{ __('admin.add_new_service') }}
        </button>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @php
        $services = [
            ['name' => __('admin.audit_review'), 'route' => 'services.audit', 'icon' => 'shield-check', 'color' => 'blue'],
            ['name' => __('admin.tax_services'), 'route' => 'services.tax', 'icon' => 'calculator', 'color' => 'green'],
            ['name' => __('admin.corporate_services'), 'route' => 'services.corporate', 'icon' => 'building-2', 'color' => 'purple'],
            ['name' => __('admin.advisory_services'), 'route' => 'services.advisory', 'icon' => 'lightbulb', 'color' => 'yellow'],
            ['name' => __('admin.legal_services'), 'route' => 'services.legal', 'icon' => 'scale', 'color' => 'red'],
            ['name' => __('admin.advanced_services'), 'route' => 'services.advanced', 'icon' => 'rocket', 'color' => 'indigo'],
        ];
        @endphp

        @foreach($services as $service)
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-{{ $service['color'] }}-100 p-3 rounded-lg">
                    <i data-lucide="{{ $service['icon'] }}" class="w-8 h-8 text-{{ $service['color'] }}-600"></i>
                </div>
                <div class="flex gap-2">
                    <button class="text-gray-600 hover:text-blue-600">
                        <i data-lucide="edit" class="w-5 h-5"></i>
                    </button>
                    <button class="text-gray-600 hover:text-red-600">
                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $service['name'] }}</h3>
            <p class="text-sm text-gray-500 mb-4">{{ __('admin.professional_services') }}</p>
            <a href="{{ route($service['route']) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                {{ __('admin.view_service') }}
                <i data-lucide="external-link" class="w-4 h-4"></i>
            </a>
        </div>
        @endforeach
    </div>
@endsection
