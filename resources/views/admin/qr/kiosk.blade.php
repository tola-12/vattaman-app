@extends('layouts.admin')

@section('title', 'QR Attendance Kiosk')

@push('styles')
<style>
    /* Fullscreen styling when projecting QR stage onto a lobby TV or tablet */
    #kiosk-stage:fullscreen {
        background: radial-gradient(circle at top, #0f172a 0%, #020617 70%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        border: none;
        border-radius: 0;
    }

    #kiosk-stage:fullscreen .kiosk-title {
        color: #f8fafc;
        font-size: 2rem;
    }

    #kiosk-stage:fullscreen .kiosk-subtitle {
        color: #94a3b8;
    }

    #kiosk-stage:fullscreen .kiosk-qr-box {
        width: min(440px, 72vw);
        height: min(440px, 72vw);
        background: #ffffff;
        box-shadow: 0 25px 60px -15px rgba(16, 185, 129, 0.25);
        border-color: rgba(255, 255, 255, 0.2);
    }

    #kiosk-stage:fullscreen .kiosk-countdown-label {
        color: #94a3b8;
    }

    #kiosk-stage:fullscreen .kiosk-progress-track {
        background-color: rgba(255, 255, 255, 0.12);
    }

    #kiosk-stage:fullscreen .kiosk-exit-fs {
        display: inline-flex;
    }

    #kiosk-stage:fullscreen .kiosk-enter-fs {
        display: none;
    }

    .kiosk-exit-fs {
        display: none;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold mb-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Dynamic QR Active • ប្តូរកូដរៀងរាល់ {{ $rotationSeconds }} វិនាទី</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">QR Attendance Kiosk</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                បង្ហាញកូដ QR សម្រាប់បុគ្គលិកស្កេនចូល/ចេញប្រចាំថ្ងៃ ឬបើកជាផ្ទាំង Fullscreen / TV Mode។
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="refreshQr(true)"
                class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold transition flex items-center gap-1.5 shadow-xs active:scale-[0.985]">
                <svg id="refresh-icon" class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <span>ប្តូរកូដឥឡូវ</span>
            </button>

            <button type="button" onclick="enterKioskFullscreen()"
                class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-emerald-600 hover:opacity-95 text-white text-xs font-semibold transition flex items-center gap-1.5 shadow-sm active:scale-[0.985]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                </svg>
                <span>Fullscreen Mode</span>
            </button>

            <a href="{{ route('admin.qr.kiosk', ['mode' => 'tv']) }}" target="_blank" rel="noopener"
                class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition flex items-center gap-1.5 shadow-xs active:scale-[0.985]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <span>Open TV Mode ↗</span>
            </a>
        </div>
    </div>

    <!-- Main Grid: QR Display Stage + Info Sidebar -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- QR Stage Card -->
        <section id="kiosk-stage" class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/90 shadow-xs p-6 sm:p-8 text-center transition-colors">
            <div class="max-w-md mx-auto">
                <h2 class="kiosk-title text-xl sm:text-2xl font-bold text-slate-900">ស្កេនវត្តមានថ្ងៃនេះ</h2>
                <p class="kiosk-subtitle text-xs sm:text-sm text-slate-500 mt-1.5">
                    សូមបើកកម្មវិធី <strong>Vattaman</strong> លើទូរស័ព្ទ រួចស្កេនកូដ QR ខាងក្រោម
                </p>

                <!-- QR Container -->
                <div class="kiosk-qr-box mt-6 mx-auto w-[280px] h-[280px] sm:w-[320px] sm:h-[320px] max-w-full rounded-3xl border-2 border-slate-200 bg-slate-50 p-4 flex items-center justify-center relative overflow-hidden">
                    <img id="qr-image" src="" alt="QR attendance code"
                        class="hidden w-full h-full object-contain rounded-2xl transition-opacity duration-200">
                    <div id="qr-loading" class="text-xs sm:text-sm font-semibold text-slate-400">
                        កំពុងបង្កើតកូដ QR...
                    </div>
                </div>

                <!-- Countdown & Progress Bar -->
                <div class="mt-6 space-y-2.5">
                    <div class="flex items-center justify-between text-xs px-1">
                        <span class="kiosk-countdown-label text-slate-500 font-medium">កូដនឹងផ្លាស់ប្តូរក្នុងរយៈពេល</span>
                        <span id="countdown" class="font-mono font-bold text-base tabular-nums bg-gradient-to-r from-blue-700 to-emerald-600 bg-clip-text text-transparent">
                            {{ $rotationSeconds }}s
                        </span>
                    </div>
                    <div class="kiosk-progress-track h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                        <div id="progress-bar"
                            class="h-full rounded-full bg-gradient-to-r from-blue-600 to-emerald-500 transition-[width] duration-1000 ease-linear"
                            style="width: 100%;"></div>
                    </div>
                    <p id="qr-status" class="text-[11px] text-slate-400 min-h-[1rem]" aria-live="polite"></p>
                </div>

                <!-- Fullscreen-only exit button -->
                <div class="mt-6 flex items-center justify-center gap-3">
                    <button type="button" onclick="enterKioskFullscreen()"
                        class="kiosk-enter-fs hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-blue-600 transition">
                        ពង្រីកពេញអេក្រង់ (Fullscreen)
                    </button>
                    <button type="button" onclick="exitKioskFullscreen()"
                        class="kiosk-exit-fs items-center gap-2 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-semibold transition">
                        <span>ចាកចេញពី Fullscreen</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- Right Panel: Live Status & Instructions -->
        <aside class="lg:col-span-5 space-y-4">
            <!-- Live Stats Card -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">ម៉ោងប្រទេសកម្ពុជា</p>
                        <p id="cambodia-clock" class="font-mono text-2xl font-bold text-slate-900 tabular-nums mt-0.5">--:--:--</p>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-2xl bg-emerald-50/70 border border-emerald-100 p-3.5">
                        <p class="text-[11px] font-semibold text-emerald-700">បានស្កេនថ្ងៃនេះ</p>
                        <p class="text-xl font-black text-emerald-800 font-mono mt-1">{{ $todayCheckedInCount }}</p>
                        <p class="text-[10px] text-emerald-600 mt-0.5">នាក់ (ទាន់ពេល/យឺត)</p>
                    </div>
                    <div class="rounded-2xl bg-blue-50/70 border border-blue-100 p-3.5">
                        <p class="text-[11px] font-semibold text-blue-700">រយៈពេលប្តូរកូដ</p>
                        <p class="text-xl font-black text-blue-800 font-mono mt-1">{{ $rotationSeconds }}s</p>
                        @if(auth()->user()?->isSystemAdmin())
                            <a href="{{ route('admin.settings.index') }}" class="text-[10px] text-blue-600 hover:underline mt-0.5 inline-block">
                                កែប្រែក្នុង Settings →
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- How to Scan Instructions -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-5 space-y-3">
                <h3 class="text-sm font-bold text-slate-900">របៀបប្រើប្រាស់</h3>
                <ol class="space-y-2.5 text-xs text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-700 font-bold text-[11px] flex items-center justify-center flex-shrink-0 mt-0.5">1</span>
                        <span>ចុច <strong>Fullscreen Mode</strong> ឬ <strong>Open TV Mode ↗</strong> ដើម្បីបង្ហាញលើអេក្រង់ធំ ឬ Tablet នៅមុខការិយាល័យ។</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-700 font-bold text-[11px] flex items-center justify-center flex-shrink-0 mt-0.5">2</span>
                        <span>បុគ្គលិកបើកទំព័រ <strong>Staff Dashboard</strong> លើទូរស័ព្ទ រួចចុចប៊ូតុងស្កេន QR។</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-700 font-bold text-[11px] flex items-center justify-center flex-shrink-0 mt-0.5">3</span>
                        <span>Token ត្រូវបានប្តូរដោយស្វ័យប្រវត្តិ និងអ៊ិនគ្រីបដោយ <strong>SHA-256</strong> ដើម្បីការពារការថតរូប QR ផ្ញើតគ្នា។</span>
                    </li>
                </ol>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const totalRotationSeconds = {{ $rotationSeconds }};
    let countdown = totalRotationSeconds;
    let isRefreshing = false;
    let wakeLock = null;

    async function refreshQr(manual = false) {
        if (isRefreshing) return;
        isRefreshing = true;

        const image = document.getElementById('qr-image');
        const loading = document.getElementById('qr-loading');
        const status = document.getElementById('qr-status');
        const icon = document.getElementById('refresh-icon');

        if (icon) icon.classList.add('animate-spin');
        if (manual) status.textContent = 'កំពុងបង្កើតកូដ QR ថ្មី...';

        try {
            const response = await fetch('{{ route('admin.qr.active-token') }}', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            const data = await response.json();
            const qrSource = data.qr_svg || '';
            if (!qrSource) {
                throw new Error('Missing QR payload');
            }

            image.style.opacity = '0.35';
            image.onload = () => {
                image.classList.remove('hidden');
                loading.classList.add('hidden');
                image.style.opacity = '1';
            };
            image.src = qrSource;

            countdown = Math.max(5, Number(data.seconds_remaining) || totalRotationSeconds);
            status.textContent = '';
            updateCountdownUi();
        } catch (error) {
            console.error('QR refresh failed:', error);
            loading.textContent = 'មិនអាចបង្កើតកូដ QR បានទេ — កំពុងសាកល្បងឡើងវិញ...';
            loading.classList.remove('hidden');
            status.textContent = 'Error: ' + error.message;
            countdown = 8;
            updateCountdownUi();
        } finally {
            isRefreshing = false;
            if (icon) icon.classList.remove('animate-spin');
        }
    }

    function updateCountdownUi() {
        const el = document.getElementById('countdown');
        const bar = document.getElementById('progress-bar');
        if (el) el.textContent = countdown + 's';
        if (bar) {
            const pct = Math.max(0, Math.min(100, (countdown / totalRotationSeconds) * 100));
            bar.style.width = pct + '%';
        }
    }

    function tick() {
        if (countdown > 0) {
            countdown -= 1;
        }
        updateCountdownUi();
        if (countdown === 0) {
            refreshQr();
        }
    }

    function updateClock() {
        const formatter = new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Asia/Phnom_Penh',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });
        const el = document.getElementById('cambodia-clock');
        if (el) el.textContent = formatter.format(new Date());
    }

    async function requestWakeLock() {
        try {
            if ('wakeLock' in navigator && !wakeLock) {
                wakeLock = await navigator.wakeLock.request('screen');
                wakeLock.addEventListener('release', () => { wakeLock = null; });
            }
        } catch (e) {}
    }

    async function enterKioskFullscreen() {
        const stage = document.getElementById('kiosk-stage');
        if (!stage) return;
        try {
            if (stage.requestFullscreen) {
                await stage.requestFullscreen();
                await requestWakeLock();
            }
        } catch (e) {
            window.open('{{ route('admin.qr.kiosk', ['mode' => 'tv']) }}', '_blank', 'noopener');
        }
    }

    function exitKioskFullscreen() {
        if (document.fullscreenElement && document.exitFullscreen) {
            document.exitFullscreen();
        }
    }

    document.addEventListener('fullscreenchange', () => {
        if (!document.fullscreenElement && wakeLock) {
            wakeLock.release().catch(() => {});
            wakeLock = null;
        }
    });

    refreshQr();
    updateClock();
    setInterval(tick, 1000);
    setInterval(updateClock, 1000);
</script>
@endpush
