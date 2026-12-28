<div id="tabContentHistory" class="tab-content hidden space-y-5">
    <!-- Month Filter -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-sm sm:text-base font-bold text-slate-900">ប្រវត្តិប្រចាំខែ</h3>
            <p class="text-xs text-slate-400">ជ្រើសរើសខែមើលវត្តមាន</p>
        </div>
        <input type="month" value="{{ $selectedMonth }}" onchange="location.href='?month='+this.value+'&tab=history'"
            class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
    </div>

    <!-- History List -->
    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-xs space-y-3">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-xs sm:text-sm font-bold text-slate-800">
                កំណត់ត្រាក្នុងខែ {{ date('m/Y', strtotime($selectedMonth.'-01')) }}
            </h3>
            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600">
                {{ $historyRecords->count() }} ថ្ងៃ
            </span>
        </div>

        <div class="space-y-2.5">
            @forelse($historyRecords as $record)
                @php
                    $histMorning = $record->sessions->where('session_type', 'MORNING')->first();
                    $histAfternoon = $record->sessions->where('session_type', 'AFTERNOON')->first();
                @endphp
                <div class="p-4 bg-slate-50/70 rounded-2xl border border-slate-200/70 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-slate-900 font-mono">{{ $record->attendance_date->format('d/m/Y') }}</span>
                        @if ($record->overall_status === 'PRESENT')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">● មកទាន់ពេល</span>
                        @elseif ($record->overall_status === 'LATE')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 whitespace-nowrap">● យឺត ({{ $record->total_late_minutes }} នាទី)</span>
                        @elseif ($record->overall_status === 'EXCUSED')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200 whitespace-nowrap">● ច្បាប់អនុញ្ញាត</span>
                        @elseif ($record->overall_status === 'ABSENT')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 whitespace-nowrap">● អវត្តមាន</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap">● មិនទាន់ពេញលេញ</span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 {{ ($hasMorningSession && $hasAfternoonSession) ? 'sm:grid-cols-2' : '' }} gap-2 text-[11px] pt-2 border-t border-slate-200/60">
                        @if($hasMorningSession)
                            <div class="flex items-center justify-between bg-white px-3 py-2 rounded-xl border border-slate-100">
                                <span class="text-slate-400">វេនព្រឹក</span>
                                <span class="font-mono font-semibold text-slate-800">{{ $formatTime($histMorning?->check_in_time) }} – {{ $formatTime($histMorning?->check_out_time) }}</span>
                            </div>
                        @endif
                        @if($hasAfternoonSession)
                            <div class="flex items-center justify-between bg-white px-3 py-2 rounded-xl border border-slate-100">
                                <span class="text-slate-400">វេនរសៀល</span>
                                <span class="font-mono font-semibold text-slate-800">{{ $formatTime($histAfternoon?->check_in_time) }} – {{ $formatTime($histAfternoon?->check_out_time) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-200 py-12 text-center text-slate-400 text-xs">
                    មិនទាន់មានកំណត់ត្រាវត្តមានក្នុងខែនេះនៅឡើយទេ។
                </div>
            @endforelse
        </div>
    </div>
</div>
