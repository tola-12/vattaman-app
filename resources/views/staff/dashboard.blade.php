<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- PWA Meta Tags -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2563eb">

    <!-- iOS Safari Support -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Vattaman Staff">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

    <title>ស្កេនវត្តមាន - Vattaman Staff</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- បណ្ណាល័យ HTML5 QR Scanner -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
        }

        #reader video {
            object-fit: cover !important;
            border-radius: 1.25rem;
            width: 100% !important;
            height: 100% !important;
        }

        /* Animated Laser Scanning Bar */
        @keyframes scanLaser {
            0% { top: 4%; opacity: 0.8; }
            50% { top: 92%; opacity: 1; }
            100% { top: 4%; opacity: 0.8; }
        }

        .scanner-laser {
            position: absolute;
            left: 5%;
            right: 5%;
            height: 3px;
            background: linear-gradient(90deg, transparent, #38bdf8, #2563eb, #38bdf8, transparent);
            box-shadow: 0 0 16px 3px rgba(56, 189, 248, 0.8);
            border-radius: 9999px;
            animation: scanLaser 2.2s ease-in-out infinite;
            z-index: 20;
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
</head>

<body class="bg-slate-50 min-h-screen flex flex-col text-slate-800 antialiased selection:bg-blue-600 selection:text-white">

    <!-- TOP HEADER -->
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40 shadow-xs transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <!-- Left: Brand / Logo -->
                <div class="flex items-center space-x-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-700 via-blue-600 to-indigo-500 text-white font-extrabold flex items-center justify-center text-base shadow-md shadow-blue-500/25 tracking-wider">
                        V
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="text-base font-bold text-slate-900 tracking-tight">Vattaman Workspace</span>
                            <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                Staff Portal
                            </span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ auth()->user()->isPartTime() ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                {{ auth()->user()->employment_type_khmer }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 truncate max-w-[180px] sm:max-w-none">
                            {{ auth()->user()->name }} • <span class="font-mono text-slate-700 font-medium">{{ auth()->user()->employee_code }}</span>
                        </p>
                    </div>
                </div>

                <!-- Center: Cambodia Time Widget (Desktop & Tablet) -->
                <div class="hidden md:flex items-center space-x-3 bg-slate-100/80 px-4 py-1.5 rounded-2xl border border-slate-200/80">
                    <div class="flex items-center space-x-1.5 text-xs text-slate-600">
                        <span class="text-sm">🇰🇭</span>
                        <span class="font-medium text-slate-700">{{ $cambodiaTime['date_formatted'] }}</span>
                    </div>
                    <span class="text-slate-300">|</span>
                    <div class="flex items-center space-x-1.5 font-mono text-xs font-bold text-blue-700">
                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                        <span id="liveCambodiaClockDesktop">{{ $cambodiaTime['time'] }}</span>
                    </div>
                </div>

                <!-- Right Actions: Scan Button & User Controls -->
                <div class="flex items-center space-x-2.5">

                    <!-- KEY REQUEST: Scan Trigger Button (turns scanner ON via Modal) -->
                    <button type="button" onclick="openScannerModal()"
                        class="group relative inline-flex items-center justify-center space-x-2 px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs sm:text-sm font-semibold shadow-md shadow-blue-500/25 transition-all duration-200 transform active:scale-95 focus:outline-hidden"
                        title="បើកម៉ាស៊ីនស្កេន QR វត្តមាន">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-sky-300"></span>
                        </span>
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                            </path>
                        </svg>
                        <span class="font-bold">ស្កេនវត្តមាន</span>
                    </button>

                    @if(auth()->user()->isHrAdmin() || auth()->user()->isSystemAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            class="hidden sm:inline-flex items-center px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-2xl transition"
                            title="ត្រឡប់ទៅកាន់ផ្ទាំងគ្រប់គ្រង Admin">
                            Admin
                        </a>
                    @endif

                    <!-- Password Modal Button -->
                    <button type="button" onclick="document.getElementById('passwordModal').classList.remove('hidden')"
                        class="p-2 sm:p-2.5 bg-slate-100 hover:bg-blue-50 hover:text-blue-600 text-slate-600 rounded-2xl transition"
                        title="ប្តូរពាក្យសម្ងាត់">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                            </path>
                        </svg>
                    </button>

                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="p-2 sm:px-3 sm:py-2 bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-600 text-xs font-semibold rounded-2xl transition flex items-center space-x-1"
                            title="ចាកចេញពីប្រព័ន្ធ">
                            <svg class="w-4 h-4 sm:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            <span class="hidden sm:inline">ចាកចេញ</span>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </header>

    <!-- MOBILE CLOCK BAR (VISIBLE ONLY ON MOBILE) -->
    <div class="md:hidden bg-slate-100 border-b border-slate-200/80 px-4 py-2 flex justify-between items-center text-xs">
        <div class="flex items-center space-x-1.5 text-slate-600 truncate">
            <span>🇰🇭</span>
            <span class="font-medium truncate">{{ $cambodiaTime['date_formatted'] }}</span>
        </div>
        <div class="font-mono font-bold text-blue-700 flex items-center space-x-1 flex-shrink-0">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            <span id="liveCambodiaClockMobile">{{ $cambodiaTime['time'] }}</span>
        </div>
    </div>

    <!-- MAIN APP CONTAINER -->
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-5 flex-1 flex flex-col space-y-5">

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs sm:text-sm flex justify-between items-center shadow-xs animate-fadeIn">
                <div class="flex items-center space-x-2.5">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 p-1 text-xs">✕</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs sm:text-sm shadow-xs">
                <div class="font-bold mb-1 flex items-center space-x-1.5">
                    <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <span>សូមពិនិត្យកំហុសទិន្នន័យ៖</span>
                </div>
                <ul class="list-disc list-inside space-y-1 text-rose-700 pl-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- NAVIGATION MENU BAR (ENHANCED MENU) -->
        <div class="bg-white p-1.5 rounded-2xl border border-slate-200 shadow-xs flex overflow-x-auto space-x-1 text-xs font-semibold no-scrollbar">

            <button type="button" id="tabBtnOverview" onclick="switchTab('overview')"
                class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center space-x-2 flex-shrink-0 bg-blue-600 text-white shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span>ទិដ្ឋភាពទូទៅ (Dashboard)</span>
            </button>

            <button type="button" id="tabBtnCalendar" onclick="switchTab('calendar')"
                class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center space-x-2 flex-shrink-0 text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span>ប្រតិទិនការងារ (Calendar)</span>
            </button>

            <button type="button" id="tabBtnTasks" onclick="switchTab('tasks')"
                class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center space-x-2 flex-shrink-0 text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                <span>ផែនការ & To-Do List</span>
                @if($taskStats['pending'] > 0)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-amber-100 text-amber-700 font-bold font-mono">
                        {{ $taskStats['pending'] }}
                    </span>
                @endif
            </button>

            <button type="button" id="tabBtnLeave" onclick="switchTab('leave')"
                class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center space-x-2 flex-shrink-0 text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                <span>ច្បាប់ឈប់សម្រាក (Leaves)</span>
            </button>

            <button type="button" id="tabBtnHistory" onclick="switchTab('history')"
                class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center space-x-2 flex-shrink-0 text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>ប្រវត្តិវត្តមាន (History)</span>
            </button>

            <button type="button" id="tabBtnReport" onclick="switchTab('report')"
                class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center space-x-2 flex-shrink-0 text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                របាយការណ៍
            </button>

        </div>

        @php
            $formatTime = function(?string $time) {
                return $time ? substr($time, 0, 5) : '--:--';
            };
            $morningSession = $todayRecord?->sessions->where('session_type', 'MORNING')->first();
            $afternoonSession = $todayRecord?->sessions->where('session_type', 'AFTERNOON')->first();
        @endphp

        <!-- =================================================================== -->
        <!-- TAB 1: OVERVIEW & DASHBOARD -->
        <!-- =================================================================== -->
        <div id="tabContentOverview" class="tab-content space-y-6">

            <!-- Hero Banner: Cambodia Time & Today Shift Status -->
            <div class="bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-800 rounded-3xl p-5 sm:p-6 text-white shadow-xl shadow-blue-500/10 relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 w-48 h-48 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md text-xs font-medium text-blue-100 mb-2">
                            <span>🇰🇭 ម៉ោងស្តង់ដារកម្ពុជា (ICT UTC+7)</span>
                            <span>•</span>
                            <span class="text-amber-300 font-bold">{{ $cambodiaTime['current_shift_label'] }}</span>
                        </div>
                        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                            សូមស្វាគមន៍, {{ auth()->user()->name }} 👋
                        </h1>
                        <p class="text-xs sm:text-sm text-blue-100 mt-1 max-w-xl">
                            កត់ត្រាវត្តមានបានយ៉ាងរហ័ស តាមដានកាលវិភាគការងារ និងរៀបចំផែនការកិច្ចការប្រចាំថ្ងៃរបស់អ្នកនៅទីនេះ។
                        </p>
                    </div>

                    <!-- Quick Scan Trigger Card -->
                    <div class="bg-white/15 backdrop-blur-md p-4 rounded-2xl border border-white/20 flex items-center justify-between sm:justify-start space-x-4">
                        <div>
                            <p class="text-[11px] text-blue-200 uppercase font-semibold">ស្ថានភាពថ្ងៃនេះ</p>
                            <p class="text-base font-bold text-white">
                                @if($todayRecord)
                                    @if($todayRecord->overall_status === 'PRESENT')
                                        <span class="text-emerald-300">● វត្តមានពេញលេញ</span>
                                    @elseif($todayRecord->overall_status === 'LATE')
                                        <span class="text-rose-300">● យឺត ({{ $todayRecord->total_late_minutes }} នាទី)</span>
                                    @elseif($todayRecord->overall_status === 'EXCUSED')
                                        <span class="text-sky-300">● មានច្បាប់អនុញ្ញាត</span>
                                    @elseif($todayRecord->overall_status === 'ABSENT')
                                        <span class="text-rose-300">● អវត្តមាន</span>
                                    @else
                                        <span class="text-amber-300">● មិនទាន់បញ្ចប់</span>
                                    @endif
                                @else
                                    <span class="text-slate-200">មិនទាន់មានការស្កេន</span>
                                @endif
                            </p>
                        </div>
                        <button type="button" onclick="openScannerModal()"
                            class="px-4 py-2.5 bg-white text-blue-700 hover:bg-blue-50 font-bold text-xs sm:text-sm rounded-xl shadow-lg transition transform active:scale-95 flex items-center space-x-1.5">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                            </svg>
                            <span>ស្កេនឥឡូវនេះ</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Grid Layout: Today Attendance Sessions + Monthly KPI Cards -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                <!-- Left 2 Cols: Today Sessions Detail Card -->
                <div class="lg:col-span-2 bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center space-x-2.5">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm">
                                📅
                            </div>
                            <div>
                                <h2 class="text-sm sm:text-base font-bold text-slate-900">កំណត់ត្រាវត្តមានថ្ងៃនេះ</h2>
                                <p class="text-xs text-slate-400">{{ $cambodiaTime['date_formatted'] }}</p>
                            </div>
                        </div>
                        <span class="text-xs font-mono font-medium px-2.5 py-1 bg-slate-100 rounded-lg text-slate-600">
                            {{ now('Asia/Phnom_Penh')->format('d/m/Y') }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 {{ ($hasMorningSession && $hasAfternoonSession) ? 'sm:grid-cols-2' : '' }} gap-4">

                        @if($hasMorningSession)
                        <!-- វេនព្រឹក (Morning Shift) -->
                        <div class="p-4 rounded-2xl border transition {{ $morningSession ? 'bg-blue-50/40 border-blue-200' : 'bg-slate-50 border-slate-200/80' }}">
                            <div class="flex items-center justify-between mb-3">
                                <span class="font-bold text-xs sm:text-sm text-slate-800 flex items-center space-x-1.5">
                                    <span>☀️</span>
                                    <span>វេនព្រឹក (08:00 - 12:00)</span>
                                </span>
                                @if($morningSession && $morningSession->check_in_time)
                                    @if($morningSession->late_minutes > 0)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">យឺត {{ $morningSession->late_minutes }}mn</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">ទាន់ពេល</span>
                                    @endif
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-200 text-slate-600">រង់ចាំ</span>
                                @endif
                            </div>

                            <div class="space-y-2 text-xs">
                                <div class="flex justify-between items-center py-1 border-b border-slate-200/50">
                                    <span class="text-slate-500">ម៉ោងស្កេនចូល (Check-in)៖</span>
                                    <span class="font-mono font-bold text-slate-800 text-sm">{{ $formatTime($morningSession?->check_in_time) }}</span>
                                </div>
                                <div class="flex justify-between items-center py-1">
                                    <span class="text-slate-500">ម៉ោងស្កេនចេញ (Check-out)៖</span>
                                    <span class="font-mono font-bold text-slate-800 text-sm">{{ $formatTime($morningSession?->check_out_time) }}</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($hasAfternoonSession)
                        <!-- វេនរសៀល (Afternoon Shift) -->
                        <div class="p-4 rounded-2xl border transition {{ $afternoonSession ? 'bg-indigo-50/40 border-indigo-200' : 'bg-slate-50 border-slate-200/80' }}">
                            <div class="flex items-center justify-between mb-3">
                                <span class="font-bold text-xs sm:text-sm text-slate-800 flex items-center space-x-1.5">
                                    <span>🌤️</span>
                                    <span>វេនរសៀល (14:00 - 18:00)</span>
                                </span>
                                @if($afternoonSession && $afternoonSession->check_in_time)
                                    @if($afternoonSession->late_minutes > 0)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">យឺត {{ $afternoonSession->late_minutes }}mn</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">ទាន់ពេល</span>
                                    @endif
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-200 text-slate-600">រង់ចាំ</span>
                                @endif
                            </div>

                            <div class="space-y-2 text-xs">
                                <div class="flex justify-between items-center py-1 border-b border-slate-200/50">
                                    <span class="text-slate-500">ម៉ោងស្កេនចូល (Check-in)៖</span>
                                    <span class="font-mono font-bold text-slate-800 text-sm">{{ $formatTime($afternoonSession?->check_in_time) }}</span>
                                </div>
                                <div class="flex justify-between items-center py-1">
                                    <span class="text-slate-500">ម៉ោងស្កេនចេញ (Check-out)៖</span>
                                    <span class="font-mono font-bold text-slate-800 text-sm">{{ $formatTime($afternoonSession?->check_out_time) }}</span>
                                </div>
                            </div>
                        </div>
                        @endif

                    </div>

                    <div class="p-3.5 bg-blue-50/60 rounded-2xl border border-blue-100 text-xs text-blue-900 flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="text-base">💡</span>
                            <span>រយៈពេលអនុគ្រោះស្កេនយឺតគឺ <strong>៣០ នាទី</strong> (ព្រឹកមុន 08:30 / រសៀលមុន 14:30)។</span>
                        </div>
                        <button type="button" onclick="openScannerModal()" class="text-blue-700 font-bold hover:underline flex-shrink-0">
                            បើកកាមេរ៉ា $\rightarrow$
                        </button>
                    </div>
                </div>

                <!-- Right 1 Col: Monthly Statistics Summary -->
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div>
                            <h2 class="text-sm sm:text-base font-bold text-slate-900">ស្ថិតិប្រចាំខែ {{ date('m/Y', strtotime($selectedMonth . '-01')) }}</h2>
                            <p class="text-xs text-slate-400">ទិន្នន័យវត្តមានសរុប</p>
                        </div>
                        <a href="javascript:void(0)" onclick="switchTab('history')" class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                            មើលលម្អិត
                        </a>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-center">
                        <div class="p-3.5 bg-emerald-50/70 rounded-2xl border border-emerald-100">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">មកទាន់ពេល</p>
                            <p class="text-xl sm:text-2xl font-extrabold text-emerald-700 mt-0.5 font-mono">{{ $stats['on_time'] }}</p>
                            <p class="text-[10px] text-slate-500">ថ្ងៃ</p>
                        </div>
                        <div class="p-3.5 bg-rose-50/70 rounded-2xl border border-rose-100">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-rose-500">មកយឺត</p>
                            <p class="text-xl sm:text-2xl font-extrabold text-rose-700 mt-0.5 font-mono">{{ $stats['late'] }}</p>
                            <p class="text-[10px] text-rose-500">({{ $stats['late_minutes'] }} នាទី)</p>
                        </div>
                        <div class="p-3.5 bg-sky-50/70 rounded-2xl border border-sky-100">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-sky-600">ច្បាប់អនុម័ត</p>
                            <p class="text-xl sm:text-2xl font-extrabold text-sky-700 mt-0.5 font-mono">{{ $stats['leave'] }}</p>
                            <p class="text-[10px] text-slate-500">ថ្ងៃ</p>
                        </div>
                        <div class="p-3.5 bg-amber-50/70 rounded-2xl border border-amber-100">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-amber-600">អវត្តមាន</p>
                            <p class="text-xl sm:text-2xl font-extrabold text-amber-700 mt-0.5 font-mono">{{ $stats['absent'] }}</p>
                            <p class="text-[10px] text-slate-500">ថ្ងៃ</p>
                        </div>
                    </div>

                    <!-- Task Completion Progress Widget -->
                    <div class="pt-2 border-t border-slate-100">
                        <div class="flex justify-between items-center text-xs mb-1.5">
                            <span class="font-semibold text-slate-700">វឌ្ឍនភាពកិច្ចការ (To-Do)</span>
                            <span class="font-bold text-blue-600 font-mono">{{ $taskStats['completed'] }}/{{ $taskStats['total'] }} ({{ $taskStats['rate'] }}%)</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-600 rounded-full transition-all duration-500" style="width: {{ $taskStats['rate'] }}%"></div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Today's Priority Tasks & Quick Planner Snapshot -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs">
                            📝
                        </div>
                        <div>
                            <h2 class="text-sm sm:text-base font-bold text-slate-900">កិច្ចការដែលត្រូវធ្វើថ្ងៃនេះ (Today's Tasks)</h2>
                            <p class="text-xs text-slate-400">ផែនការ និងការងារជាអាទិភាព</p>
                        </div>
                    </div>
                    <button type="button" onclick="switchTab('tasks'); openNewTaskModal('day')"
                        class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-xl text-xs font-semibold transition flex items-center space-x-1">
                        <span>+ បន្ថែមកិច្ចការ</span>
                    </button>
                </div>

                <div class="space-y-2.5">
                    @forelse($tasksByTimeframe['day']->take(5) as $task)
                        <div class="p-3 rounded-2xl border flex items-center justify-between space-x-3 transition {{ $task->isCompleted() ? 'bg-slate-50/80 border-slate-200 text-slate-400 line-through' : 'bg-white border-slate-200/80 hover:border-blue-200' }}">
                            <div class="flex items-center space-x-3 truncate">
                                <input type="checkbox" {{ $task->isCompleted() ? 'checked' : '' }}
                                    onchange="toggleTask({{ $task->id }})"
                                    class="w-4 h-4 text-blue-600 rounded-md border-slate-300 focus:ring-blue-500 cursor-pointer">
                                <span class="text-xs sm:text-sm font-medium {{ $task->isCompleted() ? 'text-slate-400' : 'text-slate-800' }} truncate">
                                    {{ $task->title }}
                                </span>
                            </div>

                            <div class="flex items-center space-x-2 flex-shrink-0">
                                @if($task->priority === 'high')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">អាទិភាពខ្ពស់</span>
                                @elseif($task->priority === 'medium')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">មធ្យម</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">ធម្មតា</span>
                                @endif

                                <form action="{{ route('staff.tasks.destroy', $task) }}" method="POST" class="inline"
                                    onsubmit="return confirm('តើអ្នកពិតជាចង់លុបកិច្ចការនេះមែនទេ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 text-slate-300 hover:text-rose-600 transition" title="លុប">✕</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400 text-xs">
                            <p>មិនទាន់មានកិច្ចការសម្រាប់ថ្ងៃនេះនៅឡើយទេ។ ចុច «+ បន្ថែមកិច្ចការ» ដើម្បីរៀបចំផែនការ!</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- =================================================================== -->
        <!-- TAB 2: CALENDAR & WORK SCHEDULE -->
        <!-- =================================================================== -->
        <div id="tabContentCalendar" class="tab-content hidden space-y-6">

            <!-- Calendar Header Card with Month Selector -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center space-x-2">
                        <span>📅 ប្រតិទិនវត្តមាន និងកាលវិភាគ</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        ពិនិត្យមើលវត្តមាន ច្បាប់ឈប់សម្រាក និងកិច្ចការការងារតាមកាលបរិច្ឆេទប្រចាំខែ
                    </p>
                </div>

                <div class="flex items-center space-x-2">
                    <label class="text-xs font-semibold text-slate-600">ជ្រើសរើសខែ៖</label>
                    <input type="month" value="{{ $selectedMonth }}" onchange="location.href='?month='+this.value+'&tab=calendar'"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Interactive Calendar Grid -->
            <div class="bg-white rounded-3xl p-4 sm:p-6 border border-slate-200/90 shadow-xs space-y-4">

                <!-- Day of Week Headers -->
                <div class="grid grid-cols-7 gap-1 sm:gap-2 text-center text-xs font-bold text-slate-500 py-2 border-b border-slate-100">
                    <div class="text-slate-600">ចន្ទ</div>
                    <div class="text-slate-600">អង្គារ</div>
                    <div class="text-slate-600">ពុធ</div>
                    <div class="text-slate-600">ព្រហស្បតិ៍</div>
                    <div class="text-slate-600">សុក្រ</div>
                    <div class="text-indigo-600">សៅរ៍</div>
                    <div class="text-rose-600">អាទិត្យ</div>
                </div>

                <!-- Days Cells Grid -->
                <div class="grid grid-cols-7 gap-1 sm:gap-2 text-xs">

                    <!-- Blank cells for padding days before day 1 -->
                    @for($i = 1; $i < $startDayOfWeek; $i++)
                        <div class="aspect-square sm:aspect-auto sm:min-h-[92px] p-1 sm:p-2 bg-slate-50/40 rounded-2xl border border-dashed border-slate-100 opacity-40"></div>
                    @endfor

                    <!-- Actual Days in Month -->
                    @foreach($calendarDays as $cDay)
                        @php
                            $isSun = $cDay['day_of_week'] === 7;
                            $isSat = $cDay['day_of_week'] === 6;
                        @endphp
                        <div class="aspect-square sm:aspect-auto sm:min-h-[92px] p-1.5 sm:p-2.5 rounded-2xl border transition flex flex-col justify-between relative group
                            {{ $cDay['is_today'] ? 'border-blue-500 bg-blue-50/40 ring-2 ring-blue-500/20' : 'border-slate-200/80 bg-white hover:border-blue-300 hover:shadow-xs' }}">

                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs sm:text-sm font-mono {{ $cDay['is_today'] ? 'text-blue-700 font-extrabold' : ($isSun ? 'text-rose-600' : 'text-slate-700') }}">
                                    {{ $cDay['day'] }}
                                </span>

                                @if($cDay['is_today'])
                                    <span class="hidden sm:inline-block px-1.5 py-0.2 rounded text-[9px] font-bold bg-blue-600 text-white">ថ្ងៃនេះ</span>
                                @endif
                            </div>

                            <!-- Status Indicators / Badges -->
                            <div class="mt-1 space-y-1">
                                @if($cDay['holiday'])
                                    <span class="block truncate text-[9px] sm:text-[10px] font-semibold text-purple-700 bg-purple-50 px-1 py-0.5 rounded-md border border-purple-200" title="{{ $cDay['holiday'] }}">
                                        🎉 {{ $cDay['holiday'] }}
                                    </span>
                                @elseif($cDay['status'] === 'PRESENT')
                                    <span class="block truncate text-[9px] sm:text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-1 py-0.5 rounded-md border border-emerald-200">
                                        ● មកទាន់ពេល
                                    </span>
                                @elseif($cDay['status'] === 'LATE')
                                    <span class="block truncate text-[9px] sm:text-[10px] font-semibold text-rose-700 bg-rose-50 px-1 py-0.5 rounded-md border border-rose-200">
                                        ● យឺត ({{ $cDay['record']?->total_late_minutes }}mn)
                                    </span>
                                @elseif($cDay['status'] === 'EXCUSED')
                                    <span class="block truncate text-[9px] sm:text-[10px] font-semibold text-sky-700 bg-sky-50 px-1 py-0.5 rounded-md border border-sky-200">
                                        ● ច្បាប់អនុញ្ញាត
                                    </span>
                                @elseif($cDay['status'] === 'ABSENT')
                                    <span class="block truncate text-[9px] sm:text-[10px] font-semibold text-amber-700 bg-amber-50 px-1 py-0.5 rounded-md border border-amber-200">
                                        ● អវត្តមាន
                                    </span>
                                @elseif(!$cDay['is_future'] && !$cDay['is_weekend'] && !$cDay['is_today'])
                                    <span class="block text-[9px] text-slate-300">--</span>
                                @endif

                                @if($cDay['tasks_count'] > 0)
                                    <span class="hidden sm:inline-flex items-center space-x-1 text-[9px] text-indigo-600 font-semibold">
                                        <span>📝</span>
                                        <span>{{ $cDay['tasks_count'] }} កិច្ចការ</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach

                </div>

                <!-- Legend Bar -->
                <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-center gap-3 sm:gap-6 text-xs text-slate-600">
                    <div class="flex items-center space-x-1.5">
                        <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                        <span>មកទាន់ពេល</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                        <span>មកយឺត</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-3 h-3 rounded-full bg-sky-500"></span>
                        <span>ច្បាប់អនុញ្ញាត (Excused)</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                        <span>អវត្តមាន</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-3 h-3 rounded-full bg-purple-500"></span>
                        <span>បុណ្យជាតិ (Holiday)</span>
                    </div>
                </div>

            </div>

        </div>

        <!-- =================================================================== -->
        <!-- TAB 3: TASKS & TO-DO PLANNER (Day, Week, Month, Year) -->
        <!-- =================================================================== -->
        <div id="tabContentTasks" class="tab-content hidden space-y-6">

            <!-- Planner Header & Stats -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center space-x-2">
                        <span>📝 ផែនការ & To-Do List តាមដំណាក់កាល</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        រៀបចំកិច្ចការងារប្រចាំថ្ងៃ សប្តាហ៍ ខែ និងឆ្នាំ ដើម្បីបង្កើនប្រសិទ្ធភាពការងារ
                    </p>
                </div>

                <div class="flex items-center space-x-3">
                    <button type="button" onclick="openNewTaskModal('day')"
                        class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl text-xs sm:text-sm font-bold shadow-md shadow-blue-500/20 transition flex items-center space-x-1.5">
                        <span>+ បង្កើតកិច្ចការថ្មី</span>
                    </button>
                </div>
            </div>

            <!-- Timeframe Segmented Switcher (Day, Week, Month, Year) -->
            <div class="bg-slate-200/80 p-1.5 rounded-2xl flex items-center space-x-1 text-xs font-bold">
                <button type="button" id="timeframeBtnDay" onclick="switchTimeframe('day')"
                    class="timeframe-btn flex-1 py-2 text-center rounded-xl transition bg-white text-blue-700 shadow-xs">
                    ថ្ងៃនេះ (Day) <span class="ml-1 text-[10px] text-slate-400">({{ $tasksByTimeframe['day']->count() }})</span>
                </button>
                <button type="button" id="timeframeBtnWeek" onclick="switchTimeframe('week')"
                    class="timeframe-btn flex-1 py-2 text-center rounded-xl transition text-slate-600 hover:text-slate-900">
                    សប្តាហ៍នេះ (Week) <span class="ml-1 text-[10px] text-slate-400">({{ $tasksByTimeframe['week']->count() }})</span>
                </button>
                <button type="button" id="timeframeBtnMonth" onclick="switchTimeframe('month')"
                    class="timeframe-btn flex-1 py-2 text-center rounded-xl transition text-slate-600 hover:text-slate-900">
                    ខែនេះ (Month) <span class="ml-1 text-[10px] text-slate-400">({{ $tasksByTimeframe['month']->count() }})</span>
                </button>
                <button type="button" id="timeframeBtnYear" onclick="switchTimeframe('year')"
                    class="timeframe-btn flex-1 py-2 text-center rounded-xl transition text-slate-600 hover:text-slate-900">
                    ឆ្នាំនេះ (Year) <span class="ml-1 text-[10px] text-slate-400">({{ $tasksByTimeframe['year']->count() }})</span>
                </button>
            </div>

            <!-- Timeframe Content Containers -->
            @foreach(['day' => 'កិច្ចការប្រចាំថ្ងៃ', 'week' => 'កិច្ចការប្រចាំសប្តាហ៍', 'month' => 'កិច្ចការប្រចាំខែ', 'year' => 'ផែនការប្រចាំឆ្នាំ'] as $tfKey => $tfLabel)
                <div id="timeframeContent_{{ $tfKey }}" class="timeframe-content {{ $tfKey === 'day' ? '' : 'hidden' }} space-y-4">
                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs space-y-3">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <h3 class="text-sm font-bold text-slate-800">{{ $tfLabel }}</h3>
                            <button type="button" onclick="openNewTaskModal('{{ $tfKey }}')" class="text-xs text-blue-600 font-semibold hover:underline">
                                + បន្ថែមក្នុង {{ $tfKey }}
                            </button>
                        </div>

                        <div class="space-y-2.5">
                            @forelse($tasksByTimeframe[$tfKey] as $task)
                                <div id="taskRow_{{ $task->id }}" class="p-4 rounded-2xl border flex items-center justify-between space-x-3 transition {{ $task->isCompleted() ? 'bg-slate-50/80 border-slate-200' : 'bg-white border-slate-200/90 hover:border-blue-300' }}">
                                    <div class="flex items-start space-x-3">
                                        <input type="checkbox" {{ $task->isCompleted() ? 'checked' : '' }}
                                            onchange="toggleTask({{ $task->id }})"
                                            class="w-4 h-4 mt-0.5 text-blue-600 rounded-md border-slate-300 focus:ring-blue-500 cursor-pointer">
                                        <div>
                                            <p id="taskTitle_{{ $task->id }}" class="text-xs sm:text-sm font-semibold {{ $task->isCompleted() ? 'text-slate-400 line-through' : 'text-slate-800' }}">
                                                {{ $task->title }}
                                            </p>
                                            @if($task->description)
                                                <p class="text-xs text-slate-400 mt-0.5">{{ $task->description }}</p>
                                            @endif
                                            @if($task->due_date)
                                                <p class="text-[11px] text-slate-500 mt-1 flex items-center space-x-1">
                                                    <span>⏰ កាលកំណត់៖</span>
                                                    <span class="font-mono font-medium">{{ $task->due_date->format('d/m/Y') }}</span>
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex items-center space-x-2 flex-shrink-0">
                                        @if($task->priority === 'high')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">អាទិភាពខ្ពស់</span>
                                        @elseif($task->priority === 'medium')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">មធ្យម</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">ធម្មតា</span>
                                        @endif

                                        <form action="{{ route('staff.tasks.destroy', $task) }}" method="POST" class="inline"
                                            onsubmit="return confirm('តើអ្នកពិតជាចង់លុបកិច្ចការនេះមែនទេ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-300 hover:text-rose-600 transition" title="លុបកិច្ចការ">
                                                ✕
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="py-10 text-center text-slate-400 text-xs">
                                    <p>មិនទាន់មានកិច្ចការក្នុងដំណាក់កាលនេះនៅឡើយទេ។</p>
                                    <button type="button" onclick="openNewTaskModal('{{ $tfKey }}')" class="mt-2 text-blue-600 font-semibold hover:underline">
                                        + ចុចទីនេះដើម្បីបន្ថែមកិច្ចការដំបូង
                                    </button>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <!-- =================================================================== -->
        <!-- TAB 4: LEAVE REQUESTS -->
        <!-- =================================================================== -->
        <div id="tabContentLeave" class="tab-content hidden space-y-6">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Left 1 Col: Request Leave Form -->
                <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-xs space-y-4">
                    <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100">
                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm">
                            📝
                        </div>
                        <div>
                            <h2 class="text-sm sm:text-base font-bold text-slate-900">ដាក់ពាក្យសុំច្បាប់ឈប់សម្រាក</h2>
                            <p class="text-xs text-slate-400">ផ្ញើសំណើទៅកាន់ HR/Admin ដើម្បីពិនិត្យ</p>
                        </div>
                    </div>

                    <form action="{{ route('staff.leave.store') }}" method="POST" class="space-y-4 text-xs">
                        @csrf

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">ប្រភេទច្បាប់សម្រាក *</label>
                            <select name="leave_type" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 font-medium">
                                <option value="SICK">ច្បាប់ឈឺ (Sick Leave)</option>
                                <option value="ANNUAL">ច្បាប់ប្រចាំឆ្នាំ (Annual Leave)</option>
                                <option value="PERSONAL" selected>ធុរៈផ្ទាល់ខ្លួន (Personal Leave)</option>
                                <option value="OTHER">ផ្សេងៗ (Other)</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">ចាប់ពីថ្ងៃ *</label>
                                <input type="date" name="start_date" required value="{{ now('Asia/Phnom_Penh')->toDateString() }}"
                                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">ដល់ថ្ងៃ *</label>
                                <input type="date" name="end_date" required value="{{ now('Asia/Phnom_Penh')->toDateString() }}"
                                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
                            </div>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">វេនសម្រាក *</label>
                            <select name="session_type" required
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 font-medium">
                                @if($hasMorningSession && $hasAfternoonSession)
                                    <option value="FULL_DAY" selected>ពេញមួយថ្ងៃ (Full Day)</option>
                                    <option value="MORNING">តែវេនព្រឹក (08:00 - 12:00)</option>
                                    <option value="AFTERNOON">តែវេនរសៀល (14:00 - 18:00)</option>
                                @elseif($hasMorningSession)
                                    <option value="MORNING" selected>វេនព្រឹក (08:00 - 12:00)</option>
                                @elseif($hasAfternoonSession)
                                    <option value="AFTERNOON" selected>វេនរសៀល (14:00 - 18:00)</option>
                                @else
                                    <option value="FULL_DAY" selected>ពេញមួយថ្ងៃ</option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">មូលហេតុនៃការសុំច្បាប់ *</label>
                            <textarea name="reason" required rows="3" placeholder="សូមបញ្ជាក់មូលហេតុលម្អិត..."
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50"></textarea>
                        </div>

                        <button type="submit"
                            class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-500/20 transition flex items-center justify-center space-x-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            <span>ផ្ញើសំណើសុំច្បាប់</span>
                        </button>
                    </form>
                </div>

                <!-- Right 2 Cols: My Leaves History -->
                <div class="lg:col-span-2 bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-xs space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h2 class="text-sm sm:text-base font-bold text-slate-900">ប្រវត្តិពាក្យសុំច្បាប់របស់ខ្ញុំ</h2>
                        <span class="text-xs text-slate-400">សរុប {{ $myLeaveRequests->count() }} ច្បាប់</span>
                    </div>

                    <div class="space-y-3">
                        @forelse($myLeaveRequests as $leave)
                            <div class="p-4 bg-slate-50/80 rounded-2xl border border-slate-100 space-y-2 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-slate-800">
                                        {{ date('d/m/Y', strtotime($leave->start_date)) }} ដល់ {{ date('d/m/Y', strtotime($leave->end_date)) }}
                                    </span>

                                    @if ($leave->status === 'PENDING')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">● កំពុងរង់ចាំពិនិត្យ</span>
                                    @elseif ($leave->status === 'APPROVED')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">✓ បានអនុម័ត</span>
                                    @elseif ($leave->status === 'REJECTED')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">✕ ត្រូវបានបដិសេធ</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">បានបោះបង់</span>
                                    @endif
                                </div>

                                <div class="text-slate-500 flex justify-between items-center text-[11px]">
                                    <span>{{ $leave->leave_type_khmer }} • {{ $leave->session_type_khmer }}</span>
                                    @if($leave->isPending())
                                        <form action="{{ route('staff.leave.cancel', $leave) }}" method="POST" class="inline"
                                            onsubmit="return confirm('តើអ្នកពិតជាចង់លុបចោលសំណើសុំច្បាប់នេះមែនទេ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold transition">
                                                បោះបង់
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                <p class="text-slate-700 bg-white p-2.5 rounded-xl border border-slate-100 text-[11px]">
                                    {{ $leave->reason }}
                                </p>
                            </div>
                        @empty
                            <div class="py-12 text-center text-slate-400 text-xs">
                                <p>មិនទាន់មានប្រវត្តិសុំច្បាប់នៅឡើយទេ។</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>

        <!-- =================================================================== -->
        <!-- TAB 5: ATTENDANCE HISTORY -->
        <!-- =================================================================== -->
        <div id="tabContentHistory" class="tab-content hidden space-y-6">

            <!-- Month Selector Filter -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">ប្រវត្តិប្រចាំខែ</h3>
                    <p class="text-xs text-slate-400">ជ្រើសរើសខែមើលវត្តមាន</p>
                </div>
                <input type="month" value="{{ $selectedMonth }}" onchange="location.href='?month='+this.value+'&tab=history'"
                    class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Monthly History Cards -->
            <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-xs sm:text-sm font-bold text-slate-800">
                        កំណត់ត្រាក្នុងខែ {{ date('m/Y', strtotime($selectedMonth . '-01')) }}
                    </h3>
                    <span class="text-xs text-slate-400">សរុប {{ $historyRecords->count() }} ថ្ងៃ</span>
                </div>

                <div class="space-y-3">
                    @forelse($historyRecords as $record)
                        @php
                            $histMorning = $record->sessions->where('session_type', 'MORNING')->first();
                            $histAfternoon = $record->sessions->where('session_type', 'AFTERNOON')->first();
                        @endphp
                        <div class="p-4 bg-slate-50/80 rounded-2xl border border-slate-100 space-y-2 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-800 font-mono">{{ date('d/m/Y', strtotime($record->attendance_date)) }}</span>
                                @if ($record->overall_status === 'PRESENT')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">● មកទាន់ពេល</span>
                                @elseif ($record->overall_status === 'LATE')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">● យឺត ({{ $record->total_late_minutes }} នាទី)</span>
                                @elseif ($record->overall_status === 'EXCUSED')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">● ច្បាប់អនុញ្ញាត</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">● មិនទាន់ពេញលេញ</span>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] text-slate-600 pt-1 border-t border-slate-100">
                                @if($hasMorningSession)
                                <div>
                                    <span class="text-slate-400">វេនព្រឹក៖</span>
                                    <span class="font-medium text-slate-800">{{ $formatTime($histMorning?->check_in_time) }} ដល់ {{ $formatTime($histMorning?->check_out_time) }}</span>
                                </div>
                                @endif
                                @if($hasAfternoonSession)
                                <div>
                                    <span class="text-slate-400">វេនរសៀល៖</span>
                                    <span class="font-medium text-slate-800">{{ $formatTime($histAfternoon?->check_in_time) }} ដល់ {{ $formatTime($histAfternoon?->check_out_time) }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center text-slate-400 text-xs">
                            <p>មិនទាន់មានកំណត់ត្រាវត្តមានក្នុងខែនេះនៅឡើយទេ។</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- =================================================================== -->
        <!-- TAB 6: PERSONAL ATTENDANCE REPORT -->
        <!-- =================================================================== -->
        <div id="tabContentReport" class="tab-content hidden space-y-6">
            @php
                $reportTotal = $historyRecords->count();
                $reportOnTime = $historyRecords->where('overall_status', 'PRESENT')->count();
                $reportLateMinutes = (int) $historyRecords->sum('total_late_minutes');
                $reportRate = $reportTotal > 0 ? round(($reportOnTime / $reportTotal) * 100) : 100;
                $reportFormatTime = function (?string $time) {
                    return $time ? substr($time, 0, 5) : '--:--';
                };
            @endphp

            <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">របាយការណ៍វត្តមានផ្ទាល់ខ្លួន</h3>
                    <p class="text-xs text-slate-400">សង្ខេប និងទាញយកវត្តមានប្រចាំខែ {{ date('m/Y', strtotime($selectedMonth.'-01')) }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <input type="month" value="{{ $selectedMonth }}"
                        onchange="location.href='?month='+this.value+'&tab=report'"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                    <a href="{{ route('staff.report.export', ['month' => $selectedMonth]) }}"
                        class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-emerald-600 text-white text-xs font-bold shadow-sm transition hover:opacity-95">
                        ទាញយក CSV
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div class="bg-white p-4 rounded-2xl border border-slate-200 text-center">
                    <span class="block text-xl font-bold text-emerald-600">{{ $reportRate }}%</span>
                    <span class="text-xs text-slate-500">អត្រាទាន់ពេល</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200 text-center">
                    <span class="block text-xl font-bold text-blue-600">{{ $reportTotal }} ថ្ងៃ</span>
                    <span class="text-xs text-slate-500">កំណត់ត្រា</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200 text-center">
                    <span class="block text-xl font-bold text-amber-600">{{ $reportLateMinutes }} នាទី</span>
                    <span class="text-xs text-slate-500">យឺតសរុប</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                            <tr>
                                <th class="px-4 py-3 font-bold">កាលបរិច្ឆេទ</th>
                                <th class="px-4 py-3 font-bold">ព្រឹក</th>
                                <th class="px-4 py-3 font-bold">រសៀល</th>
                                <th class="px-4 py-3 text-center font-bold">យឺត</th>
                                <th class="px-4 py-3 text-right font-bold">ស្ថានភាព</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($historyRecords as $record)
                                @php
                                    $reportMorning = $record->sessions->where('session_type', 'MORNING')->first();
                                    $reportAfternoon = $record->sessions->where('session_type', 'AFTERNOON')->first();
                                @endphp
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $record->attendance_date->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $reportFormatTime($reportMorning?->check_in_time) }} - {{ $reportFormatTime($reportMorning?->check_out_time) }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $reportFormatTime($reportAfternoon?->check_in_time) }} - {{ $reportFormatTime($reportAfternoon?->check_out_time) }}</td>
                                    <td class="px-4 py-3 text-center font-semibold text-amber-600">{{ $record->total_late_minutes }} នាទី</td>
                                    <td class="px-4 py-3 text-right">
                                        @if($record->overall_status === 'LATE')
                                            <span class="px-2 py-1 rounded-full bg-amber-100 text-amber-700 font-semibold">យឺត</span>
                                        @elseif($record->overall_status === 'EXCUSED')
                                            <span class="px-2 py-1 rounded-full bg-sky-100 text-sky-700 font-semibold">មានច្បាប់</span>
                                        @elseif($record->overall_status === 'ABSENT')
                                            <span class="px-2 py-1 rounded-full bg-rose-100 text-rose-700 font-semibold">អវត្តមាន</span>
                                        @else
                                            <span class="px-2 py-1 rounded-full bg-emerald-100 text-emerald-700 font-semibold">ទាន់ពេល</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center text-slate-400">មិនមានទិន្នន័យសម្រាប់ខែដែលបានជ្រើសរើសទេ។</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- ======================================================================= -->
    <!-- SCANNER MODAL (TURNS SCANNER ON/OFF AS REQUESTED BY USER) -->
    <!-- ======================================================================= -->
    <div id="scannerModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-5 sm:p-6 shadow-2xl border border-slate-100 flex flex-col items-center relative animate-scaleUp">

            <!-- Close Button -->
            <button type="button" onclick="closeScannerModal()"
                class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 p-2 rounded-xl hover:bg-slate-100 transition"
                title="បិទកាមេរ៉ា">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <!-- Modal Header -->
            <div class="w-full text-center mb-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 mx-auto flex items-center justify-center mb-2 shadow-xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-900">ម៉ាស៊ីនស្កេន QR Code</h3>
                <p class="text-xs text-slate-400">តម្រង់កាមេរ៉ាទៅកាន់ QR Code នៅលើផ្ទាំង Kiosk</p>
                <div class="mt-2">
                    <span id="scannerStatusBadge" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                        ● កំពុងបើកកាមេរ៉ា...
                    </span>
                </div>
            </div>

            <!-- Viewfinder Area with Laser Line -->
            <div class="w-full aspect-square max-w-[280px] bg-slate-950 rounded-2xl overflow-hidden relative border-2 border-slate-800 shadow-inner flex items-center justify-center">
                <div id="reader" class="w-full h-full"></div>
                <div id="scannerLaser" class="scanner-laser hidden"></div>
                <div id="scannerPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 p-4 text-center">
                    <svg class="w-10 h-10 text-slate-600 animate-spin mb-2" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <p class="text-xs">កំពុងដំណើរការកាមេរ៉ា...</p>
                </div>
            </div>

            <!-- Result Box inside Modal -->
            <div id="scanResultBox" class="w-full mt-4 hidden p-3 rounded-2xl text-xs border transition"></div>

            <!-- Modal Action Buttons -->
            <div class="w-full mt-4 flex space-x-2">
                <button type="button" onclick="closeScannerModal()"
                    class="flex-1 py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl text-xs transition">
                    បិទកាមេរ៉ា
                </button>
            </div>

        </div>
    </div>

    <!-- ======================================================================= -->
    <!-- NEW TASK MODAL (FOR DAY, WEEK, MONTH, YEAR) -->
    <!-- ======================================================================= -->
    <div id="newTaskModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-100 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                        +
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">បន្ថែមកិច្ចការ / ផែនការថ្មី</h3>
                </div>
                <button type="button" onclick="closeNewTaskModal()" class="text-slate-400 hover:text-slate-600 p-1 text-sm">✕</button>
            </div>

            <form action="{{ route('staff.tasks.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">ឈ្មោះកិច្ចការ *</label>
                    <input type="text" name="title" required placeholder="ឧ. រៀបចំរបាយការណ៍សង្ខេបប្រចាំខែ"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 font-medium">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">ដំណាក់កាល *</label>
                        <select name="timeframe" id="modalTaskTimeframe" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 font-medium">
                            <option value="day">ថ្ងៃនេះ (Day)</option>
                            <option value="week">សប្តាហ៍នេះ (Week)</option>
                            <option value="month">ខែនេះ (Month)</option>
                            <option value="year">ឆ្នាំនេះ (Year)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">អាទិភាព *</label>
                        <select name="priority" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 font-medium">
                            <option value="low">ធម្មតា (Low)</option>
                            <option value="medium" selected>មធ្យម (Medium)</option>
                            <option value="high">ខ្ពស់ (High)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">កាលកំណត់ (Due Date)</label>
                    <input type="date" name="due_date" value="{{ now('Asia/Phnom_Penh')->toDateString() }}"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">ការពិពណ៌នាបន្ថែម</label>
                    <textarea name="description" rows="2" placeholder="ព័ត៌មានលម្អិត..."
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50"></textarea>
                </div>

                <div class="pt-2 flex items-center space-x-2">
                    <button type="button" onclick="closeNewTaskModal()"
                        class="flex-1 py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition text-center">
                        បោះបង់
                    </button>
                    <button type="submit"
                        class="flex-1 py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition shadow-sm text-center">
                        រក្សាទុក
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ======================================================================= -->
    <!-- CHANGE PASSWORD MODAL -->
    <!-- ======================================================================= -->
    <div id="passwordModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-100 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">ប្តូរពាក្យសម្ងាត់ផ្ទាល់ខ្លួន</h3>
                </div>
                <button type="button" onclick="document.getElementById('passwordModal').classList.add('hidden')"
                    class="text-slate-400 hover:text-slate-600 p-1 text-sm">✕</button>
            </div>

            <form action="{{ route('staff.password.update') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-medium text-slate-700 mb-1">ពាក្យសម្ងាត់បច្ចុប្បន្ន *</label>
                    <input type="password" name="current_password" required placeholder="••••••••"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">ពាក្យសម្ងាត់ថ្មី (យ៉ាងតិច ៦ តួ) *</label>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">បញ្ជាក់ពាក្យសម្ងាត់ថ្មី *</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="pt-2 flex items-center space-x-2">
                    <button type="button" onclick="document.getElementById('passwordModal').classList.add('hidden')"
                        class="flex-1 py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-xl transition text-center">
                        បោះបង់
                    </button>
                    <button type="submit"
                        class="flex-1 py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl transition shadow-sm text-center">
                        រក្សាទុក
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC (SCANNER, TABS, TIMEFRAME, TASKS, LIVE CLOCK) -->
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || "{{ csrf_token() }}";
        let html5QrCode = null;
        let isProcessing = false;

        // 1. LIVE CAMBODIA CLOCK TICKER
        function updateCambodiaClock() {
            const options = {
                timeZone: 'Asia/Phnom_Penh',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            };
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', options);
            const desktopEl = document.getElementById('liveCambodiaClockDesktop');
            const mobileEl = document.getElementById('liveCambodiaClockMobile');
            if (desktopEl) desktopEl.innerText = timeString;
            if (mobileEl) mobileEl.innerText = timeString;
        }
        setInterval(updateCambodiaClock, 1000);
        updateCambodiaClock();

        // 2. TAB SWITCHING (Overview, Calendar, Tasks, Leave, History)
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.className = "tab-btn px-4 py-2.5 rounded-xl transition flex items-center space-x-2 flex-shrink-0 text-slate-600 hover:text-slate-900 hover:bg-slate-100";
            });

            const targetContent = document.getElementById('tabContent' + tabName.charAt(0).toUpperCase() + tabName.slice(1));
            const targetBtn = document.getElementById('tabBtn' + tabName.charAt(0).toUpperCase() + tabName.slice(1));

            if (targetContent) targetContent.classList.remove('hidden');
            if (targetBtn) {
                targetBtn.className = "tab-btn px-4 py-2.5 rounded-xl transition flex items-center space-x-2 flex-shrink-0 bg-blue-600 text-white shadow-xs";
            }
        }

        // 3. TIMEFRAME SWITCHING (Day, Week, Month, Year)
        function switchTimeframe(tf) {
            document.querySelectorAll('.timeframe-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.timeframe-btn').forEach(btn => {
                btn.className = "timeframe-btn flex-1 py-2 text-center rounded-xl transition text-slate-600 hover:text-slate-900";
            });

            const content = document.getElementById('timeframeContent_' + tf);
            const btn = document.getElementById('timeframeBtn' + tf.charAt(0).toUpperCase() + tf.slice(1));

            if (content) content.classList.remove('hidden');
            if (btn) btn.className = "timeframe-btn flex-1 py-2 text-center rounded-xl transition bg-white text-blue-700 shadow-xs font-bold";
        }

        // 4. TASK TOGGLE (COMPLETION STATUS VIA AJAX)
        async function toggleTask(taskId) {
            try {
                const toggleUrl = @js(route('staff.tasks.toggle', ['task' => '__TASK_ID__'])).replace('__TASK_ID__', taskId);
                const res = await fetch(toggleUrl, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    const titleEl = document.getElementById('taskTitle_' + taskId);
                    const rowEl = document.getElementById('taskRow_' + taskId);
                    if (data.is_completed) {
                        if (titleEl) titleEl.classList.add('text-slate-400', 'line-through');
                        if (rowEl) rowEl.classList.add('bg-slate-50/80');
                    } else {
                        if (titleEl) titleEl.classList.remove('text-slate-400', 'line-through');
                        if (rowEl) rowEl.classList.remove('bg-slate-50/80');
                    }
                }
            } catch (err) {
                console.error("Failed to toggle task:", err);
            }
        }

        // 5. NEW TASK MODAL
        function openNewTaskModal(timeframe = 'day') {
            const select = document.getElementById('modalTaskTimeframe');
            if (select) select.value = timeframe;
            document.getElementById('newTaskModal').classList.remove('hidden');
        }

        function closeNewTaskModal() {
            document.getElementById('newTaskModal').classList.add('hidden');
        }

        // 6. SCANNER MODAL LOGIC (AUTO-START ON OPEN, AUTO-STOP ON CLOSE)
        async function openScannerModal() {
            const modal = document.getElementById('scannerModal');
            modal.classList.remove('hidden');

            const statusBadge = document.getElementById('scannerStatusBadge');
            const placeholder = document.getElementById('scannerPlaceholder');
            const laser = document.getElementById('scannerLaser');
            const resultBox = document.getElementById('scanResultBox');

            resultBox.classList.add('hidden');
            resultBox.innerHTML = '';
            placeholder.classList.remove('hidden');
            laser.classList.add('hidden');
            statusBadge.className = "inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 animate-pulse";
            statusBadge.innerText = "● កំពុងបើកកាមេរ៉ា...";

            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode("reader");
            }

            const qrConfig = {
                fps: 12,
                qrbox: { width: 220, height: 220 }
            };

            try {
                // សាកល្បងបើក Environment camera
                await html5QrCode.start(
                    { facingMode: "environment" },
                    qrConfig,
                    onScanSuccess,
                    onScanError
                );
                onScannerStartedSuccess();
            } catch (envErr) {
                console.warn("Environment camera failed, trying fallback...", envErr);
                try {
                    await html5QrCode.start(
                        { facingMode: "user" },
                        qrConfig,
                        onScanSuccess,
                        onScanError
                    );
                    onScannerStartedSuccess();
                } catch (fallbackErr) {
                    console.error("Camera completely unavailable:", fallbackErr);
                    placeholder.innerHTML = `<span class="text-rose-500 font-bold text-xs">មិនអាចបើកកាមេរ៉ាបានទេ</span>`;
                    statusBadge.className = "inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200";
                    statusBadge.innerText = "● បរាជ័យកាមេរ៉ា";
                    alert("សូមអនុញ្ញាតសិទ្ធិកាមេរ៉ា (Allow Camera) ក្នុង Browser របស់អ្នក។");
                }
            }
        }

        function onScannerStartedSuccess() {
            document.getElementById('scannerPlaceholder').classList.add('hidden');
            document.getElementById('scannerLaser').classList.remove('hidden');
            const statusBadge = document.getElementById('scannerStatusBadge');
            statusBadge.className = "inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200";
            statusBadge.innerText = "● កាមេរ៉ាកំពុងដំណើរការ ត្រៀមស្កេន";
        }

        async function closeScannerModal() {
            try {
                if (html5QrCode && html5QrCode.isScanning) {
                    await html5QrCode.stop();
                }
            } catch (err) {
                console.warn("Error stopping scanner:", err);
            }
            document.getElementById('scannerLaser').classList.add('hidden');
            document.getElementById('scannerModal').classList.add('hidden');
        }

        function onScanError(err) {
            // Finding QR Code frame (normal behavior)
        }

        async function onScanSuccess(decodedText) {
            if (isProcessing || !decodedText) return;
            isProcessing = true;

            const statusBadge = document.getElementById('scannerStatusBadge');
            const resultBox = document.getElementById('scanResultBox');
            statusBadge.className = "inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 animate-pulse";
            statusBadge.innerText = "● កំពុងផ្ទៀងផ្ទាត់ទិន្នន័យ...";

            if (navigator.vibrate) {
                navigator.vibrate(100);
            }

            try {
                let latitude = null;
                let longitude = null;

                if (navigator.geolocation) {
                    try {
                        const position = await new Promise((resolve, reject) => {
                            navigator.geolocation.getCurrentPosition(resolve, reject, {
                                enableHighAccuracy: true,
                                timeout: 8000,
                                maximumAge: 0,
                            });
                        });
                        latitude = position.coords.latitude;
                        longitude = position.coords.longitude;
                    } catch (gpsError) {
                        console.warn('GPS unavailable:', gpsError);
                    }
                }

                const response = await fetch("{{ route('staff.scan.verify') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({
                        qr_token: decodedText,
                        latitude,
                        longitude
                    })
                });

                const data = await response.json();
                resultBox.classList.remove('hidden');

                if (response.ok && data.success) {
                    resultBox.className = "w-full mt-4 p-3.5 rounded-2xl text-xs border bg-emerald-50 border-emerald-200 text-emerald-800 shadow-xs";
                    resultBox.innerHTML = `
                        <div class="flex items-center space-x-2">
                            <span class="text-base">✅</span>
                            <div>
                                <div class="font-bold text-sm">${data.message}</div>
                                <div class="text-[11px] text-emerald-600 mt-0.5">ម៉ោងកត់ត្រា៖ ${data.timestamp || 'ជោគជ័យ'}</div>
                            </div>
                        </div>
                    `;

                    await closeScannerModal();
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                    return;
                } else {
                    resultBox.className = "w-full mt-4 p-3.5 rounded-2xl text-xs border bg-rose-50 border-rose-200 text-rose-800 shadow-xs";
                    resultBox.innerHTML = `
                        <div class="flex items-center space-x-2">
                            <span class="text-base">❌</span>
                            <div>
                                <div class="font-bold">ស្កេនមិនបានសម្រេច</div>
                                <div class="text-[11px] text-rose-600 mt-0.5">${data.message || 'សូមព្យាយាមម្តងទៀត។'}</div>
                            </div>
                        </div>
                    `;
                }
            } catch (err) {
                console.error("Scan verification failed:", err);
                resultBox.classList.remove('hidden');
                resultBox.className = "w-full mt-4 p-3.5 rounded-2xl text-xs border bg-rose-50 border-rose-200 text-rose-800 shadow-xs";
                resultBox.innerHTML = `
                    <div class="flex items-center space-x-2">
                        <span class="text-base">❌</span>
                        <div>
                            <div class="font-bold">កំហុសបណ្តាញ</div>
                            <div class="text-[11px] text-rose-600 mt-0.5">មិនអាចតភ្ជាប់ទៅ Server បានទេ។</div>
                        </div>
                    </div>
                `;
            } finally {
                setTimeout(() => {
                    isProcessing = false;
                    if (html5QrCode && html5QrCode.isScanning) {
                        statusBadge.className = "inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200";
                        statusBadge.innerText = "● កាមេរ៉ាកំពុងដំណើរការ ត្រៀមស្កេន";
                    }
                }, 2500);
            }
        }

        // Initialize active tab from URL query if provided
        document.addEventListener('DOMContentLoaded', function () {
            const initialTab = "{{ $activeTab ?? 'overview' }}";
            switchTab(initialTab);
        });
    </script>

    @include('components.ai-chatbot')

</body>

</html>
