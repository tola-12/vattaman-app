<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#059669">
    <title>@yield('title', 'ផ្ទាំងគ្រប់គ្រង') - Vattaman</title>

    <!-- PWA Manifest -->
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

    <!-- Google Fonts: Kantumruy Pro & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS & Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Kantumruy Pro"', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex" x-data="{ sidebarOpen: false }">

    @php
        $pendingLeaveBadge = \App\Models\LeaveRequest::where('status', 'pending')->count();
        $isAttendanceGroup = request()->routeIs('admin.leaves.*', 'admin.qr.*');
        $isReportsGroup    = request()->routeIs('admin.attendance.*', 'admin.reports.*');
        $isOrgGroup        = request()->routeIs('admin.staff.*', 'admin.departments.*', 'admin.schedules.*', 'admin.tasks.*');
        $isSystemGroup     = request()->routeIs('admin.audit-logs.*', 'admin.settings.*');
    @endphp

    <!-- Mobile Backdrop Overlay -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity
        class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden" style="display: none;"></div>

    <!-- LEFT VERTICAL SIDEBAR -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 flex flex-col transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-auto">

        <!-- Brand Logo Header -->
        <div class="h-16 px-5 border-b border-slate-100 flex items-center justify-between flex-shrink-0">
            <a href="{{ route('admin.attendance.dashboard') }}" class="flex items-center space-x-3 group">
                <div class="w-9 h-9 bg-gradient-to-br from-blue-600 to-emerald-600 text-white rounded-xl flex items-center justify-center shadow-md shadow-emerald-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                        </path>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="font-bold text-lg tracking-tight bg-gradient-to-r from-blue-700 to-emerald-600 bg-clip-text text-transparent leading-none">
                        Vattaman
                    </span>
                    <span class="text-[10px] font-medium text-slate-400 tracking-wider uppercase mt-0.5">
                        Smart Attendance
                    </span>
                </div>
            </a>

            <!-- Close button on Mobile -->
            <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation Links (Scrollable) -->
        <nav class="flex-1 px-3 py-4 space-y-2 overflow-y-auto">

            <!-- Group 1: វត្តមាន & ច្បាប់ (Accordion Sub-menu) -->
            <div x-data="{ open: {{ $isAttendanceGroup ? 'true' : 'false' }} }">
                <button type="button" @click="open = !open"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $isAttendanceGroup ? 'bg-blue-50/80 text-blue-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-5 h-5 {{ $isAttendanceGroup ? 'text-blue-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        <span>វត្តមាន & ច្បាប់</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        @if($pendingLeaveBadge > 0)
                            <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-amber-500 text-white">{{ $pendingLeaveBadge }}</span>
                        @endif
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>

                <div x-show="open" class="mt-1 ml-4 pl-3 border-l-2 border-slate-100 space-y-1">
                    <a href="{{ route('admin.attendance.dashboard') }}"
                        class="block px-3 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.attendance.dashboard') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        ផ្ទាំងវត្តមានប្រចាំថ្ងៃ
                    </a>
                    <a href="{{ route('admin.leaves.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.leaves.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        <span>សំណើសុំច្បាប់</span>
                        @if($pendingLeaveBadge > 0)
                            <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs('admin.leaves.*') ? 'bg-white text-blue-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $pendingLeaveBadge }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('admin.qr.kiosk') }}" target="_blank"
                        class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-emerald-700 bg-emerald-50/70 hover:bg-emerald-100 transition">
                        <span class="flex items-center">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2 animate-ping"></span>
                            អេក្រង់ QR Kiosk
                        </span>
                        <span>&nearr;</span>
                    </a>
                </div>
            </div>

            <!-- Group 2: គ្រប់គ្រងស្ថាប័ន (Accordion Sub-menu) -->
            <div x-data="{ open: {{ $isOrgGroup ? 'true' : 'false' }} }">
                <button type="button" @click="open = !open"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $isOrgGroup ? 'bg-blue-50/80 text-blue-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-5 h-5 {{ $isOrgGroup ? 'text-blue-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>គ្រប់គ្រងស្ថាប័ន</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="open" class="mt-1 ml-4 pl-3 border-l-2 border-slate-100 space-y-1">
                    <a href="{{ route('admin.staff.index') }}"
                        class="block px-3 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.staff.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        បញ្ជីបុគ្គលិក (Staff)
                    </a>
                    <a href="{{ route('admin.departments.index') }}"
                        class="block px-3 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.departments.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        ដេប៉ាតឺម៉ង់ (Departments)
                    </a>
                    <a href="{{ route('admin.schedules.index') }}"
                        class="block px-3 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.schedules.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        ម៉ោងធ្វើការ (Work Shifts)
                    </a>
                    <a href="{{ route('admin.tasks.index') }}"
                        class="block px-3 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.tasks.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        តាមដានកិច្ចការ (Staff Tasks)
                    </a>
                </div>
            </div>

            <!-- Group 3: ប្រព័ន្ធ & សវនកម្ម (Accordion Sub-menu) -->
            <div x-data="{ open: {{ $isSystemGroup ? 'true' : 'false' }} }">
                <button type="button" @click="open = !open"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $isSystemGroup ? 'bg-blue-50/80 text-blue-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-5 h-5 {{ $isSystemGroup ? 'text-blue-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>ការកំណត់ & សុវត្ថិភាព</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="open" class="mt-1 ml-4 pl-3 border-l-2 border-slate-100 space-y-1">
                    <a href="{{ route('admin.audit-logs.index') }}"
                        class="block px-3 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.audit-logs.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        ប្រវត្តិសកម្មភាព & GPS
                    </a>
                    <a href="{{ route('admin.settings.index') }}"
                        class="block px-3 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.settings.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        ព័ត៌មានស្ថាប័ន & ទីតាំង
                    </a>
                </div>
            </div>

        </nav>

        <!-- Sidebar Bottom: Quick Switch to Staff PWA -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/70">
            <a href="{{ route('staff.dashboard') }}"
                class="w-full py-2.5 px-3 rounded-xl bg-gradient-to-r from-blue-600 to-emerald-600 hover:opacity-95 text-white text-xs font-semibold flex items-center justify-center space-x-2 shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                    </path>
                </svg>
                <span>បើកផ្ទាំងស្កេនបុគ្គលិក</span>
            </a>
        </div>
    </aside>

    <!-- RIGHT MAIN WRAPPER -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Slim Header Bar -->
        <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center space-x-3">
                <!-- Mobile Sidebar Toggle Button -->
                <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <h2 class="text-sm sm:text-base font-bold text-slate-800 truncate">
                    @yield('title', 'ផ្ទាំងគ្រប់គ្រង')
                </h2>
            </div>

            <!-- Right User Profile & Logout -->
            <div class="flex items-center space-x-3">
                <div class="hidden sm:flex items-center space-x-2.5 pr-3 border-r border-slate-200">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center">
                        {{ mb_substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="text-left">
                        <p class="text-xs font-bold text-slate-800 leading-none">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ auth()->user()->role?->display_name ?? 'អ្នកគ្រប់គ្រងប្រព័ន្ធ' }}</p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="px-3 py-1.5 rounded-xl text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition">
                        ចាកចេញ
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @if(session('success'))
                <div class="mb-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center space-x-2 shadow-sm">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm shadow-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200 py-4 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-2">
                <div>
                    &copy; {{ date('Y') }} <strong class="text-slate-700">Vattaman</strong>. រក្សាសិទ្ធិគ្រប់យ៉ាង។
                </div>
                <div class="flex items-center space-x-3 text-slate-400">
                    <span class="inline-flex items-center text-emerald-600 font-medium">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1.5"></span> GPS Geofencing Active
                    </span>
                    <span>•</span>
                    <span>Vattaman Smart Attendance PWA</span>
                </div>
            </div>
        </footer>

    </div>

    @stack('scripts')
    @include('components.ai-chatbot')
</body>
</html>
