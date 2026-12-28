<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#059669">
    <title>QR Attendance Kiosk | Vattaman</title>
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-white antialiased flex flex-col items-center justify-center p-6">
    <main class="w-full max-w-lg flex flex-col items-center">
        <!-- Brand Header -->
        <div class="mb-6 flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-emerald-600 text-white flex items-center justify-center text-xl font-bold shadow-lg shadow-emerald-500/20">V</div>
            <div>
                <h1 class="text-xl font-bold leading-tight">Vattaman</h1>
                <p class="text-xs text-slate-400">QR Attendance Kiosk • Dynamic {{ $rotationSeconds }}s</p>
            </div>
        </div>

        <!-- QR Card -->
        <section class="w-full rounded-[2rem] border border-white/10 bg-white p-6 sm:p-8 text-slate-900 shadow-2xl text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                កូដស្វ័យប្រវត្តិកំពុងដំណើរការ
            </span>

            <h2 class="mt-4 text-2xl font-bold">ស្កេនវត្តមានថ្ងៃនេះ</h2>
            <p class="mt-1.5 text-xs sm:text-sm text-slate-500">សូមបើក Vattaman លើទូរស័ព្ទ រួចស្កេនកូដ QR ខាងក្រោម</p>

            <div class="mt-6 mx-auto flex h-[300px] w-[300px] sm:h-[340px] sm:w-[340px] max-w-full items-center justify-center rounded-3xl border-2 border-slate-200 bg-slate-50 p-4">
                <img id="qr-image" src="" alt="QR attendance code" class="hidden h-full w-full rounded-2xl object-contain transition-opacity duration-200">
                <div id="qr-loading" class="text-sm font-semibold text-slate-400">កំពុងបង្កើតកូដ QR...</div>
            </div>

            <div class="mt-6 space-y-2">
                <div class="flex items-center justify-between text-xs px-1">
                    <span class="text-slate-500">កូដផ្លាស់ប្តូរបន្ទាប់ពី</span>
                    <span id="countdown" class="font-mono text-lg font-bold tabular-nums bg-gradient-to-r from-blue-700 to-emerald-600 bg-clip-text text-transparent">
                        {{ $rotationSeconds }}s
                    </span>
                </div>
                <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                    <div id="progress-bar"
                        class="h-full rounded-full bg-gradient-to-r from-blue-600 to-emerald-500 transition-[width] duration-1000 ease-linear"
                        style="width: 100%;"></div>
                </div>
            </div>

            <div class="mt-5 flex items-center justify-between rounded-2xl bg-slate-100 px-4 py-3 text-left">
                <div>
                    <p class="text-[11px] text-slate-500">ម៉ោងប្រទេសកម្ពុជា</p>
                    <p id="cambodia-clock" class="font-mono text-sm font-bold text-slate-800 tabular-nums">--:--:--</p>
                </div>
                <div class="text-right">
                    <p class="text-[11px] text-slate-500">បានស្កេនថ្ងៃនេះ</p>
                    <p class="font-mono text-sm font-bold text-emerald-700">{{ $todayCheckedInCount }} នាក់</p>
                </div>
            </div>
        </section>

        <!-- Controls -->
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <button type="button" onclick="toggleFullscreen()"
                class="rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/20">
                Fullscreen TV
            </button>
            <a href="{{ route('admin.qr.kiosk') }}"
                class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-xs font-semibold text-slate-300 transition hover:bg-white/10">
                ត្រឡប់ទៅផ្ទាំងគ្រប់គ្រង
            </a>
        </div>
    </main>

    <script>
        const totalRotationSeconds = {{ $rotationSeconds }};
        let countdown = totalRotationSeconds;
        let isRefreshing = false;

        async function refreshQr() {
            if (isRefreshing) return;
            isRefreshing = true;

            const image = document.getElementById('qr-image');
            const loading = document.getElementById('qr-loading');

            try {
                const response = await fetch('{{ route('admin.qr.active-token') }}', {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (!response.ok) throw new Error('HTTP ' + response.status);

                const data = await response.json();
                if (!data.qr_svg) throw new Error('Missing QR payload');

                image.style.opacity = '0.35';
                image.onload = () => {
                    image.classList.remove('hidden');
                    loading.classList.add('hidden');
                    image.style.opacity = '1';
                };
                image.src = data.qr_svg;

                countdown = Math.max(5, Number(data.seconds_remaining) || totalRotationSeconds);
                updateCountdownUi();
            } catch (error) {
                console.error('QR refresh failed:', error);
                loading.textContent = 'មិនអាចបង្កើតកូដ QR បានទេ (' + error.message + ')';
                loading.classList.remove('hidden');
                countdown = 8;
                updateCountdownUi();
            } finally {
                isRefreshing = false;
            }
        }

        function updateCountdownUi() {
            document.getElementById('countdown').textContent = countdown + 's';
            const pct = Math.max(0, Math.min(100, (countdown / totalRotationSeconds) * 100));
            document.getElementById('progress-bar').style.width = pct + '%';
        }

        function tick() {
            if (countdown > 0) countdown -= 1;
            updateCountdownUi();
            if (countdown === 0) refreshQr();
        }

        function updateClock() {
            const formatter = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Phnom_Penh',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            });
            document.getElementById('cambodia-clock').textContent = formatter.format(new Date());
        }

        async function toggleFullscreen() {
            if (!document.fullscreenElement && document.documentElement.requestFullscreen) {
                await document.documentElement.requestFullscreen().catch(() => {});
            } else if (document.fullscreenElement && document.exitFullscreen) {
                await document.exitFullscreen().catch(() => {});
            }
        }

        // Keep TV/tablet screen awake when supported
        if ('wakeLock' in navigator) {
            navigator.wakeLock.request('screen').catch(() => {});
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') {
                    navigator.wakeLock.request('screen').catch(() => {});
                }
            });
        }

        refreshQr();
        updateClock();
        setInterval(tick, 1000);
        setInterval(updateClock, 1000);
    </script>
</body>
</html>
