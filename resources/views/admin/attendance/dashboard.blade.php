@extends('layouts.admin')

@section('title', 'ផ្ទាំងតាមដានវត្តមានផ្ទាល់')


@section('content')

<!-- ១. ជួរទី ១៖ Executive KPI Summary Cards (4 Cards) -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <!-- KPI 1: Punctuality Rate -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-slate-500">អត្រាគោរពពេលវេលា</p>
            <h3 class="text-2xl font-bold text-emerald-600 mt-1">{{ $punctualityRate ?? 0 }}%</h3>
            <p class="text-[11px] text-slate-400 mt-1">មកទាន់ពេលធៀបនឹងវត្តមាន</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
    </div>

    <!-- KPI 2: Present Today -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-slate-500">វត្តមានថ្ងៃនេះ</p>
            <h3 class="text-2xl font-bold text-blue-600 mt-1">{{ $presentCount }} <span class="text-sm font-normal text-slate-400">/ {{ $totalStaffCount }}</span></h3>
            <p class="text-[11px] text-slate-400 mt-1">យឺត {{ $lateCount }} នាក់ • អវត្តមាន {{ $incompleteOrAbsentCount }} នាក់</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
        </div>
    </div>

    <!-- KPI 3: Total Late Minutes This Month -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-slate-500">នាទីយឺតសរុបប្រចាំខែ</p>
            <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ number_format($totalLateMinutesMonth ?? 0) }} <span class="text-xs font-medium text-slate-500">នាទី</span></h3>
            <p class="text-[11px] text-slate-400 mt-1">ក្នុងខែ {{ \Carbon\Carbon::parse($selectedDate)->format('M Y') }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
    </div>

    <!-- KPI 4: Pending Leave Requests -->
    <a href="{{ route('admin.leaves.index') }}" class="bg-white rounded-2xl border border-slate-200 hover:border-amber-300 p-5 shadow-sm flex items-center justify-between transition group">
        <div>
            <p class="text-xs font-semibold text-slate-500">សំណើសុំច្បាប់រង់ចាំ</p>
            <h3 class="text-2xl font-bold text-amber-600 mt-1">{{ $pendingLeavesCount ?? 0 }} <span class="text-xs font-medium text-slate-500">សំណើ</span></h3>
            <p class="text-[11px] text-blue-600 group-hover:underline mt-1">ចុចដើម្បីអនុម័ត &rarr;</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>
    </a>
</div>

<!-- ២. ជួរទី ២៖ Analytics Graphs (Chart.js) -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Bar Chart: 7-Day Attendance Trend -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800">និន្នាការវត្តមាន ៧ ថ្ងៃចុងក្រោយ (7-Day Attendance Trend)</h2>
                <p class="text-xs text-slate-400">ប្រៀបធៀបចំនួនបុគ្គលិកមកទាន់ពេល និងមកយឺត</p>
            </div>
        </div>
        <div class="h-64">
            <canvas id="attendanceTrendChart"></canvas>
        </div>
    </div>

    <!-- Doughnut Chart: Today's Status Breakdown -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between">
        <div>
            <h2 class="text-sm font-bold text-slate-800">សមាមាត្រវត្តមានថ្ងៃនេះ</h2>
            <p class="text-xs text-slate-400 mb-3">{{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}</p>
        </div>
        <div class="h-52 flex items-center justify-center">
            <canvas id="todayStatusChart"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. 7-Day Trend Bar Chart
    const trendCtx = document.getElementById('attendanceTrendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels ?? []),
            datasets: [
                {
                    label: 'មកទាន់ពេល (On-Time)',
                    data: @json($chartOnTime ?? []),
                    backgroundColor: '#10b981', // Emerald 500
                    borderRadius: 6,
                },
                {
                    label: 'មកយឺត (Late)',
                    data: @json($chartLate ?? []),
                    backgroundColor: '#f59e0b', // Amber 500
                    borderRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { font: { family: '"Kantumruy Pro", sans-serif', size: 12 } } }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 2 } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Today's Breakdown Doughnut Chart
    const statusCtx = document.getElementById('todayStatusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['មកទាន់ពេល', 'មកយឺត', 'អវត្តមាន / មិនពេញលេញ'],
            datasets: [{
                data: [{{ $onTimeCount }}, {{ $lateCount }}, {{ $incompleteOrAbsentCount }}],
                backgroundColor: ['#10b981', '#f59e0b', '#f43f5e'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { position: 'bottom', labels: { font: { family: '"Kantumruy Pro", sans-serif', size: 11 } } }
            }
        }
    });
});
</script>
@endpush

<div class="space-y-6">

    @php
    $currentCarbonDate = \Carbon\Carbon::parse($selectedDate, 'Asia/Phnom_Penh');
    $prevDate = $currentCarbonDate->copy()->subDay()->toDateString();
    $nextDate = $currentCarbonDate->copy()->addDay()->toDateString();
    $isToday = $selectedDate === now('Asia/Phnom_Penh')->toDateString();
    @endphp

    <!-- Dashboard Hero Header -->
    <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-700 rounded-3xl p-6 sm:p-7 text-white shadow-xl shadow-blue-500/10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-5 relative overflow-hidden">
        <div class="space-y-1.5 relative z-10">
            <div class="inline-flex items-center space-x-2 px-3 py-1 bg-white/15 backdrop-blur-md rounded-full text-xs font-semibold text-blue-100">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>ផ្ទាំងតាមដានវត្តមានផ្ទាល់ (Real-time Live Attendance)</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black tracking-tight">ផ្ទាំងតាមដានវត្តមានបុគ្គលិក</h1>
            <p class="text-blue-100 text-xs sm:text-sm max-w-xl">
                តាមដានការស្កេនវត្តមានរបស់បុគ្គលិក Vattaman តាមកាលបរិច្ឆេទ ត្រួតពិនិត្យម៉ោងយឺត និងទាញយករបាយការណ៍។
            </p>
        </div>

        <!-- Quick Date Navigator & Action Buttons -->
        <div class="flex flex-wrap items-center gap-2.5 relative z-10 w-full sm:w-auto">

            <!-- Date Navigator Buttons -->
            <div class="bg-white/15 backdrop-blur-md p-1 rounded-2xl border border-white/20 flex items-center space-x-1 text-xs">
                <a href="?date={{ $prevDate }}{{ $departmentId ? '&department_id='.$departmentId : '' }}"
                    class="px-2.5 py-1.5 rounded-xl hover:bg-white/20 text-white font-medium transition flex items-center space-x-1"
                    title="ថ្ងៃមុន">
                    <span>◀</span>
                </a>
                <a href="?date={{ now('Asia/Phnom_Penh')->toDateString() }}{{ $departmentId ? '&department_id='.$departmentId : '' }}"
                    class="px-3 py-1.5 rounded-xl font-bold transition {{ $isToday ? 'bg-white text-blue-700 shadow-xs' : 'hover:bg-white/20 text-white' }}">
                    ថ្ងៃនេះ
                </a>
                <a href="?date={{ $nextDate }}{{ $departmentId ? '&department_id='.$departmentId : '' }}"
                    class="px-2.5 py-1.5 rounded-xl hover:bg-white/20 text-white font-medium transition flex items-center space-x-1"
                    title="ថ្ងៃបន្ទាប់">
                    <span>▶</span>
                </a>
            </div>

            <!-- Export CSV Button -->
            <button type="button" onclick="document.getElementById('exportModal').classList.remove('hidden')"
                class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold rounded-2xl shadow-md transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                <span>ទាញយក Excel / CSV</span>
            </button>

            <!-- Printable Monthly Timesheet Button -->
            <a href="{{ route('admin.attendance.print') }}" target="_blank"
                class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-bold rounded-2xl shadow-md shadow-blue-500/20 transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                <span>🖨️ បោះពុម្ពតារាង A4</span>
            </a>

            <!-- Kiosk Button -->
            <!-- <a href="{{ route('admin.qr.kiosk') }}" target="_blank"
                class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-bold rounded-2xl shadow-md transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                    </path>
                </svg>
                <span>បើកផ្ទាំង Office QR Kiosk</span>
            </a> -->
        </div>
    </div>

    <!-- Live Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        <!-- Card 1: បុគ្គលិកសរុប -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">បុគ្គលិកសរុប</p>
                <h3 class="text-2xl font-extrabold text-slate-800 mt-1 font-mono">{{ $totalStaffCount }} <span class="text-xs font-normal text-slate-400">នាក់</span></h3>
                <p class="text-[11px] text-slate-500 mt-1">បុគ្គលិកសកម្មក្នុងប្រព័ន្ធ</p>
            </div>
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shadow-xs">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
            </div>
        </div>

        <!-- Card 2: មកទាន់ពេល -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">មកទាន់ពេល</p>
                <h3 class="text-2xl font-extrabold text-emerald-700 mt-1 font-mono">{{ $onTimeCount }} <span class="text-xs font-normal text-slate-400">នាក់</span></h3>
                <p class="text-[11px] text-emerald-600 mt-1 font-medium">ស្កេនក្នុងរយៈពេលអនុគ្រោះ</p>
            </div>
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shadow-xs">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Card 3: មកយឺត (Mode B) -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-rose-500 uppercase tracking-wider">មកយឺត (Mode B)</p>
                <h3 class="text-2xl font-extrabold text-rose-600 mt-1 font-mono">{{ $lateCount }} <span class="text-xs font-normal text-slate-400">នាក់</span></h3>
                <p class="text-[11px] text-rose-500 mt-1 font-medium">ស្កេនលើស Grace Period 30mn</p>
            </div>
            <div class="w-12 h-12 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center shadow-xs">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Card 4: មិនទាន់ស្កេន / អវត្តមាន -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">មិនទាន់ស្កេន</p>
                <h3 class="text-2xl font-extrabold text-amber-600 mt-1 font-mono">{{ $incompleteOrAbsentCount }} <span class="text-xs font-normal text-slate-400">នាក់</span></h3>
                <p class="text-[11px] text-amber-600 mt-1 font-medium">គ្មានកំណត់ត្រាស្កេន</p>
            </div>
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center shadow-xs">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                    </path>
                </svg>
            </div>
        </div>

    </div>

    <!-- Advanced Filter & Search Bar -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs">
        <form method="GET" action="{{ route('admin.attendance.dashboard') }}"
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3.5 text-xs font-medium">
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">កាលបរិច្ឆេទ</label>
                <input type="date" name="date" value="{{ $selectedDate }}"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">ដេប៉ាតឺម៉ង់</label>
                <select name="department_id"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- ទាំងអស់ --</option>
                    @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>
                        {{ $dept->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">ប្រភេទការងារ</label>
                <select name="employment_type"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- ទាំងអស់ --</option>
                    <option value="FULL_TIME" {{ $employmentType === 'FULL_TIME' ? 'selected' : '' }}>🔵 ពេញម៉ោង</option>
                    <option value="PART_TIME" {{ $employmentType === 'PART_TIME' ? 'selected' : '' }}>🟡 ក្រៅម៉ោង</option>
                    <option value="INTERN" {{ $employmentType === 'INTERN' ? 'selected' : '' }}>🟢 កម្មសិក្សា</option>
                </select>
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">ស្ថានភាព</label>
                <select name="status"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- ទាំងអស់ --</option>
                    <option value="ON_TIME" {{ $statusFilter == 'ON_TIME' ? 'selected' : '' }}>មកទាន់ពេល</option>
                    <option value="LATE" {{ $statusFilter == 'LATE' ? 'selected' : '' }}>មកយឺត</option>
                    <option value="INCOMPLETE" {{ $statusFilter == 'INCOMPLETE' ? 'selected' : '' }}>មិនពេញលេញ</option>
                    <option value="EXCUSED" {{ $statusFilter == 'EXCUSED' ? 'selected' : '' }}>សុំច្បាប់</option>
                    <option value="ABSENT" {{ $statusFilter == 'ABSENT' ? 'selected' : '' }}>មិនទាន់ស្កេន</option>
                </select>
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">ស្វែងរក</label>
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="ឈ្មោះ ឬកូដបុគ្គលិក..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit"
                    class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center space-x-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>ច្រោះទិន្នន័យ</span>
                </button>
                <a href="{{ route('admin.attendance.dashboard') }}"
                    class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition" title="សម្អាត Filter">
                    សម្អាត
                </a>
            </div>
        </form>
    </div>

    <!-- Attendance Real-Time Data Table -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-sm sm:text-base font-bold text-slate-900">
                    បញ្ជីវត្តមានប្រចាំថ្ងៃ {{ date('d/m/Y', strtotime($selectedDate)) }}
                </h3>
                <p class="text-xs text-slate-400">បង្ហាញព័ត៌មានលម្អិតនៃវេនព្រឹក និងវេនរសៀល</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-xl w-fit">
                សរុប {{ $recordsData->count() }} នាក់
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs uppercase tracking-wider font-bold">
                        <th class="p-4">បុគ្គលិក</th>
                        <th class="p-4">ដេប៉ាតឺម៉ង់</th>
                        <th class="p-4 text-center">វេនព្រឹក (08:00 - 12:00)</th>
                        <th class="p-4 text-center">វេនរសៀល (14:00 - 18:00)</th>
                        <th class="p-4 text-center">នាទីយឺតសរុប</th>
                        <th class="p-4 text-center">ស្ថានភាព</th>
                        <th class="p-4 text-right">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recordsData as $item)
                    <tr class="hover:bg-slate-50/80 transition">
                        <!-- Staff Info Column with Avatar Initials & Employment Badge -->
                        <td class="p-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs flex-shrink-0">
                                    {{ mb_substr($item->staff->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800">{{ $item->staff->name }}</div>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <span class="text-[11px] text-slate-400 font-mono">{{ $item->staff->employee_code }}</span>
                                        @if($item->staff->employment_type === 'FULL_TIME')
                                            <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200">ពេញម៉ោង</span>
                                        @elseif($item->staff->employment_type === 'PART_TIME')
                                            <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200">ក្រៅម៉ោង</span>
                                        @elseif($item->staff->employment_type === 'INTERN')
                                            <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">កម្មសិក្សា</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Department -->
                        <td class="p-4 text-slate-600 text-xs">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 font-medium text-slate-700">
                                {{ $item->staff->department?->name ?? 'មិនទាន់កំណត់' }}
                            </span>
                        </td>

                        <!-- វេនព្រឹក -->
                        <td class="p-4 text-center">
                            @if (!$item->has_morning_schedule)
                                <span class="inline-block text-[10px] text-slate-400 font-medium px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200">
                                    N/A (ក្រៅកាលវិភាគ)
                                </span>
                            @elseif ($item->morning)
                                <div class="text-xs font-mono font-medium">
                                    <span class="text-emerald-700 font-bold">{{ $item->morning->check_in_time ? substr($item->morning->check_in_time, 0, 5) : '--:--' }}</span>
                                    <span class="text-slate-300 mx-1">→</span>
                                    <span class="text-slate-700">{{ $item->morning->check_out_time ? substr($item->morning->check_out_time, 0, 5) : '--:--' }}</span>
                                </div>
                                @if ($item->morning->late_minutes > 0)
                                <span class="inline-block mt-1 text-[10px] text-rose-600 font-bold bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200">
                                    យឺត {{ $item->morning->late_minutes }}mn
                                </span>
                                @endif
                            @else
                                <span class="text-xs text-slate-300 font-mono">--:--</span>
                            @endif
                        </td>

                        <!-- វេនរសៀល -->
                        <td class="p-4 text-center">
                            @if (!$item->has_afternoon_schedule)
                                <span class="inline-block text-[10px] text-slate-400 font-medium px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200">
                                    N/A (ក្រៅកាលវិភាគ)
                                </span>
                            @elseif ($item->afternoon)
                                <div class="text-xs font-mono font-medium">
                                    <span class="text-emerald-700 font-bold">{{ $item->afternoon->check_in_time ? substr($item->afternoon->check_in_time, 0, 5) : '--:--' }}</span>
                                    <span class="text-slate-300 mx-1">→</span>
                                    <span class="text-slate-700">{{ $item->afternoon->check_out_time ? substr($item->afternoon->check_out_time, 0, 5) : '--:--' }}</span>
                                </div>
                                @if ($item->afternoon->late_minutes > 0)
                                <span class="inline-block mt-1 text-[10px] text-rose-600 font-bold bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200">
                                    យឺត {{ $item->afternoon->late_minutes }}mn
                                </span>
                                @endif
                            @else
                                <span class="text-xs text-slate-300 font-mono">--:--</span>
                            @endif
                        </td>

                        <!-- នាទីយឺតសរុប -->
                        <td class="p-4 text-center font-mono">
                            @if ($item->total_late > 0)
                            <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-rose-50 text-rose-600 border border-rose-200">
                                {{ $item->total_late }} នាទី
                            </span>
                            @else
                            <span class="text-slate-400 font-medium">0</span>
                            @endif
                        </td>

                        <!-- ស្ថានភាព Status Badges -->
                        <td class="p-4 text-center">
                            @if ($item->status === 'ON_TIME')
                            <span class="px-3 py-1 text-xs rounded-full font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                ✓ មកទាន់ពេល
                            </span>
                            @elseif($item->status === 'LATE')
                            <span class="px-3 py-1 text-xs rounded-full font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                ⚠ មកយឺត
                            </span>
                            @elseif($item->status === 'INCOMPLETE')
                            <span class="px-3 py-1 text-xs rounded-full font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                ⚡ មិនពេញលេញ
                            </span>
                            @elseif($item->status === 'EXCUSED')
                            <span class="px-3 py-1 text-xs rounded-full font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                📋 សុំច្បាប់
                            </span>
                            @elseif($item->status === 'ABSENT')
                            <span class="px-3 py-1 text-xs rounded-full font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                ✕ អវត្តមាន
                            </span>
                            @else
                            <span class="px-3 py-1 text-xs rounded-full font-medium bg-slate-100 text-slate-500 border border-slate-200">
                                មិនទាន់ស្កេន
                            </span>
                            @endif
                        </td>

                        <!-- Action Button: Manual Adjustment -->
                        <td class="p-4 text-right">
                            <button type="button"
                                onclick="openAdjustModal({{ $item->staff->id }}, {{ Js::from($item->staff->name) }}, {{ Js::from($selectedDate) }})"
                                class="px-3 py-1.5 text-xs font-bold text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 rounded-xl transition">
                                កែសម្រួល
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-slate-400">
                            <svg class="w-12 h-12 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-sm font-medium">មិនមានទិន្នន័យវត្តមានសម្រាប់កាលបរិច្ឆេទនេះឡើយ។</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- =========================================================================== -->
<!-- EXPORT FILTER MODAL -->
<!-- =========================================================================== -->
<div id="exportModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 animate-scaleUp space-y-4">
        <div class="flex justify-between items-center pb-3 border-b border-slate-100">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                    📊
                </div>
                <h3 class="text-base font-bold text-slate-900">ទាញយករបាយការណ៍វត្តមាន</h3>
            </div>
            <button onclick="document.getElementById('exportModal').classList.add('hidden')"
                class="text-slate-400 hover:text-slate-600 p-1">
                ✕
            </button>
        </div>

        <form method="GET" action="{{ route('admin.attendance.export') }}" class="space-y-4 text-xs">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">ចាប់ពីថ្ងៃទី *</label>
                <input type="date" name="start_date"
                    value="{{ now('Asia/Phnom_Penh')->startOfMonth()->toDateString() }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-500 bg-slate-50 font-medium">
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">ដល់ថ្ងៃទី *</label>
                <input type="date" name="end_date" value="{{ now('Asia/Phnom_Penh')->toDateString() }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-500 bg-slate-50 font-medium">
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">ដេប៉ាតឺម៉ង់</label>
                <select name="department_id"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-500 bg-slate-50 font-medium">
                    <option value="">-- គ្រប់ដេប៉ាតឺម៉ង់ទាំងអស់ --</option>
                    @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">ប្រភេទការងារ</label>
                <select name="employment_type"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-500 bg-slate-50 font-medium">
                    <option value="">-- ទាំងអស់ --</option>
                    <option value="FULL_TIME">🔵 ពេញម៉ោង (Full-Time)</option>
                    <option value="PART_TIME">🟡 ក្រៅម៉ោង (Part-Time)</option>
                    <option value="INTERN">🟢 កម្មសិក្សា (Intern)</option>
                </select>
            </div>

            <div class="pt-2 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('exportModal').classList.add('hidden')"
                    class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition text-center">
                    បោះបង់
                </button>
                <button type="submit"
                    onclick="setTimeout(() => document.getElementById('exportModal').classList.add('hidden'), 500)"
                    class="flex-1 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md transition flex items-center justify-center space-x-1.5 text-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    <span>ទាញយក CSV</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================================== -->
<!-- MANUAL ADJUSTMENT MODAL -->
<!-- =========================================================================== -->
<div id="adjustModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 animate-scaleUp space-y-4">
        <div class="flex justify-between items-center pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">កែសម្រួលវត្តមានដោយដៃ</h3>
                <p id="modalStaffInfo" class="text-xs text-blue-600 font-medium mt-0.5">បុគ្គលិក: --</p>
            </div>
            <button type="button" onclick="closeAdjustModal()" class="text-slate-400 hover:text-slate-600 p-1">
                ✕
            </button>
        </div>

        <form method="POST" action="{{ route('admin.attendance.adjust') }}" class="space-y-4 text-xs">
            @csrf
            <input type="hidden" name="user_id" id="modalUserId">
            <input type="hidden" name="attendance_date" id="modalDate">

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">វេនការងារ *</label>
                    <select name="session_type" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 font-medium">
                        <option value="MORNING">វេនព្រឹក (Morning)</option>
                        <option value="AFTERNOON">វេនរសៀល (Afternoon)</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">ស្ថានភាពវេន *</label>
                    <select name="session_status" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 font-medium">
                        <option value="ON_TIME">មកទាន់ពេល (On Time)</option>
                        <option value="LATE">មកយឺត (Late)</option>
                        <option value="INCOMPLETE">មិនពេញលេញ (Incomplete)</option>
                        <option value="EXCUSED">សុំច្បាប់ (Excused)</option>
                        <option value="ABSENT">អវត្តមាន (Absent)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">ម៉ោងចូល</label>
                    <input type="time" name="check_in_time"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">ម៉ោងចេញ</label>
                    <input type="time" name="check_out_time"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">នាទីយឺត</label>
                    <input type="number" name="late_minutes" value="0" min="0"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 font-mono">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">មូលហេតុនៃការកែសម្រួល *</label>
                <textarea name="reason" rows="2.5" required
                    placeholder="ឧទាហរណ៍៖ បុគ្គលិកភ្លេចស្កេន ឬបានស្នើសុំច្បាប់តាមទូរស័ព្ទ..."
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50"></textarea>
                <p class="text-[11px] text-slate-400 mt-1">រាល់ការកែប្រែនឹងត្រូវកត់ត្រាចូលក្នុង Audit Log ជាមួយអត្តសញ្ញាណអ្នកកែសម្រួល។</p>
            </div>

            <div class="pt-2 flex justify-end space-x-2">
                <button type="button" onclick="closeAdjustModal()"
                    class="flex-1 py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition text-center">
                    បោះបង់
                </button>
                <button type="submit"
                    class="flex-1 py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md transition text-center">
                    រក្សាទុកការកែប្រែ
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAdjustModal(userId, staffName, date) {
        document.getElementById('modalUserId').value = userId;
        document.getElementById('modalDate').value = date;
        document.getElementById('modalStaffInfo').innerText = `បុគ្គលិក: ${staffName} | កាលបរិច្ឆេទ: ${date}`;
        document.getElementById('adjustModal').classList.remove('hidden');
    }

    function closeAdjustModal() {
        document.getElementById('adjustModal').classList.add('hidden');
    }

    function closeExportModal() {
        document.getElementById('exportModal').classList.add('hidden');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAdjustModal();
            closeExportModal();
        }
    });

    document.getElementById('exportModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeExportModal();
        }
    });

    document.getElementById('adjustModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeAdjustModal();
        }
    });
</script>

@endsection
