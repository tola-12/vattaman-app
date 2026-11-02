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
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-slate-50 min-h-screen flex flex-col text-slate-800 antialiased selection:bg-blue-600 selection:text-white">

    @php
        $pendingLeavesCount = rescue(fn () => \App\Models\LeaveRequest::where('status', 'PENDING')->count(), 0);
        $nowCambodia = \Carbon\Carbon::now('Asia/Phnom_Penh');
        $shiftLabel = match (true) {
            $nowCambodia->hour >= 7 && $nowCambodia->hour < 12 => 'វេនព្រឹក (08:00 - 12:00)',
            $nowCambodia->hour >= 12 && $nowCambodia->hour < 14 => 'សម្រាកថ្ងៃត្រង់ (12:00 - 14:00)',
            $nowCambodia->hour >= 14 && $nowCambodia->hour < 18 => 'វេនរសៀល (14:00 - 18:00)',
            default => 'ក្រៅម៉ោងការងារ',
        };
    @endphp

    <!-- Top Navigation Header -->
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40 shadow-xs transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <!-- Left: Logo & Brand -->
                <div class="flex items-center space-x-3 lg:space-x-6">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center space-x-3 text-blue-600 font-bold text-xl group flex-shrink-0 transition">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-700 via-blue-600 to-indigo-600 text-white flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:scale-105 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                </path>
                            </svg>
                        </div>
                        <div class="hidden sm:block">
                            <span class="tracking-tight text-slate-900 group-hover:text-blue-600 transition font-extrabold text-base">FLC Admin</span>
                            <span class="block text-[10px] text-slate-400 font-semibold tracking-wider uppercase">Attendance System</span>
                        </div>
                    </a>

                    <!-- Desktop Main Navigation Menu -->
                    <nav class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('admin.attendance.dashboard') }}"
                            class="px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold transition flex items-center space-x-1.5 {{ request()->routeIs('admin.attendance.*') || request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                            <span>វត្តមានបុគ្គលិក</span>
                        </a>

                        <a href="{{ route('admin.leaves.index') }}"
                            class="px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold transition flex items-center space-x-1.5 {{ request()->routeIs('admin.leaves.*') ? 'bg-blue-50 text-blue-700 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span>ច្បាប់សម្រាក</span>
                            @if($pendingLeavesCount > 0)
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    {{ $pendingLeavesCount }}
                                </span>
                            @endif
                        </a>

                        <a href="{{ route('admin.staff.index') }}"
                            class="px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold transition flex items-center space-x-1.5 {{ request()->routeIs('admin.staff.*') ? 'bg-blue-50 text-blue-700 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span>គ្រប់គ្រងបុគ្គលិក</span>
                        </a>

                        <a href="{{ route('admin.audit-logs.index') }}"
                            class="px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold transition flex items-center space-x-1.5 {{ request()->routeIs('admin.audit-logs.*') ? 'bg-blue-50 text-blue-700 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>កំណត់ត្រាសវនកម្ម</span>
                        </a>

                        <a href="{{ route('admin.settings.index') }}"
                            class="px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold transition flex items-center space-x-1.5 {{ request()->routeIs('admin.settings.*') ? 'bg-blue-50 text-blue-700 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>ការកំណត់ប្រព័ន្ធ</span>
                        </a>
                    </nav>
                </div>

                <!-- Center: Cambodia Time Widget (Desktop & Large Screens) -->
                <div class="hidden xl:flex items-center space-x-2.5 bg-slate-100/80 px-3.5 py-1.5 rounded-2xl border border-slate-200/80 text-xs">
                    <span class="text-sm">🇰🇭</span>
                    <span class="text-slate-600 font-medium">{{ $nowCambodia->format('d/m/Y') }}</span>
                    <span class="text-slate-300">|</span>
                    <div class="flex items-center space-x-1.5 font-mono font-bold text-blue-700">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                        <span id="adminLiveClock">{{ $nowCambodia->format('h:i:s A') }}</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-white text-slate-700 text-[10px] font-bold border border-slate-200 shadow-2xs">
                        {{ $shiftLabel }}
                    </span>
                </div>

                <!-- Right Action Buttons -->
                <div class="flex items-center space-x-2.5">
                    
                    <!-- Quick QR Kiosk Button -->
                    <a href="{{ route('admin.qr.kiosk') }}" target="_blank"
                        class="px-3 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-xs transition flex items-center space-x-1.5"
                        title="បើកផ្ទាំង Dynamic QR Kiosk លើអេក្រង់ធំ">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>ផ្ទាំង Kiosk</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                    </a>

                    <!-- Staff Portal Switcher -->
                    <a href="{{ route('staff.dashboard') }}"
                        class="hidden sm:inline-flex px-3 py-2 text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-xl transition items-center space-x-1"
                        title="ចូលទៅកាន់ផ្ទាំងបុគ្គលិក">
                        <span>📱 ផ្ទាំងបុគ្គលិក</span>
                    </a>

                    @auth
                        <!-- User Profile Badge & Logout -->
                        <div class="hidden sm:flex items-center space-x-2 pl-2 border-l border-slate-200">
                            <div class="text-right">
                                <p class="text-xs font-bold text-slate-800 leading-tight">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] text-blue-600 font-semibold">{{ auth()->user()->role?->display_name ?? 'Admin' }}</p>
                            </div>

                            <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold flex items-center justify-center text-xs shadow-xs">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </div>
                        </div>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                class="p-2 text-slate-400 hover:text-rose-600 rounded-xl hover:bg-rose-50 transition"
                                title="ចាកចេញពីប្រព័ន្ធ">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                    </path>
                                </svg>
                            </button>
                        </form>
                    @endauth

                    <!-- Mobile Menu Hamburger Button -->
                    <button type="button" id="mobileMenuToggle" aria-label="បើកម៉ឺនុយ"
                        class="md:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition focus:outline-hidden">
                        <svg id="menuIconOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg id="menuIconClose" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-5 space-y-1.5 shadow-lg">
            @auth
                <div class="flex items-center space-x-3 pb-3 mb-2 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-sm shadow-xs">
                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ auth()->user()->role?->display_name ?? 'Admin' }} ({{ auth()->user()->employee_code }})</p>
                    </div>
                </div>
            @endauth

            <a href="{{ route('admin.attendance.dashboard') }}"
                class="block px-3 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.attendance.*') || request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                📊 វត្តមានបុគ្គលិក
            </a>
            <a href="{{ route('admin.leaves.index') }}"
                class="block px-3 py-2 rounded-xl text-xs font-semibold transition flex justify-between items-center {{ request()->routeIs('admin.leaves.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                <span>🏖️ ច្បាប់សម្រាក (Leaves)</span>
                @if($pendingLeavesCount > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-amber-100 text-amber-800 font-bold font-mono">
                        {{ $pendingLeavesCount }}
                    </span>
                @endif
            </a>
            <a href="{{ route('admin.staff.index') }}"
                class="block px-3 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.staff.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                👥 គ្រប់គ្រងបុគ្គលិក
            </a>
            <a href="{{ route('admin.audit-logs.index') }}"
                class="block px-3 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.audit-logs.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                📜 កំណត់ត្រាសវនកម្ម
            </a>
            <a href="{{ route('admin.settings.index') }}"
                class="block px-3 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.settings.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                ⚙️ ការកំណត់ប្រព័ន្ធ
            </a>
            <a href="{{ route('admin.qr.kiosk') }}" target="_blank"
                class="block px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 flex items-center justify-between">
                <span>📺 ផ្ទាំង QR Kiosk (ស្កេនវត្តមាន)</span>
                <span class="text-blue-600 font-bold">↗</span>
            </a>
            <a href="{{ route('staff.dashboard') }}"
                class="block px-3 py-2 rounded-xl text-xs font-semibold text-blue-700 bg-blue-50">
                📱 ផ្ទាំងបុគ្គលិក (Staff Portal)
            </a>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

        <!-- Flash Notifications -->
        @if (session('success'))
            <div class="alert-box mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-start justify-between space-x-3 shadow-xs">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.closest('.alert-box').remove()" class="text-emerald-500 hover:text-emerald-700 p-1 text-xs">✕</button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert-box mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl flex items-start justify-between space-x-3 shadow-xs">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-rose-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.closest('.alert-box').remove()" class="text-rose-500 hover:text-rose-700 p-1 text-xs">✕</button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-4 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <div>
                &copy; {{ date('Y') }} <strong>FLC Attendance Management System</strong>. រក្សាសិទ្ធិគ្រប់យ៉ាង។
            </div>
            <div class="flex items-center space-x-3 font-medium">
                <span class="inline-flex items-center space-x-1 text-emerald-600">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>ប្រព័ន្ធដំណើរការប្រក្រតី</span>
                </span>
                <span>•</span>
                <span>PHP 8.3 & Laravel 12</span>
            </div>
        </div>
    </footer>

    <!-- Mobile Menu Toggle Script & Live Cambodia Clock -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('mobileMenuToggle');
            const menu = document.getElementById('mobileMenu');
            const iconOpen = document.getElementById('menuIconOpen');
            const iconClose = document.getElementById('menuIconClose');

            if (toggleBtn && menu) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = menu.classList.contains('hidden');
                    menu.classList.toggle('hidden');
                    if (iconOpen && iconClose) {
                        iconOpen.classList.toggle('hidden', isHidden);
                        iconClose.classList.toggle('hidden', !isHidden);
                    }
                });
            }

            // Live Cambodia Clock
            function updateAdminClock() {
                const options = {
                    timeZone: 'Asia/Phnom_Penh',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true
                };
                const clockEl = document.getElementById('adminLiveClock');
                if (clockEl) {
                    clockEl.innerText = (new Date()).toLocaleTimeString('en-US', options);
                }
            }
            setInterval(updateAdminClock, 1000);
            updateAdminClock();
        });
    </script>

    @stack('scripts')
</body>

</html>
