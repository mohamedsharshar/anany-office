<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('contact.title') }} - {{ __('nav.app_name') }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts (Cairo) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                    },
                    colors: {
                        blue: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="font-sans bg-gray-50 text-gray-800">

    <x-navbar />

    <!-- Hero Section -->
    <div class="relative bg-blue-900 text-white py-24 overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80"
                alt="Office Background" class="w-full h-full object-cover opacity-10">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-blue-900/90 to-blue-900/50"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-6">{{ __('contact.hero_title') }}</h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto leading-relaxed">
                {{ __('contact.hero_desc') }}
            </p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="py-20 -mt-10 relative z-20">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
                <div class="grid lg:grid-cols-2">

                    <!-- Contact Info & Map -->
                    <div
                        class="bg-blue-900 text-white p-10 md:p-14 lg:p-16 flex flex-col justify-between relative overflow-hidden">
                        <div
                            class="absolute top-0 right-0 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl -mr-20 -mt-20">
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl -ml-20 -mb-20">
                        </div>

                        <div class="relative z-10">
                            <h2 class="text-3xl font-bold mb-8">{{ __('contact.get_in_touch') }}</h2>

                            <div class="space-y-8">
                                <div class="flex items-start gap-5">
                                    <div
                                        class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i data-lucide="map-pin" class="w-6 h-6 text-blue-300"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white mb-1">{{ __('contact.address_label') }}
                                        </h3>
                                        <p class="text-blue-100 leading-relaxed">{{ __('contact.address') }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-5">
                                    <div
                                        class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i data-lucide="phone" class="w-6 h-6 text-blue-300"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white mb-1">{{ __('contact.phone_label') }}
                                        </h3>
                                        <div class="text-blue-100" dir="ltr">
                                            <p class="mb-1">{{ __('contact.phone_1') }}</p>
                                            <p>{{ __('contact.phone_2') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-start gap-5">
                                    <div
                                        class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i data-lucide="mail" class="w-6 h-6 text-blue-300"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white mb-1">{{ __('contact.email_label') }}
                                        </h3>
                                        <p class="text-blue-100">{{ __('contact.email') }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-5">
                                    <div
                                        class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i data-lucide="clock" class="w-6 h-6 text-blue-300"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white mb-1">
                                            {{ __('contact.working_hours_label') }}
                                        </h3>
                                        <p class="text-blue-100">{{ __('contact.working_hours') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Social Media Links (Optional) -->
                        <div class="mt-12 relative z-10">
                            <div class="flex gap-4">
                                <a href="#"
                                    class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-colors">
                                    <i data-lucide="facebook" class="w-5 h-5"></i>
                                </a>
                                <a href="#"
                                    class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-colors">
                                    <i data-lucide="linkedin" class="w-5 h-5"></i>
                                </a>
                                <a href="#"
                                    class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-colors">
                                    <i data-lucide="twitter" class="w-5 h-5"></i>
                                </a>
                            </div>
                        </div>

                    </div>

                    <!-- Contact Form -->
                    <div class="p-10 md:p-14 lg:p-16 bg-white">
                        <div class="mb-8">
                            <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ __('contact.form_title') }}</h2>
                            <p class="text-gray-600">{{ __('contact.form_desc') }}</p>
                        </div>

                        <div id="js-messages" class="hidden mb-4 rounded-lg p-4"></div>

                        @if(session('success'))
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                                role="alert">
                                <strong class="font-bold">{{ __('contact.success_message') }}</strong>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form id="contact-form" action="{{ route('contact.submit') }}" method="POST" class="space-y-6"
                            data-auth="{{ auth()->check() ? 'true' : 'false' }}">
                            @csrf
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 mb-2">{{ __('contact.name_placeholder') }}</label>
                                    <input type="text" name="name" required value="{{ old('name') }}"
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all"
                                        placeholder="{{ __('contact.name_placeholder') }}">
                                </div>
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 mb-2">{{ __('contact.phone_placeholder') }}</label>
                                    <input type="tel" name="phone" required value="{{ old('phone') }}"
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all"
                                        placeholder="{{ __('contact.phone_placeholder') }}">
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2">{{ __('contact.email_placeholder') }}</label>
                                <input type="email" name="email" required value="{{ old('email') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all"
                                    placeholder="{{ __('contact.email_placeholder') }}">
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2">{{ __('home.contact_form_service') }}</label>
                                <select name="service_interested_in"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all cursor-pointer bg-white">
                                    <option value="">{{ __('home.contact_form_service') }}</option>
                                    <option value="audit" {{ old('service_interested_in') == 'audit' ? 'selected' : '' }}>
                                        {{ __('home.contact_service_audit') }}
                                    </option>
                                    <option value="tax" {{ old('service_interested_in') == 'tax' ? 'selected' : '' }}>
                                        {{ __('home.contact_service_tax') }}
                                    </option>
                                    <option value="legal" {{ old('service_interested_in') == 'legal' ? 'selected' : '' }}>
                                        {{ __('home.contact_service_legal') }}
                                    </option>
                                    <option value="consulting" {{ old('service_interested_in') == 'consulting' ? 'selected' : '' }}>{{ __('nav.advisory') }}</option>
                                </select>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2">{{ __('contact.subject_placeholder') }}</label>
                                <input type="text" name="subject" value="{{ old('subject') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all"
                                    placeholder="{{ __('contact.subject_placeholder') }}">
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2">{{ __('contact.message_placeholder') }}</label>
                                <textarea rows="5" name="message" required
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all resize-none"
                                    placeholder="{{ __('contact.message_placeholder') }}">{{ old('message') }}</textarea>
                            </div>

                            <button type="submit"
                                class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20 flex items-center justify-center gap-2">
                                <i data-lucide="send" class="w-5 h-5 rtl:rotate-180"></i>
                                {{ __('contact.submit_btn') }}
                            </button>
                        </form>
                    </div>

                </div>
            </div>

            <!-- Map Section -->
            <div class="mt-16 bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                <div class="rounded-xl overflow-hidden h-[400px]">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d110461.34685141016!2d31.25848419688536!3d30.089868777088926!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145815f9b4b0e3f7%3A0x6b1428c830953!2sHeliopolis%2C%20Cairo%20Governorate!5e0!3m2!1sen!2seg!4v1700661138407!5m2!1sen!2seg"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <!-- Replaced incorrect coordinate with a generic Heliopolis embed -->
                </div>
            </div>

        </div>
    </div>

    <x-footer />

    <script>
        lucide.createIcons();

        document.getElementById('contact-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const form = this;
            const messagesDiv = document.getElementById('js-messages');
            const isAuth = form.dataset.auth === 'true';

            if (!isAuth) {
                messagesDiv.classList.remove('hidden');
                messagesDiv.className = 'mb-4 rounded-lg p-4 bg-yellow-100 text-yellow-700 border border-yellow-400';
                messagesDiv.innerHTML = '<strong class="font-bold">' + "{{ __('Please login first to send a message') }}" + '</strong> <a href="{{ route('login') }}" class="underline font-bold ml-2">{{ __('nav.login') }}</a>';
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnContent = submitBtn.innerHTML;
            const messagesDiv = document.getElementById('js-messages');

            // Reset messages
            messagesDiv.classList.add('hidden');
            messagesDiv.className = 'hidden mb-4 rounded-lg p-4';
            messagesDiv.innerHTML = '';

            // Disable button
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="animate-spin inline-block mr-2">⟳</span> ' + "{{ __('contact.submit_btn') }}...";

            try {
                const formData = new FormData(form);

                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const data = await response.json();

                messagesDiv.classList.remove('hidden');

                if (response.ok) {
                    // Success
                    form.reset();
                    messagesDiv.className = 'mb-4 rounded-lg p-4 bg-green-100 text-green-700 border border-green-400';
                    messagesDiv.innerHTML = `<strong class="font-bold">${data.message}</strong>`;
                } else {
                    // Error
                    messagesDiv.className = 'mb-4 rounded-lg p-4 bg-red-100 text-red-700 border border-red-400';

                    if (data.errors) {
                        let errorHtml = '<ul class="list-disc list-inside">';
                        for (const [key, messages] of Object.entries(data.errors)) {
                            messages.forEach(msg => {
                                errorHtml += `<li>${msg}</li>`;
                            });
                        }
                        errorHtml += '</ul>';
                        messagesDiv.innerHTML = errorHtml;
                    } else {
                        messagesDiv.innerHTML = data.message || 'Something went wrong. Please try again.';
                    }
                }

            } catch (error) {
                console.error('Error:', error);
                messagesDiv.classList.remove('hidden');
                messagesDiv.className = 'mb-4 rounded-lg p-4 bg-red-100 text-red-700 border border-red-400';
                messagesDiv.innerHTML = 'An unexpected error occurred. Please try again later.';
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnContent;
                // Re-initialize icons if button content changed (though here we restored original content which has the icon HTML)
                lucide.createIcons();
            }
        });
    </script>
</body>

</html>