<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 py-10 border-t border-gray-800"
    dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <div class="container mx-auto px-4">
        <div class="mb-8 flex items-center gap-3 border-b border-gray-800 pb-6">
            <x-site-logo class="h-12 w-12 rounded-xl bg-black p-1 shadow-lg" />
            <div>
                <p class="text-lg font-bold text-white">{{ \App\Support\SiteBranding::shortName() }}</p>
                <p class="text-sm text-gray-400">{{ \App\Support\SiteBranding::siteName() }}</p>
            </div>
        </div>

        <!-- Contact Info Section -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
            
            <!-- العناوين - Addresses -->
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <i data-lucide="map-pin" class="w-5 h-5 text-primary-400"></i>
                    <h4 class="text-white font-bold text-base">{{ __('contact.addresses_label') }}</h4>
                </div>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li>
                        <span class="text-primary-400">{{ __('contact.main_office_label') }}:</span>
                        {{ __('contact.main_office_address') }}
                    </li>
                    <li>
                        <span class="text-primary-400">{{ __('contact.mohandessin_branch_label') }}:</span>
                        {{ __('contact.mohandessin_branch_address') }}
                    </li>
                    <li>
                        <span class="text-primary-400">{{ __('contact.mansoura_branch_label') }}:</span>
                        {{ __('contact.mansoura_branch_address') }}
                    </li>
                </ul>
            </div>

            <!-- أرقام الهواتف - Phone Numbers -->
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <i data-lucide="phone" class="w-5 h-5 text-primary-400"></i>
                    <h4 class="text-white font-bold text-base">{{ __('contact.phone_label') }}</h4>
                </div>
                <div class="text-sm text-gray-400 space-y-2">
                    <div>
                        <span class="text-primary-400">{{ __('contact.main_phones_label') }}:</span>
                        <div class="mt-1 space-y-0.5">
                            <p dir="ltr" class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">{{ __('contact.phone_main_1') }}</p>
                            <p dir="ltr" class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">{{ __('contact.phone_main_2') }}</p>
                            <p dir="ltr" class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">{{ __('contact.phone_main_3') }}</p>
                        </div>
                    </div>
                    <div>
                        <span class="text-primary-400">{{ __('contact.branch_phones_label') }}:</span>
                        <div class="mt-1 space-y-0.5">
                            <p dir="ltr" class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">{{ __('contact.phone_mohandessin') }} <span class="text-gray-500 text-xs">{{ __('contact.phone_mohandessin_label') }}</span></p>
                            <p dir="ltr" class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">{{ __('contact.phone_mansoura') }} <span class="text-gray-500 text-xs">{{ __('contact.phone_mansoura_label') }}</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الهواتف المحمولة والبريد - Mobile & Email -->
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <i data-lucide="smartphone" class="w-5 h-5 text-primary-400"></i>
                    <h4 class="text-white font-bold text-base">{{ __('contact.mobile_phones_label') }}</h4>
                </div>
                <div class="text-sm text-gray-400 space-y-0.5 mb-5">
                    <p dir="ltr" class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">{{ __('contact.mobile_1') }}</p>
                    <p dir="ltr" class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">{{ __('contact.mobile_2') }}</p>
                </div>

                <div class="flex items-center gap-2 mb-3">
                    <i data-lucide="mail" class="w-5 h-5 text-primary-400"></i>
                    <h4 class="text-white font-bold text-base">{{ __('contact.email_website_label') }}</h4>
                </div>
                <div class="text-sm space-y-0.5">
                    <p><a href="mailto:{{ __('contact.email') }}" class="text-primary-400 hover:text-primary-300 transition-colors">{{ __('contact.email') }}</a></p>
                    <p><a href="https://{{ __('contact.website') }}" target="_blank" class="text-gray-400 hover:text-primary-400 transition-colors">{{ __('contact.website') }}</a></p>
                </div>
            </div>

            <!-- روابط سريعة - Quick Links -->
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <i data-lucide="link" class="w-5 h-5 text-primary-400"></i>
                    <h4 class="text-white font-bold text-base">{{ __('home.footer_links') }}</h4>
                </div>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-primary-400 transition-colors">{{ __('nav.home') }}</a></li>
                    <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-primary-400 transition-colors">{{ __('nav.about') }}</a></li>
                    <li><a href="{{ route('services.audit') }}" class="text-gray-400 hover:text-primary-400 transition-colors">{{ __('nav.audit') }}</a></li>
                    <li><a href="{{ route('services.tax') }}" class="text-gray-400 hover:text-primary-400 transition-colors">{{ __('nav.tax') }}</a></li>
                    <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-primary-400 transition-colors">{{ __('nav.contact') }}</a></li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Copyright -->
    <div class="container mx-auto px-4 pt-6 border-t border-gray-800 text-center text-sm text-gray-500">
        <p>{{ __('home.rights_reserved') }}</p>
    </div>
</footer>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
