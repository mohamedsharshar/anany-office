<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('contact.quote_title', ['default' => 'Request a Quote']) }} - {{ __('nav.app_name') }}</title>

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
            <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80"
                alt="Office Background" class="w-full h-full object-cover opacity-10">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-blue-900/90 to-blue-900/50"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-6">{{ __('services.audit.cta_button') }}</h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto leading-relaxed">
                {{ __('contact.quote_hero_desc', ['default' => 'Get a tailored price offer for your specific needs. Please fill out the form below.']) }}
            </p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="py-20 -mt-10 relative z-20">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100 max-w-4xl mx-auto">

                <div class="p-10 md:p-14 lg:p-16 bg-white">
                    <div class="mb-8 text-center">
                        <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ __('contact.form_title') }}</h2>
                        <p class="text-gray-600">{{ __('contact.form_desc') }}</p>
                    </div>

                    <div id="js-messages" class="hidden mb-4 rounded-lg p-4"></div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <strong
                                class="font-bold">{{ __('contact.quote_success_message', ['default' => 'Your quote request has been sent successfully.']) }}</strong>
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

                    <form id="quote-form" action="{{ route('quote.request') }}" method="POST"
                        enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2">{{ __('contact.name_placeholder') }}
                                    <span class="text-red-500">*</span></label>
                                <input type="text" name="name" required value="{{ old('name') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all"
                                    placeholder="{{ __('contact.name_placeholder') }}">
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2">{{ __('contact.phone_placeholder') }}
                                    <span class="text-red-500">*</span></label>
                                <input type="tel" name="phone" required value="{{ old('phone') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all"
                                    placeholder="{{ __('contact.phone_placeholder') }}">
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2">{{ __('contact.email_placeholder') }}
                                    <span class="text-red-500">*</span></label>
                                <input type="email" name="email" required value="{{ old('email') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all"
                                    placeholder="{{ __('contact.email_placeholder') }}">
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2">{{ __('contact.company_placeholder', ['default' => 'Company Name']) }}</label>
                                <input type="text" name="company" value="{{ old('company') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all"
                                    placeholder="{{ __('contact.company_placeholder', ['default' => 'Company Name']) }}">
                            </div>
                        </div>

                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2">{{ __('home.contact_form_service') }}</label>
                            <select name="service_type"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all cursor-pointer bg-white">
                                <option value="">{{ __('home.contact_form_service') }}</option>
                                <option value="audit" {{ old('service_type') == 'audit' ? 'selected' : '' }}>
                                    {{ __('home.contact_service_audit') }}
                                </option>
                                <option value="tax" {{ old('service_type') == 'tax' ? 'selected' : '' }}>
                                    {{ __('home.contact_service_tax') }}
                                </option>
                                <option value="legal" {{ old('service_type') == 'legal' ? 'selected' : '' }}>
                                    {{ __('home.contact_service_legal') }}
                                </option>
                                <option value="consulting" {{ old('service_type') == 'consulting' ? 'selected' : '' }}>
                                    {{ __('nav.advisory') }}</option>
                            </select>
                        </div>

                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2">{{ __('contact.file_upload_label', ['default' => 'Attach File (optional)']) }}</label>
                            <input type="file" name="file"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all bg-white"
                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <p class="text-xs text-gray-500 mt-1">
                                {{ __('contact.file_upload_help', ['default' => 'Max 10MB. PDF, DOC, Images.']) }}</p>
                        </div>

                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2">{{ __('contact.message_placeholder') }}</label>
                            <textarea rows="5" name="message"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all resize-none"
                                placeholder="{{ __('contact.message_details_placeholder', ['default' => 'Please describe your request details...']) }}">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20 flex items-center justify-center gap-2">
                            <i data-lucide="send" class="w-5 h-5 rtl:rotate-180"></i>
                            {{ __('contact.submit_quote_btn', ['default' => 'Submit Quote Request']) }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <x-footer />

    <script>
        lucide.createIcons();

        document.getElementById('quote-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const form = this;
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
                        // Do NOT set Content-Type header when sending FormData, browser sets it automatically with boundary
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
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    // Error
                    messagesDiv.className = 'mb-4 rounded-lg p-4 bg-red-100 text-red-700 border border-red-400';
                    window.scrollTo({ top: 0, behavior: 'smooth' });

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
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnContent;
                lucide.createIcons();
            }
        });
    </script>
</body>

</html>