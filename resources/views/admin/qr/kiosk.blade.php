<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Office Dynamic QR - FLC Attendance</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-900 text-white min-h-screen flex flex-col justify-between p-6">
    <!-- Header -->
    <header class="flex justify-between items-center max-w-4xl w-full mx-auto border-b border-slate-800 pb-4">
        <div class="flex items-center space-x-3">
            <div
                class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center font-bold text-lg shadow-lg shadow-blue-500/30">
                FLC
            </div>
            <div>
                <h1 class="text-xl font-bold">Future Leader Center</h1>
                <p class="text-xs text-slate-400">ប្រព័ន្ធស្កេនវត្តមានបុគ្គលិកផ្លូវការ</p>
            </div>
        </div>
        <div class="text-right">
            <div id="liveClock" class="text-2xl font-mono font-bold text-blue-400">00:00:00</div>
            <div id="liveDate" class="text-xs text-slate-400">--</div>
        </div>
    </header>

    <!-- Main QR Card -->
    <main class="flex-1 flex flex-col items-center justify-center my-6">
        <div
            class="bg-white text-slate-900 p-8 rounded-3xl shadow-2xl flex flex-col items-center max-w-sm w-full border border-slate-100">
            <span
                class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-semibold mb-4 tracking-wide uppercase">
                Dynamic Office QR
            </span>

            <!-- QR Container -->
            <div id="qrContainer"
                class="w-72 h-72 flex items-center justify-center bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden relative">
                <div id="qrLoading" class="text-slate-400 text-sm animate-pulse">កំពុងបង្កើត QR Code...</div>
                <img id="qrImage" src="" alt="Office QR Code" class="hidden w-full h-full object-contain p-2">
            </div>

            <!-- Progress Countdown Bar -->
            <div class="w-full mt-6">
                <div class="flex justify-between text-xs text-slate-500 mb-1.5 font-medium">
                    <span>ប្តូរកូដថ្មីដោយស្វ័យប្រវត្តិក្នុង</span>
                    <span id="countdownText" class="font-bold text-blue-600">30s</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                    <div id="progressBar" class="bg-blue-600 h-2 rounded-full transition-all duration-1000 ease-linear"
                        style="width: 100%;"></div>
                </div>
            </div>
        </div>
        <p class="mt-4 text-xs text-slate-500 text-center">
            សូមប្រើទូរស័ព្ទដៃផ្ទាល់ខ្លួនដើម្បីស្កេនកូដនេះ (កូដផ្លាស់ប្តូររៀងរាល់ ៣០ វិនាទី)
        </p>
    </main>

    <!-- Footer -->
    <footer class="text-center text-xs text-slate-600 border-t border-slate-800 pt-4">
        &copy; {{ date('Y') }} Future Leader Center. Single Physical Office QR System.
    </footer>

    <script>
        // Live Clock (Asia/Phnom_Penh)
        function updateClock() {
            const now = new Date();
            const optionsTime = {
                timeZone: 'Asia/Phnom_Penh',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            };
            const optionsDate = {
                timeZone: 'Asia/Phnom_Penh',
                weekday: 'long',
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            };
            document.getElementById('liveClock').innerText = new Intl.DateTimeFormat('en-GB', optionsTime).format(now);
            document.getElementById('liveDate').innerText = new Intl.DateTimeFormat('km-KH', optionsDate).format(now);
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Dynamic QR Fetching & Countdown Logic
        let totalSeconds = 30;
        let secondsLeft = 30;
        let countdownTimer = null;

        // Helper បម្លែងវិនាទីទៅជា mm:ss
        function formatTime(seconds) {
            const mins = Math.floor(seconds / 60);
            const secs = seconds % 60;
            return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
        }

        function updateBarUI() {
            const percent = totalSeconds > 0 ? (secondsLeft / totalSeconds) * 100 : 0;
            document.getElementById('progressBar').style.width = percent + '%';
            document.getElementById('countdownText').innerText = formatTime(secondsLeft);
        }

        function resetProgressBar() {
            clearInterval(countdownTimer);
            updateBarUI();

            countdownTimer = setInterval(() => {
                secondsLeft--;
                updateBarUI();

                if (secondsLeft <= 0) {
                    clearInterval(countdownTimer);
                    fetchNewQr();
                }
            }, 1000);
        }

        async function fetchNewQr() {
            try {
                const response = await fetch("{{ route('admin.qr.active-token') }}");
                if (!response.ok) throw new Error('Network error');
                const data = await response.json();

                const qrImg = document.getElementById('qrImage');
                const qrLoading = document.getElementById('qrLoading');

                qrImg.src = data.qr_svg;
                qrImg.classList.remove('hidden');
                qrLoading.classList.add('hidden');

                // យក seconds_remaining ជាក់ស្តែងពី Server ដែលកំណត់តាម Database
                totalSeconds = data.seconds_remaining;
                secondsLeft = totalSeconds;
                resetProgressBar();
            } catch (err) {
                console.error('Failed to load QR:', err);
            }
        }

        fetchNewQr();
    </script>
</body>

</html>
