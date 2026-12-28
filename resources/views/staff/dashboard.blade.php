<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- PWA Meta Tags -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2563eb">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Vattaman Staff">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

    <title>ស្កេនវត្តមាន - Vattaman Staff</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        #reader video {
            object-fit: cover !important;
            border-radius: 1.25rem;
            width: 100% !important;
            height: 100% !important;
        }

        @keyframes scanLaser {
            0% { top: 6%; opacity: 0.85; }
            50% { top: 92%; opacity: 1; }
            100% { top: 6%; opacity: 0.85; }
        }

        .scanner-laser {
            position: absolute;
            left: 6%;
            right: 6%;
            height: 3px;
            background: linear-gradient(90deg, transparent, #38bdf8, #2563eb, #38bdf8, transparent);
            box-shadow: 0 0 16px 3px rgba(56, 189, 248, 0.8);
            border-radius: 9999px;
            animation: scanLaser 2.2s ease-in-out infinite;
            z-index: 20;
        }

        .tab-content {
            animation: tabFadeIn 180ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes tabFadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (prefers-reduced-motion: reduce) {
            .tab-content, .scanner-laser {
                animation: none !important;
            }
        }
    </style>
</head>

<body class="bg-slate-50 min-h-screen flex flex-col text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
    @php
        $formatTime = fn (?string $time): string => $time ? substr($time, 0, 5) : '--:--';
        $morningSession = $todayRecord?->sessions->where('session_type', 'MORNING')->first();
        $afternoonSession = $todayRecord?->sessions->where('session_type', 'AFTERNOON')->first();
        $user = auth()->user();
    @endphp

    <!-- Top Sticky Header -->
    <header class="sticky top-0 z-40 border-b border-slate-200/90 bg-white/95 backdrop-blur-md shadow-xs">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
            <!-- Brand + User -->
            <div class="flex min-w-0 items-center gap-3">
                <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-emerald-600 text-base font-extrabold text-white shadow-md shadow-emerald-500/20">
                    V
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="truncate text-sm sm:text-base font-bold tracking-tight text-slate-900">Vattaman</span>
                        <span class="inline-flex flex-shrink-0 items-center rounded-full border px-2 py-0.5 text-[10px] font-bold {{ $user->isPartTime() ? 'border-amber-200 bg-amber-50 text-amber-700' : 'border-slate-200 bg-slate-100 text-slate-700' }}">
                            {{ $user->employment_type_khmer }}
                        </span>
                    </div>
                    <p class="truncate text-[11px] sm:text-xs text-slate-500">
                        {{ $user->name }} • <span class="font-mono font-semibold text-slate-700">{{ $user->employee_code }}</span>
                    </p>
                </div>
            </div>

            <!-- Live Clock (Desktop) -->
            <div class="hidden lg:flex items-center gap-2.5 rounded-2xl border border-slate-200/80 bg-slate-100/80 px-3.5 py-1.5 text-xs">
                <span>🇰🇭</span>
                <span class="font-medium text-slate-600">{{ $cambodiaTime['date_formatted'] }}</span>
                <span class="text-slate-300">|</span>
                <span class="flex items-center gap-1.5 font-mono font-bold text-blue-700 tabular-nums">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span id="liveCambodiaClockDesktop">{{ $cambodiaTime['time'] }}</span>
                </span>
            </div>

            <!-- Actions -->
            <div class="flex flex-shrink-0 items-center gap-2">
                <button type="button" onclick="openScannerModal()"
                    class="hidden md:inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:opacity-95 active:scale-[0.98]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                    </svg>
                    <span>ស្កេនវត្តមាន</span>
                </button>

                @if($user->isHrAdmin() || $user->isSystemAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                        class="hidden sm:inline-flex items-center rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100">
                        Admin
                    </a>
                @endif

                <button type="button" onclick="document.getElementById('passwordModal').classList.remove('hidden')"
                    class="rounded-xl bg-slate-100 p-2 text-slate-600 transition hover:bg-blue-50 hover:text-blue-600"
                    title="ប្តូរពាក្យសម្ងាត់">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </button>

                <form action="{{ route('logout') }}" method="POST" class="hidden md:inline">
                    @csrf
                    <button type="submit"
                        class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-100">
                        ចាកចេញ
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Slim Mobile Date/Clock Strip -->
    <div class="lg:hidden flex items-center justify-between border-b border-slate-200/70 bg-slate-100/90 px-4 py-1.5 text-[11px]">
        <span class="truncate font-medium text-slate-600">🇰🇭 {{ $cambodiaTime['date_formatted'] }}</span>
        <span class="flex flex-shrink-0 items-center gap-1.5 font-mono font-bold text-blue-700 tabular-nums">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
            <span id="liveCambodiaClockMobile">{{ $cambodiaTime['time'] }}</span>
        </span>
    </div>

    <!-- Main Container (extra bottom padding on mobile for fixed bottom nav) -->
    <main class="mx-auto w-full max-w-6xl flex-1 space-y-5 px-4 pt-5 pb-28 sm:px-6 md:pb-10 lg:px-8">
        <!-- Flash Messages -->
        @if (session('success'))
            <div class="flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs sm:text-sm text-emerald-800 shadow-xs">
                <div class="flex items-center gap-2.5">
                    <svg class="h-5 w-5 flex-shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="p-1 text-emerald-600 hover:text-emerald-900">✕</button>
            </div>
        @endif

        @if (session('error'))
            <div class="flex items-center justify-between gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs sm:text-sm text-rose-800 shadow-xs">
                <div class="flex items-center gap-2.5">
                    <svg class="h-5 w-5 flex-shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="p-1 text-rose-600 hover:text-rose-900">✕</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs sm:text-sm text-rose-800 shadow-xs">
                <p class="mb-1 font-bold">សូមពិនិត្យកំហុសទិន្នន័យ៖</p>
                <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Desktop Pill Navigation Bar -->
        <nav class="hidden md:flex items-center gap-1 rounded-2xl border border-slate-200/90 bg-white p-1.5 text-xs font-semibold shadow-xs" aria-label="Staff navigation">
            <button type="button" id="tabBtnOverview" onclick="switchTab('overview')" data-tab="overview"
                class="tab-btn inline-flex items-center gap-2 rounded-xl px-4 py-2.5 transition whitespace-nowrap bg-blue-600 text-white shadow-xs">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>ទិដ្ឋភាពទូទៅ</span>
            </button>

            <button type="button" id="tabBtnCalendar" onclick="switchTab('calendar')" data-tab="calendar"
                class="tab-btn inline-flex items-center gap-2 rounded-xl px-4 py-2.5 transition whitespace-nowrap text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>ប្រតិទិន</span>
            </button>

            <button type="button" id="tabBtnTasks" onclick="switchTab('tasks')" data-tab="tasks"
                class="tab-btn inline-flex items-center gap-2 rounded-xl px-4 py-2.5 transition whitespace-nowrap text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span>កិច្ចការ</span>
                @if($taskStats['pending'] > 0)
                    <span class="rounded-full bg-amber-100 px-1.5 py-0.5 font-mono text-[10px] font-bold text-amber-700">
                        {{ $taskStats['pending'] }}
                    </span>
                @endif
            </button>

            <button type="button" id="tabBtnLeave" onclick="switchTab('leave')" data-tab="leave"
                class="tab-btn inline-flex items-center gap-2 rounded-xl px-4 py-2.5 transition whitespace-nowrap text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>ច្បាប់សម្រាក</span>
            </button>

            <button type="button" id="tabBtnHistory" onclick="switchTab('history')" data-tab="history"
                class="tab-btn inline-flex items-center gap-2 rounded-xl px-4 py-2.5 transition whitespace-nowrap text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>ប្រវត្តិ</span>
            </button>

            <button type="button" id="tabBtnReport" onclick="switchTab('report')" data-tab="report"
                class="tab-btn inline-flex items-center gap-2 rounded-xl px-4 py-2.5 transition whitespace-nowrap text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>របាយការណ៍</span>
            </button>
        </nav>

        <!-- Tab Views -->
        @include('staff.partials.overview')
        @include('staff.partials.calendar')
        @include('staff.partials.tasks')
        @include('staff.partials.leaves')
        @include('staff.partials.history')
        @include('staff.partials.report')
    </main>

    <!-- Mobile Fixed Bottom Navigation Bar with Center Floating Scan QR Button -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 border-t border-slate-200/90 bg-white/95 backdrop-blur-md pb-[env(safe-area-inset-bottom)] shadow-[0_-4px_20px_rgba(15,23,42,0.06)]" aria-label="Mobile navigation">
        <div class="grid grid-cols-5 items-end px-2 pt-1.5 pb-2 text-[10px] font-semibold">
            <button type="button" onclick="switchTab('overview')" data-mobile-tab="overview"
                class="mobile-tab-btn flex flex-col items-center gap-1 rounded-xl py-1 text-blue-600 transition">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>ទំព័រដើម</span>
            </button>

            <button type="button" onclick="switchTab('tasks')" data-mobile-tab="tasks"
                class="mobile-tab-btn relative flex flex-col items-center gap-1 rounded-xl py-1 text-slate-500 transition">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span>កិច្ចការ</span>
                @if($taskStats['pending'] > 0)
                    <span class="absolute top-0 right-3 flex h-4 min-w-4 items-center justify-center rounded-full bg-amber-500 px-1 font-mono text-[9px] font-bold text-white">
                        {{ $taskStats['pending'] }}
                    </span>
                @endif
            </button>

            <!-- Center Floating Scan Button -->
            <div class="flex flex-col items-center">
                <button type="button" onclick="openScannerModal()"
                    class="-mt-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-emerald-600 text-white shadow-lg shadow-blue-600/30 ring-4 ring-white transition active:scale-95"
                    aria-label="ស្កេនវត្តមាន">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                    </svg>
                </button>
                <span class="mt-1 text-blue-700 font-bold">ស្កេន</span>
            </div>

            <button type="button" onclick="switchTab('leave')" data-mobile-tab="leave"
                class="mobile-tab-btn flex flex-col items-center gap-1 rounded-xl py-1 text-slate-500 transition">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>ច្បាប់</span>
            </button>

            <button type="button" onclick="openMoreSheet()" data-mobile-tab="more"
                class="mobile-tab-btn flex flex-col items-center gap-1 rounded-xl py-1 text-slate-500 transition">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <span>ផ្សេងៗ</span>
            </button>
        </div>
    </nav>

    <!-- Modals & Bottom Sheet -->
    @include('staff.partials.modals')

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || "{{ csrf_token() }}";
        const toggleUrlTemplate = @js(route('staff.tasks.toggle', ['task' => '__TASK_ID__']));
        const scanVerifyUrl = @js(route('staff.scan.verify'));
        let html5QrCode = null;
        let isProcessing = false;

        // Live Cambodia clock
        function updateCambodiaClock() {
            const timeString = new Date().toLocaleTimeString('en-US', {
                timeZone: 'Asia/Phnom_Penh',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            });
            const desktopEl = document.getElementById('liveCambodiaClockDesktop');
            const mobileEl = document.getElementById('liveCambodiaClockMobile');
            if (desktopEl) desktopEl.innerText = timeString;
            if (mobileEl) mobileEl.innerText = timeString;
        }
        setInterval(updateCambodiaClock, 1000);
        updateCambodiaClock();

        // Tab Switching (syncs desktop + mobile nav + URL query)
        const allowedTabs = ['overview', 'calendar', 'tasks', 'leave', 'history', 'report'];
        function switchTab(tabName) {
            const safeTab = allowedTabs.includes(tabName) ? tabName : 'overview';

            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            const targetContent = document.getElementById('tabContent' + safeTab.charAt(0).toUpperCase() + safeTab.slice(1));
            if (targetContent) targetContent.classList.remove('hidden');

            document.querySelectorAll('.tab-btn').forEach(btn => {
                const isActive = btn.dataset.tab === safeTab;
                btn.classList.toggle('bg-blue-600', isActive);
                btn.classList.toggle('text-white', isActive);
                btn.classList.toggle('shadow-xs', isActive);
                btn.classList.toggle('text-slate-600', !isActive);
                btn.classList.toggle('hover:bg-slate-100', !isActive);
                btn.classList.toggle('hover:text-slate-900', !isActive);
            });

            const moreTabs = ['calendar', 'history', 'report'];
            document.querySelectorAll('.mobile-tab-btn').forEach(btn => {
                const target = btn.dataset.mobileTab;
                const isActive = target === safeTab || (target === 'more' && moreTabs.includes(safeTab));
                btn.classList.toggle('text-blue-600', isActive);
                btn.classList.toggle('text-slate-500', !isActive);
            });

            try {
                const url = new URL(window.location.href);
                url.searchParams.set('tab', safeTab);
                window.history.replaceState({}, '', url);
            } catch (e) {}
        }

        // Timeframe switching inside Tasks tab
        function switchTimeframe(tf) {
            document.querySelectorAll('.timeframe-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.timeframe-btn').forEach(btn => {
                btn.classList.remove('bg-white', 'text-blue-700', 'shadow-xs');
                btn.classList.add('text-slate-600');
            });

            const content = document.getElementById('timeframeContent_' + tf);
            const btn = document.getElementById('timeframeBtn' + tf.charAt(0).toUpperCase() + tf.slice(1));
            if (content) content.classList.remove('hidden');
            if (btn) {
                btn.classList.add('bg-white', 'text-blue-700', 'shadow-xs');
                btn.classList.remove('text-slate-600');
            }
        }

        // Task toggle (syncs both Overview snapshot and Tasks tab)
        async function toggleTask(taskId) {
            try {
                const res = await fetch(toggleUrlTemplate.replace('__TASK_ID__', taskId), {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });
                const data = await res.json();
                if (!data.success) return;

                document.querySelectorAll(`[data-task-check="${taskId}"]`).forEach(cb => {
                    cb.checked = Boolean(data.is_completed);
                });
                document.querySelectorAll(`[data-task-title="${taskId}"]`).forEach(el => {
                    el.classList.toggle('text-slate-400', Boolean(data.is_completed));
                    el.classList.toggle('line-through', Boolean(data.is_completed));
                    el.classList.toggle('text-slate-800', !data.is_completed);
                });
                document.querySelectorAll(`[data-task-row="${taskId}"]`).forEach(el => {
                    el.classList.toggle('bg-slate-50/80', Boolean(data.is_completed));
                    el.classList.toggle('bg-white', !data.is_completed);
                });
            } catch (err) {
                console.error('Failed to toggle task:', err);
            }
        }

        // Modals & bottom sheet helpers
        function openNewTaskModal(timeframe = 'day') {
            const select = document.getElementById('modalTaskTimeframe');
            if (select) select.value = timeframe;
            document.getElementById('newTaskModal').classList.remove('hidden');
        }

        function closeNewTaskModal() {
            document.getElementById('newTaskModal').classList.add('hidden');
        }

        function openMoreSheet() {
            document.getElementById('moreSheet').classList.remove('hidden');
        }

        function closeMoreSheet() {
            document.getElementById('moreSheet').classList.add('hidden');
        }

        // Safe result renderer (no innerHTML injection)
        function showScanResult(type, title, detail) {
            const resultBox = document.getElementById('scanResultBox');
            resultBox.classList.remove('hidden');
            resultBox.className = type === 'success'
                ? 'w-full mt-4 p-3.5 rounded-2xl text-xs border bg-emerald-50 border-emerald-200 text-emerald-800 shadow-xs'
                : 'w-full mt-4 p-3.5 rounded-2xl text-xs border bg-rose-50 border-rose-200 text-rose-800 shadow-xs';

            resultBox.replaceChildren();
            const wrap = document.createElement('div');
            wrap.className = 'flex items-start gap-2.5';

            const icon = document.createElement('span');
            icon.className = 'text-base leading-none';
            icon.textContent = type === 'success' ? '✅' : '❌';

            const body = document.createElement('div');
            const heading = document.createElement('div');
            heading.className = 'font-bold text-sm';
            heading.textContent = title;

            const sub = document.createElement('div');
            sub.className = type === 'success' ? 'text-[11px] text-emerald-600 mt-0.5' : 'text-[11px] text-rose-600 mt-0.5';
            sub.textContent = detail;

            body.appendChild(heading);
            body.appendChild(sub);
            wrap.appendChild(icon);
            wrap.appendChild(body);
            resultBox.appendChild(wrap);
        }

        // QR Scanner Modal logic
        async function openScannerModal() {
            const modal = document.getElementById('scannerModal');
            modal.classList.remove('hidden');

            const statusBadge = document.getElementById('scannerStatusBadge');
            const placeholder = document.getElementById('scannerPlaceholder');
            const laser = document.getElementById('scannerLaser');
            const resultBox = document.getElementById('scanResultBox');

            resultBox.classList.add('hidden');
            resultBox.replaceChildren();
            placeholder.classList.remove('hidden');
            laser.classList.add('hidden');
            statusBadge.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 animate-pulse';
            statusBadge.innerText = '● កំពុងបើកកាមេរ៉ា...';

            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode('reader');
            }

            const qrConfig = { fps: 12, qrbox: { width: 220, height: 220 } };

            try {
                await html5QrCode.start({ facingMode: 'environment' }, qrConfig, onScanSuccess, () => {});
                onScannerStartedSuccess();
            } catch (envErr) {
                console.warn('Environment camera failed, trying fallback...', envErr);
                try {
                    await html5QrCode.start({ facingMode: 'user' }, qrConfig, onScanSuccess, () => {});
                    onScannerStartedSuccess();
                } catch (fallbackErr) {
                    console.error('Camera completely unavailable:', fallbackErr);
                    placeholder.replaceChildren();
                    const msg = document.createElement('span');
                    msg.className = 'text-rose-400 font-bold text-xs';
                    msg.textContent = 'មិនអាចបើកកាមេរ៉ាបានទេ — សូមអនុញ្ញាតសិទ្ធិកាមេរ៉ា';
                    placeholder.appendChild(msg);
                    statusBadge.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200';
                    statusBadge.innerText = '● បរាជ័យកាមេរ៉ា';
                }
            }
        }

        function onScannerStartedSuccess() {
            document.getElementById('scannerPlaceholder').classList.add('hidden');
            document.getElementById('scannerLaser').classList.remove('hidden');
            const statusBadge = document.getElementById('scannerStatusBadge');
            statusBadge.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200';
            statusBadge.innerText = '● កាមេរ៉ាកំពុងដំណើរការ ត្រៀមស្កេន';
        }

        async function closeScannerModal() {
            try {
                if (html5QrCode && html5QrCode.isScanning) {
                    await html5QrCode.stop();
                }
            } catch (err) {
                console.warn('Error stopping scanner:', err);
            }
            document.getElementById('scannerLaser').classList.add('hidden');
            document.getElementById('scannerModal').classList.add('hidden');
        }

        async function onScanSuccess(decodedText) {
            if (isProcessing || !decodedText) return;
            isProcessing = true;

            const statusBadge = document.getElementById('scannerStatusBadge');
            statusBadge.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 animate-pulse';
            statusBadge.innerText = '● កំពុងផ្ទៀងផ្ទាត់ទិន្នន័យ...';

            if (navigator.vibrate) navigator.vibrate(100);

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

                const response = await fetch(scanVerifyUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ qr_token: decodedText, latitude, longitude })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    showScanResult('success', data.message || 'ស្កេនជោគជ័យ', 'ម៉ោងកត់ត្រា៖ ' + (data.timestamp || 'ជោគជ័យ'));
                    await closeScannerModal();
                    setTimeout(() => window.location.reload(), 1500);
                    return;
                }

                showScanResult('error', 'ស្កេនមិនបានសម្រេច', data.message || 'សូមព្យាយាមម្តងទៀត។');
            } catch (err) {
                console.error('Scan verification failed:', err);
                showScanResult('error', 'កំហុសបណ្តាញ', 'មិនអាចតភ្ជាប់ទៅ Server បានទេ។');
            } finally {
                setTimeout(() => {
                    isProcessing = false;
                    if (html5QrCode && html5QrCode.isScanning) {
                        statusBadge.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200';
                        statusBadge.innerText = '● កាមេរ៉ាកំពុងដំណើរការ ត្រៀមស្កេន';
                    }
                }, 2500);
            }
        }

        // Escape key closes open modals/sheets
        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;
            if (!document.getElementById('scannerModal').classList.contains('hidden')) closeScannerModal();
            closeNewTaskModal();
            closeMoreSheet();
            document.getElementById('passwordModal').classList.add('hidden');
        });

        // Initial tab load
        document.addEventListener('DOMContentLoaded', () => {
            switchTab(@js($activeTab ?? 'overview'));
        });
    </script>

    @include('components.ai-chatbot')
</body>

</html>
