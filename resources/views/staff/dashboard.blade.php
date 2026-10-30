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
    <meta name="apple-mobile-web-app-title" content="FLC Scan">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

    <title>ស្កេនវត្តមាន - FLC Staff</title>

    <script src="https://cdn.tailwindcss.com"></script>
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
            border-radius: 1rem;
        }
    </style>
</head>

<body class="bg-slate-50 min-h-screen flex flex-col text-slate-800 antialiased">
    <!-- Navbar Header -->
    <header class="bg-white border-b border-slate-200 px-4 py-3 sticky top-0 z-30 shadow-sm">
        <div class="max-w-md mx-auto">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-sm shadow-md shadow-blue-500/20">
                        FLC
                    </div>
                    <div>
                        <h1 class="text-sm font-bold text-slate-800 leading-tight">{{ auth()->user()->name }}</h1>
                        <p class="text-xs text-slate-500">កូដ៖ <span class="font-mono font-medium text-slate-700">{{ auth()->user()->employee_code }}</span></p>
                    </div>
                </div>

                <div class="flex items-center space-x-2">
                    @if(auth()->user()->isHrAdmin() || auth()->user()->isSystemAdmin())
                        <a href="{{ route('admin.dashboard') }}" 
                           class="px-2.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-medium rounded-xl transition"
                           title="ត្រឡប់ទៅកាន់ផ្ទាំងគ្រប់គ្រង Admin">
                            Admin
                        </a>
                    @endif

                    <!-- Change Password Button -->
                    <button type="button" onclick="document.getElementById('passwordModal').classList.remove('hidden')"
                        class="p-1.5 bg-slate-100 hover:bg-blue-50 hover:text-blue-600 text-slate-600 rounded-xl transition"
                        title="ប្តូរពាក្យសម្ងាត់">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                            </path>
                        </svg>
                    </button>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-3 py-1.5 bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-600 text-xs font-medium rounded-xl transition"
                            title="ចាកចេញពីប្រព័ន្ធ">
                            ចាកចេញ
                        </button>
                    </form>
                </div>
            </div>

            <!-- Install Prompt Banner (Mobile PWA) -->
            <div id="pwaInstallBanner"
                class="hidden mt-3 p-3 bg-blue-50 border border-blue-200 rounded-2xl flex items-center justify-between shadow-sm">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center font-bold text-xs">
                        FLC
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-800">ដំឡើងកម្មវិធីលើទូរស័ព្ទ</p>
                        <p class="text-[11px] text-slate-500">ស្កេនវត្តមានកាន់តែរហ័ស ងាយស្រួល</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <button id="pwaInstallBtn"
                        class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-xl transition shadow-sm">
                        ដំឡើង
                    </button>
                    <button id="pwaDismissBtn" class="text-slate-400 hover:text-slate-600 p-1 text-xs" title="បិទ">
                        ✕
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-md w-full mx-auto p-4 flex flex-col space-y-4">
        <!-- Flash Alert Messages -->
        @if (session('success'))
            <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs flex justify-between items-center shadow-xs">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 p-1 text-xs">✕</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs shadow-xs">
                <div class="font-semibold mb-1">មានបញ្ហាមួយចំនួន៖</div>
                <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Segmented Tab Navigation -->
        <div class="bg-slate-200/80 p-1 rounded-2xl flex items-center space-x-1 shadow-inner text-xs">
            <button type="button" id="tabBtnScan" onclick="switchTab('scan')"
                class="flex-1 py-2 text-center font-semibold rounded-xl transition bg-white text-blue-600 shadow-xs flex items-center justify-center space-x-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                    </path>
                </svg>
                <span>ស្កេន & ថ្ងៃនេះ</span>
            </button>
            <button type="button" id="tabBtnLeave" onclick="switchTab('leave')"
                class="flex-1 py-2 text-center font-medium rounded-xl transition text-slate-600 hover:text-slate-900 flex items-center justify-center space-x-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                    </path>
                </svg>
                <span>សុំច្បាប់</span>
            </button>
            <button type="button" id="tabBtnHistory" onclick="switchTab('history')"
                class="flex-1 py-2 text-center font-medium rounded-xl transition text-slate-600 hover:text-slate-900 flex items-center justify-center space-x-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                    </path>
                </svg>
                <span>ប្រវត្តិប្រចាំខែ</span>
            </button>
        </div>

        @php
            $formatTime = function(?string $time) {
                return $time ? substr($time, 0, 5) : '--:--';
            };
            $morningSession = $todayRecord?->sessions->where('session_type', 'MORNING')->first();
            $afternoonSession = $todayRecord?->sessions->where('session_type', 'AFTERNOON')->first();
        @endphp

        <!-- TAB 1: Scan & Today Attendance -->
        <div id="tabContentScan" class="space-y-4">
            <!-- Result Notification Box -->
            <div id="scanResultBox" class="hidden p-4 rounded-2xl text-sm border transition shadow-sm"></div>

            <!-- Camera Scanner Card -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm flex flex-col items-center">
                <div class="w-full flex justify-between items-center mb-4">
                    <span class="text-sm font-semibold text-slate-800">ម៉ាស៊ីនស្កេន QR Code</span>
                    <span id="scannerStatus"
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                        ● រង់ចាំបើកកាមេរ៉ា
                    </span>
                </div>

                <!-- Viewfinder Camera Area -->
                <div class="w-full aspect-square bg-slate-900 rounded-2xl overflow-hidden relative flex items-center justify-center border border-slate-800 shadow-inner">
                    <div id="reader" class="w-full h-full"></div>
                    <div id="readerPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center text-slate-400 pointer-events-none">
                        <svg class="w-12 h-12 text-slate-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <p class="text-xs text-slate-400">ចុចប៊ូតុងខាងក្រោម ដើម្បីបើកកាមេរ៉ាស្កេន</p>
                    </div>
                </div>

                <!-- Scanner Control Buttons -->
                <div class="w-full mt-4 flex space-x-2">
                    <button type="button" id="startScanBtn"
                        class="flex-1 py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm shadow-md shadow-blue-500/20 transition flex items-center justify-center space-x-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        <span>បើកកាមេរ៉ាស្កេន</span>
                    </button>
                    <button type="button" id="stopScanBtn"
                        class="hidden flex-1 py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-xl text-sm transition flex items-center justify-center space-x-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>បិទកាមេរ៉ា</span>
                    </button>
                </div>
            </div>

            <!-- Today Attendance Status Card -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm w-full">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-sm font-semibold text-slate-800">កំណត់ត្រាវត្តមានថ្ងៃនេះ</h2>
                    <span class="text-xs text-slate-400 font-medium">{{ now('Asia/Phnom_Penh')->format('d/m/Y') }}</span>
                </div>

                <div class="space-y-3 text-xs">
                    <!-- វេនព្រឹក -->
                    <div class="p-3 bg-slate-50 rounded-2xl flex justify-between items-center border border-slate-100">
                        <div>
                            <span class="font-semibold text-slate-700">វេនព្រឹក (08:00 - 12:00)</span>
                            <div class="text-slate-500 mt-1 flex items-center space-x-2">
                                <span>ចូល៖ <strong class="font-medium text-slate-800">{{ $formatTime($morningSession?->check_in_time) }}</strong></span>
                                <span class="text-slate-300">|</span>
                                <span>ចេញ៖ <strong class="font-medium text-slate-800">{{ $formatTime($morningSession?->check_out_time) }}</strong></span>
                            </div>
                        </div>
                        <div class="text-right flex flex-col items-end space-y-1">
                            @if ($morningSession && $morningSession->check_in_time)
                                @if ($morningSession->late_minutes > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 font-medium">យឺត {{ $morningSession->late_minutes }} នាទី</span>
                                @endif

                                @if ($morningSession->early_leave_minutes > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 font-medium">ចេញមុន {{ $morningSession->early_leave_minutes }} នាទី</span>
                                @elseif ($morningSession->check_out_time && $morningSession->late_minutes === 0)
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-medium">ពេញលេញ</span>
                                @elseif (!$morningSession->check_out_time && $morningSession->late_minutes === 0)
                                    <span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 font-medium">បានចូល</span>
                                @endif
                            @else
                                <span class="text-slate-400">មិនទាន់ស្កេន</span>
                            @endif
                        </div>
                    </div>

                    <!-- វេនរសៀល -->
                    <div class="p-3 bg-slate-50 rounded-2xl flex justify-between items-center border border-slate-100">
                        <div>
                            <span class="font-semibold text-slate-700">វេនរសៀល (14:00 - 18:00)</span>
                            <div class="text-slate-500 mt-1 flex items-center space-x-2">
                                <span>ចូល៖ <strong class="font-medium text-slate-800">{{ $formatTime($afternoonSession?->check_in_time) }}</strong></span>
                                <span class="text-slate-300">|</span>
                                <span>ចេញ៖ <strong class="font-medium text-slate-800">{{ $formatTime($afternoonSession?->check_out_time) }}</strong></span>
                            </div>
                        </div>
                        <div class="text-right flex flex-col items-end space-y-1">
                            @if ($afternoonSession && $afternoonSession->check_in_time)
                                @if ($afternoonSession->late_minutes > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 font-medium">យឺត {{ $afternoonSession->late_minutes }} នាទី</span>
                                @endif

                                @if ($afternoonSession->early_leave_minutes > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 font-medium">ចេញមុន {{ $afternoonSession->early_leave_minutes }} នាទី</span>
                                @elseif ($afternoonSession->check_out_time && $afternoonSession->late_minutes === 0)
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-medium">ពេញលេញ</span>
                                @elseif (!$afternoonSession->check_out_time && $afternoonSession->late_minutes === 0)
                                    <span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 font-medium">បានចូល</span>
                                @endif
                            @else
                                <span class="text-slate-400">មិនទាន់ស្កេន</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instruction Card -->
            <div class="bg-blue-50 border border-blue-100 p-4 rounded-2xl text-xs text-blue-800 space-y-1.5">
                <p class="font-semibold flex items-center space-x-1">
                    <span>💡 របៀបស្កេនវត្តមាន៖</span>
                </p>
                <p>១. ចុច «បើកកាមេរ៉ាស្កេន» ហើយ Allow Permissions ប្រសិនបើទូរស័ព្ទសួររក។</p>
                <p>២. តម្រង់កាមេរ៉ាទៅកាន់ផ្ទាំង Office QR Code នៅការិយាល័យ FLC។</p>
                <p>៣. ប្រព័ន្ធនឹងផ្ទៀងផ្ទាត់ និងកត់ត្រាវត្តមានដោយស្វ័យប្រវត្តិ។</p>
            </div>
        </div>

        <!-- TAB 2: Leave Request Submission & History -->
        <div id="tabContentLeave" class="hidden space-y-4">
            <!-- Leave Request Form Card -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-800">ដាក់ពាក្យសុំច្បាប់ឈប់សម្រាក</h2>
                        <p class="text-[11px] text-slate-400">ផ្ញើសំណើទៅកាន់ HR/Admin ដើម្បីពិនិត្យ</p>
                    </div>
                </div>

                <form action="{{ route('staff.leave.store') }}" method="POST" class="space-y-3.5 text-xs">
                    @csrf

                    <div>
                        <label class="block font-medium text-slate-700 mb-1">ប្រភេទច្បាប់សម្រាក *</label>
                        <select name="leave_type" required
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
                            <option value="SICK">ច្បាប់ឈឺ (Sick Leave)</option>
                            <option value="ANNUAL">ច្បាប់ប្រចាំឆ្នាំ (Annual Leave)</option>
                            <option value="PERSONAL" selected>ធុរៈផ្ទាល់ខ្លួន (Personal Leave)</option>
                            <option value="OTHER">ផ្សេងៗ (Other)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">ចាប់ពីថ្ងៃ *</label>
                            <input type="date" name="start_date" required value="{{ now('Asia/Phnom_Penh')->toDateString() }}"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">ដល់ថ្ងៃ *</label>
                            <input type="date" name="end_date" required value="{{ now('Asia/Phnom_Penh')->toDateString() }}"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium text-slate-700 mb-1">វេនសម្រាក *</label>
                        <select name="session_type" required
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
                            <option value="FULL_DAY" selected>ពេញមួយថ្ងៃ (Full Day)</option>
                            <option value="MORNING">តែវេនព្រឹក (08:00 - 12:00)</option>
                            <option value="AFTERNOON">តែវេនរសៀល (14:00 - 18:00)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium text-slate-700 mb-1">មូលហេតុនៃការសុំច្បាប់ *</label>
                        <textarea name="reason" required rows="2.5" placeholder="សូមបញ្ជាក់មូលហេតុលម្អិត..."
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50"></textarea>
                    </div>

                    <button type="submit"
                        class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs rounded-xl shadow-md shadow-blue-500/20 transition flex items-center justify-center space-x-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        <span>ផ្ញើសំណើសុំច្បាប់</span>
                    </button>
                </form>
            </div>

            <!-- My Leave Requests History Card -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <h2 class="text-xs font-bold text-slate-800">ប្រវត្តិពាក្យសុំច្បាប់របស់ខ្ញុំ</h2>
                    <span class="text-[11px] text-slate-400">សរុប {{ $myLeaveRequests->count() }} សំណើ</span>
                </div>

                @forelse($myLeaveRequests as $leave)
                    <div class="p-3 bg-slate-50/80 rounded-2xl border border-slate-100 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-800">
                                {{ $leave->start_date->format('d/m/Y') }}
                                @if($leave->start_date->toDateString() !== $leave->end_date->toDateString())
                                    - {{ $leave->end_date->format('d/m/Y') }}
                                @endif
                            </span>

                            @if($leave->status === 'PENDING')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    ● រង់ចាំអនុម័ត
                                </span>
                            @elseif($leave->status === 'APPROVED')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    ● បានអនុម័ត
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                    ● បានបដិសេធ
                                </span>
                            @endif
                        </div>

                        <div class="text-[11px] text-slate-500 flex justify-between items-center">
                            <span>{{ $leave->leave_type_khmer }} • {{ $leave->session_type_khmer }}</span>
                            @if($leave->isPending())
                                <form action="{{ route('staff.leave.cancel', $leave) }}" method="POST" class="inline"
                                    onsubmit="return confirm('តើអ្នកពិតជាចង់លុបចោលសំណើសុំច្បាប់នេះមែនទេ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 text-[11px] font-medium transition">
                                        បោះបង់
                                    </button>
                                </form>
                            @endif
                        </div>

                        <p class="text-[11px] text-slate-600 bg-white p-2 rounded-xl border border-slate-100">
                            {{ $leave->reason }}
                        </p>

                        @if($leave->action_reason)
                            <p class="text-[10px] text-slate-400">
                                HR៖ {{ $leave->action_reason }}
                            </p>
                        @endif
                    </div>
                @empty
                    <div class="py-6 text-center text-slate-400 text-xs">
                        <p>មិនទាន់មានប្រវត្តិសុំច្បាប់នៅឡើយទេ។</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- TAB 3: Monthly Attendance History & Statistics -->
        <div id="tabContentHistory" class="hidden space-y-4">
            <!-- Month Selector Filter -->
            <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-bold text-slate-800">ជ្រើសរើសខែមើលវត្តមាន</h3>
                    <p class="text-[11px] text-slate-400">បង្ហាញស្ថិតិ និងកំណត់ត្រាតាមខែ</p>
                </div>
                <input type="month" value="{{ $selectedMonth }}" onchange="location.href='?month='+this.value"
                    class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500 bg-slate-50">
            </div>

            <!-- Monthly Summary Cards -->
            <div class="grid grid-cols-3 gap-2">
                <div class="bg-white p-3 rounded-2xl border border-slate-200 shadow-xs text-center">
                    <p class="text-[10px] uppercase font-semibold text-emerald-600">ទាន់ពេល</p>
                    <p class="text-base font-bold text-emerald-700 mt-0.5">{{ $stats['on_time'] }}</p>
                    <p class="text-[10px] text-slate-400">ថ្ងៃ</p>
                </div>
                <div class="bg-white p-3 rounded-2xl border border-slate-200 shadow-xs text-center">
                    <p class="text-[10px] uppercase font-semibold text-rose-500">មកយឺត</p>
                    <p class="text-base font-bold text-rose-600 mt-0.5">{{ $stats['late'] }}</p>
                    <p class="text-[10px] text-rose-400">({{ $stats['late_minutes'] }} នាទី)</p>
                </div>
                <div class="bg-white p-3 rounded-2xl border border-slate-200 shadow-xs text-center">
                    <p class="text-[10px] uppercase font-semibold text-amber-500">អវត្តមាន</p>
                    <p class="text-base font-bold text-amber-600 mt-0.5">{{ $stats['incomplete_or_absent'] }}</p>
                    <p class="text-[10px] text-slate-400">ថ្ងៃ</p>
                </div>
            </div>

            <!-- History Attendance List -->
            <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <h3 class="text-xs font-bold text-slate-800">កំណត់ត្រាក្នុងខែ {{ date('m/Y', strtotime($selectedMonth . '-01')) }}</h3>
                    <span class="text-[11px] text-slate-400">សរុប {{ $historyRecords->count() }} ថ្ងៃ</span>
                </div>

                @forelse($historyRecords as $record)
                    @php
                        $histMorning = $record->sessions->where('session_type', 'MORNING')->first();
                        $histAfternoon = $record->sessions->where('session_type', 'AFTERNOON')->first();
                    @endphp
                    <div class="p-3 bg-slate-50/80 rounded-2xl border border-slate-100/80 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-800">{{ date('d/m/Y', strtotime($record->attendance_date)) }}</span>
                            @if ($record->overall_status === 'PRESENT')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">● មកទាន់ពេល</span>
                            @elseif ($record->overall_status === 'LATE')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">● យឺត ({{ $record->total_late_minutes }} នាទី)</span>
                            @elseif ($record->overall_status === 'ADJUSTED')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">● បានកែសម្រួល</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">● មិនទាន់ពេញលេញ</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-500 pt-1 border-t border-slate-100">
                            <div>
                                <span>ព្រឹក៖ </span>
                                <span class="font-medium text-slate-700">{{ $formatTime($histMorning?->check_in_time) }} - {{ $formatTime($histMorning?->check_out_time) }}</span>
                            </div>
                            <div>
                                <span>រសៀល៖ </span>
                                <span class="font-medium text-slate-700">{{ $formatTime($histAfternoon?->check_in_time) }} - {{ $formatTime($histAfternoon?->check_out_time) }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-xs">
                        <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p>មិនទាន់មានកំណត់ត្រាវត្តមានក្នុងខែនេះនៅឡើយទេ។</p>
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    <!-- Change Password Modal -->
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

    <!-- JavaScript QR Scanner Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const html5QrCode = new Html5Qrcode("reader");
            const startBtn = document.getElementById("startScanBtn");
            const stopBtn = document.getElementById("stopScanBtn");
            const statusBadge = document.getElementById("scannerStatus");
            const resultBox = document.getElementById("scanResultBox");
            const placeholder = document.getElementById("readerPlaceholder");
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || "{{ csrf_token() }}";
            let isProcessing = false;

            const qrConfig = {
                fps: 10,
                qrbox: function(viewfinderWidth, viewfinderHeight) {
                    const minEdge = Math.min(viewfinderWidth, viewfinderHeight);
                    const size = Math.max(160, Math.floor(minEdge * 0.72));
                    return { width: size, height: size };
                }
            };

            function setScannerStatus(text, badgeClass) {
                statusBadge.className = "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium " + badgeClass;
                statusBadge.innerText = text;
            }

            async function startScanner() {
                placeholder.classList.add('hidden');
                setScannerStatus("● កំពុងបើកកាមេរ៉ា...", "bg-amber-50 text-amber-700 border border-amber-200 animate-pulse");

                try {
                    // សាកល្បងបើក Rear Camera (Environment) ជាអាទិភាព
                    await html5QrCode.start(
                        { facingMode: "environment" },
                        qrConfig,
                        onScanSuccess,
                        onScanError
                    );
                    onScannerStarted();
                } catch (envErr) {
                    console.warn("Environment camera failed, trying default camera...", envErr);
                    try {
                        // ប្រសិនបើតេស្តលើ Laptop ឬ Browser មិនស្គាល់ Environment mode
                        await html5QrCode.start(
                            { facingMode: "user" },
                            qrConfig,
                            onScanSuccess,
                            onScanError
                        );
                        onScannerStarted();
                    } catch (fallbackErr) {
                        console.error("Camera access failed completely:", fallbackErr);
                        placeholder.classList.remove('hidden');
                        setScannerStatus("● បរាជ័យកាមេរ៉ា", "bg-rose-50 text-rose-700 border border-rose-200");
                        alert("មិនអាចបើកកាមេរ៉ាបានទេ៖ សូមប្រាកដថាអ្នកបានផ្តល់សិទ្ធិ (Allow Camera Permission) ដល់ Browser។");
                    }
                }
            }

            function onScannerStarted() {
                startBtn.classList.add("hidden");
                stopBtn.classList.remove("hidden");
                setScannerStatus("● កំពុងដំណើរការ", "bg-emerald-50 text-emerald-700 border border-emerald-200");
            }

            async function stopScanner() {
                try {
                    if (html5QrCode.isScanning) {
                        await html5QrCode.stop();
                    }
                } catch (err) {
                    console.warn("Error stopping scanner:", err);
                } finally {
                    startBtn.classList.remove("hidden");
                    stopBtn.classList.add("hidden");
                    placeholder.classList.remove('hidden');
                    setScannerStatus("● បានបិទ", "bg-slate-100 text-slate-600 border border-slate-200");
                }
            }

            function onScanSuccess(decodedText) {
                if (!isProcessing && decodedText) {
                    handleDecodedToken(decodedText);
                }
            }

            function onScanError(errorMessage) {
                // កំពុងស្វែងរក QR ក្នុង Frame (មិនចាំបាច់ alert)
            }

            async function handleDecodedToken(scannedToken) {
                isProcessing = true;
                setScannerStatus("● កំពុងផ្ទៀងផ្ទាត់...", "bg-blue-50 text-blue-700 border border-blue-200 animate-pulse");

                // រំញ័រទូរស័ព្ទ (Haptic feedback) ប្រសិនបើ Browser គាំទ្រ
                if (navigator.vibrate) {
                    navigator.vibrate(100);
                }

                try {
                    const response = await fetch("{{ route('staff.scan.verify') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        body: JSON.stringify({
                            qr_token: scannedToken
                        })
                    });

                    const data = await response.json();
                    resultBox.classList.remove("hidden");

                    if (response.ok && data.success) {
                        resultBox.className = "p-4 rounded-2xl text-sm border bg-emerald-50 border-emerald-200 text-emerald-800 shadow-sm";
                        resultBox.innerHTML = `
                            <div class="flex items-start space-x-2.5">
                                <span class="text-base">✅</span>
                                <div>
                                    <div class="font-bold">${data.message}</div>
                                    <div class="text-xs text-emerald-600 mt-0.5">ម៉ោងកត់ត្រា៖ ${data.timestamp || 'ជោគជ័យ'}</div>
                                </div>
                            </div>
                        `;

                        // បិទកាមេរ៉ា និង Refresh ទំព័រក្រោយ 2 វិនាទី ដើម្បីបង្ហាញទិន្នន័យថ្មី
                        await stopScanner();
                        setTimeout(() => {
                            window.location.reload();
                        }, 1800);
                        return;
                    } else {
                        resultBox.className = "p-4 rounded-2xl text-sm border bg-rose-50 border-rose-200 text-rose-800 shadow-sm";
                        resultBox.innerHTML = `
                            <div class="flex items-start space-x-2.5">
                                <span class="text-base">❌</span>
                                <div>
                                    <div class="font-bold">ស្កេនមិនបានសម្រេច</div>
                                    <div class="text-xs mt-0.5">${data.message || 'សូមព្យាយាមម្តងទៀត។'}</div>
                                </div>
                            </div>
                        `;
                    }
                } catch (err) {
                    console.error("Scan verification failed:", err);
                    resultBox.classList.remove("hidden");
                    resultBox.className = "p-4 rounded-2xl text-sm border bg-rose-50 border-rose-200 text-rose-800 shadow-sm";
                    resultBox.innerHTML = `
                        <div class="flex items-start space-x-2.5">
                            <span class="text-base">❌</span>
                            <div>
                                <div class="font-bold">កំហុសបណ្តាញ</div>
                                <div class="text-xs mt-0.5">មិនអាចតភ្ជាប់ទៅកាន់ម៉ាស៊ីនបម្រើបានទេ។ សូមពិនិត្យមើល Internet របស់អ្នក។</div>
                            </div>
                        </div>
                    `;
                } finally {
                    // Cooldown 3 វិនាទី មុននឹងអនុញ្ញាតឱ្យស្កេនម្តងទៀត
                    setTimeout(() => {
                        isProcessing = false;
                        if (html5QrCode.isScanning) {
                            setScannerStatus("● កំពុងដំណើរការ", "bg-emerald-50 text-emerald-700 border border-emerald-200");
                        }
                    }, 3000);
                }
            }

            startBtn.addEventListener("click", startScanner);
            stopBtn.addEventListener("click", stopScanner);

            // PWA Install Prompt Banner Logic
            let deferredPrompt;
            const installBanner = document.getElementById('pwaInstallBanner');
            const installBtn = document.getElementById('pwaInstallBtn');
            const dismissBtn = document.getElementById('pwaDismissBtn');

            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                deferredPrompt = e;
                if (installBanner) {
                    installBanner.classList.remove('hidden');
                }
            });

            if (installBtn) {
                installBtn.addEventListener('click', async () => {
                    if (installBanner) installBanner.classList.add('hidden');
                    if (deferredPrompt) {
                        deferredPrompt.prompt();
                        const { outcome } = await deferredPrompt.userChoice;
                        console.log(`User prompt outcome: ${outcome}`);
                        deferredPrompt = null;
                    }
                });
            }

            if (dismissBtn) {
                dismissBtn.addEventListener('click', () => {
                    if (installBanner) installBanner.classList.add('hidden');
                });
            }
        });

        // Service Worker Registration
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then((reg) => console.log('Service Worker Registered:', reg.scope))
                    .catch((err) => console.warn('Service Worker registration skipped/failed:', err));
            });
        }

        // Tab Switching Logic (Scan, Leave, History)
        function switchTab(tab) {
            const scanContent = document.getElementById('tabContentScan');
            const leaveContent = document.getElementById('tabContentLeave');
            const histContent = document.getElementById('tabContentHistory');

            const scanBtn = document.getElementById('tabBtnScan');
            const leaveBtn = document.getElementById('tabBtnLeave');
            const histBtn = document.getElementById('tabBtnHistory');

            const activeClass = "flex-1 py-2 text-center font-semibold rounded-xl transition bg-white text-blue-600 shadow-xs flex items-center justify-center space-x-1";
            const inactiveClass = "flex-1 py-2 text-center font-medium rounded-xl transition text-slate-600 hover:text-slate-900 flex items-center justify-center space-x-1";

            // Hide all tab contents
            scanContent?.classList.add('hidden');
            leaveContent?.classList.add('hidden');
            histContent?.classList.add('hidden');

            // Reset tab button states
            if (scanBtn) scanBtn.className = inactiveClass;
            if (leaveBtn) leaveBtn.className = inactiveClass;
            if (histBtn) histBtn.className = inactiveClass;

            if (tab === 'leave') {
                leaveContent?.classList.remove('hidden');
                if (leaveBtn) leaveBtn.className = activeClass;
            } else if (tab === 'history') {
                histContent?.classList.remove('hidden');
                if (histBtn) histBtn.className = activeClass;
            } else {
                scanContent?.classList.remove('hidden');
                if (scanBtn) scanBtn.className = activeClass;
            }
        }

        // Auto activate tab from URL parameters or session
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('tab') === 'leave' || '{{ $activeTab ?? "" }}' === 'leave') {
            switchTab('leave');
        } else if (urlParams.has('month') || urlParams.get('tab') === 'history') {
            switchTab('history');
        }

        // Password Modal Dismissal
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.getElementById('passwordModal')?.classList.add('hidden');
            }
        });

        document.getElementById('passwordModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
            }
        });
    </script>
</body>

</html>
