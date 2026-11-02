<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - FLC Attendance</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
        
        $khmerDays = [
            'Monday' => 'ចន្ទ', 'Tuesday' => 'អង្គារ', 'Wednesday' => 'ពុធ',
            'Thursday' => 'ព្រហស្បតិ៍', 'Friday' => 'សុក្រ', 'Saturday' => 'សៅរ៍', 'Sunday' => 'អាទិត្យ',
        ];
        $khmerMonths = [
            1 => 'មករា', 2 => 'កុម្ភៈ', 3 => 'មីនា', 4 => 'មេសា',
            5 => 'ឧសភា', 6 => 'មិថុនា', 7 => 'កក្កដា', 8 => 'សីហា',
            9 => 'កញ្ញា', 10 => 'តុលា', 11 => 'វិច្ឆិកា', 12 => 'ធ្នូ',
        ];

        $cambodiaFormattedDate = 'ថ្ងៃ' . $khmerDays[$nowCambodia->format('l')] . ' ទី' . $nowCambodia->format('d') . ' ខែ' . $khmerMonths[(int) $nowCambodia->format('m')] . ' ឆ្នាំ' . $nowCambodia->format('Y');

        $shiftLabel = match (true) {
            $nowCambodia->hour >= 7 && $nowCambodia->hour < 12 => 'វេនព្រឹក (08:00 - 12:00)',
            $nowCambodia->hour >= 12 && $nowCambodia->hour < 14 => 'សម្រាកថ្ងៃត្រង់ (12:00 - 14:00)',
            $nowCambodia->hour >= 14 && $nowCambodia->hour < 18 => 'វេនរសៀល (14:00 - 18:00)',
            default => 'ក្រៅម៉ោងការងារ',
        };
    @endphp

    <!-- ======================================================================= -->
    <!-- 1. LEFT SIDEBAR NAVIGATION (FIXED ON DESKTOP, DRAWER ON MOBILE) -->
    <!-- ======================================================================= -->
    
    <!-- Mobile Backdrop -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 hidden md:hidden transition-opacity"></div>

    <aside id="adminSidebar"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 flex flex-col justify-between transition-transform duration-300 ease-in-out -translate-x-full md:translate-x-0 shadow-lg md:shadow-none">
        
        <!-- Top: Logo / Brand -->
        <div class="h-16 px-5 border-b border-slate-100 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-700 via-blue-600 to-indigo-600 text-white flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:scale-105 transition flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                        </path>
                    </svg>
                </div>
                <div>
                    <span class="tracking-tight text-slate-900 group-hover:text-blue-600 transition font-black text-base">FLC Admin</span>
                    <span class="block text-[10px] text-slate-400 font-semibold tracking-wider uppercase">Attendance System</span>
                </div>
            </a>

            <!-- Mobile Close Button -->
            <button type="button" id="sidebarCloseBtn" class="md:hidden text-slate-400 hover:text-slate-700 p-1 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Middle: Sidebar Navigation Menu Items -->
        <div class="flex-1 overflow-y-auto px-3.5 py-4 space-y-6">
            
            <!-- Category: Core Management -->
            <div class="space-y-1">
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">
                    ការគ្រប់គ្រងទូទៅ
                </p>

                <!-- Attendance -->
                <a href="{{ route('admin.attendance.dashboard') }}"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold transition {{ request()->routeIs('admin.attendance.*') || request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.attendance.*') || request()->routeIs('admin.dashboard') ? 'text-white' : 'text-blue-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        <span>វត្តមានបុគ្គលិក</span>
                    </div>
                </a>

                <!-- Leaves -->
                <a href="{{ route('admin.leaves.index') }}"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold transition {{ request()->routeIs('admin.leaves.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.leaves.*') ? 'text-white' : 'text-sky-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>ច្បាប់សម្រាក</span>
                    </div>
                    @if($pendingLeavesCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.leaves.*') ? 'bg-white text-blue-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $pendingLeavesCount }}
                        </span>
                    @endif
                </a>

                <!-- Staff Management -->
                <a href="{{ route('admin.staff.index') }}"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold transition {{ request()->routeIs('admin.staff.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.staff.*') ? 'text-white' : 'text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <span>គ្រប់គ្រងបុគ្គលិក</span>
                    </div>
                </a>

                <!-- Departments Management -->
                <a href="{{ route('admin.departments.index') }}"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold transition {{ request()->routeIs('admin.departments.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.departments.*') ? 'text-white' : 'text-purple-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <span>ដេប៉ាតឺម៉ង់</span>
                    </div>
                </a>

                <!-- Public Holidays Calendar -->
                <a href="{{ route('admin.holidays.index') }}"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold transition {{ request()->routeIs('admin.holidays.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.holidays.*') ? 'text-white' : 'text-amber-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>ថ្ងៃបុណ្យជាតិ</span>
                    </div>
                </a>
            </div>

            <!-- Category: Reports & Operations -->
            <div class="space-y-1">
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">
                    ស្ថិតិ & កិច្ចការងារ
                </p>

                <!-- Analytics & Reports -->
                <a href="{{ route('admin.analytics.index') }}"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold transition {{ request()->routeIs('admin.analytics.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.analytics.*') ? 'text-white' : 'text-emerald-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        <span>ស្ថិតិ & របាយការណ៍</span>
                    </div>
                </a>

                <!-- Staff Tasks Overview -->
                <a href="{{ route('admin.tasks.index') }}"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold transition {{ request()->routeIs('admin.tasks.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.tasks.*') ? 'text-white' : 'text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        <span>តាមដានកិច្ចការ</span>
                    </div>
                </a>
            </div>

            <!-- Category: System & Security -->
            <div class="space-y-1">
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">
                    ប្រព័ន្ធ & សុវត្ថិភាព
                </p>

                <!-- Audit Logs -->
                <a href="{{ route('admin.audit-logs.index') }}"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold transition {{ request()->routeIs('admin.audit-logs.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.audit-logs.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>កំណត់ត្រាសវនកម្ម</span>
                    </div>
                </a>

                <!-- System Settings -->
                <a href="{{ route('admin.settings.index') }}"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold transition {{ request()->routeIs('admin.settings.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.settings.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>ការកំណត់ប្រព័ន្ធ</span>
                    </div>
                </a>
            </div>

            <!-- Category: Office Display -->
            <div class="space-y-1">
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">
                    អេក្រង់ការិយាល័យ
                </p>

                <!-- QR Kiosk -->
                <a href="{{ route('admin.qr.kiosk') }}" target="_blank"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold text-slate-700 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 border border-slate-200/80 transition group">
                    <div class="flex items-center space-x-2.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>ផ្ទាំង QR Kiosk</span>
                    </div>
                    <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                </a>
            </div>

        </div>

        <!-- Bottom: Staff Switcher & User Profile Card -->
        <div class="p-3.5 border-t border-slate-100 space-y-2.5 bg-slate-50/60">
            
            <!-- Staff Portal Switcher -->
            <a href="{{ route('staff.dashboard') }}"
                class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold text-blue-700 bg-blue-50 hover:bg-blue-100 transition">
                <span class="flex items-center space-x-2">
                    <span>📱</span>
                    <span>ផ្ទាំងបុគ្គលិក</span>
                </span>
                <span>→</span>
            </a>

            @auth
                <!-- Admin User Details & Logout -->
                <div class="flex items-center justify-between pt-1">
                    <button type="button" onclick="openAdminProfileModal()"
                        class="flex items-center space-x-2.5 truncate text-left group hover:opacity-80 transition"
                        title="មើលព័ត៌មានគណនី & ប្តូរលេខសម្ងាត់">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold flex items-center justify-center text-xs shadow-xs flex-shrink-0 group-hover:scale-105 transition">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="truncate">
                            <p class="text-xs font-bold text-slate-800 truncate group-hover:text-blue-600 transition">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-blue-600 font-semibold truncate">{{ auth()->user()->role?->display_name ?? 'Admin' }}</p>
                        </div>
                    </button>

                    <div class="flex items-center space-x-1">
                        <button type="button" onclick="openAdminProfileModal()"
                            class="p-1.5 text-slate-400 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition"
                            title="ព័ត៌មានគណនី & ប្តូរលេខសម្ងាត់">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                            </svg>
                        </button>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition"
                                title="ចាកចេញពីប្រព័ន្ធ">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endauth

        </div>
    </aside>

    <!-- ======================================================================= -->
    <!-- 2. MAIN LAYOUT AREA (PL-64 ON DESKTOP TO ACCOMMODATE SIDEBAR) -->
    <!-- ======================================================================= -->
    <div class="md:pl-64 flex flex-col flex-1 min-h-screen">
        
        <!-- TOPBAR (ABOVE CONTENT: LIVE CLOCK, CONTROLS, & BREADCRUMB CONTEXT) -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200 h-16 shadow-2xs">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center justify-between">
                
                <!-- Left: Hamburger Toggle (Mobile) & Title Indicator -->
                <div class="flex items-center space-x-3">
                    <button type="button" id="sidebarOpenBtn"
                        class="md:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition focus:outline-hidden">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    <div class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">
                            ប្រព័ន្ធគ្រប់គ្រងវត្តមានបុគ្គលិក FLC
                        </h2>
                    </div>
                </div>

                <!-- Right: Live Cambodia Clock Widget & Quick Action Pill -->
                <div class="flex items-center space-x-3">
                    
                    <!-- Live Cambodia Time Widget -->
                    <div class="hidden sm:flex items-center space-x-2.5 bg-slate-100/80 px-3.5 py-1.5 rounded-2xl border border-slate-200/80 text-xs">
                        <span class="text-sm">🇰🇭</span>
                        <span class="text-slate-700 font-semibold">{{ $cambodiaFormattedDate }}</span>
                        <span class="text-slate-300">|</span>
                        <div class="flex items-center space-x-1.5 font-mono font-bold text-blue-700">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                            <span id="adminTopbarLiveClock">{{ $nowCambodia->format('h:i:s A') }}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md bg-white text-slate-700 text-[10px] font-bold border border-slate-200 shadow-2xs">
                            {{ $shiftLabel }}
                        </span>
                    </div>

                    <!-- Direct Kiosk Button -->
                    <a href="{{ route('admin.qr.kiosk') }}" target="_blank"
                        class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-xs transition flex items-center space-x-1.5"
                        title="បើកផ្ទាំង QR Kiosk">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="hidden sm:inline">បើក Kiosk</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                    </a>

                    <!-- Admin Profile Quick Button -->
                    <button type="button" onclick="openAdminProfileModal()"
                        class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition"
                        title="ព័ត៌មានគណនី & ប្តូរលេខសម្ងាត់">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                        </svg>
                    </button>

                </div>

            </div>
        </header>

        <!-- Main Body Content -->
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

    </div>

    <!-- Admin Profile & Change Password Modal -->
    @auth
    <div id="adminProfileModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5 animate-in fade-in zoom-in-95 duration-200">
            <!-- Modal Header -->
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div class="flex items-center space-x-2">
                    <span class="text-lg">🔐</span>
                    <h3 class="font-bold text-slate-900 text-base">ព័ត៌មានគណនី & ប្តូរលេខសម្ងាត់</h3>
                </div>
                <button type="button" onclick="closeAdminProfileModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold p-1">&times;</button>
            </div>

            <!-- Profile Overview Card -->
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center space-x-3">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold flex items-center justify-center text-base shadow-xs flex-shrink-0">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between">
                        <h4 class="font-bold text-slate-900 text-sm truncate">{{ auth()->user()->name }}</h4>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-100 text-blue-700">
                            {{ auth()->user()->role?->display_name ?? 'Admin' }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                    <p class="text-[10px] text-slate-400 font-mono mt-0.5">កូដ៖ {{ auth()->user()->employee_code }} • {{ auth()->user()->department?->name ?? 'រដ្ឋបាលកណ្តាល' }}</p>
                </div>
            </div>

            <!-- Password Change Form -->
            <form method="POST" action="{{ route('admin.profile.password') }}" class="space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">ពាក្យសម្ងាត់បច្ចុប្បន្ន <span class="text-rose-500">*</span></label>
                    <input type="password" name="current_password" required placeholder="••••••••"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">ពាក្យសម្ងាត់ថ្មី (យ៉ាងតិច ៦ ខ្ទង់) <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" required minlength="6" placeholder="••••••••"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">បញ្ជាក់ពាក្យសម្ងាត់ថ្មី <span class="text-rose-500">*</span></label>
                    <input type="password" name="password_confirmation" required minlength="6" placeholder="••••••••"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex justify-end space-x-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="closeAdminProfileModal()"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition">
                        បោះបង់
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-500/20 transition">
                        ផ្លាស់ប្តូរលេខសម្ងាត់
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endauth

    <!-- Live Cambodia Clock Script & Sidebar Drawer Script -->
    <script>
        function openAdminProfileModal() {
            const modal = document.getElementById('adminProfileModal');
            if (modal) modal.classList.remove('hidden');
        }
        function closeAdminProfileModal() {
            const modal = document.getElementById('adminProfileModal');
            if (modal) modal.classList.add('hidden');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const openBtn = document.getElementById('sidebarOpenBtn');
            const closeBtn = document.getElementById('sidebarCloseBtn');
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            function openSidebar() {
                if (sidebar) sidebar.classList.remove('-translate-x-full');
                if (backdrop) backdrop.classList.remove('hidden');
            }

            function closeSidebar() {
                if (sidebar) sidebar.classList.add('-translate-x-full');
                if (backdrop) backdrop.classList.add('hidden');
            }

            if (openBtn) openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);

            // Live Cambodia Clock in Topbar
            function updateTopbarClock() {
                const options = {
                    timeZone: 'Asia/Phnom_Penh',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true
                };
                const clockEl = document.getElementById('adminTopbarLiveClock');
                if (clockEl) {
                    clockEl.innerText = (new Date()).toLocaleTimeString('en-US', options);
                }
            }
            setInterval(updateTopbarClock, 1000);
            updateTopbarClock();
        });
    </script>

    @stack('scripts')
</body>

</html>
