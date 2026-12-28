<div id="tabContentReport" class="tab-content hidden space-y-5">
    @php
        $reportTotal = $historyRecords->count();
        $reportOnTime = $historyRecords->where('overall_status', 'PRESENT')->count();
        $reportLateMinutes = (int) $historyRecords->sum('total_late_minutes');
        $reportRate = $reportTotal > 0 ? round(($reportOnTime / $reportTotal) * 100) : 100;
    @endphp

    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-sm sm:text-base font-bold text-slate-900">របាយការណ៍វត្តមានផ្ទាល់ខ្លួន</h3>
            <p class="text-xs text-slate-400">សង្ខេប និងទាញយក CSV ប្រចាំខែ {{ date('m/Y', strtotime($selectedMonth.'-01')) }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <input type="month" value="{{ $selectedMonth }}"
                onchange="location.href='?month='+this.value+'&tab=report'"
                class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
            <a href="{{ route('staff.report.export', ['month' => $selectedMonth]) }}"
                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-emerald-600 text-white text-xs font-bold shadow-sm transition hover:opacity-95 active:scale-[0.98]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>ទាញយក CSV</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-3">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/90 text-center shadow-xs">
            <span class="block text-lg sm:text-2xl font-extrabold font-mono text-emerald-600">{{ $reportRate }}%</span>
            <span class="text-[11px] text-slate-500">អត្រាទាន់ពេល</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/90 text-center shadow-xs">
            <span class="block text-lg sm:text-2xl font-extrabold font-mono text-blue-600">{{ $reportTotal }}</span>
            <span class="text-[11px] text-slate-500">ថ្ងៃសរុប</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/90 text-center shadow-xs">
            <span class="block text-lg sm:text-2xl font-extrabold font-mono text-amber-600">{{ $reportLateMinutes }}</span>
            <span class="text-[11px] text-slate-500">នាទីយឺត</span>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-[11px] uppercase tracking-wider font-bold">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">កាលបរិច្ឆេទ</th>
                        @if($hasMorningSession)
                            <th class="px-4 py-3 whitespace-nowrap">ព្រឹក</th>
                        @endif
                        @if($hasAfternoonSession)
                            <th class="px-4 py-3 whitespace-nowrap">រសៀល</th>
                        @endif
                        <th class="px-4 py-3 text-center whitespace-nowrap">យឺត</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">ស្ថានភាព</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($historyRecords as $record)
                        @php
                            $reportMorning = $record->sessions->where('session_type', 'MORNING')->first();
                            $reportAfternoon = $record->sessions->where('session_type', 'AFTERNOON')->first();
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-4 py-3 font-mono font-bold text-slate-800 whitespace-nowrap">{{ $record->attendance_date->format('d/m/Y') }}</td>
                            @if($hasMorningSession)
                                <td class="px-4 py-3 font-mono text-slate-600 whitespace-nowrap">{{ $formatTime($reportMorning?->check_in_time) }} - {{ $formatTime($reportMorning?->check_out_time) }}</td>
                            @endif
                            @if($hasAfternoonSession)
                                <td class="px-4 py-3 font-mono text-slate-600 whitespace-nowrap">{{ $formatTime($reportAfternoon?->check_in_time) }} - {{ $formatTime($reportAfternoon?->check_out_time) }}</td>
                            @endif
                            <td class="px-4 py-3 text-center font-mono font-semibold text-amber-600 whitespace-nowrap">{{ $record->total_late_minutes }}m</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if($record->overall_status === 'LATE')
                                    <span class="px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 font-bold text-[10px]">យឺត</span>
                                @elseif($record->overall_status === 'EXCUSED')
                                    <span class="px-2.5 py-0.5 rounded-full bg-sky-50 border border-sky-200 text-sky-700 font-bold text-[10px]">មានច្បាប់</span>
                                @elseif($record->overall_status === 'ABSENT')
                                    <span class="px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 font-bold text-[10px]">អវត្តមាន</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold text-[10px]">ទាន់ពេល</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 3 + ($hasMorningSession ? 1 : 0) + ($hasAfternoonSession ? 1 : 0) }}" class="px-4 py-10 text-center text-slate-400">
                                មិនមានទិន្នន័យសម្រាប់ខែដែលបានជ្រើសរើសទេ។
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
