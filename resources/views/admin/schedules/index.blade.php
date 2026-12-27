@extends('layouts.admin')

@section('title', 'គ្រប់គ្រងម៉ោងធ្វើការ')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-slate-800">គ្រប់គ្រងម៉ោងធ្វើការ (Work Shifts & Schedules)</h1>
    <p class="text-xs text-slate-500">បង្កើតវេនម៉ោងធ្វើការ (ឧ. 7am-11am, 1pm-5pm) និងកំណត់ជូនបុគ្គលិកម្នាក់ៗ</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Left: Create New Shift Form -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="text-base font-bold text-slate-800 mb-1">បង្កើតម៉ោងធ្វើការថ្មី</h2>
        <p class="text-xs text-slate-500 mb-4">កំណត់ម៉ោងចូល និងចេញសម្រាប់វេនព្រឹក និងរសៀល</p>

        <form action="{{ route('admin.schedules.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">ឈ្មោះវេនធ្វើការ (Shift Name)</label>
                <input type="text" name="name" placeholder="ឧ. វេនព្រឹក 7am-11am, រសៀល 1pm-5pm"
                    class="w-full rounded-xl border-slate-300 text-sm focus:ring-blue-500 focus:border-blue-500" required>
            </div>

            <!-- Morning Session -->
            <div class="p-3.5 rounded-xl bg-blue-50/50 border border-blue-100 space-y-2.5">
                <label class="flex items-center space-x-2 text-xs font-bold text-blue-800">
                    <input type="checkbox" name="has_morning" value="1" checked class="rounded text-blue-600">
                    <span>វេនពេលព្រឹក (Morning Shift)</span>
                </label>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <span class="block text-[11px] text-slate-500 mb-0.5">ម៉ោងចូល</span>
                        <input type="time" name="morning_start" value="07:00" class="w-full rounded-lg border-slate-300 text-xs">
                    </div>
                    <div>
                        <span class="block text-[11px] text-slate-500 mb-0.5">ម៉ោងចេញ</span>
                        <input type="time" name="morning_end" value="11:00" class="w-full rounded-lg border-slate-300 text-xs">
                    </div>
                </div>
            </div>

            <!-- Afternoon Session -->
            <div class="p-3.5 rounded-xl bg-emerald-50/50 border border-emerald-100 space-y-2.5">
                <label class="flex items-center space-x-2 text-xs font-bold text-emerald-800">
                    <input type="checkbox" name="has_afternoon" value="1" checked class="rounded text-emerald-600">
                    <span>វេនពេលរសៀល (Afternoon Shift)</span>
                </label>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <span class="block text-[11px] text-slate-500 mb-0.5">ម៉ោងចូល</span>
                        <input type="time" name="afternoon_start" value="13:00" class="w-full rounded-lg border-slate-300 text-xs">
                    </div>
                    <div>
                        <span class="block text-[11px] text-slate-500 mb-0.5">ម៉ោងចេញ</span>
                        <input type="time" name="afternoon_end" value="17:00" class="w-full rounded-lg border-slate-300 text-xs">
                    </div>
                </div>
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 bg-gradient-to-r from-blue-600 to-emerald-600 hover:opacity-95 text-white font-semibold rounded-xl text-sm shadow-sm transition">
                + រក្សាទុកម៉ោងធ្វើការ
            </button>
        </form>
    </div>

    <!-- Right: Existing Shifts & Assign to Staff -->
    <div class="lg:col-span-2 space-y-6">
        <!-- List of Available Shifts -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h2 class="text-base font-bold text-slate-800 mb-3">បញ្ជីម៉ោងធ្វើការដែលមានស្រាប់</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @forelse($schedules as $schedule)
                    @php
                        $morning = $schedule->sessions->where('session_type', 'MORNING')->first();
                        $afternoon = $schedule->sessions->where('session_type', 'AFTERNOON')->first();
                    @endphp
                    <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/50">
                        <div class="font-bold text-sm text-slate-800 mb-1.5">{{ $schedule->name }}</div>
                        <div class="space-y-1 text-xs text-slate-600">
                            <div class="flex items-center justify-between">
                                <span class="text-blue-600 font-medium">ព្រឹក៖</span>
                                <span>{{ $morning ? \Carbon\Carbon::parse($morning->start_time)->format('h:i A') . ' - ' . \Carbon\Carbon::parse($morning->end_time)->format('h:i A') : 'មិនមាន' }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-emerald-600 font-medium">រសៀល៖</span>
                                <span>{{ $afternoon ? \Carbon\Carbon::parse($afternoon->start_time)->format('h:i A') . ' - ' . \Carbon\Carbon::parse($afternoon->end_time)->format('h:i A') : 'មិនមាន' }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 col-span-2">មិនទាន់មានកាលវិភាគម៉ោងធ្វើការនៅឡើយទេ។</p>
                @endforelse
            </div>
        </div>

        <!-- Assign Shift to Staff Form -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h2 class="text-base font-bold text-slate-800 mb-1">កំណត់ម៉ោងធ្វើការឱ្យបុគ្គលិក (Assign Shift)</h2>
            <p class="text-xs text-slate-500 mb-4">ជ្រើសរើសបុគ្គលិក និងវេនម៉ោងធ្វើការដែលត្រូវអនុវត្ត</p>

            <form action="{{ route('admin.schedules.assign') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">បុគ្គលិក</label>
                    <select name="user_id" class="w-full rounded-xl border-slate-300 text-xs" required>
                        @foreach($staffMembers as $staff)
                            @php
                                $currentShift = $staff->scheduleAssignments->whereNull('end_date')->first()?->workSchedule?->name ?? 'ម៉ោងស្តង់ដារ';
                            @endphp
                            <option value="{{ $staff->id }}">{{ $staff->name }} ({{ $currentShift }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">ជ្រើសរើសវេន</label>
                    <select name="work_schedule_id" class="w-full rounded-xl border-slate-300 text-xs" required>
                        @foreach($schedules as $schedule)
                            <option value="{{ $schedule->id }}">{{ $schedule->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">ចាប់ផ្តើមពីថ្ងៃ</label>
                    <input type="date" name="effective_date" value="{{ date('Y-m-d') }}" class="w-full rounded-xl border-slate-300 text-xs" required>
                </div>

                <div class="sm:col-span-4 flex justify-end">
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl transition">
                        កំណត់ម៉ោងធ្វើការ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
