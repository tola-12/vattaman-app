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
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Kantumruy Pro"', 'sans-serif'] },
                    colors: { krama: '#243B8C', paddy: '#2F7D4F' }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-slate-950 text-white antialiased">
    <main class="min-h-screen flex flex-col items-center justify-center px-5 py-8">
        <div class="mb-6 flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-emerald-600 text-white flex items-center justify-center text-xl font-bold shadow-lg shadow-emerald-500/20">V</div>
            <div>
                <h1 class="text-xl font-bold">Vattaman</h1>
                <p class="text-xs text-slate-400">QR Attendance Kiosk • Dynamic 30s</p>
            </div>
        </div>

        <section class="w-full max-w-lg rounded-[2rem] border border-white/10 bg-white p-6 text-slate-900 shadow-2xl sm:p-8">
            <div class="text-center">
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    កូដស្វ័យប្រវត្តិកំពុងដំណើរការ
                </span>
                <h2 class="mt-4 text-2xl font-bold">ស្កេនវត្តមានថ្ងៃនេះ</h2>
                <p class="mt-2 text-sm text-slate-500">សូមបើក Vattaman លើទូរស័ព្ទ រួចស្កេនកូដ QR ខាងក្រោម (ផ្ទៀងផ្ទាត់ GPS ស្វ័យប្រវត្តិ)</p>
            </div>

            <div class="mt-6 mx-auto flex h-[320px] w-[320px] max-w-full items-center justify-center rounded-3xl border-2 border-slate-200 bg-slate-50 p-4">
                <img id="qr-image" src="" alt="QR attendance code" class="hidden h-full w-full rounded-2xl object-contain">
                <div id="qr-svg-container" class="hidden h-full w-full flex items-center justify-center [&>svg]:h-full [&>svg]:w-full"></div>
                <div id="qr-loading" class="text-sm font-semibold text-slate-400">កំពុងបង្កើតកូដ QR...</div>
            </div>

            <div class="mt-5 text-center">
                <p class="text-xs text-slate-500">កូដផ្លាស់ប្តូរបន្ទាប់ពី</p>
                <p id="countdown" class="mt-1 text-3xl font-bold tabular-nums bg-gradient-to-r from-blue-700 to-emerald-600 bg-clip-text text-transparent">--</p>
            </div>

            <div class="mt-6 flex items-center justify-between gap-3 rounded-2xl bg-slate-100 px-4 py-3">
                <div>
                    <p class="text-xs text-slate-500">ម៉ោងប្រទេសកម្ពុជា</p>
                    <p id="cambodia-clock" class="mt-0.5 font-mono text-sm font-bold text-slate-800">--:--:--</p>
                </div>
                <button type="button" onclick="fillCurrentGps()"
                    class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100">
                    📍 ពិនិត្យ GPS
                </button>
            </div>

            <p id="gps-status" class="mt-3 text-center text-xs text-slate-400" aria-live="polite"></p>
        </section>

        <a href="{{ route('admin.attendance.dashboard') }}"
            class="mt-6 rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-xs font-semibold text-slate-300 transition hover:bg-white/10">
            ត្រឡប់ទៅផ្ទាំងគ្រប់គ្រង
        </a>
    </main>

    <script>
        let countdown = 30;
        let isRefreshing = false;

        async function refreshQr() {
            if (isRefreshing) return;
            isRefreshing = true;

            const image = document.getElementById('qr-image');
            const svgContainer = document.getElementById('qr-svg-container');
            const loading = document.getElementById('qr-loading');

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
                const qrSource = data.qr_svg || data.qr_code || data.qr_url || '';

                if (!qrSource) {
                    throw new Error('Missing QR payload in JSON response');
                }

                if (qrSource.trim().startsWith('<svg')) {
                    image.classList.add('hidden');
                    svgContainer.innerHTML = qrSource;
                    svgContainer.classList.remove('hidden');
                    loading.classList.add('hidden');
                } else if (qrSource.startsWith('data:')) {
                    svgContainer.classList.add('hidden');
                    image.onload = () => {
                        image.classList.remove('hidden');
                        loading.classList.add('hidden');
                    };
                    image.src = qrSource;
                } else {
                    svgContainer.classList.add('hidden');
                    const sep = qrSource.includes('?') ? '&' : '?';
                    image.onload = () => {
                        image.classList.remove('hidden');
                        loading.classList.add('hidden');
                    };
                    image.src = qrSource + sep + 't=' + Date.now();
                }

                countdown = Math.max(5, Number(data.seconds_remaining) || 30);
            } catch (error) {
                console.error('QR refresh failed:', error);
                loading.textContent = 'មិនអាចបង្កើតកូដ QR បានទេ (' + error.message + ')';
                loading.classList.remove('hidden');
                countdown = 10;
            } finally {
                isRefreshing = false;
            }
        }

        function tick() {
            const el = document.getElementById('countdown');
            if (countdown > 0) {
                countdown -= 1;
            }
            el.textContent = countdown + 's';
            if (countdown === 0) {
                refreshQr();
            }
        }

        function updateClock() {
            const formatter = new Intl.DateTimeFormat('km-KH', {
                timeZone: 'Asia/Phnom_Penh',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            });
            document.getElementById('cambodia-clock').textContent = formatter.format(new Date());
        }

        function fillCurrentGps() {
            const status = document.getElementById('gps-status');
            if (!navigator.geolocation) {
                status.textContent = 'Browser របស់អ្នកមិនគាំទ្រ GPS ទេ។';
                return;
            }
            status.textContent = 'កំពុងទាញយកទីតាំង GPS...';
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    status.textContent = '✓ GPS: ' +
                        position.coords.latitude.toFixed(6) + ', ' +
                        position.coords.longitude.toFixed(6);
                },
                (error) => {
                    status.textContent = 'មិនអាចទាញទីតាំង GPS បានទេ៖ ' + error.message;
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }

        refreshQr();
        updateClock();
        setInterval(tick, 1000);
        setInterval(updateClock, 1000);
    </script>
</body>
</html>
