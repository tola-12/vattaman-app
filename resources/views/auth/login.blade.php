<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#059669">
    <title>ចូលប្រើប្រាស់ប្រព័ន្ធ - Vattaman</title>

    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col justify-center items-center p-4">

    <div class="w-full max-w-md">
        <!-- Back to Home Link -->
        <div class="mb-4">
            <a href="{{ url('/') }}" class="inline-flex items-center text-xs font-medium text-slate-500 hover:text-blue-600 transition">
                &larr; ត្រឡប់ទៅទំព័រដើម
            </a>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/50 p-6 sm:p-8">

            <!-- Vattaman Logo Header -->
            <div class="flex flex-col items-center text-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-emerald-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/20 mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                        </path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-700 to-emerald-600 bg-clip-text text-transparent">
                    Vattaman
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    ចូលប្រើប្រាស់ប្រព័ន្ធគ្រប់គ្រងវត្តមានបុគ្គលិកឆ្លាតវៃ
                </p>
            </div>

            <!-- Success Alert (e.g. after logout) -->
            @if (session('success'))
                <div class="mb-4 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Error Alert -->
            @if ($errors->any())
                <div class="mb-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->
            <form id="loginForm" method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        អ៊ីមែល (Email Address)
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        autocomplete="email" inputmode="email"
                        placeholder="name@vattaman.kh"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-none transition">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold text-slate-700">
                            ពាក្យសម្ងាត់ (Password)
                        </label>
                    </div>
                    <div class="relative">
                        <input id="password" type="password" name="password" required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-none transition pr-14">
                        <button type="button" onclick="togglePassword(this)"
                            aria-label="បង្ហាញ ឬលាក់ពាក្យសម្ងាត់" aria-pressed="false"
                            class="absolute inset-y-0 right-3 flex items-center text-xs font-medium text-slate-400 hover:text-slate-600">
                            បង្ហាញ
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 mr-2">
                        <span>ចងចាំការចូលប្រើប្រាស់</span>
                    </label>
                </div>

                <button id="loginSubmitBtn" type="submit"
                    class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-emerald-600 hover:opacity-95 disabled:opacity-60 text-white font-semibold rounded-xl text-sm shadow-md shadow-emerald-500/15 transition">
                    ចូលប្រើប្រាស់ (Sign In)
                </button>
            </form>

            <!-- HR / Admin Account Notice (Replaces Public Sign Up) -->
            <div class="mt-5 p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-center">
                <p class="text-xs text-slate-600 leading-relaxed">
                    មិនទាន់មានគណនីបុគ្គលិកមែនទេ?
                    <span class="block text-[11px] text-slate-500 mt-0.5">
                        សូមទាក់ទងផ្នែក <strong class="text-slate-700">រដ្ឋបាល (HR / Admin)</strong> របស់ស្ថាប័នអ្នក ដើម្បីបង្កើតគណនី និងទទួលពាក្យសម្ងាត់។
                    </span>
                </p>
            </div>

            @if(app()->isLocal())
                <!-- 1-Click Demo Credentials Helper for Live Presentation -->
                <div class="mt-5 pt-4 border-t border-slate-100">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider text-center mb-2.5">
                        គណនីសាកល្បងរហ័ស (Demo Quick Fill)
                    </p>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" onclick="fillDemo('admin@vattaman.kh', 'password123')"
                            class="py-2 px-3 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200/80 text-xs font-semibold transition text-center">
                            HR / Admin Demo
                        </button>
                        <button type="button" onclick="fillDemo('staff001@vattaman.kh', 'password123')"
                            class="py-2 px-3 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-xs font-semibold transition text-center">
                            Staff PWA Demo
                        </button>
                    </div>
                </div>
            @endif

        </div>

        <p class="text-center text-[11px] text-slate-400 mt-6">
            &copy; {{ date('Y') }} Vattaman Smart Attendance System
        </p>
    </div>

    <script>
        function togglePassword(btn) {
            const pwdInput = document.getElementById('password');
            const isPassword = pwdInput.type === 'password';
            pwdInput.type = isPassword ? 'text' : 'password';
            btn.textContent = isPassword ? 'លាក់' : 'បង្ហាញ';
            btn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
        }

        function fillDemo(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }

        const loginForm = document.getElementById('loginForm');
        const loginSubmitBtn = document.getElementById('loginSubmitBtn');
        const defaultSubmitText = loginSubmitBtn ? loginSubmitBtn.textContent : '';

        if (loginForm && loginSubmitBtn) {
            loginForm.addEventListener('submit', () => {
                loginSubmitBtn.disabled = true;
                loginSubmitBtn.textContent = 'កំពុងផ្ទៀងផ្ទាត់...';
            });

            window.addEventListener('pageshow', () => {
                loginSubmitBtn.disabled = false;
                loginSubmitBtn.textContent = defaultSubmitText;
            });
        }
    </script>
</body>
</html>
