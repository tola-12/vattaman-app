@extends('layouts.admin')

@section('title', 'ស្ថិតិ & របាយការណ៍')

@section('content')
<div class="space-y-6">
    <!-- Header with Month Selector & Export Action -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">ស្ថិតិ & របាយការណ៍វត្តមាន (Analytics & Reports)</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">ទិន្នន័យវិភាគវត្តមានបុគ្គលិក អត្រាមកទាន់ពេល និងកម្រិតវិន័យតាមដេប៉ាតឺម៉ង់</p>
        </div>
        
        <div class="flex items-center space-x-3 w-full sm:w-auto">
            <!-- Month Picker -->
            <form method="GET" action="{{ route('admin.analytics.index') }}" class="flex items-center space-x-2">
                <input type="month" name="month" value="{{ $selectedMonth }}" onchange="this.form.submit()"
                    class="px-3.5 py-2 rounded-2xl border border-slate-200 text-xs font-bold text-slate-800 bg-white shadow-xs focus:ring-2 focus:ring-blue-500">
            </form>

            <!-- Export Attendance CSV -->
            <a href="{{ route('admin.attendance.export', ['month' => $selectedMonth]) }}"
                class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl text-xs sm:text-sm shadow-md shadow-emerald-500/20 transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span>ទាញយក CSV</span>
            </a>

            <!-- Print Timesheet A4 -->
            <a href="{{ route('admin.attendance.print', ['month' => $selectedMonth]) }}" target="_blank"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl text-xs sm:text-sm shadow-md shadow-blue-500/20 transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                <span>🖨️ បោះពុម្ពតារាង A4</span>
            </a>
        </div>
    </div>

    <!-- Monthly Overview KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- On-Time Rate Card -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">អត្រាមកទាន់ពេល</span>
                <span class="p-2 rounded-xl bg-emerald-50 text-emerald-600 text-xs font-bold">🎯 On-Time</span>
            </div>
            <div class="flex items-baseline space-x-2">
                <span class="text-3xl font-black text-emerald-600">{{ $onTimeRate }}%</span>
                <span class="text-xs text-slate-500 font-semibold">{{ $onTimeCount }} លើក</span>
            </div>
            <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden mt-1">
                <div class="bg-emerald-500 h-2 rounded-full transition-all duration-500" style="width: {{ $onTimeRate }}%"></div>
            </div>
        </div>

        <!-- Late Rate & Late Minutes -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">អត្រាមកយឺត</span>
                <span class="p-2 rounded-xl bg-amber-50 text-amber-600 text-xs font-bold">⚠️ Late</span>
            </div>
            <div class="flex items-baseline space-x-2">
                <span class="text-3xl font-black text-amber-600">{{ $lateRate }}%</span>
                <span class="text-xs text-slate-500 font-semibold">{{ $lateCount }} លើក</span>
            </div>
            <div class="text-[11px] font-bold text-rose-500 pt-0.5">
                សរុបយឺត៖ {{ number_format($totalLateMinutes) }} នាទី
            </div>
        </div>

        <!-- Total Records -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">កំណត់ត្រាវត្តមានសរុប</span>
                <span class="p-2 rounded-xl bg-blue-50 text-blue-600 text-xs font-bold">📊 Records</span>
            </div>
            <div class="flex items-baseline space-x-2">
                <span class="text-3xl font-black text-slate-900">{{ number_format($totalRecords) }}</span>
                <span class="text-xs text-slate-500 font-semibold">កំណត់ត្រាក្នុងខែ</span>
            </div>
            <div class="text-[11px] text-slate-400 font-medium pt-0.5">
                ខែ {{ \Carbon\Carbon::parse($selectedMonth.'-01')->format('m / Y') }}
            </div>
        </div>

        <!-- Leave & Absences -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">ច្បាប់ & អវត្តមាន</span>
                <span class="p-2 rounded-xl bg-purple-50 text-purple-600 text-xs font-bold">📝 Leave</span>
            </div>
            <div class="flex items-baseline space-x-3">
                <div>
                    <span class="text-2xl font-black text-purple-600">{{ $leaveCount }}</span>
                    <span class="text-[10px] text-slate-400 font-bold block">សុំច្បាប់</span>
                </div>
                <div class="border-l border-slate-200 pl-3">
                    <span class="text-2xl font-black text-rose-600">{{ $absentCount }}</span>
                    <span class="text-[10px] text-slate-400 font-bold block">អវត្តមាន</span>
                </div>
            </div>
            <div class="text-[11px] text-slate-400 font-medium pt-0.5">
                គិតត្រឹមថ្ងៃនេះ
            </div>
        </div>
    </div>

    <!-- Leaderboards: Top Punctual vs Top Late Staff -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top 5 Punctual Staff -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center space-x-2.5">
                    <span class="text-xl">🌟</span>
                    <div>
                        <h2 class="font-bold text-slate-900 text-sm">បុគ្គលិកឆ្នើមមកទាន់ពេលច្រើនបំផុត</h2>
                        <p class="text-[11px] text-slate-400">គិតតាមចំនួនថ្ងៃដែលមកទាន់ពេលក្នុងខែនេះ</p>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">Top 5</span>
            </div>

            <div class="space-y-3">
                @forelse($topPunctualStaff as $index => $item)
                    <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50/80 hover:bg-slate-100/80 transition">
                        <div class="flex items-center space-x-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center font-black text-xs {{ $loop->first ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-600' }}">
                                {{ $loop->iteration }}
                            </span>
                            <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-xs">
                                {{ mb_substr($item->staff->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="font-bold text-slate-800 text-xs sm:text-sm">{{ $item->staff->name }}</div>
                                <div class="text-[10px] text-slate-400 font-medium">
                                    {{ $item->staff->department?->name ?? 'មិនទាន់កំណត់' }}
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-800">
                                {{ $item->on_time_days }} ថ្ងៃ
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400 text-xs">
                        មិនទាន់មានទិន្នន័យវត្តមានសម្រាប់ខែនេះនៅឡើយទេ។
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Top 5 Late Staff -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center space-x-2.5">
                    <span class="text-xl">⚠️</span>
                    <div>
                        <h2 class="font-bold text-slate-900 text-sm">បុគ្គលិកដែលមានចំនួននាទីយឺតច្រើន</h2>
                        <p class="text-[11px] text-slate-400">សម្រាប់រដ្ឋបាលតាមដាន និងជួយណែនាំបន្ថែម</p>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700">Top 5</span>
            </div>

            <div class="space-y-3">
                @forelse($topLateStaff as $item)
                    <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50/80 hover:bg-slate-100/80 transition">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-xl bg-slate-700 text-white font-bold flex items-center justify-center text-xs">
                                {{ mb_substr($item->staff->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="font-bold text-slate-800 text-xs sm:text-sm">{{ $item->staff->name }}</div>
                                <div class="text-[10px] text-slate-400 font-medium">
                                    {{ $item->staff->department?->name ?? 'មិនទាន់កំណត់' }} ({{ $item->late_days }} លើក)
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-800">
                                {{ $item->total_late_minutes }} នាទី
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-emerald-600 text-xs font-semibold">
                        🎉 អស្ចារ្យណាស់! មិនមានបុគ្គលិកណាម្នាក់មកយឺតក្នុងខែនេះឡើយ។
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Department Performance Breakdown Table -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
            <h2 class="text-xs sm:text-sm font-bold text-slate-800">
                ស្ថិតិវត្តមានតាមដេប៉ាតឺម៉ង់ (Department Attendance Breakdown)
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs uppercase tracking-wider font-bold">
                        <th class="p-4">ដេប៉ាតឺម៉ង់</th>
                        <th class="p-4 text-center">បុគ្គលិកសកម្ម</th>
                        <th class="p-4 text-center">កំណត់ត្រាវត្តមាន</th>
                        <th class="p-4 text-center">មកទាន់ពេល</th>
                        <th class="p-4">អត្រាមកទាន់ពេល</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($departmentStats as $dept)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-4">
                                <div class="font-bold text-slate-800 text-sm">{{ $dept->name }}</div>
                                <div class="text-[10px] font-mono text-slate-400">{{ $dept->code }}</div>
                            </td>
                            <td class="p-4 text-center font-bold text-slate-700">
                                {{ $dept->staff_count }} នាក់
                            </td>
                            <td class="p-4 text-center font-bold text-slate-700">
                                {{ $dept->attendance_records }} លើក
                            </td>
                            <td class="p-4 text-center font-bold text-emerald-600">
                                {{ $dept->on_time_count }} លើក
                            </td>
                            <td class="p-4">
                                <div class="flex items-center space-x-3 max-w-xs">
                                    <div class="flex-1 bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                        <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $dept->rate }}%"></div>
                                    </div>
                                    <span class="text-xs font-black text-slate-800">{{ $dept->rate }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400 text-xs">
                                មិនទាន់មានដេប៉ាតឺម៉ង់នៅក្នុងប្រព័ន្ធនៅឡើយទេ។
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

