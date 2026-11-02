@extends('layouts.admin')

@section('title', 'តាមដានកិច្ចការបុគ្គលិក')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">តាមដានកិច្ចការបុគ្គលិក (Staff Tasks Overview)</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">ពិនិត្យមើលផែនការការងារ និងវឌ្ឍនភាព To-Do List របស់បុគ្គលិកគ្រប់ដេប៉ាតឺម៉ង់</p>
        </div>
    </div>

    <!-- Overview Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Tasks -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">កិច្ចការសរុប</span>
                <span class="text-2xl font-black text-slate-900">{{ number_format($totalTasksCount) }}</span>
                <span class="text-xs text-slate-500 font-medium ml-1">កិច្ចការ</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg">
                📋
            </div>
        </div>

        <!-- Completed Tasks -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">បានបញ្ចប់រួចរាល់</span>
                <span class="text-2xl font-black text-emerald-600">{{ number_format($completedTasksCount) }}</span>
                <span class="text-xs text-slate-500 font-medium ml-1">កិច្ចការ</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg">
                ✅
            </div>
        </div>

        <!-- Pending Tasks -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">កំពុងរង់ចាំ / ដំណើរការ</span>
                <span class="text-2xl font-black text-amber-600">{{ number_format($pendingTasksCount) }}</span>
                <span class="text-xs text-slate-500 font-medium ml-1">កិច្ចការ</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-lg">
                ⏳
            </div>
        </div>

        <!-- Completion Rate -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">អត្រាបញ្ចប់ការងារ</span>
                <span class="text-2xl font-black text-indigo-600">{{ $completionRate }}%</span>
                <div class="w-24 bg-slate-100 h-1.5 rounded-full overflow-hidden mt-1.5">
                    <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ $completionRate }}%"></div>
                </div>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-lg">
                🎯
            </div>
        </div>
    </div>

    <!-- Filter Form Bar -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs">
        <form method="GET" action="{{ route('admin.tasks.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-xs font-medium">
            <!-- Timeframe Filter -->
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">កាលកំណត់ (Timeframe)</label>
                <select name="timeframe" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50 text-slate-800 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- កាលកំណត់ទាំងអស់ --</option>
                    <option value="day" {{ $timeframe === 'day' ? 'selected' : '' }}>ប្រចាំថ្ងៃ (Day)</option>
                    <option value="week" {{ $timeframe === 'week' ? 'selected' : '' }}>ប្រចាំសប្ដាហ៍ (Week)</option>
                    <option value="month" {{ $timeframe === 'month' ? 'selected' : '' }}>ប្រចាំខែ (Month)</option>
                    <option value="year" {{ $timeframe === 'year' ? 'selected' : '' }}>ប្រចាំឆ្នាំ (Year)</option>
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">ស្ថានភាពការងារ</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50 text-slate-800 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- ស្ថានភាពទាំងអស់ --</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>កំពុងដំណើរការ (Pending)</option>
                    <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>បានបញ្ចប់ (Completed)</option>
                </select>
            </div>

            <!-- Department Filter -->
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">ដេប៉ាតឺម៉ង់</label>
                <select name="department_id" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50 text-slate-800 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- ដេប៉ាតឺម៉ង់ទាំងអស់ --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Staff Member Filter -->
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">បុគ្គលិក</label>
                <select name="user_id" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50 text-slate-800 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- បុគ្គលិកទាំងអស់ --</option>
                    @foreach($staffList as $staff)
                        <option value="{{ $staff->id }}" {{ $userId == $staff->id ? 'selected' : '' }}>
                            {{ $staff->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Actions -->
            <div class="flex items-end space-x-2">
                <button type="submit"
                    class="flex-1 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs transition flex items-center justify-center space-x-1 shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>ចម្រាញ់</span>
                </button>
                <a href="{{ route('admin.tasks.index') }}"
                    class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition">
                    សម្អាត
                </a>
            </div>
        </form>
    </div>

    <!-- Tasks Table -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h2 class="text-xs sm:text-sm font-bold text-slate-800">
                បញ្ជីកិច្ចការបុគ្គលិក
            </h2>
            <span class="text-[11px] text-slate-500 font-medium">បង្ហាញ {{ $tasks->count() }} នៃ {{ $tasks->total() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs uppercase tracking-wider font-bold">
                        <th class="p-4">បុគ្គលិកទទួលបន្ទុក</th>
                        <th class="p-4">កិច្ចការ / To-Do</th>
                        <th class="p-4 text-center">កាលកំណត់</th>
                        <th class="p-4 text-center">អាទិភាព</th>
                        <th class="p-4 text-center">ស្ថានភាព</th>
                        <th class="p-4 text-right">កាលបរិច្ឆេទកំណត់</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($tasks as $task)
                        @php
                            $todayStr = \Carbon\Carbon::now('Asia/Phnom_Penh')->format('Y-m-d');
                            $isOverdue = $task->status === 'pending' && $task->due_date && $task->due_date->format('Y-m-d') < $todayStr;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition {{ $task->status === 'completed' ? 'opacity-80' : '' }}">
                            <!-- Staff Info -->
                            <td class="p-4 whitespace-nowrap">
                                <div class="flex items-center space-x-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-xs">
                                        {{ mb_substr($task->user?->name ?? '?', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800 text-xs sm:text-sm">{{ $task->user?->name ?? 'បុគ្គលិក' }}</div>
                                        <div class="text-[10px] text-slate-400">
                                            {{ $task->user?->department?->name ?? 'គ្មានដេប៉ាតឺម៉ង់' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Task Title & Description -->
                            <td class="p-4">
                                <div class="font-bold text-slate-800 text-sm {{ $task->status === 'completed' ? 'line-through text-slate-400' : '' }}">
                                    {{ $task->title }}
                                </div>
                                @if($task->description)
                                    <div class="text-xs text-slate-500 mt-0.5 line-clamp-1">
                                        {{ $task->description }}
                                    </div>
                                @endif
                            </td>

                            <!-- Timeframe Badge -->
                            <td class="p-4 text-center whitespace-nowrap">
                                @if($task->timeframe === 'day')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        📅 ថ្ងៃនេះ
                                    </span>
                                @elseif($task->timeframe === 'week')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        🗓️ សប្ដាហ៍
                                    </span>
                                @elseif($task->timeframe === 'month')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                        📊 ប្រចាំខែ
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-teal-50 text-teal-700 border border-teal-200">
                                        🎯 ប្រចាំឆ្នាំ
                                    </span>
                                @endif
                            </td>

                            <!-- Priority -->
                            <td class="p-4 text-center whitespace-nowrap">
                                @if($task->priority === 'high')
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black bg-rose-50 text-rose-700 border border-rose-200">
                                        🔴 ខ្ពស់
                                    </span>
                                @elseif($task->priority === 'medium')
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        🟡 មធ្យម
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600">
                                        🟢 ទាប
                                    </span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="p-4 text-center whitespace-nowrap">
                                @if($task->status === 'completed')
                                    <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        <span>✓</span>
                                        <span>រួចរាល់</span>
                                    </span>
                                @elseif($isOverdue)
                                    <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-100 text-rose-800 animate-pulse">
                                        <span>⚠️</span>
                                        <span>ហួសកាលកំណត់</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                        <span>⏳</span>
                                        <span>ដំណើរការ</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Due Date -->
                            <td class="p-4 text-right whitespace-nowrap text-xs text-slate-500 font-medium">
                                @if($task->due_date)
                                    <span class="{{ $isOverdue ? 'text-rose-600 font-bold' : '' }}">
                                        {{ $task->due_date->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-slate-400 text-xs">
                                មិនមានកិច្ចការត្រូវបង្ហាញតាមការចម្រាញ់នេះឡើយ។
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tasks->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $tasks->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

