<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - FLC Attendance</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-slate-50 min-h-screen flex flex-col text-slate-800 antialiased">
    <!-- Navbar -->
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Left: Logo & Desktop Navigation Links -->
                <div class="flex items-center space-x-3 lg:space-x-6">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center space-x-2.5 text-blue-600 font-bold text-xl group flex-shrink-0 transition">
                        <div
                            class="w-9 h-9 bg-blue-600 text-white rounded-xl flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:bg-blue-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                </path>
                            </svg>
                        </div>
                        <span class="tracking-tight hidden sm:inline text-slate-900 group-hover:text-blue-600 transition">FLC Admin</span>
                    </a>

                    <!-- Single Clean Desktop Navigation -->
                    <nav class="hidden md:flex items-center space-x-1 lg:space-x-1.5">
                        <a href="{{ route('admin.attendance.dashboard') }}"
                            class="px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.attendance.*') || request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700 font-semibold shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            វត្តមានបុគ្គលិក
                        </a>
                        <a href="{{ route('admin.leaves.index') }}"
                            class="px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.leaves.*') ? 'bg-blue-50 text-blue-700 font-semibold shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            ច្បាប់សម្រាក
                        </a>
                        <a href="{{ route('admin.staff.index') }}"
                            class="px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.staff.*') ? 'bg-blue-50 text-blue-700 font-semibold shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            គ្រប់គ្រងបុគ្គលិក
                        </a>
                        <a href="{{ route('admin.audit-logs.index') }}"
                            class="px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.audit-logs.*') ? 'bg-blue-50 text-blue-700 font-semibold shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            កំណត់ត្រាសវនកម្ម
                        </a>
                        <a href="{{ route('admin.settings.index') }}"
                            class="px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.settings.*') ? 'bg-blue-50 text-blue-700 font-semibold shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            ការកំណត់ប្រព័ន្ធ
                        </a>
                        <a href="{{ route('admin.qr.kiosk') }}" target="_blank"
                            class="px-3 py-2 rounded-xl text-sm font-medium text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 transition flex items-center space-x-1"
                            title="បើកផ្ទាំង QR Kiosk">
                            <span>ផ្ទាំង Kiosk</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                        </a>
                    </nav>
                </div>

                <!-- Right: Staff Portal Switch, User Info & Logout -->
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <a href="{{ route('staff.dashboard') }}"
                        class="hidden lg:inline-flex px-3 py-1.5 text-xs font-medium text-slate-600 hover:text-blue-700 bg-slate-100 hover:bg-blue-50 rounded-lg transition"
                        title="ចូលទៅកាន់ផ្ទាំងបុគ្គលិក">
                        ផ្ទាំងបុគ្គលិក
                    </a>

                    @auth
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-semibold text-slate-800 leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-slate-500">{{ auth()->user()->role?->display_name ?? 'Admin' }}</p>
                        </div>

                        <div
                            class="hidden sm:flex w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-semibold items-center justify-center text-sm border border-blue-200">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                class="p-2 text-slate-500 hover:text-rose-600 rounded-xl hover:bg-rose-50 transition"
                                title="ចាកចេញពីប្រព័ន្ធ">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                    </path>
                                </svg>
                            </button>
                        </form>
                    @endauth

                    <!-- Mobile Hamburger Button -->
                    <button type="button" id="mobileMenuToggle" aria-label="បើកម៉ឺនុយ"
                        class="md:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <svg id="menuIconOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg id="menuIconClose" class="w-6 h-6 hidden" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Complete Mobile Menu Dropdown -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-5 space-y-1.5">
            @auth
                <div class="flex items-center space-x-3 pb-3 mb-2 border-b border-slate-100">
                    <div
                        class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-sm border border-blue-200">
                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ auth()->user()->role?->display_name ?? 'Admin' }}
                            ({{ auth()->user()->employee_code }})
                        </p>
                    </div>
                </div>
            @endauth

            <a href="{{ route('admin.attendance.dashboard') }}"
                class="block px-3 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.attendance.*') || request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                វត្តមានបុគ្គលិក
            </a>
            <a href="{{ route('admin.leaves.index') }}"
                class="block px-3 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.leaves.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                ច្បាប់សម្រាក (Leaves)
            </a>
            <a href="{{ route('admin.staff.index') }}"
                class="block px-3 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.staff.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                គ្រប់គ្រងបុគ្គលិក
            </a>
            <a href="{{ route('admin.audit-logs.index') }}"
                class="block px-3 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.audit-logs.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                កំណត់ត្រាសវនកម្ម
            </a>
            <a href="{{ route('admin.settings.index') }}"
                class="block px-3 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.settings.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                ការកំណត់ប្រព័ន្ធ
            </a>
            <a href="{{ route('admin.qr.kiosk') }}" target="_blank"
                class="block px-3 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50 flex items-center justify-between">
                <span>ផ្ទាំង QR Kiosk (ស្កេនវត្តមាន)</span>
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
            </a>
            <a href="{{ route('staff.dashboard') }}"
                class="block px-3 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">
                ផ្ទាំងបុគ្គលិក (Staff Portal)
            </a>

            @auth
                <div class="pt-3 border-t border-slate-100">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-3 py-2.5 rounded-xl text-sm font-medium text-rose-600 hover:bg-rose-50 flex items-center space-x-2 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            <span>ចាកចេញពីប្រព័ន្ធ</span>
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Flash Notifications -->
        @if (session('success'))
            <div
                class="alert-box mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-start justify-between space-x-3 shadow-sm">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-emerald-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.closest('.alert-box').remove()"
                    class="text-emerald-500 hover:text-emerald-700 transition p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div
                class="alert-box mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl flex items-start justify-between space-x-3 shadow-sm">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-rose-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.closest('.alert-box').remove()"
                    class="text-rose-500 hover:text-rose-700 transition p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        @endif

        @if (session('warning'))
            <div
                class="alert-box mb-6 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl flex items-start justify-between space-x-3 shadow-sm">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-amber-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                    <span class="text-sm font-medium">{{ session('warning') }}</span>
                </div>
                <button type="button" onclick="this.closest('.alert-box').remove()"
                    class="text-amber-500 hover:text-amber-700 transition p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        @endif

        @if (session('info'))
            <div
                class="alert-box mb-6 p-4 bg-sky-50 border border-sky-200 text-sky-800 rounded-2xl flex items-start justify-between space-x-3 shadow-sm">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-sky-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium">{{ session('info') }}</span>
                </div>
                <button type="button" onclick="this.closest('.alert-box').remove()"
                    class="text-sky-500 hover:text-sky-700 transition p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-5 mt-auto">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-2">
            <div>
                &copy; {{ date('Y') }} Future Leader Center (FLC). រក្សាសិទ្ធិគ្រប់យ៉ាង។
            </div>
            <div class="flex items-center space-x-4 text-slate-400">
                <span>ប្រព័ន្ធស្កេនវត្តមានបុគ្គលិក</span>
                <span>•</span>
                <span>FLC Attendance System</span>
            </div>
        </div>
    </footer>

    <!-- Mobile Menu Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('mobileMenuToggle');
            const mobileMenu = document.getElementById('mobileMenu');
            const iconOpen = document.getElementById('menuIconOpen');
            const iconClose = document.getElementById('menuIconClose');

            function closeMobileMenu() {
                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                    iconOpen?.classList.remove('hidden');
                    iconClose?.classList.add('hidden');
                }
            }

            if (toggleBtn && mobileMenu) {
                toggleBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const isExpanded = !mobileMenu.classList.contains('hidden');
                    if (isExpanded) {
                        closeMobileMenu();
                    } else {
                        mobileMenu.classList.remove('hidden');
                        iconOpen?.classList.add('hidden');
                        iconClose?.classList.remove('hidden');
                    }
                });

                // Close on ESC key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        closeMobileMenu();
                    }
                });

                // Close when clicking outside header
                document.addEventListener('click', function(e) {
                    if (!mobileMenu.contains(e.target) && !toggleBtn.contains(e.target)) {
                        closeMobileMenu();
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
