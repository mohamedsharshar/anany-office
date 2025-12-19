{{-- Dynamic Services Grid from Database --}}
@if($services->count() > 0)
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mt-12">
    @foreach($services as $index => $service)
    <div class="group bg-white p-8 hover:shadow-xl transition-all duration-300 border-t-4 border-transparent hover:border-primary-600 reveal-on-scroll rounded-lg" style="transition-delay: {{ ($index % 3) * 100 }}ms;">
        <!-- Icon -->
        <div class="w-14 h-14 bg-primary-50 text-primary-600 flex items-center justify-center mb-6 rounded-lg group-hover:bg-primary-600 group-hover:text-white transition-colors">
            <i data-lucide="{{ $service->icon ?: 'briefcase' }}" class="w-7 h-7"></i>
        </div>
        
        <!-- Image (if exists) -->
        @if($service->featured_image)
        <div class="mb-4 -mx-8 -mt-2">
            <img src="{{ asset('storage/' . $service->featured_image) }}" alt="{{ $service->name }}" class="w-full h-40 object-cover">
        </div>
        @endif
        
        <!-- Title -->
        <h3 class="text-xl font-bold text-secondary-900 mb-3 group-hover:text-primary-700 transition-colors">
            {{ $service->name }}
        </h3>
        
        <!-- Description -->
        @if($service->description)
        <p class="text-secondary-600 leading-relaxed mb-4 line-clamp-3">
            {{ $service->description }}
        </p>
        @endif
        
        <!-- Featured Badge -->
        @if($service->is_featured)
        <div class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-100 text-yellow-700 text-xs font-medium rounded-full">
            <i data-lucide="star" class="w-3 h-3"></i>
            {{ app()->getLocale() == 'ar' ? 'مميز' : 'Featured' }}
        </div>
        @endif
    </div>
    @endforeach
</div>
@endif
