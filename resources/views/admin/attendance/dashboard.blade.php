@extends('layouts.admin')

@section('title', 'ផ្ទាំងតាមដានវត្តមានផ្ទាល់')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">ផ្ទាំងតាមដានវត្តមានបុគ្គលិក</h1>
                <p class="text-sm text-slate-500">តាមដានស្ថានភាពវត្តមានបុគ្គលិក FLC តាមកាលបរិច្ឆេទ</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <!-- ប៊ូតុងទាញយករបាយការណ៍ -->
                <button type="button" onclick="document.getElementById('exportModal').classList.remove('hidden')"
                    class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-xl shadow-xs transition flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    <span>ទាញយក Excel / CSV</span>
                </button>

                <!-- ប៊ូតុងបើក Kiosk -->
                <a href="{{ route('admin.qr.kiosk') }}" target="_blank"
                    class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-xl shadow-xs transition flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                        </path>
                    </svg>
                    <span>បើកផ្ទាំង Office QR Kiosk</span>
                </a>
            </div>
        </div>

        <!-- Metric Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1: បុគ្គលិកសរុប -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">បុគ្គលិកសរុប</p>
                        <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $totalStaffCount }} នាក់</h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 2: មកទាន់ពេល -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">មកទាន់ពេល</p>
                        <h3 class="text-2xl font-bold text-emerald-700 mt-1">{{ $onTimeCount }} នាក់</h3>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 3: មកយឺត (Mode B) -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-rose-500 uppercase tracking-wider">មកយឺត (Mode B)</p>
                        <h3 class="text-2xl font-bold text-rose-600 mt-1">{{ $lateCount }} នាក់</h3>
                    </div>
                    <div class="w-12 h-12 bg-rose-50 text-rose-500 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 4: មិនទាន់ស្កេន / អវត្តមាន -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-amber-500 uppercase tracking-wider">មិនទាន់ស្កេន</p>
                        <h3 class="text-2xl font-bold text-amber-600 mt-1">{{ $incompleteOrAbsentCount }} នាក់</h3>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 text-amber-500 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <form method="GET" action="{{ route('admin.attendance.dashboard') }}"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">កាលបរិច្ឆេទ</label>
                    <input type="date" name="date" value="{{ $selectedDate }}"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">ដេប៉ាតឺម៉ង់</label>
                    <select name="department_id"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">-- ទាំងអស់ --</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">ស្ថានភាព</label>
                    <select name="status"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">-- ទាំងអស់ --</option>
                        <option value="ON_TIME" {{ $statusFilter == 'ON_TIME' ? 'selected' : '' }}>មកទាន់ពេល</option>
                        <option value="LATE" {{ $statusFilter == 'LATE' ? 'selected' : '' }}>មកយឺត</option>
                        <option value="ABSENT" {{ $statusFilter == 'ABSENT' ? 'selected' : '' }}>មិនទាន់ស្កេន</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">ស្វែងរក</label>
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="ឈ្មោះ ឬកូដបុគ្គលិក..."
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit"
                        class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-xl transition">ច្រោះទិន្នន័យ</button>
                    <a href="{{ route('admin.attendance.dashboard') }}"
                        class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm transition">សម្អាត</a>
                </div>
            </form>
        </div>

        <!-- Attendance Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                            <th class="p-4 font-semibold">បុគ្គលិក</th>
                            <th class="p-4 font-semibold">ដេប៉ាតឺម៉ង់</th>
                            <th class="p-4 font-semibold text-center">វេនព្រឹក (08:00 - 12:00)</th>
                            <th class="p-4 font-semibold text-center">វេនរសៀល (14:00 - 18:00)</th>
                            <th class="p-4 font-semibold text-center">នាទីយឺតសរុប</th>
                            <th class="p-4 font-semibold text-center">ស្ថានភាព</th>
                            <th class="p-4 font-semibold text-right">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recordsData as $item)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="p-4">
                                    <div class="font-medium text-slate-800">{{ $item->staff->name }}</div>
                                    <div class="text-xs text-slate-400 font-mono">{{ $item->staff->employee_code }}</div>
                                </td>
                                <td class="p-4 text-slate-600">{{ $item->staff->department?->name ?? 'មិនទាន់កំណត់' }}
                                </td>

                                <!-- វេនព្រឹក -->
                                <td class="p-4 text-center">
                                    @if ($item->morning)
                                        <div class="text-xs font-mono">
                                            <span
                                                class="text-emerald-700 font-medium">{{ $item->morning->check_in_time ? substr($item->morning->check_in_time, 0, 5) : '--:--' }}</span>
                                            <span class="text-slate-300 mx-1">→</span>
                                            <span
                                                class="text-slate-700 font-medium">{{ $item->morning->check_out_time ? substr($item->morning->check_out_time, 0, 5) : '--:--' }}</span>
                                        </div>
                                        @if ($item->morning->late_minutes > 0)
                                            <span
                                                class="inline-block mt-0.5 text-[10px] text-rose-600 font-medium bg-rose-50 px-1.5 py-0.2 rounded">យឺត
                                                {{ $item->morning->late_minutes }} នាទី</span>
                                        @endif
                                    @else
                                        <span class="text-xs text-slate-300">--:--</span>
                                    @endif
                                </td>

                                <!-- វេនរសៀល -->
                                <td class="p-4 text-center">
                                    @if ($item->afternoon)
                                        <div class="text-xs font-mono">
                                            <span
                                                class="text-emerald-700 font-medium">{{ $item->afternoon->check_in_time ? substr($item->afternoon->check_in_time, 0, 5) : '--:--' }}</span>
                                            <span class="text-slate-300 mx-1">→</span>
                                            <span
                                                class="text-slate-700 font-medium">{{ $item->afternoon->check_out_time ? substr($item->afternoon->check_out_time, 0, 5) : '--:--' }}</span>
                                        </div>
                                        @if ($item->afternoon->late_minutes > 0)
                                            <span
                                                class="inline-block mt-0.5 text-[10px] text-rose-600 font-medium bg-rose-50 px-1.5 py-0.2 rounded">យឺត
                                                {{ $item->afternoon->late_minutes }} នាទី</span>
                                        @endif
                                    @else
                                        <span class="text-xs text-slate-300">--:--</span>
                                    @endif
                                </td>

                                <!-- នាទីយឺតសរុប -->
                                <td class="p-4 text-center font-mono">
                                    @if ($item->total_late > 0)
                                        <span class="text-rose-600 font-bold">{{ $item->total_late }} នាទី</span>
                                    @else
                                        <span class="text-slate-400">0</span>
                                    @endif
                                </td>

                                <!-- ស្ថានភាព -->
                                <td class="p-4 text-center">
                                    @if ($item->status === 'ON_TIME')
                                        <span
                                            class="px-2.5 py-1 text-xs rounded-full font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            ✓ មកទាន់ពេល
                                        </span>
                                    @elseif($item->status === 'LATE')
                                        <span
                                            class="px-2.5 py-1 text-xs rounded-full font-medium bg-rose-50 text-rose-700 border border-rose-200">
                                            ⚠ មកយឺត
                                        </span>
                                    @elseif($item->status === 'INCOMPLETE')
                                        <span
                                            class="px-2.5 py-1 text-xs rounded-full font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                            ⚡ មិនពេញលេញ
                                        </span>
                                    @elseif($item->status === 'EXCUSED')
                                        <span
                                            class="px-2.5 py-1 text-xs rounded-full font-medium bg-sky-50 text-sky-700 border border-sky-200">
                                            📋 សុំច្បាប់
                                        </span>
                                    @elseif($item->status === 'ABSENT')
                                        <span
                                            class="px-2.5 py-1 text-xs rounded-full font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                            ✕ អវត្តមាន
                                        </span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 text-xs rounded-full font-medium bg-slate-100 text-slate-500 border border-slate-200">
                                            មិនទាន់ស្កេន
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4 text-right">
                                    <button type="button"
                                        onclick="openAdjustModal({{ $item->staff->id }}, '{{ addslashes($item->staff->name) }}', '{{ $selectedDate }}')"
                                        class="px-2.5 py-1 text-xs font-medium text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                                        កែសម្រួល
                                    </button>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-slate-400">
                                    មិនមានទិន្នន័យវត្តមានសម្រាប់កាលបរិច្ឆេទនេះឡើយ។</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Export Filter Modal -->
    <div id="exportModal"
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-100">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-slate-800">ទាញយករបាយការណ៍វត្តមាន</h3>
                <button onclick="document.getElementById('exportModal').classList.add('hidden')"
                    class="text-slate-400 hover:text-slate-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <form method="GET" action="{{ route('admin.attendance.export') }}" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">ចាប់ពីថ្ងៃទី</label>
                    <input type="date" name="start_date"
                        value="{{ now('Asia/Phnom_Penh')->startOfMonth()->toDateString() }}" required
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">ដល់ថ្ងៃទី</label>
                    <input type="date" name="end_date" value="{{ now('Asia/Phnom_Penh')->toDateString() }}" required
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">ដេប៉ាតឺម៉ង់</label>
                    <select name="department_id"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">
                        <option value="">-- គ្រប់ដេប៉ាតឺម៉ង់ទាំងអស់ --</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-2 flex justify-end space-x-2">
                    <button type="button" onclick="document.getElementById('exportModal').classList.add('hidden')"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm rounded-xl transition">
                        បោះបង់
                    </button>
                    <button type="submit"
                        onclick="setTimeout(() => document.getElementById('exportModal').classList.add('hidden'), 500)"
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-xl transition flex items-center space-x-1.5">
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

    <!-- Manual Adjustment Modal -->
    <div id="adjustModal"
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-100">
            <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-800">កែសម្រួលវត្តមានដោយដៃ</h3>
                    <p id="modalStaffInfo" class="text-xs text-slate-500 mt-0.5">បុគ្គលិក: --</p>
                </div>
                <button type="button" onclick="closeAdjustModal()" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.attendance.adjust') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="user_id" id="modalUserId">
                <input type="hidden" name="attendance_date" id="modalDate">

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">វេនការងារ *</label>
                        <select name="session_type" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="MORNING">វេនព្រឹក (Morning)</option>
                            <option value="AFTERNOON">វេនរសៀល (Afternoon)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">ស្ថានភាពវេន *</label>
                        <select name="session_status" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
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
                        <label class="block text-xs font-medium text-slate-700 mb-1">ម៉ោងចូល</label>
                        <input type="time" name="check_in_time"
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">ម៉ោងចេញ</label>
                        <input type="time" name="check_out_time"
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">នាទីយឺត</label>
                        <input type="number" name="late_minutes" value="0" min="0"
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">មូលហេតុនៃការកែសម្រួល *</label>
                    <textarea name="reason" rows="2.5" required
                        placeholder="ឧទាហរណ៍៖ បុគ្គលិកភ្លេចស្កេន ឬបានស្នើសុំច្បាប់តាមទូរស័ព្ទ..."
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500"></textarea>
                    <p class="text-[11px] text-slate-400 mt-1">រាល់ការកែប្រែនឹងត្រូវកត់ត្រាចូលក្នុង Audit Log
                        ជាមួយអត្តសញ្ញាណអ្នកកែសម្រួល។</p>
                </div>

                <div class="pt-2 flex justify-end space-x-2">
                    <button type="button" onclick="closeAdjustModal()"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm rounded-xl transition">
                        បោះបង់
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-xl shadow-md shadow-blue-500/20 transition">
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

        // Close modals on Escape key or when clicking backdrop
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
