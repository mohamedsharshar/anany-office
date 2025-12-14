<!-- Navbar -->
<nav id="navbar" class="fixed w-full z-50 bg-blue-900 shadow-lg transition-all duration-300 py-3"
    dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <div class="w-full px-4 md:px-8 flex justify-between items-center">
        <!-- Logo -->
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div
                    class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-blue-900 font-bold text-xl shadow-lg">
                    {{ app()->getLocale() == 'ar' ? 'ع' : 'A' }}
                </div>
            </a>
        </div>

        <!-- Center Menu Links -->
        <div class="hidden lg:flex xl:gap-8 lg:gap-3 items-center lg:text-[13px] xl:text-base">
            <a href="{{ route('home') }}"
                class="nav-link font-medium text-white hover:text-blue-200 transition-colors drop-shadow-sm">{{ __('nav.home') }}</a>
            <a href="{{ route('about') }}"
                class="nav-link font-medium text-white hover:text-blue-200 transition-colors drop-shadow-sm">{{ __('nav.about') }}</a>

            <!-- Services Dropdown -->
            <div class="relative group">
                <button
                    class="nav-link font-medium text-white hover:text-blue-200 transition-colors drop-shadow-sm flex items-center gap-1">
                    {{ __('nav.services') }}
                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                </button>
                <div
                    class="invisible group-hover:visible opacity-0 group-hover:opacity-100 absolute top-full ltr:right-0 rtl:left-0 mt-2 w-72 bg-white rounded-lg shadow-xl py-3 border border-gray-100 transition-all duration-200 text-start">
                    <a href="{{ route('services.audit') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="file-check" class="w-4 h-4 inline me-2"></i>
                        {{ __('nav.audit') }}
                    </a>
                    <a href="{{ route('services.tax') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="receipt" class="w-4 h-4 inline me-2"></i>
                        {{ __('nav.tax') }}
                    </a>
                    <a href="{{ route('services.corporate') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="building-2" class="w-4 h-4 inline me-2"></i>
                        {{ __('nav.corporate') }}
                    </a>
                    <a href="{{ route('services.advisory') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="trending-up" class="w-4 h-4 inline me-2"></i>
                        {{ __('nav.advisory') }}
                    </a>
                    <a href="{{ route('services.legal') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="scale" class="w-4 h-4 inline me-2"></i>
                        {{ __('nav.legal') }}
                    </a>
                    <a href="{{ route('services.advanced') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="shield-check" class="w-4 h-4 inline me-2"></i>
                        {{ __('nav.advanced') }}
                    </a>
                </div>
            </div>

            <!-- ISO Dropdown -->
            <div class="relative group">
                <button
                    class="nav-link font-medium text-white hover:text-blue-200 transition-colors drop-shadow-sm flex items-center gap-1">
                    {{ __('nav.iso_training') }}
                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                </button>
                <div
                    class="invisible group-hover:visible opacity-0 group-hover:opacity-100 absolute top-full ltr:right-0 rtl:left-0 mt-2 w-72 bg-white rounded-lg shadow-xl py-3 border border-gray-100 transition-all duration-200 text-start">
                    <a href="{{ route('services.iso.category', 'quality') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="award" class="w-4 h-4 inline me-2"></i>
                        {{ __('iso.categories.quality') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'environment') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="leaf" class="w-4 h-4 inline me-2"></i>
                        {{ __('iso.categories.environment') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'health_safety') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="shield-check" class="w-4 h-4 inline me-2"></i>
                        {{ __('iso.categories.health_safety') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'food_agriculture') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="sprout" class="w-4 h-4 inline me-2"></i>
                        {{ __('iso.categories.food_agriculture') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'cybersecurity') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="lock" class="w-4 h-4 inline me-2"></i>
                        {{ __('iso.categories.cybersecurity') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'innovation') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="lightbulb" class="w-4 h-4 inline me-2"></i>
                        {{ __('iso.categories.innovation') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'ai') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="cpu" class="w-4 h-4 inline me-2"></i>
                        {{ __('iso.categories.ai') }}
                    </a>
                    <a href="{{ route('services.iso.category', 'space') }}"
                        class="block px-5 py-2.5 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i data-lucide="rocket" class="w-4 h-4 inline me-2"></i>
                        {{ __('iso.categories.space') }}
                    </a>
                </div>
            </div>

            <a href="{{ route('industries') }}"
                class="nav-link font-medium text-white hover:text-blue-200 transition-colors drop-shadow-sm">{{ __('nav.industries') }}</a>

            <a href="{{ route('achievements') }}"
                class="nav-link font-medium text-white hover:text-blue-200 transition-colors drop-shadow-sm">{{ __('nav.achievements') }}</a>

            <a href="{{ route('investments') }}"
                class="nav-link font-medium text-white hover:text-blue-200 transition-colors drop-shadow-sm">{{ __('nav.investment_opportunities') }}</a>

            <a href="{{ route('knowledge-center') }}"
                class="nav-link font-medium text-white hover:text-blue-200 transition-colors drop-shadow-sm">{{ __('nav.knowledge_center') }}</a>

            <a href="{{ route('faq') }}"
                class="nav-link font-medium text-white hover:text-blue-200 transition-colors drop-shadow-sm">{{ __('nav.faq') }}</a>

            <a href="{{ route('contact') }}"
                class="nav-link font-medium text-white hover:text-blue-200 transition-colors drop-shadow-sm">{{ __('nav.contact') }}</a>

        </div>

        <!-- Auth & Language Section -->
        <div class="hidden lg:flex gap-4 items-center">
            <!-- Language Switcher -->
            @if(app()->getLocale() == 'ar')
                <a href="{{ route('locale', 'en') }}"
                    class="nav-link font-medium text-white hover:text-blue-200 transition-colors drop-shadow-sm flex items-center gap-1 border border-white/30 rounded-full px-3 py-1">
                    <span>English</span>
                    <i data-lucide="globe" class="w-4 h-4"></i>
                </a>
            @else
                <a href="{{ route('locale', 'ar') }}"
                    class="nav-link font-medium text-white hover:text-blue-200 transition-colors drop-shadow-sm flex items-center gap-1 border border-white/30 rounded-full px-3 py-1">
                    <span>العربية</span>
                    <i data-lucide="globe" class="w-4 h-4"></i>
                </a>
            @endif

            @auth
                <!-- Profile Dropdown -->
                <div class="relative">
                    <button id="profile-dropdown-btn"
                        class="profile-btn flex items-center gap-2 text-white hover:text-blue-200 transition-colors">
                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                            <i data-lucide="user" class="w-5 h-5"></i>
                        </div>
                        <span class="profile-name font-medium">{{ Auth::user()->name }}</span>
                        <i data-lucide="chevron-down" class="profile-chevron w-4 h-4"></i>
                    </button>
                    <div id="profile-dropdown-menu"
                        class="hidden absolute ltr:right-0 rtl:left-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 border border-gray-100 text-start">
                        @if(Auth::user()->hasRole('admin'))
                            <a href="{{ route('dashboard') }}"
                                class="block px-4 py-2 text-gray-700 hover:bg-blue-50 transition-colors">
                                <i data-lucide="layout-dashboard" class="w-4 h-4 inline me-2"></i>
                                {{ __('nav.dashboard') }}
                            </a>
                        @endif
                        <a href="{{ route('profile.edit') }}"
                            class="block px-4 py-2 text-gray-700 hover:bg-blue-50 transition-colors">
                            <i data-lucide="user" class="w-4 h-4 inline me-2"></i>
                            {{ __('nav.profile') }}
                        </a>
                        <hr class="my-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-start px-4 py-2 text-red-600 hover:bg-red-50 transition-colors">
                                <i data-lucide="log-out" class="w-4 h-4 inline me-2"></i>
                                {{ __('nav.logout') }}
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                    class="nav-link font-medium text-white hover:text-blue-200 transition-colors drop-shadow-sm">{{ __('nav.login') }}</a>
                <a href="{{ route('register') }}"
                    class="bg-blue-500 hover:bg-blue-400 text-white px-6 py-2.5 rounded-full font-medium transition-all transform hover:scale-105 shadow-lg">
                    {{ __('nav.register') }}
                </a>
            @endauth
        </div>

        <!-- Mobile Menu Button -->
        <button id="menu-btn"
            class="lg:hidden text-white focus:outline-none p-2 hover:bg-blue-800 rounded-lg transition-colors">
            <i data-lucide="menu" class="w-7 h-7" style="stroke: white;"></i>
        </button>
    </div>

    <!-- Mobile Menu Dropdown -->
    <div id="mobile-menu"
        class="hidden absolute top-full left-0 w-full bg-white shadow-lg border-t py-4 px-4 transform origin-top transition-transform duration-300">
        <div class="flex flex-col gap-4">
            <a href="{{ route('home') }}"
                class="mobile-link text-gray-700 hover:text-blue-600 font-medium py-2 border-b border-gray-100">{{ __('nav.home') }}</a>
            <a href="{{ route('about') }}"
                class="mobile-link text-gray-700 hover:text-blue-600 font-medium py-2 border-b border-gray-100">{{ __('nav.about') }}</a>

            <!-- Services Submenu -->
            <div class="border-b border-gray-100">
                <button id="mobile-services-btn"
                    class="w-full flex justify-between items-center text-gray-700 hover:text-blue-600 font-medium py-2">
                    <span>{{ __('nav.services') }}</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 transition-transform" id="mobile-services-icon"></i>
                </button>
                <div id="mobile-services-menu" class="hidden ltr:pr-4 rtl:pl-4 space-y-2 mt-2 mb-2">
                    <a href="{{ route('services.audit') }}"
                        class="block text-gray-600 hover:text-blue-600 py-2 text-sm">• {{ __('nav.audit') }}</a>
                    <a href="{{ route('services.tax') }}" class="block text-gray-600 hover:text-blue-600 py-2 text-sm">•
                        {{ __('nav.tax') }}</a>
                    <a href="{{ route('services.corporate') }}"
                        class="block text-gray-600 hover:text-blue-600 py-2 text-sm">• {{ __('nav.corporate') }}</a>
                    <a href="{{ route('services.advisory') }}"
                        class="block text-gray-600 hover:text-blue-600 py-2 text-sm">• {{ __('nav.advisory') }}</a>
                    <a href="{{ route('services.legal') }}"
                        class="block text-gray-600 hover:text-blue-600 py-2 text-sm">• {{ __('nav.legal') }}</a>
                    <a href="{{ route('services.advanced') }}"
                        class="block text-gray-600 hover:text-blue-600 py-2 text-sm">• {{ __('nav.advanced') }}</a>
                </div>
            </div>

            <!-- ISO Dropdown Mobile -->
            <div class="border-b border-gray-100">
                <button id="mobile-iso-btn"
                    class="w-full flex justify-between items-center text-gray-700 hover:text-blue-600 font-medium py-2">
                    <span>{{ __('nav.iso_training') }}</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 transition-transform" id="mobile-iso-icon"></i>
                </button>
                <div id="mobile-iso-menu" class="hidden ltr:pr-4 rtl:pl-4 space-y-2 mt-2 mb-2">
                    <a href="{{ route('services.iso.category', 'quality') }}"
                        class="block text-gray-600 hover:text-blue-600 py-2 text-sm">•
                        {{ __('iso.categories.quality') }}</a>
                    <a href="{{ route('services.iso.category', 'environment') }}"
                        class="block text-gray-600 hover:text-blue-600 py-2 text-sm">•
                        {{ __('iso.categories.environment') }}</a>
                    <a href="{{ route('services.iso.category', 'health_safety') }}"
                        class="block text-gray-600 hover:text-blue-600 py-2 text-sm">•
                        {{ __('iso.categories.health_safety') }}</a>
                    <a href="{{ route('services.iso.category', 'food_agriculture') }}"
                        class="block text-gray-600 hover:text-blue-600 py-2 text-sm">•
                        {{ __('iso.categories.food_agriculture') }}</a>
                    <a href="{{ route('services.iso.category', 'cybersecurity') }}"
                        class="block text-gray-600 hover:text-blue-600 py-2 text-sm">•
                        {{ __('iso.categories.cybersecurity') }}</a>
                    <a href="{{ route('services.iso.category', 'innovation') }}"
                        class="block text-gray-600 hover:text-blue-600 py-2 text-sm">•
                        {{ __('iso.categories.innovation') }}</a>
                    <a href="{{ route('services.iso.category', 'ai') }}"
                        class="block text-gray-600 hover:text-blue-600 py-2 text-sm">• {{ __('iso.categories.ai') }}</a>
                    <a href="{{ route('services.iso.category', 'space') }}"
                        class="block text-gray-600 hover:text-blue-600 py-2 text-sm">•
                        {{ __('iso.categories.space') }}</a>
                </div>
            </div>
        </div>

        <a href="{{ route('industries') }}"
            class="mobile-link text-gray-700 hover:text-blue-600 font-medium py-2 border-b border-gray-100">{{ __('nav.industries') }}</a>

        <a href="{{ route('achievements') }}"
            class="mobile-link text-gray-700 hover:text-blue-600 font-medium py-2 border-b border-gray-100">{{ __('nav.achievements') }}</a>

        <a href="{{ route('investments') }}"
            class="mobile-link text-gray-700 hover:text-blue-600 font-medium py-2 border-b border-gray-100">{{ __('nav.investment_opportunities') }}</a>

        <a href="{{ route('knowledge-center') }}"
            class="mobile-link text-gray-700 hover:text-blue-600 font-medium py-2 border-b border-gray-100">{{ __('nav.knowledge_center') }}</a>

        <a href="{{ route('faq') }}"
            class="mobile-link text-gray-700 hover:text-blue-600 font-medium py-2 border-b border-gray-100">{{ __('nav.faq') }}</a>

        <a href="{{ route('contact') }}"
            class="mobile-link text-gray-700 hover:text-blue-600 font-medium py-2 border-b border-gray-100">{{ __('nav.contact') }}</a>

        @auth
            @if(Auth::user()->hasRole('admin'))
                <a href="{{ route('dashboard') }}"
                    class="mobile-link text-gray-700 hover:text-blue-600 font-medium py-2 border-b border-gray-100">{{ __('nav.dashboard') }}</a>
            @endif
            <a href="{{ route('profile.edit') }}"
                class="mobile-link text-gray-700 hover:text-blue-600 font-medium py-2 border-b border-gray-100">{{ __('nav.profile') }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="text-red-600 hover:text-red-700 font-medium py-2 w-full text-start">{{ __('nav.logout') }}</button>
            </form>
        @else
            <a href="{{ route('login') }}"
                class="mobile-link text-gray-700 hover:text-blue-600 font-medium py-2 border-b border-gray-100">{{ __('nav.login') }}</a>
            <a href="{{ route('register') }}"
                class="bg-blue-600 text-white py-3 rounded-lg font-bold w-full mt-2 shadow-md text-center block">
                {{ __('nav.register') }}
            </a>
        @endauth
    </div>
    </div>
</nav>

<script>
    // Profile Dropdown Logic (Desktop)
    const profileBtn = document.getElementById('profile-dropdown-btn');
    const profileMenu = document.getElementById('profile-dropdown-menu');

    if (profileBtn && profileMenu) {
        profileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            profileMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
                profileMenu.classList.add('hidden');
            }
        });
    }

    // Mobile Menu Logic
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileLinks = document.querySelectorAll('.mobile-link');

    if (menuBtn) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
        });
    });

    // Mobile Services Submenu
    const mobileServicesBtn = document.getElementById('mobile-services-btn');
    const mobileServicesMenu = document.getElementById('mobile-services-menu');
    const mobileServicesIcon = document.getElementById('mobile-services-icon');

    if (mobileServicesBtn) {
        mobileServicesBtn.addEventListener('click', () => {
            mobileServicesMenu.classList.toggle('hidden');
            mobileServicesIcon.style.transform = mobileServicesMenu.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
        });
    }

    // Mobile ISO Submenu
    const mobileIsoBtn = document.getElementById('mobile-iso-btn');
    const mobileIsoMenu = document.getElementById('mobile-iso-menu');
    const mobileIsoIcon = document.getElementById('mobile-iso-icon');

    if (mobileIsoBtn) {
        mobileIsoBtn.addEventListener('click', () => {
            mobileIsoMenu.classList.toggle('hidden');
            mobileIsoIcon.style.transform = mobileIsoMenu.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
        });
    }
</script>