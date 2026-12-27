@php
    /*
    |--------------------------------------------------------------------------
    | Data (unchanged queries) + view helpers
    |--------------------------------------------------------------------------
    */
    $user = auth()->user();
    $today = \Carbon\Carbon::now('Asia/Phnom_Penh');
    $todayStr = $today->toDateString();

    // 1. Active work schedule
    $activeAssignment = $user
        ->scheduleAssignments()
        ->where('effective_date', '<=', $todayStr)
        ->where(function ($q) use ($todayStr) {
            $q->whereNull('end_date')->orWhere('end_date', '>=', $todayStr);
        })
        ->with('workSchedule.sessions')
        ->latest('effective_date')
        ->first();

    $workSchedule = $activeAssignment?->workSchedule;
    $schedMorning = $workSchedule?->sessions->where('session_type', 'MORNING')->first();
    $schedAfternoon = $workSchedule?->sessions->where('session_type', 'AFTERNOON')->first();

    // 2. Today's 4-scan record
    $todayRecord = \App\Models\AttendanceRecord::with('sessions')
        ->where('user_id', $user->id)
        ->where('attendance_date', $todayStr)
        ->first();

    $morningSession = $todayRecord?->sessions->where('session_type', 'MORNING')->first();
    $afternoonSession = $todayRecord?->sessions->where('session_type', 'AFTERNOON')->first();

    // 3. Monthly attendance history
    $monthlyRecords = \App\Models\AttendanceRecord::with('sessions')
        ->where('user_id', $user->id)
        ->whereYear('attendance_date', $today->year)
        ->whereMonth('attendance_date', $today->month)
        ->orderByDesc('attendance_date')
        ->get();

    $monthOnTimeDays = $monthlyRecords->where('overall_status', 'PRESENT')->count();
    $monthWorkedDays = $monthlyRecords->whereIn('overall_status', ['PRESENT', 'LATE', 'HALF_DAY'])->count();
    $monthTotalLateMinutes = (int) $monthlyRecords->sum('total_late_minutes');
    $monthTotalDays = $monthlyRecords->count();
    $monthPunctuality = $monthTotalDays > 0 ? round(($monthOnTimeDays / $monthTotalDays) * 100) : 100;

    // 4. Leave requests
    $myLeaves = \App\Models\LeaveRequest::where('user_id', $user->id)->latest()->take(15)->get();
    $pendingLeavesCount = $myLeaves->where('status', 'PENDING')->count();

    // 5. Report month (uses $historyRecords from the controller; falls back to this month)
    $selectedMonth = preg_match('/^\d{4}-\d{2}$/', (string) request('month')) ? request('month') : $today->format('Y-m');
    $reportRecords = $historyRecords ?? $monthlyRecords;
    $repTotal = $reportRecords->count();
    $repWorked = $reportRecords->whereIn('overall_status', ['PRESENT', 'LATE', 'HALF_DAY'])->count();
    $repOnTime = $reportRecords->where('overall_status', 'PRESENT')->count();
    $repLateMin = (int) $reportRecords->sum('total_late_minutes');
    $repRate = $repTotal > 0 ? round(($repOnTime / $repTotal) * 100) : 100;

    /*
    | Khmer date helpers
    */
    $khMonths = ['មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'];
    $khWeekdays = ['អាទិត្យ', 'ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍'];
    $khDateFull = fn($d) => 'ថ្ងៃ' . $khWeekdays[$d->dayOfWeek] . ' ទី' . $d->day . ' ខែ' . $khMonths[$d->month - 1] . ' ឆ្នាំ' . $d->year;
    $khMonthYear = fn($d) => 'ខែ' . $khMonths[$d->month - 1] . ' ឆ្នាំ' . $d->year;

    try {
        $selectedMonthDate = \Carbon\Carbon::createFromFormat('Y-m-d', $selectedMonth . '-01', 'Asia/Phnom_Penh');
    } catch (\Throwable $e) {
        $selectedMonthDate = $today->copy()->startOfMonth();
    }

    $hour = $today->hour;
    $greeting = $hour < 12 ? 'អរុណសួស្តី' : ($hour < 17 ? 'ទិវាសួស្តី' : 'សាយណ្ហសួស្តី');

    $fmtTime = fn($t, $f = 'h:i A') => $t ? \Carbon\Carbon::parse($t)->format($f) : null;

    /*
    | One status map for every badge (before: 3 slightly different copies)
    */
    $statusMeta = [
        'PRESENT' => ['ទាន់ពេល', 'bg-emerald-50 text-emerald-800 ring-emerald-200', 'M5 13l4 4L19 7'],
        'LATE' => ['យឺត', 'bg-amber-50 text-amber-900 ring-amber-200', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        'EXCUSED' => ['មានច្បាប់', 'bg-indigo-50 text-krama ring-indigo-200', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        'ABSENT' => ['អវត្តមាន', 'bg-rose-50 text-rose-800 ring-rose-200', 'M6 18L18 6M6 6l12 12'],
        'HALF_DAY' => ['កន្លះថ្ងៃ', 'bg-slate-100 text-slate-700 ring-slate-200', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
    $badge = function ($status, $lateMin = 0) use ($statusMeta) {
        [$label, $cls, $icon] = $statusMeta[$status] ?? $statusMeta['PRESENT'];
        if ($status === 'LATE' && $lateMin > 0) {
            $label .= ' ' . $lateMin . ' នាទី';
        }
        return new \Illuminate\Support\HtmlString(
            '<span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset ' . $cls . '">' .
                '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="' . $icon . '"/></svg>' .
                e($label) . '</span>',
        );
    };

    $leaveMeta = [
        'APPROVED' => ['អនុម័ត', 'bg-emerald-50 text-emerald-800 ring-emerald-200', 'M5 13l4 4L19 7'],
        'REJECTED' => ['បដិសេធ', 'bg-rose-50 text-rose-800 ring-rose-200', 'M6 18L18 6M6 6l12 12'],
        'PENDING' => ['រង់ចាំ', 'bg-amber-50 text-amber-900 ring-amber-200', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];

    /*
    | Today's 4 scans, with the next one to do
    */
    $slots = [
        ['label' => 'ព្រឹក ចូល', 'actual' => $morningSession?->check_in_time, 'plan' => $schedMorning?->start_time],
        ['label' => 'ព្រឹក ចេញ', 'actual' => $morningSession?->check_out_time, 'plan' => $schedMorning?->end_time],
        ['label' => 'រសៀល ចូល', 'actual' => $afternoonSession?->check_in_time, 'plan' => $schedAfternoon?->start_time],
        ['label' => 'រសៀល ចេញ', 'actual' => $afternoonSession?->check_out_time, 'plan' => $schedAfternoon?->end_time],
    ];
    $doneCount = collect($slots)->filter(fn($s) => $s['actual'])->count();
    $nextIdx = collect($slots)->search(fn($s) => !$s['actual']);
    $nextLabel = $nextIdx === false ? null : $slots[$nextIdx]['label'];
    $khNum = ['១', '២', '៣', '៤'];

    /*
    | Tabs + icons (one definition used by both desktop and mobile nav)
    */
    $icons = [
        'scan' => 'M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z',
        'leaves' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        'history' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
        'profile' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
        'report' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        'check' => 'M5 13l4 4L19 7',
        'x' => 'M6 18L18 6M6 6l12 12',
        'warn' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
        'download' => 'M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4',
        'logout' => 'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1',
        'pin' => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
    ];
    $tabs = [
        ['scan', 'ស្កេនវត្តមាន', 'ស្កេន'],
        ['leaves', 'សុំច្បាប់', 'សុំច្បាប់'],
        ['history', 'ប្រវត្តិប្រចាំខែ', 'ប្រវត្តិ'],
        ['profile', 'គណនី និងម៉ោងការងារ', 'គណនី'],
        ['report', 'របាយការណ៍', 'របាយការណ៍'],
    ];

    /*
    | Which tab opens first
    */
    $requestedTab = $activeTab ?? request('tab', 'scan');
    $initialTab = in_array($requestedTab, array_column($tabs, 0), true) ? $requestedTab : 'scan';
    if ($errors->hasAny(['leave_type', 'session_type', 'start_date', 'end_date', 'reason'])) {
        $initialTab = 'leaves';
    }

    $cfg = [
        'tab' => $initialTab,
        'today' => $todayStr,
        'verifyUrl' => route('staff.scan.verify'),
        'leave' => [
            'start' => old('start_date', $todayStr),
            'end' => old('end_date', $todayStr),
            'session' => old('session_type', 'FULL_DAY'),
        ],
    ];

    // Shared classes
    $ring = 'focus:outline-none focus-visible:ring-2 focus-visible:ring-krama focus-visible:ring-offset-2';
    $field = 'w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base text-ink placeholder:text-slate-400 focus:outline-none focus:border-krama focus:ring-2 focus:ring-krama/25';
    $card = 'bg-white rounded-2xl border border-slate-200 p-5 sm:p-6';
@endphp
<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    {{-- Zoom is no longer blocked (was maximum-scale=1, user-scalable=no): an accessibility failure --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#243B8C">
    <title>ផ្ទាំងបុគ្គលិក | Vattaman</title>

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192x192.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- PRODUCTION: bundle Tailwind and Alpine with Vite instead of CDNs. Versions are pinned here. --}}
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Kantumruy Pro"', '"Noto Sans Khmer"', 'sans-serif'] },
                    colors: {
                        krama: { DEFAULT: '#243B8C', deep: '#1A2B69', soft: '#EEF1FA' },
                        ink: '#14172B',
                        paddy: '#2F7D4F'
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }

        /* Krama texture, shared with the login page */
        .krama-check {
            background-color: #243B8C;
            background-image:
                linear-gradient(90deg, rgba(255, 255, 255, .05) 50%, transparent 50%),
                linear-gradient(rgba(255, 255, 255, .05) 50%, transparent 50%);
            background-size: 36px 36px;
        }
        .krama-hem {
            background-color: #243B8C;
            background-image:
                linear-gradient(90deg, rgba(255, 255, 255, .55) 50%, transparent 50%),
                linear-gradient(rgba(255, 255, 255, .55) 50%, transparent 50%);
            background-size: 12px 12px;
        }

        /* html5-qrcode injects its own UI; keep the video tidy */
        #qr-reader video { border-radius: .75rem; }
        #qr-reader { border: 0 !important; }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin { animation-duration: 2s; }
        }
    </style>
</head>

<body class="bg-slate-50 text-ink antialiased min-h-screen pb-28 md:pb-12"
      x-data="staffApp({{ \Illuminate\Support\Js::from($cfg) }})"
      @keydown.escape.window="deleteUrl = null; if (result && result.type === 'error') result = null">

    <a href="#content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[70] bg-white px-4 py-2 rounded-lg text-sm shadow-lg">
        រំលងទៅមាតិកាសំខាន់
    </a>

    <!-- HEADER -->
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">

            <div class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-lg bg-krama text-white flex items-center justify-center font-bold" aria-hidden="true">V</div>
                <div class="leading-tight">
                    <span class="block font-bold text-lg text-krama">Vattaman</span>
                    <span class="block text-xs text-slate-500">ផ្ទាំងបុគ្គលិក</span>
                </div>
            </div>

            <!-- Desktop tabs -->
            <nav class="hidden md:flex items-center gap-1 bg-slate-100 p-1 rounded-xl" role="tablist" aria-label="មីនុយចម្បង">
                @foreach ($tabs as [$key, $label])
                    <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}"
                            :aria-selected="tab === '{{ $key }}'"
                            @click="setTab('{{ $key }}')"
                            :class="tab === '{{ $key }}' ? 'bg-white text-krama shadow-sm font-semibold' : 'text-slate-600 hover:text-ink'"
                            class="px-3.5 py-2 rounded-lg text-sm transition-colors flex items-center gap-1.5 {{ $ring }}">
                        <span>{{ $label }}</span>
                        @if ($key === 'leaves' && $pendingLeavesCount > 0)
                            <span class="min-w-5 h-5 px-1.5 rounded-full bg-amber-500 text-white text-xs font-semibold flex items-center justify-center"
                                  aria-label="{{ $pendingLeavesCount }} សំណើកំពុងរង់ចាំ">{{ $pendingLeavesCount }}</span>
                        @endif
                    </button>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                @if (in_array($user->role?->name, ['system_admin', 'hr_admin']))
                    <a href="{{ route('admin.attendance.dashboard') }}"
                       class="px-3 py-2 rounded-lg border border-krama/30 text-krama text-sm font-semibold hover:bg-krama-soft transition-colors {{ $ring }}">
                        ផ្ទាំង Admin
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-100 transition-colors flex items-center gap-1.5 {{ $ring }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icons['logout'] }}" /></svg>
                        <span class="hidden sm:inline">ចាកចេញ</span>
                        <span class="sm:hidden sr-only">ចាកចេញ</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main id="content" class="max-w-5xl mx-auto px-4 sm:px-6 pt-5 space-y-5">

        @if (session('success'))
            <div role="status" class="flex items-start gap-3 rounded-xl border-l-4 border-paddy bg-emerald-50 p-4 text-sm text-emerald-900">
                <svg class="w-5 h-5 shrink-0 text-paddy" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icons['check'] }}" /></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-xl border-l-4 border-rose-600 bg-rose-50 p-4 text-sm text-rose-800">
                <ul class="list-disc pl-5 space-y-1 leading-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ===================== TAB 1: SCAN ===================== -->
        <section id="panel-scan" role="tabpanel" aria-labelledby="tab-scan" x-show="tab === 'scan'" class="space-y-5">

            <!-- Welcome + live clock -->
            <div class="krama-check text-white rounded-2xl overflow-hidden">
                <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5">
                    <div>
                        <p class="text-sm text-white/85">{{ $greeting }}</p>
                        <h1 class="mt-1 text-2xl font-bold leading-snug">{{ $user->name }}</h1>
                        <p class="mt-1 text-sm text-white/85">
                            {{ $user->employee_code ?? 'STAFF' }} &middot; {{ $user->department?->name ?? 'ទូទៅ' }}
                        </p>
                    </div>
                    <div class="sm:text-right">
                        <p id="live-clock" x-text="clock" class="text-3xl font-bold tabular-nums leading-tight">--:--:--</p>
                        <p class="text-sm text-white/85">{{ $khDateFull($today) }}</p>
                    </div>
                </div>
                <div class="krama-hem h-2" aria-hidden="true"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Scanner -->
                <div class="{{ $card }} flex flex-col">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold leading-snug">ស្កេន QR ចុះវត្តមាន</h2>
                            <p class="text-sm text-slate-600 mt-0.5">ប្រព័ន្ធផ្ទៀងផ្ទាត់ទីតាំង GPS ដោយស្វ័យប្រវត្តិ</p>
                        </div>
                        <!-- Real GPS permission state (was a static "GPS Ready") -->
                        <span class="shrink-0 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset"
                              :class="{
                                  'bg-emerald-50 text-emerald-800 ring-emerald-200': gps === 'ready',
                                  'bg-amber-50 text-amber-900 ring-amber-200': gps === 'prompt' || gps === 'checking',
                                  'bg-rose-50 text-rose-800 ring-rose-200': gps === 'denied' || gps === 'unsupported'
                              }">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icons['pin'] }}" /></svg>
                            <span x-text="gpsLabel"></span>
                        </span>
                    </div>

                    <!-- Next action -->
                    <div class="mt-4 rounded-xl bg-krama-soft px-4 py-3 text-sm">
                        @if ($nextLabel)
                            <span class="text-slate-600">ស្កេនបន្ទាប់៖</span>
                            <strong class="text-krama">{{ $nextLabel }}</strong>
                        @else
                            <strong class="text-paddy">ថ្ងៃនេះអ្នកបានស្កេនគ្រប់ ៤ ដងហើយ។</strong>
                        @endif
                    </div>

                    <!-- Camera viewfinder -->
                    <div class="mt-4 relative" x-show="scanning" x-cloak>
                        <div id="qr-reader" class="w-full rounded-xl overflow-hidden bg-slate-900 min-h-[260px]"></div>
                        <p class="mt-2 text-sm text-slate-600 text-center">តម្រឹម QR Code ឱ្យនៅក្នុងប្រអប់</p>
                    </div>

                    <!-- Verifying -->
                    <div x-show="verifying" x-cloak class="mt-4 flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4" role="status">
                        <svg class="w-6 h-6 animate-spin text-krama" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" /><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" /></svg>
                        <div>
                            <p class="text-sm font-semibold">កំពុងផ្ទៀងផ្ទាត់កូដ និងទីតាំង...</p>
                            <p class="text-xs text-slate-600">សូមរង់ចាំបន្តិច កុំបិទទំព័រ។</p>
                        </div>
                    </div>

                    <!-- Camera error -->
                    <div x-show="cameraError" x-cloak role="alert" class="mt-4 rounded-xl border-l-4 border-rose-600 bg-rose-50 p-4 text-sm text-rose-800 leading-6" x-text="cameraError"></div>

                    <div class="mt-auto pt-5 space-y-3">
                        <button type="button" x-show="!scanning" @click="startScanner()" :disabled="verifying"
                                class="w-full py-4 rounded-xl bg-krama text-white font-semibold text-base hover:bg-krama-deep disabled:opacity-60 disabled:cursor-not-allowed transition-colors flex items-center justify-center gap-2 {{ $ring }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icons['scan'] }}" /></svg>
                            បើកកាមេរ៉ាដើម្បីស្កេន
                        </button>
                        <button type="button" x-show="scanning" x-cloak @click="stopScanner()"
                                class="w-full py-3.5 rounded-xl border border-slate-300 bg-white text-slate-700 font-semibold text-base hover:bg-slate-100 transition-colors {{ $ring }}">
                            បិទកាមេរ៉ា
                        </button>
                        <p class="text-xs text-slate-600 text-center leading-5">
                            សូមអនុញ្ញាតឱ្យកម្មវិធីរុករកប្រើកាមេរ៉ា និងទីតាំង (GPS) នៅពេលស្កេន។
                        </p>
                    </div>
                </div>

                <!-- Today's timeline -->
                <div class="{{ $card }}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold leading-snug">កំណត់ត្រាស្កេនថ្ងៃនេះ</h2>
                            <p class="text-sm text-slate-600 mt-0.5">វេនធ្វើការ៖ {{ $workSchedule?->name ?? 'ម៉ោងស្តង់ដារ' }}</p>
                        </div>
                        @if ($todayRecord)
                            {{ $badge($todayRecord->overall_status, (int) $todayRecord->total_late_minutes) }}
                        @else
                            <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">មិនទាន់ស្កេន</span>
                        @endif
                    </div>

                    <!-- Progress -->
                    <div class="mt-4 flex items-center gap-3">
                        <div class="flex-1 h-2 rounded-full bg-slate-200 overflow-hidden" role="progressbar" aria-valuemin="0" aria-valuemax="4" aria-valuenow="{{ $doneCount }}" aria-label="វឌ្ឍនភាពស្កេនថ្ងៃនេះ">
                            <div class="h-full rounded-full bg-paddy" style="width: {{ $doneCount * 25 }}%"></div>
                        </div>
                        <span class="text-sm font-semibold tabular-nums">{{ $doneCount }}/4</span>
                    </div>

                    <ol class="mt-4 space-y-2.5">
                        @foreach ($slots as $i => $slot)
                            @php
                                $isDone = (bool) $slot['actual'];
                                $isNext = $nextIdx === $i;
                            @endphp
                            <li @if ($isNext) aria-current="step" @endif
                                class="flex items-center gap-3 rounded-xl border px-3.5 py-3
                                    {{ $isDone ? 'border-emerald-200 bg-emerald-50/70' : ($isNext ? 'border-krama bg-krama-soft ring-1 ring-krama' : 'border-slate-200 bg-white') }}">
                                <span class="w-8 h-8 shrink-0 rounded-full flex items-center justify-center text-sm font-bold
                                    {{ $isDone ? 'bg-paddy text-white' : ($isNext ? 'bg-krama text-white' : 'bg-slate-100 text-slate-500') }}">
                                    @if ($isDone)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="{{ $icons['check'] }}" /></svg>
                                    @else
                                        {{ $khNum[$i] }}
                                    @endif
                                </span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold">{{ $slot['label'] }}</p>
                                    @if ($slot['plan'])
                                        <p class="text-xs text-slate-600">ម៉ោងកំណត់ {{ $fmtTime($slot['plan']) }}</p>
                                    @endif
                                </div>
                                <div class="text-right shrink-0">
                                    @if ($isDone)
                                        <span class="text-base font-bold tabular-nums text-emerald-800">{{ $fmtTime($slot['actual']) }}</span>
                                    @elseif ($isNext)
                                        <span class="text-sm font-semibold text-krama">បន្ទាប់</span>
                                    @else
                                        <span class="text-base font-semibold text-slate-400">--:--</span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>

        <!-- ===================== TAB 2: LEAVES ===================== -->
        <section id="panel-leaves" role="tabpanel" aria-labelledby="tab-leaves" x-show="tab === 'leaves'" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="{{ $card }} h-fit">
                <h2 class="text-lg font-bold leading-snug">ស្នើសុំច្បាប់ឈប់សម្រាក</h2>
                <p class="text-sm text-slate-600 mt-0.5 mb-5">បំពេញព័ត៌មានខាងក្រោម ដើម្បីផ្ញើសំណើទៅ HR។</p>

                <form action="{{ route('staff.leave.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="leave_type" class="block text-sm font-semibold mb-1.5">ប្រភេទច្បាប់</label>
                            <select id="leave_type" name="leave_type" required class="{{ $field }}">
                                <option value="SICK" @selected(old('leave_type') === 'SICK')>ច្បាប់ឈឺ (Sick Leave)</option>
                                <option value="ANNUAL" @selected(old('leave_type') === 'ANNUAL')>ច្បាប់ប្រចាំឆ្នាំ (Annual Leave)</option>
                                <option value="PERSONAL" @selected(old('leave_type') === 'PERSONAL')>ធុរៈផ្ទាល់ខ្លួន (Personal Leave)</option>
                                <option value="OTHER" @selected(old('leave_type') === 'OTHER')>ច្បាប់ផ្សេងៗ (Other)</option>
                            </select>
                        </div>
                        <div>
                            <label for="session_type" class="block text-sm font-semibold mb-1.5">វេនឈប់សម្រាក</label>
                            <select id="session_type" name="session_type" x-model="leave.session" required class="{{ $field }}">
                                <option value="FULL_DAY">ពេញមួយថ្ងៃ (Full Day)</option>
                                <option value="MORNING">កន្លះថ្ងៃ ពេលព្រឹក</option>
                                <option value="AFTERNOON">កន្លះថ្ងៃ ពេលរសៀល</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="start_date" class="block text-sm font-semibold mb-1.5">ចាប់ពីថ្ងៃទី</label>
                            <input id="start_date" type="date" name="start_date" x-model="leave.start"
                                   @change="if (leave.end < leave.start) leave.end = leave.start"
                                   required class="{{ $field }}">
                        </div>
                        <div>
                            <label for="end_date" class="block text-sm font-semibold mb-1.5">ដល់ថ្ងៃទី</label>
                            <input id="end_date" type="date" name="end_date" x-model="leave.end" :min="leave.start"
                                   required class="{{ $field }}">
                        </div>
                    </div>

                    <!-- Live total, so staff know what they are asking for -->
                    <p class="rounded-lg bg-krama-soft px-3.5 py-2.5 text-sm" aria-live="polite">
                        <template x-if="leaveDays !== null">
                            <span>សរុបដែលស្នើសុំ៖ <strong class="text-krama" x-text="leaveDays + ' ថ្ងៃ'"></strong></span>
                        </template>
                        <template x-if="leaveDays === null">
                            <span class="text-rose-700">ថ្ងៃបញ្ចប់ត្រូវនៅក្រោយ ឬស្មើថ្ងៃចាប់ផ្តើម។</span>
                        </template>
                    </p>

                    <div>
                        <label for="reason" class="block text-sm font-semibold mb-1.5">មូលហេតុ</label>
                        <textarea id="reason" name="reason" rows="3" required placeholder="សូមបញ្ជាក់មូលហេតុនៃការសុំច្បាប់..." class="{{ $field }}">{{ old('reason') }}</textarea>
                    </div>

                    <button type="submit" :disabled="leaveDays === null"
                            class="w-full py-3.5 rounded-xl bg-krama text-white font-semibold text-base hover:bg-krama-deep disabled:opacity-50 disabled:cursor-not-allowed transition-colors {{ $ring }}">
                        បញ្ជូនសំណើសុំច្បាប់
                    </button>
                </form>
            </div>

            <div class="{{ $card }}">
                <h2 class="text-lg font-bold leading-snug mb-4">ប្រវត្តិសំណើសុំច្បាប់របស់ខ្ញុំ</h2>
                <div class="space-y-3 max-h-[560px] overflow-y-auto pr-1">
                    @forelse ($myLeaves as $leave)
                        @php
                            [$lLabel, $lCls, $lIcon] = $leaveMeta[$leave->status] ?? $leaveMeta['PENDING'];
                            $leaveDaysCount = $leave->start_date->diffInDays($leave->end_date) + 1;
                        @endphp
                        <article class="rounded-xl border border-slate-200 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-bold">{{ $leave->leave_type_label }}</p>
                                    <p class="text-sm text-krama font-medium">{{ $leave->session_type_label }}</p>
                                </div>
                                <span class="shrink-0 inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $lCls }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $lIcon }}" /></svg>
                                    {{ $lLabel }}
                                </span>
                            </div>
                            <p class="mt-2 text-sm text-slate-700">
                                {{ $leave->start_date->format('d/m/Y') }}
                                @if ($leaveDaysCount > 1) &ndash; {{ $leave->end_date->format('d/m/Y') }} @endif
                                <span class="text-slate-500">({{ $leaveDaysCount }} ថ្ងៃ)</span>
                            </p>
                            <p class="mt-1 text-sm text-slate-600 line-clamp-2">{{ $leave->reason }}</p>

                            @if ($leave->status === 'PENDING')
                                <div class="mt-3 pt-3 border-t border-slate-100">
                                    <button type="button" @click="deleteUrl = '{{ route('staff.leave.cancel', $leave) }}'"
                                            class="text-sm font-semibold text-rose-700 hover:underline underline-offset-4 rounded {{ $ring }}">
                                        លុបសំណើនេះ
                                    </button>
                                </div>
                            @endif
                        </article>
                    @empty
                        <div class="text-center py-10">
                            <p class="text-sm text-slate-600">មិនទាន់មានប្រវត្តិសុំច្បាប់នៅឡើយទេ។</p>
                            <button type="button" @click="document.getElementById('leave_type').focus()" class="mt-2 text-sm font-semibold text-krama underline underline-offset-4 {{ $ring }} rounded">
                                ចាប់ផ្តើមស្នើសុំច្បាប់
                            </button>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- ===================== TAB 3: HISTORY ===================== -->
        {{-- FIX: Profile and Report used to be nested inside this block, so they stayed hidden whenever
             History was not selected. Each tab is now its own sibling panel. --}}
        <section id="panel-history" role="tabpanel" aria-labelledby="tab-history" x-show="tab === 'history'" x-cloak class="space-y-5">

            <div class="{{ $card }}">
                <h2 class="text-lg font-bold leading-snug mb-4">សង្ខេបវត្តមាន {{ $khMonthYear($today) }}</h2>
                <dl class="grid grid-cols-3 gap-3 text-center">
                    <div class="rounded-xl bg-emerald-50 p-3.5">
                        <dd class="text-2xl font-bold text-emerald-800 tabular-nums">{{ $monthPunctuality }}%</dd>
                        <dt class="text-sm text-emerald-900 mt-0.5">គោរពពេលវេលា</dt>
                    </div>
                    <div class="rounded-xl bg-krama-soft p-3.5">
                        <dd class="text-2xl font-bold text-krama tabular-nums">{{ $monthWorkedDays }} <span class="text-base font-semibold">ថ្ងៃ</span></dd>
                        <dt class="text-sm text-krama mt-0.5">មកធ្វើការ</dt>
                    </div>
                    <div class="rounded-xl bg-amber-50 p-3.5">
                        <dd class="text-2xl font-bold text-amber-900 tabular-nums">{{ $monthTotalLateMinutes }} <span class="text-base font-semibold">នាទី</span></dd>
                        <dt class="text-sm text-amber-900 mt-0.5">យឺតសរុប</dt>
                    </div>
                </dl>
            </div>

            <!-- Month at a glance -->
            @php
                $firstOfMonth = $today->copy()->startOfMonth();
                $daysInMonth = $today->daysInMonth;
                $byDate = $monthlyRecords->keyBy(fn($r) => $r->attendance_date->toDateString());
                $cellClass = [
                    'PRESENT' => 'bg-emerald-100 text-emerald-900',
                    'LATE' => 'bg-amber-100 text-amber-900',
                    'EXCUSED' => 'bg-indigo-100 text-krama',
                    'ABSENT' => 'bg-rose-100 text-rose-900',
                    'HALF_DAY' => 'bg-slate-200 text-slate-800',
                ];
            @endphp
            <div class="{{ $card }}">
                <h3 class="text-lg font-bold leading-snug mb-4">ទិដ្ឋភាពទូទៅប្រចាំខែ</h3>
                <div class="grid grid-cols-7 gap-1.5 text-center text-xs text-slate-600 mb-1.5" aria-hidden="true">
                    @foreach (['អា', 'ច', 'អ', 'ពុ', 'ព្រ', 'សុ', 'ស'] as $wd)
                        <span>{{ $wd }}</span>
                    @endforeach
                </div>
                <div class="grid grid-cols-7 gap-1.5">
                    @for ($b = 0; $b < $firstOfMonth->dayOfWeek; $b++)
                        <span></span>
                    @endfor
                    @for ($d = 1; $d <= $daysInMonth; $d++)
                        @php
                            $date = $firstOfMonth->copy()->day($d);
                            $rec = $byDate[$date->toDateString()] ?? null;
                            $isFuture = $date->gt($today);
                            $isWeekend = $date->isWeekend();
                            $cls = $rec
                                ? ($cellClass[$rec->overall_status] ?? $cellClass['PRESENT'])
                                : ($isFuture ? 'text-slate-300' : ($isWeekend ? 'bg-slate-100 text-slate-400' : 'bg-white border border-slate-200 text-slate-500'));
                            $title = $date->day . ' ' . $khMonths[$date->month - 1] . ($rec ? ': ' . ($statusMeta[$rec->overall_status][0] ?? 'ទាន់ពេល') : '');
                        @endphp
                        <span title="{{ $title }}" aria-label="{{ $title }}"
                              class="aspect-square rounded-lg flex items-center justify-center text-sm font-semibold tabular-nums {{ $cls }} {{ $date->isSameDay($today) ? 'ring-2 ring-krama ring-offset-1' : '' }}">
                            {{ $d }}
                        </span>
                    @endfor
                </div>
                <ul class="mt-4 flex flex-wrap gap-x-4 gap-y-2 text-xs text-slate-700">
                    <li class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-100 ring-1 ring-emerald-300"></span>ទាន់ពេល</li>
                    <li class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-100 ring-1 ring-amber-300"></span>យឺត</li>
                    <li class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-indigo-100 ring-1 ring-indigo-300"></span>មានច្បាប់</li>
                    <li class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-rose-100 ring-1 ring-rose-300"></span>អវត្តមាន</li>
                </ul>
            </div>

            <div class="{{ $card }}">
                <h3 class="text-lg font-bold leading-snug mb-4">កំណត់ត្រាវត្តមានប្រចាំថ្ងៃ</h3>
                <ul class="divide-y divide-slate-100">
                    @forelse ($monthlyRecords as $rec)
                        @php
                            $m = $rec->sessions->where('session_type', 'MORNING')->first();
                            $a = $rec->sessions->where('session_type', 'AFTERNOON')->first();
                        @endphp
                        <li class="py-3.5 flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-6">
                            <div class="sm:w-40">
                                <p class="font-semibold">{{ $rec->attendance_date->day }} {{ $khMonths[$rec->attendance_date->month - 1] }}</p>
                                <p class="text-sm text-slate-600">ថ្ងៃ{{ $khWeekdays[$rec->attendance_date->dayOfWeek] }}</p>
                            </div>
                            <div class="flex-1 grid grid-cols-2 gap-3 text-sm text-slate-700 tabular-nums">
                                <p><span class="text-slate-500">ព្រឹក</span> {{ $fmtTime($m?->check_in_time, 'H:i') ?? '--:--' }} &ndash; {{ $fmtTime($m?->check_out_time, 'H:i') ?? '--:--' }}</p>
                                <p><span class="text-slate-500">រសៀល</span> {{ $fmtTime($a?->check_in_time, 'H:i') ?? '--:--' }} &ndash; {{ $fmtTime($a?->check_out_time, 'H:i') ?? '--:--' }}</p>
                            </div>
                            <div class="sm:text-right">{{ $badge($rec->overall_status, (int) $rec->total_late_minutes) }}</div>
                        </li>
                    @empty
                        <li class="py-8 text-center text-sm text-slate-600">មិនទាន់មានទិន្នន័យវត្តមានក្នុងខែនេះទេ។</li>
                    @endforelse
                </ul>
            </div>
        </section>

        <!-- ===================== TAB 4: PROFILE ===================== -->
        <section id="panel-profile" role="tabpanel" aria-labelledby="tab-profile" x-show="tab === 'profile'" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="{{ $card }}">
                <div class="flex items-center gap-4 mb-5">
                    <div class="w-14 h-14 rounded-full bg-krama text-white text-xl font-bold flex items-center justify-center" aria-hidden="true">{{ mb_substr($user->name, 0, 1) }}</div>
                    <div class="min-w-0">
                        <h2 class="text-lg font-bold leading-snug truncate">{{ $user->name }}</h2>
                        <p class="text-sm text-slate-600">{{ $user->department?->name ?? 'ទូទៅ' }}</p>
                    </div>
                </div>
                <dl class="text-sm divide-y divide-slate-100">
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-600">កូដបុគ្គលិក</dt>
                        <dd class="font-semibold text-krama">{{ $user->employee_code ?? 'N/A' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-600">អ៊ីមែល</dt>
                        <dd class="font-medium break-all text-right">{{ $user->email }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-600">ដេប៉ាតឺម៉ង់</dt>
                        <dd class="font-medium">{{ $user->department?->name ?? 'ទូទៅ' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="{{ $card }}">
                <h2 class="text-lg font-bold leading-snug">កាលវិភាគម៉ោងធ្វើការរបស់ខ្ញុំ</h2>
                <p class="text-sm text-slate-600 mt-0.5 mb-4">វេនធ្វើការដែល HR បានកំណត់ជូនអ្នក</p>

                <p class="font-semibold mb-3">{{ $workSchedule?->name ?? 'ម៉ោងធ្វើការស្តង់ដារ (Standard Shift)' }}</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="rounded-xl border border-slate-200 p-4">
                        <p class="text-sm text-slate-600">វេនពេលព្រឹក</p>
                        <p class="mt-1 font-bold tabular-nums">
                            {{ $schedMorning ? $fmtTime($schedMorning->start_time) . ' - ' . $fmtTime($schedMorning->end_time) : '08:00 AM - 12:00 PM' }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-slate-200 p-4">
                        <p class="text-sm text-slate-600">វេនពេលរសៀល</p>
                        <p class="mt-1 font-bold tabular-nums">
                            {{ $schedAfternoon ? $fmtTime($schedAfternoon->start_time) . ' - ' . $fmtTime($schedAfternoon->end_time) : '01:30 PM - 05:30 PM' }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== TAB 5: REPORT ===================== -->
        <section id="panel-report" role="tabpanel" aria-labelledby="tab-report" x-show="tab === 'report'" x-cloak class="space-y-5">

            <div class="{{ $card }} flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold leading-snug">របាយការណ៍វត្តមានផ្ទាល់ខ្លួន</h2>
                    <p class="text-sm text-slate-600 mt-0.5">{{ $khMonthYear($selectedMonthDate) }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <form method="GET" action="{{ route('staff.dashboard') }}" class="flex items-center gap-2">
                        <label for="month" class="sr-only">ជ្រើសរើសខែ</label>
                        <input id="month" type="month" name="month" value="{{ $selectedMonth }}" onchange="this.form.submit()"
                               class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium focus:outline-none focus:border-krama focus:ring-2 focus:ring-krama/25">
                        <input type="hidden" name="tab" value="report">
                        <button type="submit" class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-semibold hover:bg-slate-100 transition-colors {{ $ring }}">មើលខែ</button>
                    </form>

                    <a href="{{ route('staff.report.export', ['month' => $selectedMonth]) }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-krama text-white text-sm font-semibold hover:bg-krama-deep transition-colors {{ $ring }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icons['download'] }}" /></svg>
                        ទាញយក CSV
                    </a>
                </div>
            </div>

            <dl class="grid grid-cols-3 gap-3 text-center">
                <div class="{{ $card }} !p-4">
                    <dd class="text-2xl font-bold text-emerald-800 tabular-nums">{{ $repRate }}%</dd>
                    <dt class="text-sm text-slate-600 mt-0.5">អត្រាទាន់ពេល</dt>
                </div>
                <div class="{{ $card }} !p-4">
                    <dd class="text-2xl font-bold text-krama tabular-nums">{{ $repWorked }} <span class="text-base font-semibold">ថ្ងៃ</span></dd>
                    <dt class="text-sm text-slate-600 mt-0.5">ថ្ងៃមកធ្វើការ</dt>
                </div>
                <div class="{{ $card }} !p-4">
                    <dd class="text-2xl font-bold text-amber-900 tabular-nums">{{ $repLateMin }} <span class="text-base font-semibold">នាទី</span></dd>
                    <dt class="text-sm text-slate-600 mt-0.5">នាទីយឺតសរុប</dt>
                </div>
            </dl>

            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[620px] text-left text-sm">
                        <caption class="sr-only">តារាងវត្តមានប្រចាំខែ</caption>
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-700">
                                <th scope="col" class="p-3.5 font-semibold">កាលបរិច្ឆេទ</th>
                                <th scope="col" class="p-3.5 font-semibold">ព្រឹក (ចូល-ចេញ)</th>
                                <th scope="col" class="p-3.5 font-semibold">រសៀល (ចូល-ចេញ)</th>
                                <th scope="col" class="p-3.5 font-semibold text-center">យឺត</th>
                                <th scope="col" class="p-3.5 font-semibold text-right">ស្ថានភាព</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 tabular-nums">
                            @forelse ($reportRecords as $rec)
                                @php
                                    $m = $rec->sessions->where('session_type', 'MORNING')->first();
                                    $a = $rec->sessions->where('session_type', 'AFTERNOON')->first();
                                @endphp
                                <tr>
                                    <th scope="row" class="p-3.5 font-semibold whitespace-nowrap">{{ $rec->attendance_date->format('d/m/Y') }}</th>
                                    <td class="p-3.5 text-slate-700 whitespace-nowrap">{{ $fmtTime($m?->check_in_time, 'H:i') ?? '--:--' }} &ndash; {{ $fmtTime($m?->check_out_time, 'H:i') ?? '--:--' }}</td>
                                    <td class="p-3.5 text-slate-700 whitespace-nowrap">{{ $fmtTime($a?->check_in_time, 'H:i') ?? '--:--' }} &ndash; {{ $fmtTime($a?->check_out_time, 'H:i') ?? '--:--' }}</td>
                                    <td class="p-3.5 text-center font-semibold {{ $rec->total_late_minutes > 0 ? 'text-amber-800' : 'text-slate-500' }}">{{ $rec->total_late_minutes }} នាទី</td>
                                    <td class="p-3.5 text-right">{{ $badge($rec->overall_status) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-slate-600">មិនមានទិន្នន័យសម្រាប់ខែដែលបានជ្រើសរើសទេ។</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <!-- MOBILE BOTTOM NAV -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 bg-white border-t border-slate-200 z-40" style="padding-bottom: env(safe-area-inset-bottom, 0px)" aria-label="មីនុយចល័ត">
        <div class="grid grid-cols-5 h-16">
            @foreach ($tabs as [$key, $label, $short])
                <button type="button" @click="setTab('{{ $key }}')"
                        :aria-current="tab === '{{ $key }}' ? 'page' : null"
                        :class="tab === '{{ $key }}' ? 'text-krama font-semibold' : 'text-slate-500'"
                        class="relative flex flex-col items-center justify-center gap-1 transition-colors {{ $ring }}">
                    <span x-show="tab === '{{ $key }}'" x-cloak class="absolute top-0 inset-x-4 h-0.5 rounded-b bg-krama"></span>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $icons[$key] }}" /></svg>
                    <span class="text-xs">{{ $short }}</span>
                    @if ($key === 'leaves' && $pendingLeavesCount > 0)
                        <span class="absolute top-2 right-4 w-2.5 h-2.5 rounded-full bg-amber-500 ring-2 ring-white" aria-label="{{ $pendingLeavesCount }} សំណើកំពុងរង់ចាំ"></span>
                    @endif
                </button>
            @endforeach
        </div>
    </nav>

    <!-- SCAN RESULT DIALOG (replaces alert() and the silent failure on network errors) -->
    <div x-show="result" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="result-title">
        <div class="absolute inset-0 bg-ink/50" @click="closeResult()"></div>
        <div class="relative w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-xl">
            <template x-if="result">
                <div>
                    <div class="mx-auto mb-4 w-14 h-14 rounded-full flex items-center justify-center"
                         :class="{
                             'bg-emerald-100 text-paddy': result.type === 'success',
                             'bg-amber-100 text-amber-800': result.type === 'warning',
                             'bg-rose-100 text-rose-700': result.type === 'error'
                         }">
                        <svg x-show="result.type === 'success'" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $icons['check'] }}" /></svg>
                        <svg x-show="result.type === 'warning'" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icons['warn'] }}" /></svg>
                        <svg x-show="result.type === 'error'" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $icons['x'] }}" /></svg>
                    </div>
                    <h2 id="result-title" class="text-lg font-bold leading-snug" x-text="result.title"></h2>
                    <p class="mt-2 text-sm text-slate-700 leading-6" x-text="result.message"></p>
                    <p x-show="result.note" class="mt-3 rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-900 leading-6" x-text="result.note"></p>

                    <div class="mt-6 flex gap-3">
                        <button type="button" x-ref="resultBtn" @click="closeResult()"
                                class="flex-1 py-3 rounded-xl bg-krama text-white font-semibold hover:bg-krama-deep transition-colors {{ $ring }}"
                                x-text="result.type === 'error' ? 'បិទ' : 'យល់ព្រម'"></button>
                        <button type="button" x-show="result.type === 'error' && result.retry" @click="result = null; startScanner()"
                                class="flex-1 py-3 rounded-xl border border-slate-300 font-semibold hover:bg-slate-100 transition-colors {{ $ring }}">
                            ស្កេនម្តងទៀត
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- DELETE LEAVE CONFIRM (replaces confirm()) -->
    <div x-show="deleteUrl" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4" role="alertdialog" aria-modal="true" aria-labelledby="del-title">
        <div class="absolute inset-0 bg-ink/50" @click="deleteUrl = null"></div>
        <div class="relative w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
            <h2 id="del-title" class="text-lg font-bold leading-snug">លុបសំណើសុំច្បាប់នេះ?</h2>
            <p class="mt-2 text-sm text-slate-700 leading-6">សំណើនេះនឹងត្រូវលុបចោល ហើយមិនអាចយកមកវិញបានទេ។</p>
            <form :action="deleteUrl" method="POST" class="mt-6 flex gap-3">
                @csrf
                @method('DELETE')
                <button type="button" @click="deleteUrl = null" class="flex-1 py-3 rounded-xl border border-slate-300 font-semibold hover:bg-slate-100 transition-colors {{ $ring }}">រក្សាទុក</button>
                <button type="submit" class="flex-1 py-3 rounded-xl bg-rose-700 text-white font-semibold hover:bg-rose-800 transition-colors {{ $ring }}">លុបសំណើ</button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('staffApp', (cfg) => ({
                tab: cfg.tab,
                deleteUrl: null,
                clock: '--:--:--',

                // scanner
                qr: null,
                scanning: false,
                verifying: false,
                cameraError: '',
                result: null,
                gps: 'checking',

                // leave form
                leave: cfg.leave,

                init() {
                    this.tick();
                    setInterval(() => this.tick(), 1000);
                    this.watchGps();
                    window.addEventListener('pagehide', () => this.stopScanner());
                },

                /* ---- tabs ---- */
                setTab(t) {
                    if (t !== 'scan') this.stopScanner();
                    this.tab = t;
                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', t);
                    history.replaceState(null, '', url);
                    window.scrollTo({ top: 0 });
                },

                /* ---- clock (Asia/Phnom_Penh) ---- */
                tick() {
                    this.clock = new Date().toLocaleTimeString('en-US', {
                        timeZone: 'Asia/Phnom_Penh', hour12: true,
                        hour: '2-digit', minute: '2-digit', second: '2-digit'
                    });
                },

                /* ---- leave form ---- */
                get leaveDays() {
                    const s = new Date(this.leave.start), e = new Date(this.leave.end);
                    if (isNaN(s) || isNaN(e) || e < s) return null;
                    const days = Math.round((e - s) / 86400000) + 1;
                    return this.leave.session === 'FULL_DAY' ? days : days * 0.5;
                },

                /* ---- GPS state ---- */
                get gpsLabel() {
                    return ({
                        ready: 'GPS ដំណើរការ',
                        prompt: 'GPS នឹងសុំការអនុញ្ញាត',
                        denied: 'GPS ត្រូវបានបិទ',
                        unsupported: 'មិនគាំទ្រ GPS',
                        checking: 'កំពុងពិនិត្យ GPS'
                    })[this.gps];
                },
                watchGps() {
                    if (!('geolocation' in navigator)) { this.gps = 'unsupported'; return; }
                    const map = (s) => s === 'granted' ? 'ready' : (s === 'denied' ? 'denied' : 'prompt');
                    if (navigator.permissions && navigator.permissions.query) {
                        navigator.permissions.query({ name: 'geolocation' }).then((p) => {
                            this.gps = map(p.state);
                            p.onchange = () => { this.gps = map(p.state); };
                        }).catch(() => { this.gps = 'prompt'; });
                    } else {
                        this.gps = 'prompt';
                    }
                },
                getPosition() {
                    return new Promise((resolve) => {
                        if (!('geolocation' in navigator)) return resolve(null);
                        navigator.geolocation.getCurrentPosition(
                            (p) => resolve({ latitude: p.coords.latitude, longitude: p.coords.longitude }),
                            () => resolve(null),
                            { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 }
                        );
                    });
                },

                /* ---- camera ---- */
                describeCameraError(err) {
                    const name = (err && err.name) || '';
                    const text = String(err || '');
                    if (name === 'NotAllowedError' || /permission|denied/i.test(text))
                        return 'កាមេរ៉ាត្រូវបានបិទ។ សូមអនុញ្ញាតការប្រើកាមេរ៉ានៅក្នុងការកំណត់កម្មវិធីរុករក រួចព្យាយាមម្តងទៀត។';
                    if (name === 'NotFoundError' || /no camera|not found/i.test(text))
                        return 'រកមិនឃើញកាមេរ៉ានៅលើឧបករណ៍នេះទេ។';
                    if (name === 'NotReadableError')
                        return 'កាមេរ៉ាកំពុងត្រូវបានប្រើដោយកម្មវិធីផ្សេង។ សូមបិទកម្មវិធីនោះ រួចព្យាយាមម្តងទៀត។';
                    return 'មិនអាចបើកកាមេរ៉ាបានទេ។ សូមព្យាយាមម្តងទៀត។';
                },
                async startScanner() {
                    this.cameraError = '';
                    if (typeof Html5Qrcode === 'undefined') {
                        this.cameraError = 'មិនអាចផ្ទុកកម្មវិធីស្កេនបានទេ។ សូមពិនិត្យអ៊ីនធឺណិត ហើយផ្ទុកទំព័រឡើងវិញ។';
                        return;
                    }
                    this.scanning = true;
                    await this.$nextTick();
                    try {
                        this.qr = new Html5Qrcode('qr-reader');
                        await this.qr.start(
                            { facingMode: 'environment' },
                            {
                                fps: 10,
                                qrbox: (w, h) => { const s = Math.floor(Math.min(w, h) * 0.72); return { width: s, height: s }; }
                            },
                            (text) => this.onDecoded(text),
                            () => {}
                        );
                    } catch (err) {
                        this.cameraError = this.describeCameraError(err);
                        await this.stopScanner();
                    }
                },
                async stopScanner() {
                    const q = this.qr;
                    this.qr = null;
                    this.scanning = false;
                    if (q) {
                        try { if (q.isScanning) await q.stop(); q.clear(); } catch (e) { /* already stopped */ }
                    }
                },
                onDecoded(text) {
                    if (this.verifying) return;
                    this.stopScanner();
                    this.verify(text);
                },

                /* ---- verify with GPS ---- */
                async verify(token) {
                    this.verifying = true;
                    const pos = await this.getPosition();
                    try {
                        const res = await fetch(cfg.verifyUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                qr_token: token,
                                latitude: pos ? pos.latitude : null,
                                longitude: pos ? pos.longitude : null
                            })
                        });

                        let data = {};
                        try { data = await res.json(); } catch (e) { /* non-JSON response */ }

                        if (res.ok && data.success) {
                            const outOfRange = !!data.is_out_of_range;
                            this.result = {
                                type: outOfRange ? 'warning' : 'success',
                                title: outOfRange ? 'ស្កេនបានជោគជ័យ ប៉ុន្តែនៅក្រៅរង្វង់' : 'ស្កេនបានជោគជ័យ',
                                message: data.message || '',
                                note: outOfRange
                                    ? 'ទីតាំងរបស់អ្នកស្ថិតនៅក្រៅរង្វង់ការិយាល័យ។ HR អាចពិនិត្យកំណត់ត្រានេះ។'
                                    : (pos ? '' : 'មិនអាចទទួលបានទីតាំង GPS ទេ ដូច្នេះកំណត់ត្រានេះគ្មានទីតាំង។')
                            };
                        } else {
                            let msg = data.message;
                            if (!msg && data.errors) msg = Object.values(data.errors).flat()[0];
                            if (!msg && res.status === 419) msg = 'សុពលភាពទំព័របានផុតកំណត់។ សូមផ្ទុកទំព័រឡើងវិញ។';
                            this.result = {
                                type: 'error',
                                title: 'ស្កេនមិនបានសម្រេច',
                                message: msg || 'ការស្កេនបរាជ័យ។ សូមព្យាយាមម្តងទៀត។',
                                retry: true
                            };
                        }
                    } catch (e) {
                        this.result = {
                            type: 'error',
                            title: 'មិនមានការតភ្ជាប់',
                            message: 'សូមពិនិត្យអ៊ីនធឺណិត ហើយព្យាយាមម្តងទៀត។',
                            retry: true
                        };
                    } finally {
                        this.verifying = false;
                        this.$nextTick(() => this.$refs.resultBtn && this.$refs.resultBtn.focus());
                    }
                },
                closeResult() {
                    const ok = this.result && this.result.type !== 'error';
                    this.result = null;
                    if (ok) window.location.reload(); // refresh today's timeline from the server
                }
            }));
        });
    </script>

    @include('components.ai-chatbot')
</body>

</html>
