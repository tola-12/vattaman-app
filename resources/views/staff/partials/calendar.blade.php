<div id="tabContentCalendar" class="tab-content hidden space-y-5">
    <!-- Calendar Header -->
    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900">ប្រតិទិនការងារ (Calendar)</h2>
            <p class="text-xs text-slate-500 mt-0.5">ពិនិត្យវត្តមាន ច្បាប់ឈប់សម្រាក និងកិច្ចការប្រចាំខែ</p>
        </div>

        <div class="flex items-center gap-2">
            <label for="calendarMonthInput" class="text-xs font-semibold text-slate-600">ខែ៖</label>
            <input id="calendarMonthInput" type="month" value="{{ $selectedMonth }}"
                onchange="location.href='?month='+this.value+'&tab=calendar'"
                class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
        </div>
    </div>

    <!-- Calendar Grid Card -->
    <div class="bg-white rounded-3xl p-4 sm:p-6 border border-slate-200/90 shadow-xs space-y-4">
        <!-- Weekday Headers -->
        <div class="grid grid-cols-7 gap-1 sm:gap-2 text-center text-[11px] sm:text-xs font-bold text-slate-500 py-2 border-b border-slate-100">
            <div>ចន្ទ</div>
            <div>អង្គារ</div>
            <div>ពុធ</div>
            <div>ព្រហ</div>
            <div>សុក្រ</div>
            <div class="text-indigo-600">សៅរ៍</div>
            <div class="text-rose-600">អាទិត្យ</div>
        </div>

        <!-- Day Cells -->
        <div class="grid grid-cols-7 gap-1 sm:gap-2 text-xs">
            @for($i = 1; $i < $startDayOfWeek; $i++)
                <div class="aspect-square sm:aspect-auto sm:min-h-[88px] rounded-2xl bg-slate-50/40 border border-dashed border-slate-100 opacity-50"></div>
            @endfor

            @foreach($calendarDays as $cDay)
                @php
                    $isSun = $cDay['day_of_week'] === 7;
                    $dotColor = match (true) {
                        (bool) $cDay['holiday'] => 'bg-purple-500',
                        $cDay['status'] === 'PRESENT' => 'bg-emerald-500',
                        $cDay['status'] === 'LATE' => 'bg-rose-500',
                        $cDay['status'] === 'EXCUSED' => 'bg-sky-500',
                        $cDay['status'] === 'ABSENT' => 'bg-amber-500',
                        default => null,
                    };
                @endphp
                <div class="aspect-square sm:aspect-auto sm:min-h-[88px] p-1.5 sm:p-2.5 rounded-2xl border flex flex-col justify-between transition
                    {{ $cDay['is_today'] ? 'border-blue-500 bg-blue-50/50 ring-2 ring-blue-500/20' : 'border-slate-200/80 bg-white hover:border-blue-300' }}"
                    title="{{ $cDay['holiday'] ?: ($cDay['status'] ?? $cDay['date']) }}">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-xs sm:text-sm font-bold {{ $cDay['is_today'] ? 'text-blue-700' : ($isSun ? 'text-rose-600' : 'text-slate-700') }}">
                            {{ $cDay['day'] }}
                        </span>
                        @if($cDay['is_today'])
                            <span class="hidden sm:inline-block rounded bg-blue-600 px-1.5 py-0.5 text-[9px] font-bold text-white">ថ្ងៃនេះ</span>
                        @endif
                    </div>

                    <!-- Mobile: clean dot indicator (never overflows!) -->
                    <div class="flex items-center justify-center gap-1 sm:hidden">
                        @if($dotColor)
                            <span class="h-2 w-2 rounded-full {{ $dotColor }}"></span>
                        @endif
                        @if($cDay['tasks_count'] > 0)
                            <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                        @endif
                    </div>

                    <!-- Desktop: full status pill -->
                    <div class="hidden sm:block mt-1 space-y-1">
                        @if($cDay['holiday'])
                            <span class="block truncate rounded-md border border-purple-200 bg-purple-50 px-1.5 py-0.5 text-[10px] font-semibold text-purple-700" title="{{ $cDay['holiday'] }}">
                                🎉 {{ $cDay['holiday'] }}
                            </span>
                        @elseif($cDay['status'] === 'PRESENT')
                            <span class="block truncate rounded-md border border-emerald-200 bg-emerald-50 px-1.5 py-0.5 text-[10px] font-semibold text-emerald-700">
                                ● មកទាន់ពេល
                            </span>
                        @elseif($cDay['status'] === 'LATE')
                            <span class="block truncate rounded-md border border-rose-200 bg-rose-50 px-1.5 py-0.5 text-[10px] font-semibold text-rose-700">
                                ● យឺត ({{ $cDay['record']?->total_late_minutes }}mn)
                            </span>
                        @elseif($cDay['status'] === 'EXCUSED')
                            <span class="block truncate rounded-md border border-sky-200 bg-sky-50 px-1.5 py-0.5 text-[10px] font-semibold text-sky-700">
                                ● ច្បាប់អនុញ្ញាត
                            </span>
                        @elseif($cDay['status'] === 'ABSENT')
                            <span class="block truncate rounded-md border border-amber-200 bg-amber-50 px-1.5 py-0.5 text-[10px] font-semibold text-amber-700">
                                ● អវត្តមាន
                            </span>
                        @endif

                        @if($cDay['tasks_count'] > 0)
                            <span class="inline-flex items-center gap-1 text-[9px] font-semibold text-indigo-600">
                                <span>📝</span>
                                <span>{{ $cDay['tasks_count'] }} កិច្ចការ</span>
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Legend -->
        <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-center gap-3 sm:gap-5 text-[11px] sm:text-xs text-slate-600">
            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>មកទាន់ពេល</span>
            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>មកយឺត</span>
            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-sky-500"></span>មានច្បាប់</span>
            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>អវត្តមាន</span>
            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-purple-500"></span>បុណ្យជាតិ</span>
        </div>
    </div>
</div>
