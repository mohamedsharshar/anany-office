<!-- Professional Responsive Navbar -->
<a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2 focus:bg-blue-600 focus:text-white focus:rounded-lg">
    {{ app()->getLocale() == 'ar' ? 'تخطي إلى المحتوى الرئيسي' : 'Skip to main content' }}
</a>
<nav id="navbar" class="fixed w-full z-50 bg-blue-900 shadow-lg transition-all duration-300" role="navigation" aria-label="{{ app()->getLocale() == 'ar' ? 'القائمة الرئيسية' : 'Main navigation' }}"
    dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <div class="w-full px-6 lg:px-10 xl:px-12">
        <div class="flex justify-between items-center h-16 lg:h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 flex-shrink-0">
                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-blue-900 font-bold text-xl shadow-lg">
                    {{ app()->getLocale() == 'ar' ? 'ع' : 'A' }}
                </div>
                <span class="hidden sm:block text-white font-bold text-lg">{{ __('nav.app_name') }}</span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden xl:flex items-center gap-1">
                <a href="{{ route('home') }}" class="nav-link px-3 py-2 text-white hover:text-blue-200 hover:bg-white/10 rounded-lg font-medium transition-all text-sm">{{ __('nav.home') }}</a>
                <a href="{{ route('about') }}" class="nav-link px-3 py-2 text-white hover:text-blue-200 hover:bg-white/10 rounded-lg font-medium transition-all text-sm">{{ __('nav.about') }}</a>

                <!-- Services Dropdown -->
                <div class="relative group">
                    <button class="nav-link px-3 py-2 text-white hover:text-blue-200 hover:bg-white/10 rounded-lg font-medium transition-all text-sm flex items-center gap-1" aria-haspopup="true" aria-expanded="false">
                        {{ __('nav.services') }}
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform group-hover:rotate-180"></i>
                    </button>
                    <div class="invisible group-hover:visible opacity-0 group-hover:opacity-100 absolute top-full {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} mt-1 w-64 bg-white rounded-xl shadow-2xl py-2 border border-gray-100 transition-all duration-200 transform translate-y-2 group-hover:translate-y-0" role="menu">
                        <a href="{{ route('services.audit') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="file-check" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('nav.audit') }}</span>
                        </a>
                        <a href="{{ route('services.tax') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="receipt" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('nav.tax') }}</span>
                        </a>
                        <a href="{{ route('services.corporate') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="building-2" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('nav.corporate') }}</span>
                        </a>
                        <a href="{{ route('services.advisory') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="trending-up" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('nav.advisory') }}</span>
                        </a>
                        <a href="{{ route('services.legal') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="scale" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('nav.legal') }}</span>
                        </a>
                        <a href="{{ route('services.advanced') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="shield-check" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('nav.advanced') }}</span>
                        </a>
                    </div>
                </div>

                <!-- ISO Dropdown -->
                <div class="relative group">
                    <button class="nav-link px-3 py-2 text-white hover:text-blue-200 hover:bg-white/10 rounded-lg font-medium transition-all text-sm flex items-center gap-1">
                        {{ __('nav.iso_training') }}
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform group-hover:rotate-180"></i>
                    </button>
                    <div class="invisible group-hover:visible opacity-0 group-hover:opacity-100 absolute top-full {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} mt-1 w-64 bg-white rounded-xl shadow-2xl py-2 border border-gray-100 transition-all duration-200 transform translate-y-2 group-hover:translate-y-0">
                        <a href="{{ route('services.iso.category', 'quality') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="award" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('iso.categories.quality') }}</span>
                        </a>
                        <a href="{{ route('services.iso.category', 'environment') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="leaf" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('iso.categories.environment') }}</span>
                        </a>
                        <a href="{{ route('services.iso.category', 'health_safety') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="shield-check" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('iso.categories.health_safety') }}</span>
                        </a>
                        <a href="{{ route('services.iso.category', 'food_agriculture') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="sprout" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('iso.categories.food_agriculture') }}</span>
                        </a>
                        <a href="{{ route('services.iso.category', 'cybersecurity') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="lock" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('iso.categories.cybersecurity') }}</span>
                        </a>
                        <a href="{{ route('services.iso.category', 'innovation') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="lightbulb" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('iso.categories.innovation') }}</span>
                        </a>
                        <a href="{{ route('services.iso.category', 'ai') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="cpu" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('iso.categories.ai') }}</span>
                        </a>
                        <a href="{{ route('services.iso.category', 'space') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i data-lucide="rocket" class="w-5 h-5 text-blue-500"></i>
                            <span>{{ __('iso.categories.space') }}</span>
                        </a>
                    </div>
                </div>

                <a href="{{ route('industries') }}" class="nav-link px-3 py-2 text-white hover:text-blue-200 hover:bg-white/10 rounded-lg font-medium transition-all text-sm">{{ __('nav.industries') }}</a>
                <a href="{{ route('achievements') }}" class="nav-link px-3 py-2 text-white hover:text-blue-200 hover:bg-white/10 rounded-lg font-medium transition-all text-sm">{{ __('nav.achievements') }}</a>
                <a href="{{ route('investments') }}" class="nav-link px-3 py-2 text-white hover:text-blue-200 hover:bg-white/10 rounded-lg font-medium transition-all text-sm">{{ __('nav.investment_opportunities') }}</a>
                <a href="{{ route('knowledge-center') }}" class="nav-link px-3 py-2 text-white hover:text-blue-200 hover:bg-white/10 rounded-lg font-medium transition-all text-sm">{{ __('nav.knowledge_center') }}</a>
                <a href="{{ route('faq') }}" class="nav-link px-3 py-2 text-white hover:text-blue-200 hover:bg-white/10 rounded-lg font-medium transition-all text-sm">{{ __('nav.faq') }}</a>
                <a href="{{ route('contact') }}" class="nav-link px-3 py-2 text-white hover:text-blue-200 hover:bg-white/10 rounded-lg font-medium transition-all text-sm">{{ __('nav.contact') }}</a>
            </div>

            <!-- Right Section: Language & Auth -->
            <div class="hidden xl:flex items-center gap-3">
                <!-- Language Switcher -->
                @if(app()->getLocale() == 'ar')
                    <a href="{{ route('locale', 'en') }}" class="flex items-center gap-2 px-3 py-2 text-white hover:bg-white/10 rounded-lg transition-all text-sm border border-white/20">
                        <i data-lucide="globe" class="w-4 h-4"></i>
                        <span>English</span>
                    </a>
                @else
                    <a href="{{ route('locale', 'ar') }}" class="flex items-center gap-2 px-3 py-2 text-white hover:bg-white/10 rounded-lg transition-all text-sm border border-white/20">
                        <i data-lucide="globe" class="w-4 h-4"></i>
                        <span>العربية</span>
                    </a>
                @endif

                @auth
                    <!-- Profile Dropdown -->
                    <div class="relative" id="profile-dropdown">
                        <button id="profile-dropdown-btn" class="flex items-center gap-2 px-3 py-2 text-white hover:bg-white/10 rounded-lg transition-all">
                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <span class="text-sm font-medium max-w-[100px] truncate">{{ Auth::user()->name }}</span>
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </button>
                        <div id="profile-dropdown-menu" class="hidden absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} mt-2 w-48 bg-white rounded-xl shadow-2xl py-2 border border-gray-100">
                            @if(Auth::user()->hasRole('admin'))
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                                    <span>{{ __('nav.dashboard') }}</span>
                                </a>
                            @endif
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <i data-lucide="user" class="w-5 h-5"></i>
                                <span>{{ __('nav.profile') }}</span>
                            </a>
                            <hr class="my-2 border-gray-100">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 transition-colors">
                                    <i data-lucide="log-out" class="w-5 h-5"></i>
                                    <span>{{ __('nav.logout') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-white hover:bg-white/10 rounded-lg font-medium transition-all text-sm">{{ __('nav.login') }}</a>
                    <a href="{{ route('register') }}" class="px-5 py-2 bg-blue-500 hover:bg-blue-400 text-white rounded-lg font-medium transition-all text-sm shadow-lg hover:shadow-xl">{{ __('nav.register') }}</a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button id="menu-btn" class="xl:hidden flex items-center justify-center w-10 h-10 text-white hover:bg-white/10 rounded-lg transition-all" aria-label="{{ app()->getLocale() == 'ar' ? 'فتح القائمة' : 'Toggle menu' }}" aria-expanded="false" aria-controls="mobile-menu">
                <i data-lucide="menu" class="w-6 h-6" id="menu-icon"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-overlay" class="hidden fixed inset-0 bg-black/50 z-40 xl:hidden" onclick="closeMobileMenu()"></div>

    <!-- Mobile Menu Slide Panel -->
    <div id="mobile-menu" class="fixed top-0 {{ app()->getLocale() == 'ar' ? 'left-0 -translate-x-full' : 'right-0 translate-x-full' }} w-[85%] max-w-sm h-full bg-white z-50 transform transition-transform duration-300 ease-in-out xl:hidden overflow-y-auto">
        <!-- Mobile Menu Header -->
        <div class="flex items-center justify-between p-4 border-b border-gray-100 bg-blue-900">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-blue-900 font-bold">
                    {{ app()->getLocale() == 'ar' ? 'ع' : 'A' }}
                </div>
                <span class="text-white font-bold">{{ __('nav.app_name') }}</span>
            </a>
            <button onclick="closeMobileMenu()" class="w-10 h-10 flex items-center justify-center text-white hover:bg-white/10 rounded-lg transition-all">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <!-- Mobile Menu Content -->
        <div class="p-4 space-y-1">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-all">
                <i data-lucide="home" class="w-5 h-5"></i>
                <span class="font-medium">{{ __('nav.home') }}</span>
            </a>
            <a href="{{ route('about') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-all">
                <i data-lucide="info" class="w-5 h-5"></i>
                <span class="font-medium">{{ __('nav.about') }}</span>
            </a>

            <!-- Services Accordion -->
            <div class="mobile-accordion">
                <button onclick="toggleAccordion('services')" class="w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-lg transition-all">
                    <div class="flex items-center gap-3">
                        <i data-lucide="briefcase" class="w-5 h-5"></i>
                        <span class="font-medium">{{ __('nav.services') }}</span>
                    </div>
                    <i data-lucide="chevron-down" class="w-5 h-5 transition-transform" id="services-icon"></i>
                </button>
                <div id="services-menu" class="hidden ps-8 space-y-1 mt-1">
                    <a href="{{ route('services.audit') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="file-check" class="w-4 h-4"></i>
                        {{ __('nav.audit') }}
                    </a>
                    <a href="{{ route('services.tax') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="receipt" class="w-4 h-4"></i>
                        {{ __('nav.tax') }}
                    </a>
                    <a href="{{ route('services.corporate') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="building-2" class="w-4 h-4"></i>
                        {{ __('nav.corporate') }}
                    </a>
                    <a href="{{ route('services.advisory') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="trending-up" class="w-4 h-4"></i>
                        {{ __('nav.advisory') }}
                    </a>
                    <a href="{{ route('services.legal') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="scale" class="w-4 h-4"></i>
                        {{ __('nav.legal') }}
                    </a>
                    <a href="{{ route('services.advanced') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                        {{ __('nav.advanced') }}
                    </a>
                </div>
            </div>

            <!-- ISO Accordion -->
            <div class="mobile-accordion">
                <button onclick="toggleAccordion('iso')" class="w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-lg transition-all">
                    <div class="flex items-center gap-3">
                        <i data-lucide="award" class="w-5 h-5"></i>
                        <span class="font-medium">{{ __('nav.iso_training') }}</span>
                    </div>
                    <i data-lucide="chevron-down" class="w-5 h-5 transition-transform" id="iso-icon"></i>
                </button>
                <div id="iso-menu" class="hidden ps-8 space-y-1 mt-1">
                    <a href="{{ route('services.iso.category', 'quality') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="award" class="w-4 h-4"></i>
                        {{ __('iso.categories.quality') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'environment') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="leaf" class="w-4 h-4"></i>
                        {{ __('iso.categories.environment') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'health_safety') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                        {{ __('iso.categories.health_safety') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'food_agriculture') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="sprout" class="w-4 h-4"></i>
                        {{ __('iso.categories.food_agriculture') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'cybersecurity') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                        {{ __('iso.categories.cybersecurity') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'innovation') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="lightbulb" class="w-4 h-4"></i>
                        {{ __('iso.categories.innovation') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'ai') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="cpu" class="w-4 h-4"></i>
                        {{ __('iso.categories.ai') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'space') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg text-sm">
                        <i data-lucide="rocket" class="w-4 h-4"></i>
                        {{ __('iso.categories.space') }}
                    </a>
                </div>
            </div>

            <a href="{{ route('industries') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-all">
                <i data-lucide="factory" class="w-5 h-5"></i>
                <span class="font-medium">{{ __('nav.industries') }}</span>
            </a>
            <a href="{{ route('achievements') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-all">
                <i data-lucide="trophy" class="w-5 h-5"></i>
                <span class="font-medium">{{ __('nav.achievements') }}</span>
            </a>
            <a href="{{ route('investments') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-all">
                <i data-lucide="trending-up" class="w-5 h-5"></i>
                <span class="font-medium">{{ __('nav.investment_opportunities') }}</span>
            </a>
            <a href="{{ route('knowledge-center') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-all">
                <i data-lucide="book-open" class="w-5 h-5"></i>
                <span class="font-medium">{{ __('nav.knowledge_center') }}</span>
            </a>
            <a href="{{ route('faq') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-all">
                <i data-lucide="help-circle" class="w-5 h-5"></i>
                <span class="font-medium">{{ __('nav.faq') }}</span>
            </a>
            <a href="{{ route('contact') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-all">
                <i data-lucide="mail" class="w-5 h-5"></i>
                <span class="font-medium">{{ __('nav.contact') }}</span>
            </a>
        </div>

        <!-- Mobile Menu Footer -->
        <div class="p-4 border-t border-gray-100 mt-4 space-y-3">
            <!-- Language Switcher Mobile -->
            @if(app()->getLocale() == 'ar')
                <a href="{{ route('locale', 'en') }}" class="flex items-center justify-center gap-2 w-full px-4 py-3 border border-gray-200 text-gray-700 hover:bg-gray-50 rounded-lg transition-all">
                    <i data-lucide="globe" class="w-5 h-5"></i>
                    <span>English</span>
                </a>
            @else
                <a href="{{ route('locale', 'ar') }}" class="flex items-center justify-center gap-2 w-full px-4 py-3 border border-gray-200 text-gray-700 hover:bg-gray-50 rounded-lg transition-all">
                    <i data-lucide="globe" class="w-5 h-5"></i>
                    <span>العربية</span>
                </a>
            @endif

            @auth
                @if(Auth::user()->hasRole('admin'))
                    <a href="{{ route('dashboard') }}" class="flex items-center justify-center gap-2 w-full px-4 py-3 bg-blue-600 text-white hover:bg-blue-700 rounded-lg transition-all font-medium">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        <span>{{ __('nav.dashboard') }}</span>
                    </a>
                @endif
                <a href="{{ route('profile.edit') }}" class="flex items-center justify-center gap-2 w-full px-4 py-3 border border-gray-200 text-gray-700 hover:bg-gray-50 rounded-lg transition-all">
                    <i data-lucide="user" class="w-5 h-5"></i>
                    <span>{{ __('nav.profile') }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center justify-center gap-2 w-full px-4 py-3 border border-red-200 text-red-600 hover:bg-red-50 rounded-lg transition-all">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                        <span>{{ __('nav.logout') }}</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 w-full px-4 py-3 border border-gray-200 text-gray-700 hover:bg-gray-50 rounded-lg transition-all font-medium">
                    <i data-lucide="log-in" class="w-5 h-5"></i>
                    <span>{{ __('nav.login') }}</span>
                </a>
                <a href="{{ route('register') }}" class="flex items-center justify-center gap-2 w-full px-4 py-3 bg-blue-600 text-white hover:bg-blue-700 rounded-lg transition-all font-medium">
                    <i data-lucide="user-plus" class="w-5 h-5"></i>
                    <span>{{ __('nav.register') }}</span>
                </a>
            @endauth
        </div>
    </div>
</nav>

<script>
    // Mobile Menu Functions
    function openMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        const overlay = document.getElementById('mobile-overlay');
        const menuIcon = document.getElementById('menu-icon');
        const isRtl = document.documentElement.dir === 'rtl';
        
        menu.classList.remove(isRtl ? '-translate-x-full' : 'translate-x-full');
        menu.classList.add('translate-x-0');
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        // Change icon to X
        menuIcon.setAttribute('data-lucide', 'x');
        lucide.createIcons();
    }

    function closeMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        const overlay = document.getElementById('mobile-overlay');
        const menuIcon = document.getElementById('menu-icon');
        const isRtl = document.documentElement.dir === 'rtl';
        
        menu.classList.add(isRtl ? '-translate-x-full' : 'translate-x-full');
        menu.classList.remove('translate-x-0');
        overlay.classList.add('hidden');
        document.body.style.overflow = '';
        
        // Change icon back to menu
        menuIcon.setAttribute('data-lucide', 'menu');
        lucide.createIcons();
    }

    // Toggle Mobile Menu
    document.getElementById('menu-btn').addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        const isRtl = document.documentElement.dir === 'rtl';
        const isOpen = menu.classList.contains('translate-x-0');
        
        if (isOpen) {
            closeMobileMenu();
        } else {
            openMobileMenu();
        }
    });

    // Accordion Toggle
    function toggleAccordion(name) {
        const menu = document.getElementById(name + '-menu');
        const icon = document.getElementById(name + '-icon');
        
        menu.classList.toggle('hidden');
        icon.style.transform = menu.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
    }

    // Profile Dropdown (Desktop)
    const profileBtn = document.getElementById('profile-dropdown-btn');
    const profileMenu = document.getElementById('profile-dropdown-menu');

    if (profileBtn && profileMenu) {
        profileBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            profileMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', function(e) {
            if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
                profileMenu.classList.add('hidden');
            }
        });
    }

    // Close mobile menu on window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1280) {
            closeMobileMenu();
        }
    });

    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('shadow-xl', 'bg-blue-900/95', 'backdrop-blur-sm');
        } else {
            navbar.classList.remove('shadow-xl', 'bg-blue-900/95', 'backdrop-blur-sm');
        }
    });
</script>
