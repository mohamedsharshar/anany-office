<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 py-12 border-t border-gray-800"
    dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8">
        <div class="col-span-1 md:col-span-2">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-8 h-8 bg-blue-600 rounded flex items-center justify-center text-white font-bold">
                    {{ app()->getLocale() == 'ar' ? 'ع' : 'A' }}
                </div>
                <span class="text-2xl font-bold text-white">{{ __('nav.brand') }}</span>
            </div>
            <p class="text-gray-400 mb-6 max-w-sm">
                {{ __('home.footer_desc') }}
            </p>
        </div>

        <div>
            <h4 class="text-white font-bold mb-4">{{ __('home.footer_links') }}</h4>
            <ul class="space-y-2">
                <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition-colors">{{ __('nav.home') }}</a></li>
                <li><a href="{{ route('about') }}" class="hover:text-blue-400 transition-colors">{{ __('nav.about') }}</a></li>
                <li><a href="{{ route('industries') }}" class="hover:text-blue-400 transition-colors">{{ __('nav.industries') }}</a></li>
                <li><a href="{{ route('investments') }}" class="hover:text-blue-400 transition-colors">{{ __('nav.investment_opportunities') }}</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-blue-400 transition-colors">{{ __('nav.contact') }}</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-white font-bold mb-4">{{ __('nav.services') }}</h4>
            <ul class="space-y-2">
                <li><a href="{{ route('services.audit') }}" class="hover:text-blue-400 transition-colors">{{ __('nav.audit') }}</a></li>
                <li><a href="{{ route('services.tax') }}" class="hover:text-blue-400 transition-colors">{{ __('nav.tax') }}</a></li>
                <li><a href="{{ route('services.corporate') }}" class="hover:text-blue-400 transition-colors">{{ __('nav.corporate') }}</a></li>
                <li><a href="{{ route('services.advisory') }}" class="hover:text-blue-400 transition-colors">{{ __('nav.advisory') }}</a></li>
                <li><a href="{{ route('services.legal') }}" class="hover:text-blue-400 transition-colors">{{ __('nav.legal') }}</a></li>
                <li><a href="{{ route('services.iso') }}" class="hover:text-blue-400 transition-colors">{{ __('nav.iso_training') }}</a></li>
            </ul>
        </div>
    </div>
    <div class="container mx-auto px-4 mt-12 pt-8 border-t border-gray-800 text-center text-sm text-gray-500">
        <p>{{ __('home.rights_reserved') }}</p>
    </div>
</footer>

<script>
    // Update footer year
    const footerYear = document.getElementById('footer-year');
    if (footerYear) {
        footerYear.textContent = new Date().getFullYear();
    }
</script>