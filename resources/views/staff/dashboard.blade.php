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

            @php
                $todayRecord = auth()
                    ->user()
                    ->attendanceRecords()
                    ->with('sessions')
                    ->where('attendance_date', now('Asia/Phnom_Penh')->toDateString())
                    ->first();
                $morningSession = $todayRecord?->sessions->where('session_type', 'MORNING')->first();
                $afternoonSession = $todayRecord?->sessions->where('session_type', 'AFTERNOON')->first();

                $formatTime = function(?string $time) {
                    return $time ? substr($time, 0, 5) : '--:--';
                };
            @endphp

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
    </main>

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
    </script>
</body>

</html>
