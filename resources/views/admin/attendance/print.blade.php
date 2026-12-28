<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>តារាងវត្តមានប្រចាំខែ_{{ $selectedMonth }} - Vattaman Attendance</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
            background-color: #f8fafc;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background-color: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                color: #000000 !important;
            }

            .print-card {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            table {
                font-size: 10px !important;
            }

            th, td {
                padding: 4px 6px !important;
                border: 1px solid #94a3b8 !important;
            }

            thead tr {
                background-color: #f1f5f9 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            @page {
                size: A4 landscape;
                margin: 12mm;
            }
        }
    </style>
</head>

<body class="text-slate-800 p-4 sm:p-8">

    <!-- Top Toolbar (Hidden when printing) -->
    <div class="no-print max-w-6xl mx-auto mb-6 bg-white p-4 rounded-3xl border border-slate-200/90 shadow-sm flex flex-col sm:flex-row justify-between items-center gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.attendance.dashboard') }}"
                class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition flex items-center space-x-1.5">
                <span>←</span>
                <span>ត្រឡប់ក្រោយ</span>
            </a>
            <span class="text-xs text-slate-400">|</span>
            <span class="text-xs font-bold text-slate-700">របាយការណ៍បោះពុម្ពផ្លូវការ (A4 Landscape)</span>
        </div>

        <!-- Filter Controls -->
        <form method="GET" action="{{ route('admin.attendance.print') }}" class="flex flex-wrap items-center gap-2.5">
            <div>
                <input type="month" name="month" value="{{ $selectedMonth }}" onchange="this.form.submit()"
                    class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <select name="department_id" onchange="this.form.submit()"
                    class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- ដេប៉ាតឺម៉ង់ទាំងអស់ --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="employment_type" onchange="this.form.submit()"
                    class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- ប្រភេទការងារទាំងអស់ --</option>
                    <option value="FULL_TIME" {{ ($employmentType ?? '') === 'FULL_TIME' ? 'selected' : '' }}>ពេញម៉ោង</option>
                    <option value="PART_TIME" {{ ($employmentType ?? '') === 'PART_TIME' ? 'selected' : '' }}>ក្រៅម៉ោង</option>
                    <option value="INTERN" {{ ($employmentType ?? '') === 'INTERN' ? 'selected' : '' }}>កម្មសិក្សា</option>
                </select>
            </div>

            <button type="button" onclick="window.print()"
                class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-500/20 transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                <span>🖨️ បោះពុម្ព / Save as PDF</span>
            </button>
        </form>
    </div>

    <!-- Printable Paper Area -->
    <div class="print-card max-w-6xl mx-auto bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/90 shadow-md space-y-6">
        
        <!-- Header / Letterhead -->
        <div class="border-b-2 border-slate-900 pb-5 flex justify-between items-start">
            <div class="flex items-center space-x-3.5">
                <div class="w-12 h-12 bg-blue-600 text-white rounded-2xl flex items-center justify-center font-black text-xl shadow-md">
                    VT
                </div>
                <div>
                    <h1 class="text-base font-black text-slate-900 tracking-tight uppercase">មជ្ឈមណ្ឌលអ្នកដឹកនាំជំនាន់ក្រោយ</h1>
                    <p class="text-xs text-slate-500 uppercase tracking-widest font-semibold">Future Leader Center (Vattaman Attendance System)</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">អាសយដ្ឋាន៖ រាជធានីភ្នំពេញ ព្រះរាជាណាចក្រកម្ពុជា</p>
                </div>
            </div>

            <div class="text-right">
                <span class="inline-block px-3 py-1 bg-slate-100 text-slate-800 text-xs font-black rounded-lg border border-slate-200 uppercase">
                    របាយការណ៍វត្តមានផ្លូវការ
                </span>
                <p class="text-xs text-slate-500 mt-1 font-medium">
                    កាលបរិច្ឆេទទាញចេញ៖ {{ now('Asia/Phnom_Penh')->format('d/m/Y h:i A') }}
                </p>
            </div>
        </div>

        <!-- Report Title & Summary Context -->
        <div class="text-center space-y-1">
            <h2 class="text-lg font-black text-slate-900">
                តារាងសង្ខេបវត្តមានបុគ្គលិកប្រចាំខែ (Monthly Timesheet)
            </h2>
            <div class="flex justify-center items-center space-x-4 text-xs text-slate-600 font-semibold">
                <span>🗓️ ប្រចាំខែ៖ <strong>{{ $monthCarbon->locale('km')->isoFormat('MMMM YYYY') }}</strong></span>
                <span>•</span>
                <span>🏢 ដេប៉ាតឺម៉ង់៖ <strong>{{ $selectedDepartment ? $selectedDepartment->name : 'គ្រប់ដេប៉ាតឺម៉ង់ទាំងអស់' }}</strong></span>
                <span>•</span>
                <span>👥 បុគ្គលិកសរុប៖ <strong>{{ $timesheetData->count() }} នាក់</strong></span>
            </div>
        </div>

        <!-- Timesheet Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse border border-slate-200 text-xs">
                <thead>
                    <tr class="bg-slate-100 text-slate-700 font-bold uppercase text-[10px] tracking-wider border-b border-slate-300">
                        <th class="p-2 border border-slate-300 text-center w-10">ល.រ</th>
                        <th class="p-2 border border-slate-300 w-24">កូដបុគ្គលិក</th>
                        <th class="p-2 border border-slate-300">ឈ្មោះបុគ្គលិក</th>
                        <th class="p-2 border border-slate-300">ដេប៉ាតឺម៉ង់</th>
                        <th class="p-2 border border-slate-300 text-center">ប្រភេទ</th>
                        <th class="p-2 border border-slate-300 text-center">ទាន់ពេល</th>
                        <th class="p-2 border border-slate-300 text-center">មកយឺត</th>
                        <th class="p-2 border border-slate-300 text-center">សរុបយឺត (នាទី)</th>
                        <th class="p-2 border border-slate-300 text-center">សុំច្បាប់</th>
                        <th class="p-2 border border-slate-300 text-center">អវត្តមាន</th>
                        <th class="p-2 border border-slate-300 text-center">អត្រាវត្តមាន</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @php
                        $sumOnTime = 0;
                        $sumLate = 0;
                        $sumLateMin = 0;
                        $sumExcused = 0;
                        $sumAbsent = 0;
                    @endphp
                    @forelse($timesheetData as $index => $row)
                        @php
                            $sumOnTime += $row->on_time_days;
                            $sumLate += $row->late_days;
                            $sumLateMin += $row->total_late_minutes;
                            $sumExcused += $row->excused_days;
                            $sumAbsent += $row->absent_days;
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="p-2 border border-slate-200 text-center font-bold text-slate-600">{{ $loop->iteration }}</td>
                            <td class="p-2 border border-slate-200 font-mono font-bold text-blue-700">{{ $row->staff->employee_code }}</td>
                            <td class="p-2 border border-slate-200 font-bold text-slate-900">{{ $row->staff->name }}</td>
                            <td class="p-2 border border-slate-200 text-slate-600">{{ $row->staff->department?->name ?? 'មិនទាន់កំណត់' }}</td>
                            <td class="p-2 border border-slate-200 text-center">
                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded {{ $row->staff->employment_type === 'FULL_TIME' ? 'bg-blue-50 text-blue-700' : ($row->staff->employment_type === 'PART_TIME' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                    {{ $row->staff->employment_type_khmer }}
                                </span>
                            </td>
                            <td class="p-2 border border-slate-200 text-center font-bold text-emerald-700">{{ $row->on_time_days }} ថ្ងៃ</td>
                            <td class="p-2 border border-slate-200 text-center font-bold text-amber-700">{{ $row->late_days }} ថ្ងៃ</td>
                            <td class="p-2 border border-slate-200 text-center font-mono font-bold text-rose-600">{{ $row->total_late_minutes }}</td>
                            <td class="p-2 border border-slate-200 text-center font-bold text-sky-700">{{ $row->excused_days }} ថ្ងៃ</td>
                            <td class="p-2 border border-slate-200 text-center font-bold text-rose-700">{{ $row->absent_days }} ថ្ងៃ</td>
                            <td class="p-2 border border-slate-200 text-center font-bold text-slate-800">{{ $row->rate }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="p-8 text-center text-slate-400">
                                មិនមានទិន្នន័យបុគ្គលិកសម្រាប់ខែនេះឡើយ។
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($timesheetData->isNotEmpty())
                    <tfoot>
                        <tr class="bg-slate-100 font-black text-slate-900 text-xs border-t-2 border-slate-400">
                            <td colspan="5" class="p-2 border border-slate-300 text-right uppercase tracking-wider">សរុបរួម (Grand Total)៖</td>
                            <td class="p-2 border border-slate-300 text-center text-emerald-700">{{ $sumOnTime }}</td>
                            <td class="p-2 border border-slate-300 text-center text-amber-700">{{ $sumLate }}</td>
                            <td class="p-2 border border-slate-300 text-center font-mono text-rose-600">{{ number_format($sumLateMin) }}</td>
                            <td class="p-2 border border-slate-300 text-center text-sky-700">{{ $sumExcused }}</td>
                            <td class="p-2 border border-slate-300 text-center text-rose-700">{{ $sumAbsent }}</td>
                            <td class="p-2 border border-slate-300 text-center">-</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <!-- Official Signatures Block (3 Parties) -->
        <div class="pt-8 grid grid-cols-3 gap-6 text-center text-xs">
            <div>
                <p class="font-bold text-slate-800 uppercase tracking-wider">អ្នករៀបចំរបាយការណ៍</p>
                <p class="text-[10px] text-slate-400">មន្ត្រីរដ្ឋបាល & ធនធានមនុស្ស (HR)</p>
                <div class="h-20 flex items-end justify-center">
                    <div class="border-b border-dashed border-slate-400 w-44"></div>
                </div>
                <p class="font-bold text-slate-700 mt-2">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-slate-400">កាលបរិច្ឆេទ៖ ____/____/2026</p>
            </div>

            <div>
                <p class="font-bold text-slate-800 uppercase tracking-wider">បានពិនិត្យដោយ</p>
                <p class="text-[10px] text-slate-400">ប្រធានផ្នែក / Head of Department</p>
                <div class="h-20 flex items-end justify-center">
                    <div class="border-b border-dashed border-slate-400 w-44"></div>
                </div>
                <p class="font-bold text-slate-700 mt-2">................................................</p>
                <p class="text-[10px] text-slate-400">កាលបរិច្ឆេទ៖ ____/____/2026</p>
            </div>

            <div>
                <p class="font-bold text-slate-800 uppercase tracking-wider">បានអនុម័តដោយ</p>
                <p class="text-[10px] text-slate-400">នាយកប្រតិបត្តិ / Executive Director</p>
                <div class="h-20 flex items-end justify-center">
                    <div class="border-b border-dashed border-slate-400 w-44"></div>
                </div>
                <p class="font-bold text-slate-700 mt-2">................................................</p>
                <p class="text-[10px] text-slate-400">កាលបរិច្ឆេទ៖ ____/____/2026</p>
            </div>
        </div>

    </div>

</body>
</html>

