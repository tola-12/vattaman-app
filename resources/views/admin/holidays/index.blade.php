@extends('layouts.admin')

@section('title', 'កាលវិភាគថ្ងៃបុណ្យជាតិ')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">កាលវិភាគថ្ងៃបុណ្យជាតិ (Public Holidays)</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">គ្រប់គ្រងប្រតិទិនថ្ងៃឈប់សម្រាកប្រចាំឆ្នាំ ប្រព័ន្ធនឹងមិនគិតអវត្តមាននៅថ្ងៃទាំងនេះឡើយ</p>
        </div>
        <button type="button" onclick="openHolidayModal()"
            class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl text-xs sm:text-sm shadow-md shadow-blue-500/20 transition flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>+ បន្ថែមថ្ងៃបុណ្យជាតិ</span>
        </button>
    </div>

    <!-- Year Filter Bar & Stat Pills -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Year Selector Card -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">ជ្រើសរើសឆ្នាំ</span>
                <span class="text-lg font-black text-slate-900">ឆ្នាំ {{ $selectedYear }}</span>
            </div>
            <form method="GET" action="{{ route('admin.holidays.index') }}" class="flex items-center space-x-2">
                <select name="year" onchange="this.form.submit()"
                    class="px-3.5 py-2 bg-slate-50 border border-slate-200 text-slate-800 rounded-xl text-xs font-bold focus:ring-2 focus:ring-blue-500">
                    @for($y = $selectedYear - 2; $y <= $selectedYear + 2; $y++)
                        <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>ឆ្នាំ {{ $y }}</option>
                    @endfor
                </select>
            </form>
        </div>

        <!-- Total Holidays Card -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">សរុបថ្ងៃឈប់សម្រាក</span>
                <span class="text-2xl font-black text-blue-600">{{ $totalHolidays }}</span>
                <span class="text-xs text-slate-500 font-medium ml-1">ថ្ងៃ</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg">
                🎉
            </div>
        </div>

        <!-- Upcoming / Status Card -->
        @php
            $today = \Carbon\Carbon::now('Asia/Phnom_Penh')->toDateString();
            $upcomingCount = $holidays->filter(fn ($h) => \Carbon\Carbon::parse($h->holiday_date)->toDateString() >= $today)->count();
        @endphp
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">ថ្ងៃបុណ្យខាងមុខ</span>
                <span class="text-2xl font-black text-emerald-600">{{ $upcomingCount }}</span>
                <span class="text-xs text-slate-500 font-medium ml-1">ថ្ងៃដែលនៅសល់</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg">
                ⏳
            </div>
        </div>
    </div>

    <!-- Holidays List Table -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h2 class="text-xs sm:text-sm font-bold text-slate-800">
                បញ្ជីថ្ងៃបុណ្យជាតិប្រចាំឆ្នាំ {{ $selectedYear }}
            </h2>
            <span class="text-[11px] text-slate-500 font-medium">ចំនួន {{ $totalHolidays }} កំណត់ត្រា</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs uppercase tracking-wider font-bold">
                        <th class="p-4">កាលបរិច្ឆេទ</th>
                        <th class="p-4">ថ្ងៃនៃសប្ដាហ៍</th>
                        <th class="p-4">ឈ្មោះពិធីបុណ្យជាតិ</th>
                        <th class="p-4 text-center">ស្ថានភាព</th>
                        <th class="p-4 text-right">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($holidays as $holiday)
                        @php
                            $hDate = \Carbon\Carbon::parse($holiday->holiday_date);
                            $hDateString = $hDate->toDateString();
                            $isPast = $hDateString < $today;
                            $isToday = $hDateString === $today;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition {{ $isToday ? 'bg-amber-50/40' : '' }}">
                            <td class="p-4 font-mono font-bold text-slate-800 text-xs whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200">
                                    {{ $hDate->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="text-xs font-semibold text-slate-600">
                                    {{ $hDate->locale('km')->isoFormat('dddd') }}
                                </span>
                            </td>
                            <td class="p-4">
                                <div class="font-bold text-slate-800 text-sm flex items-center space-x-2">
                                    <span>🎉</span>
                                    <span>{{ $holiday->title }}</span>
                                </div>
                            </td>
                            <td class="p-4 text-center whitespace-nowrap">
                                @if($isToday)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-200">
                                        ⚡ ថ្ងៃនេះ
                                    </span>
                                @elseif($isPast)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">
                                        កន្លងផុត
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        ខាងមុខ
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-right whitespace-nowrap">
                                <form action="{{ route('admin.holidays.destroy', $holiday) }}" method="POST" class="inline"
                                    onsubmit="return confirm('តើអ្នកពិតជាចង់លុបថ្ងៃបុណ្យ [' + {{ Js::from($holiday->title) }} + '] នេះមែនទេ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-2.5 py-1 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg text-xs font-bold transition">
                                        លុប
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-slate-400 text-xs">
                                មិនមានកាលវិភាគថ្ងៃបុណ្យជាតិក្នុងឆ្នាំ {{ $selectedYear }} នេះនៅឡើយទេ។ ចុច «+ បន្ថែមថ្ងៃបុណ្យជាតិ» ដើម្បីបញ្ចូល!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Holiday Modal -->
<div id="holidayModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="font-bold text-slate-900 text-base">បន្ថែមថ្ងៃបុណ្យជាតិថ្មី</h3>
            <button type="button" onclick="closeHolidayModal()" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.holidays.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">កាលបរិច្ឆេទថ្ងៃបុណ្យ <span class="text-rose-500">*</span></label>
                <input type="date" name="holiday_date" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">ឈ្មោះពិធីបុណ្យជាតិ <span class="text-rose-500">*</span></label>
                <input type="text" name="title" required placeholder="ឧទាហរណ៍៖ ពិធីបុណ្យចូលឆ្នាំថ្មីប្រពៃណីជាតិខ្មែរ"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="closeHolidayModal()"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition">
                    បោះបង់
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-500/20 transition">
                    រក្សាទុក
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openHolidayModal() {
        document.getElementById('holidayModal').classList.remove('hidden');
    }
    function closeHolidayModal() {
        document.getElementById('holidayModal').classList.add('hidden');
    }
</script>
@endsection

