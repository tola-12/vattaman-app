<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#059669">

    <title>ចូលប្រើប្រាស់ | Vattaman</title>

    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Kantumruy Pro', 'Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Kantumruy Pro', 'Inter', sans-serif;
        }

        /* Background */
        .page-bg {
            background: #f8fafc;
        }

        /* Left Image Panel */
        .image-panel {
            background: #0f172a;
        }

        .office-image {
            object-fit: cover;
            object-position: right;
        }

        .image-panel::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, .82), rgba(15, 23, 42, .35) 58%, rgba(5, 150, 105, .48));
            z-index: 1;
        }

        .image-panel > :not(.office-image) {
            z-index: 2;
        }

        .gradient-text {
            background: linear-gradient(100deg, #2563eb, #059669);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gradient-btn {
            background: linear-gradient(110deg, #2563eb, #059669);
        }

        /* Entrance Animations */
        .fade-up {
            animation: fadeUp .8s ease both;
        }

        .fade-up-delay {
            animation: fadeUp .8s .15s ease both;
        }

        .fade-up-delay-2 {
            animation: fadeUp .8s .3s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-12px);
            }
        }

        .floating {
            animation: float 5s ease-in-out infinite;
        }

        .floating-delay {
            animation: float 5s 1.5s ease-in-out infinite;
        }

        /* Form */
        .form-input {
            transition: all .25s ease;
        }

        .form-input:focus {
            border-color: #2563eb;
            background: white;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .10);
        }

        .input-icon {
            transition: color .25s ease;
        }

        .input-group:focus-within .input-icon {
            color: #2563eb;
        }

        /* Button */
        .submit-btn {
            transition: all .3s ease;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(37, 99, 235, .25);
        }

        .submit-btn:active {
            transform: scale(.98);
        }

        /* Password strength */
        .strength-bar {
            transition: all .3s ease;
        }

        /* Reduced motion */
        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>


<body class="page-bg min-h-screen">

    <main class="min-h-screen w-full grid lg:h-screen lg:grid-cols-[55%_45%] xl:grid-cols-[58%_42%]">

        <!-- ================================= -->
        <!-- LEFT: IMAGE / BRAND SECTION      -->
        <!-- ================================= -->

        <section
            class="image-panel relative min-h-[280px] h-[38vh] sm:h-[42vh] lg:h-screen lg:min-h-0 w-full overflow-hidden flex flex-col justify-between p-7 sm:p-12 text-white">
            <img src="{{ asset('images/vattaman-office.png') }}" alt="Vattaman office"
                class="office-image absolute inset-0 h-full w-full object-cover">

            <!-- Decorative Shapes -->
            <div class="absolute w-80 h-80 rounded-full bg-blue-400/20 blur-3xl -top-32 -left-32"></div>

            <div class="absolute w-80 h-80 rounded-full bg-emerald-400/20 blur-3xl -bottom-32 -right-32"></div>


            <!-- Brand -->
            <div class="relative z-10 fade-up">

                <a href="/" class="inline-flex items-center gap-3">

                    <div
                        class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-xl border border-white/30 flex items-center justify-center font-extrabold text-2xl">
                        V
                    </div>

                    <div>
                        <h1 class="text-2xl font-extrabold tracking-tight">
                            Vattaman
                        </h1>

                        <p class="text-[10px] tracking-[3px] text-white/70">
                            SMART HR & ATTENDANCE
                        </p>
                    </div>

                </a>

            </div>


            <!-- Main Introduction -->
            <div class="relative z-10 max-w-xl my-10 lg:my-0 fade-up-delay">

                <div
                    class="inline-flex items-center gap-2 rounded-full px-4 py-2 bg-white/15 backdrop-blur-md border border-white/20 text-xs mb-6">

                    <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>

                    Smart Workforce Management

                </div>


                <h2 class="text-3xl sm:text-4xl xl:text-5xl font-extrabold leading-[1.3]">

                    គ្រប់គ្រងបុគ្គលិក

                    <span class="text-emerald-300">
                        កាន់តែឆ្លាតវៃ
                    </span>

                    និងមានប្រសិទ្ធភាព។

                </h2>


                <p class="mt-6 text-sm sm:text-base text-white/80 leading-8 max-w-md">

                    បច្ចេកវិទ្យាទំនើបសម្រាប់គ្រប់គ្រងវត្តមាន
                    វេនការងារ ការឈប់សម្រាក និងរបាយការណ៍
                    ក្នុងប្រព័ន្ធតែមួយ។

                </p>


                <!-- Feature Tags -->
                <div class="flex flex-wrap gap-3 mt-8">

                    <span class="px-4 py-2 rounded-xl bg-white/15 backdrop-blur-md border border-white/20 text-xs">
                        QR Attendance
                    </span>

                    <span class="px-4 py-2 rounded-xl bg-white/15 backdrop-blur-md border border-white/20 text-xs">
                        GPS Verification
                    </span>

                    <span class="px-4 py-2 rounded-xl bg-white/15 backdrop-blur-md border border-white/20 text-xs">
                        HR Management
                    </span>

                </div>

            </div>


            <!-- Floating Information Card -->
            <div class="relative z-10 hidden lg:block fade-up-delay-2">

                <div
                    class="floating inline-flex items-center gap-4 p-4 rounded-2xl bg-white/15 backdrop-blur-xl border border-white/25 shadow-xl">

                    <div class="w-12 h-12 rounded-xl bg-emerald-400/30 flex items-center justify-center">

                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>

                    </div>

                    <div>
                        <p class="text-sm font-bold">
                            Work Smarter, Not Harder
                        </p>

                        <p class="text-xs text-white/70 mt-1">
                            One platform for your workforce.
                        </p>
                    </div>

                </div>

            </div>

        </section>



        <!-- RIGHT: LOGIN PANEL -->
        <section class="relative flex w-full items-center justify-center px-5 py-12 sm:px-8 lg:h-screen lg:overflow-y-auto lg:px-10 xl:px-14 bg-white">
            <div class="absolute right-0 top-0 h-40 w-40 rounded-full bg-blue-100/70 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 h-32 w-32 rounded-full bg-emerald-100/70 blur-3xl"></div>

            <div class="relative w-full max-w-md sm:max-w-lg lg:max-w-md xl:max-w-lg">
                <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-blue-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    ត្រឡប់ទៅទំព័រដើម
                </a>

                <div class="mb-8 fade-up-delay">
                    <div class="mb-5 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-emerald-600 text-lg font-extrabold text-white shadow-lg shadow-blue-200">
                        V
                    </div>
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-emerald-600">Vattaman Account</p>
                    <h2 class="text-3xl font-extrabold text-slate-900">ចូលប្រើប្រាស់ប្រព័ន្ធ</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-500">សូមបញ្ចូលព័ត៌មានរបស់អ្នក ដើម្បីចូលទៅកាន់ផ្ទាំងគ្រប់គ្រង។</p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-700">
                        <p class="mb-2 font-bold">មិនអាចចូលប្រើប្រាស់បានទេ</p>
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5 fade-up-delay-2">
                    @csrf

                    <div class="input-group">
                        <label for="email" class="mb-2 block text-xs font-bold text-slate-700">
                            អ៊ីមែល <span class="font-normal text-slate-400">(Email Address)</span>
                        </label>
                        <div class="relative">
                            <svg class="input-icon absolute left-4 top-1/2 w-5 h-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                            </svg>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                                placeholder="name@vattaman.kh"
                                class="form-input w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3.5 pl-12 pr-4 text-sm outline-none">
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="password" class="mb-2 block text-xs font-bold text-slate-700">
                            ពាក្យសម្ងាត់ <span class="font-normal text-slate-400">(Password)</span>
                        </label>
                        <div class="relative">
                            <svg class="input-icon absolute left-4 top-1/2 w-5 h-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 10V7a5 5 0 0110 0v3m-12 0h14v11H5V10z"/>
                            </svg>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                placeholder="បញ្ចូលពាក្យសម្ងាត់"
                                class="form-input w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3.5 pl-12 pr-20 text-sm outline-none">
                            <button type="button" id="togglePassword" aria-label="បង្ហាញពាក្យសម្ងាត់" aria-pressed="false"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-blue-600 hover:text-emerald-600 transition">
                                បង្ហាញ
                            </button>
                        </div>
                    </div>

                    <label class="flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        ចងចាំការចូលប្រើប្រាស់
                    </label>

                    <button id="loginButton" type="submit"
                        class="submit-btn gradient-btn flex w-full items-center justify-center gap-2 rounded-xl py-4 text-sm font-bold text-white shadow-lg shadow-blue-200/60">
                        <span id="loginButtonText">ចូលប្រើប្រាស់</span>
                        <svg id="loginButtonArrow" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7-7 7"/>
                        </svg>
                        <svg id="loginSpinner" class="hidden w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                        </svg>
                    </button>
                </form>

                @if(app()->isLocal())
                    <div class="mt-6 grid grid-cols-2 gap-2 border-t border-slate-100 pt-5">
                        <button type="button" onclick="fillDemo('admin@vattaman.kh', 'password123')"
                            class="rounded-xl border border-blue-200/80 bg-blue-50 px-3 py-2.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                            HR / Admin Demo
                        </button>
                        <button type="button" onclick="fillDemo('staff001@vattaman.kh', 'password123')"
                            class="rounded-xl border border-emerald-200/80 bg-emerald-50 px-3 py-2.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100">
                            Staff PWA Demo
                        </button>
                    </div>
                @endif


                <p class="mt-7 text-center text-[10px] text-slate-400">
                    &copy; {{ date('Y') }} Vattaman Smart HR &amp; Attendance System
                </p>
            </div>
        </section>

    </main>

    <!-- ================================= -->
    <!-- JAVASCRIPT INTERACTIONS           -->
    <!-- ================================= -->

    <script>
        const passwordInput = document.getElementById('password');
        const togglePasswordButton = document.getElementById('togglePassword');

        togglePasswordButton.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            togglePasswordButton.textContent = isHidden ? 'លាក់' : 'បង្ហាញ';
            togglePasswordButton.setAttribute('aria-pressed', String(isHidden));
            togglePasswordButton.setAttribute('aria-label', isHidden ? 'លាក់ពាក្យសម្ងាត់' : 'បង្ហាញពាក្យសម្ងាត់');
        });

        function fillDemo(email, password) {
            document.getElementById('email').value = email;
            passwordInput.value = password;
            document.getElementById('email').focus();
        }

        const loginForm = document.querySelector('form[action="{{ route('login') }}"]');
        const loginButton = document.getElementById('loginButton');
        const loginButtonText = document.getElementById('loginButtonText');
        const loginButtonArrow = document.getElementById('loginButtonArrow');
        const loginSpinner = document.getElementById('loginSpinner');

        loginForm.addEventListener('submit', function () {
            if (!loginForm.checkValidity()) {
                return;
            }

            loginButton.disabled = true;
            loginButton.classList.add('cursor-not-allowed', 'opacity-80');
            loginButtonText.textContent = 'កំពុងចូលប្រើប្រាស់...';
            loginButtonArrow.classList.add('hidden');
            loginSpinner.classList.remove('hidden');
        });
    </script>

</body>

</html>
