<div id="tabContentOverview" class="tab-content space-y-5 sm:space-y-6">
    @php
        $nextActionLabel = 'ស្កេនឥឡូវនេះ';
        $nextActionHint = 'ចាប់ផ្តើមកត់ត្រាវត្តមានថ្ងៃនេះដោយចុចប៊ូតុងស្កេន';

        if ($hasMorningSession && (! $morningSession || ! $morningSession->check_in_time)) {
            $nextActionLabel = 'ស្កេនចូលព្រឹក';
            $nextActionHint = 'មិនទាន់បានស្កេនចូលវេនព្រឹកនៅឡើយទេ';
        } elseif ($hasMorningSession && $morningSession->check_in_time && ! $morningSession->check_out_time) {
            $nextActionLabel = 'ស្កេនចេញព្រឹក';
            $nextActionHint = 'បានចូលព្រឹកម៉ោង '.$formatTime($morningSession->check_in_time).' — កុំភ្លេចស្កេនចេញ';
        } elseif ($hasAfternoonSession && (! $afternoonSession || ! $afternoonSession->check_in_time)) {
            $nextActionLabel = 'ស្កេនចូលរសៀល';
            $nextActionHint = 'រួចរាល់សម្រាប់ស្កេនចូលវេនរសៀល';
        } elseif ($hasAfternoonSession && $afternoonSession->check_in_time && ! $afternoonSession->check_out_time) {
            $nextActionLabel = 'ស្កេនចេញរសៀល';
            $nextActionHint = 'បានចូលរសៀលម៉ោង '.$formatTime($afternoonSession->check_in_time).' — កុំភ្លេចស្កេនចេញ';
        } elseif ($todayRecord && in_array($todayRecord->overall_status, ['PRESENT', 'LATE'], true)) {
            $nextActionLabel = 'មើលប្រវត្តិ';
            $nextActionHint = 'អ្នកបានបញ្ចប់ការស្កេនវត្តមានថ្ងៃនេះរួចរាល់ហើយ!';
        }
        $isTodayComplete = $todayRecord && in_array($todayRecord->overall_status, ['PRESENT', 'LATE'], true)
            && (! $hasMorningSession || ($morningSession?->check_in_time && $morningSession?->check_out_time))
            && (! $hasAfternoonSession || ($afternoonSession?->check_in_time && $afternoonSession?->check_out_time));
    @endphp

    <!-- Hero Status & Primary Scan Card -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-700 via-blue-600 to-emerald-600 p-5 sm:p-7 text-white shadow-xl shadow-blue-600/15">
        <div class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full bg-white/10 blur-2xl"></div>
        <div class="pointer-events-none absolute -left-8 -bottom-12 h-40 w-40 rounded-full bg-emerald-300/20 blur-2xl"></div>

        <div class="relative z-10 flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
            <div class="space-y-2">
                <div class="inline-flex flex-wrap items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-[11px] font-medium text-blue-50 backdrop-blur-md">
                    <span>🇰🇭 ម៉ោងស្តង់ដារកម្ពុជា (ICT UTC+7)</span>
                    <span class="opacity-50">•</span>
                    <span class="font-bold text-amber-200">{{ $cambodiaTime['current_shift_label'] }}</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                    សួស្តី, {{ auth()->user()->name }} 👋
                </h1>
                <p class="text-xs sm:text-sm text-blue-100 max-w-xl leading-relaxed">
                    {{ $nextActionHint }}
                </p>
            </div>

            <!-- Status + Thumb-Friendly Action -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 rounded-2xl border border-white/20 bg-white/12 p-3.5 sm:p-4 backdrop-blur-md">
                <div class="sm:pr-2">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-blue-100">ស្ថានភាពថ្ងៃនេះ</p>
                    <p class="mt-0.5 text-sm sm:text-base font-bold whitespace-nowrap">
                        @if($todayRecord)
                            @if($todayRecord->overall_status === 'PRESENT')
                                <span class="text-emerald-200">● វត្តមានពេញលេញ</span>
                            @elseif($todayRecord->overall_status === 'LATE')
                                <span class="text-rose-200">● យឺត ({{ $todayRecord->total_late_minutes }} នាទី)</span>
                            @elseif($todayRecord->overall_status === 'EXCUSED')
                                <span class="text-sky-200">● មានច្បាប់អនុញ្ញាត</span>
                            @elseif($todayRecord->overall_status === 'ABSENT')
                                <span class="text-rose-200">● អវត្តមាន</span>
                            @else
                                <span class="text-amber-200">● មិនទាន់បញ្ចប់</span>
                            @endif
                        @else
                            <span class="text-white/90">មិនទាន់មានការស្កេន</span>
                        @endif
                    </p>
                </div>

                @if($isTodayComplete)
                    <button type="button" onclick="switchTab('history')"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-4 py-3 text-xs sm:text-sm font-bold text-emerald-700 shadow-lg transition hover:bg-emerald-50 active:scale-[0.98] whitespace-nowrap">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ $nextActionLabel }}</span>
                    </button>
                @else
                    <button type="button" onclick="openScannerModal()"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-xs sm:text-sm font-bold text-blue-700 shadow-lg transition hover:bg-blue-50 active:scale-[0.98] whitespace-nowrap">
                        <svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                        <span>{{ $nextActionLabel }}</span>
                    </button>
                @endif
            </div>
        </div>
    </section>

    <!-- Main 2-Column Overview Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Today's Shift Cards -->
        <section class="lg:col-span-2 bg-white rounded-3xl border border-slate-200/90 shadow-xs p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm sm:text-base font-bold text-slate-900">កំណត់ត្រាវត្តមានថ្ងៃនេះ</h2>
                        <p class="text-xs text-slate-400">{{ $cambodiaTime['date_formatted'] }}</p>
                    </div>
                </div>
                <span class="rounded-xl bg-slate-100 px-2.5 py-1 font-mono text-xs font-semibold text-slate-600">
                    {{ now('Asia/Phnom_Penh')->format('d/m/Y') }}
                </span>
            </div>

            <div class="grid grid-cols-1 {{ ($hasMorningSession && $hasAfternoonSession) ? 'sm:grid-cols-2' : '' }} gap-4">
                @if($hasMorningSession)
                    @php
                        $mIn = $morningSession?->check_in_time;
                        $mOut = $morningSession?->check_out_time;
                    @endphp
                    <div class="rounded-2xl border p-4 transition {{ $mIn ? 'border-blue-200 bg-blue-50/35' : 'border-slate-200/80 bg-slate-50/60' }}">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-1.5">
                                <span>☀️</span>
                                <span>វេនព្រឹក (08:00 - 12:00)</span>
                            </span>
                            @if($mIn)
                                @if($morningSession->late_minutes > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 whitespace-nowrap">យឺត {{ $morningSession->late_minutes }} នាទី</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 whitespace-nowrap">ទាន់ពេល</span>
                                @endif
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-200/80 text-slate-600 whitespace-nowrap">រង់ចាំ</span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-white border border-slate-200/70 p-3">
                                <span class="block text-[10px] font-semibold text-slate-400">ស្កេនចូល</span>
                                <span class="mt-1 block font-mono text-base font-extrabold {{ $mIn ? 'text-slate-900' : 'text-slate-300' }}">
                                    {{ $formatTime($mIn) }}
                                </span>
                            </div>
                            <div class="rounded-xl bg-white border border-slate-200/70 p-3">
                                <span class="block text-[10px] font-semibold text-slate-400">ស្កេនចេញ</span>
                                <span class="mt-1 block font-mono text-base font-extrabold {{ $mOut ? 'text-slate-900' : 'text-slate-300' }}">
                                    {{ $formatTime($mOut) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endif

                @if($hasAfternoonSession)
                    @php
                        $aIn = $afternoonSession?->check_in_time;
                        $aOut = $afternoonSession?->check_out_time;
                    @endphp
                    <div class="rounded-2xl border p-4 transition {{ $aIn ? 'border-indigo-200 bg-indigo-50/35' : 'border-slate-200/80 bg-slate-50/60' }}">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-1.5">
                                <span>🌤️</span>
                                <span>វេនរសៀល (14:00 - 18:00)</span>
                            </span>
                            @if($aIn)
                                @if($afternoonSession->late_minutes > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 whitespace-nowrap">យឺត {{ $afternoonSession->late_minutes }} នាទី</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 whitespace-nowrap">ទាន់ពេល</span>
                                @endif
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-200/80 text-slate-600 whitespace-nowrap">រង់ចាំ</span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-white border border-slate-200/70 p-3">
                                <span class="block text-[10px] font-semibold text-slate-400">ស្កេនចូល</span>
                                <span class="mt-1 block font-mono text-base font-extrabold {{ $aIn ? 'text-slate-900' : 'text-slate-300' }}">
                                    {{ $formatTime($aIn) }}
                                </span>
                            </div>
                            <div class="rounded-xl bg-white border border-slate-200/70 p-3">
                                <span class="block text-[10px] font-semibold text-slate-400">ស្កេនចេញ</span>
                                <span class="mt-1 block font-mono text-base font-extrabold {{ $aOut ? 'text-slate-900' : 'text-slate-300' }}">
                                    {{ $formatTime($aOut) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 rounded-2xl border border-blue-100 bg-blue-50/60 px-4 py-3 text-xs text-blue-900">
                <div class="flex items-center gap-2">
                    <span class="text-sm">💡</span>
                    <span>រយៈពេលអនុគ្រោះស្កេនយឺតគឺ <strong>៣០ នាទី</strong> (មុន 08:30 / 14:30)។</span>
                </div>
                <button type="button" onclick="openScannerModal()" class="text-blue-700 font-bold hover:underline flex-shrink-0 self-start sm:self-auto">
                    បើកកាមេរ៉ា →
                </button>
            </div>
        </section>

        <!-- Monthly Summary Card -->
        <section class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-slate-900">ស្ថិតិខែ {{ date('m/Y', strtotime($selectedMonth.'-01')) }}</h2>
                    <p class="text-xs text-slate-400">ទិន្នន័យវត្តមានសរុប</p>
                </div>
                <button type="button" onclick="switchTab('history')" class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                    មើលលម្អិត →
                </button>
            </div>

            <div class="grid grid-cols-2 gap-3 text-center">
                <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-3.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">មកទាន់ពេល</p>
                    <p class="mt-1 font-mono text-2xl font-extrabold text-emerald-700">{{ $stats['on_time'] }}</p>
                    <p class="text-[10px] text-slate-500">ថ្ងៃ</p>
                </div>
                <div class="rounded-2xl border border-rose-100 bg-rose-50/70 p-3.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-rose-500">មកយឺត</p>
                    <p class="mt-1 font-mono text-2xl font-extrabold text-rose-700">{{ $stats['late'] }}</p>
                    <p class="text-[10px] text-rose-500">{{ $stats['late_minutes'] }} នាទី</p>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-3.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-sky-600">ច្បាប់អនុម័ត</p>
                    <p class="mt-1 font-mono text-2xl font-extrabold text-sky-700">{{ $stats['leave'] }}</p>
                    <p class="text-[10px] text-slate-500">ថ្ងៃ</p>
                </div>
                <div class="rounded-2xl border border-amber-100 bg-amber-50/70 p-3.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-amber-600">អវត្តមាន</p>
                    <p class="mt-1 font-mono text-2xl font-extrabold text-amber-700">{{ $stats['absent'] }}</p>
                    <p class="text-[10px] text-slate-500">ថ្ងៃ</p>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-3">
                <div class="mb-1.5 flex items-center justify-between text-xs">
                    <span class="font-semibold text-slate-700">វឌ្ឍនភាព To-Do List</span>
                    <span class="font-mono font-bold text-blue-600">{{ $taskStats['completed'] }}/{{ $taskStats['total'] }} ({{ $taskStats['rate'] }}%)</span>
                </div>
                <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-gradient-to-r from-blue-600 to-emerald-500 transition-all duration-500" style="width: {{ $taskStats['rate'] }}%"></div>
                </div>
            </div>
        </section>
    </div>

    <!-- Today's Priority Tasks Snapshot -->
    <section class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-slate-900">កិច្ចការត្រូវធ្វើថ្ងៃនេះ</h2>
                    <p class="text-xs text-slate-400">ផែនការ និងការងារជាអាទិភាព</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="switchTab('tasks')" class="hidden sm:inline-block text-xs font-semibold text-slate-500 hover:text-slate-800 px-2 py-1">
                    មើលទាំងអស់
                </button>
                <button type="button" onclick="switchTab('tasks'); openNewTaskModal('day')"
                    class="rounded-xl bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700 transition hover:bg-blue-100">
                    + បន្ថែម
                </button>
            </div>
        </div>

        <div class="space-y-2">
            @forelse($tasksByTimeframe['day']->take(5) as $task)
                <div data-task-row="{{ $task->id }}"
                    class="flex items-center justify-between gap-3 rounded-2xl border p-3.5 transition {{ $task->isCompleted() ? 'border-slate-200 bg-slate-50/80' : 'border-slate-200/80 bg-white hover:border-blue-200' }}">
                    <label class="flex min-w-0 flex-1 items-center gap-3 cursor-pointer">
                        <input type="checkbox" data-task-check="{{ $task->id }}" {{ $task->isCompleted() ? 'checked' : '' }}
                            onchange="toggleTask({{ $task->id }})"
                            class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 flex-shrink-0">
                        <span data-task-title="{{ $task->id }}"
                            class="truncate text-xs sm:text-sm font-medium {{ $task->isCompleted() ? 'text-slate-400 line-through' : 'text-slate-800' }}">
                            {{ $task->title }}
                        </span>
                    </label>

                    <div class="flex flex-shrink-0 items-center gap-2">
                        @if($task->priority === 'high')
                            <span class="rounded-full border border-rose-200 bg-rose-50 px-2 py-0.5 text-[10px] font-bold text-rose-700">ខ្ពស់</span>
                        @elseif($task->priority === 'medium')
                            <span class="rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-700">មធ្យម</span>
                        @else
                            <span class="rounded-full border border-blue-200 bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-blue-700">ធម្មតា</span>
                        @endif

                        <form action="{{ route('staff.tasks.destroy', $task) }}" method="POST" class="inline"
                            onsubmit="return confirm('តើអ្នកពិតជាចង់លុបកិច្ចការនេះមែនទេ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg p-1 text-slate-300 transition hover:bg-rose-50 hover:text-rose-600" title="លុប">
                                ✕
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-200 py-8 text-center text-xs text-slate-400">
                    <p>មិនទាន់មានកិច្ចការសម្រាប់ថ្ងៃនេះនៅឡើយទេ។</p>
                    <button type="button" onclick="switchTab('tasks'); openNewTaskModal('day')" class="mt-2 font-bold text-blue-600 hover:underline">
                        + បន្ថែមកិច្ចការដំបូង
                    </button>
                </div>
            @endforelse
        </div>
    </section>
</div>
