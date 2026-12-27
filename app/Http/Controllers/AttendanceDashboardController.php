<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Department;
use App\Models\LeaveRequest;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceDashboardController extends Controller
{
    public function index(Request $request): View
    {
        // យកកាលបរិច្ឆេទដែលបានជ្រើសរើស ឬថ្ងៃនេះជាលំនាំដើម (Asia/Phnom_Penh)
        $now = Carbon::now('Asia/Phnom_Penh');
        $selectedDate = $request->string('date')->toString();
        try {
            $parsedDate = $selectedDate !== ''
                ? Carbon::createFromFormat('Y-m-d', $selectedDate, 'Asia/Phnom_Penh')
                : null;
            if (! $parsedDate || $parsedDate->format('Y-m-d') !== $selectedDate) {
                $selectedDate = $now->toDateString();
            } else {
                $selectedDate = $parsedDate->toDateString();
            }
        } catch (InvalidArgumentException) {
            $selectedDate = $now->toDateString();
        }
        $departmentId = $request->input('department_id');
        $employmentType = $request->input('employment_type');
        $statusFilter = $request->input('status');
        $search = $request->input('search');

        // ១. ទាញយកបុគ្គលិកសកម្មទាំងអស់
        $staffQuery = User::where('is_active', true)
            ->whereHas('role', function ($q) {
                $q->where('name', 'staff');
            })
            ->with(['department', 'scheduleAssignments.workSchedule.sessions', 'attendanceRecords' => function ($query) use ($selectedDate) {
                $query->where('attendance_date', $selectedDate)->with('sessions');
            }]);

        if ($departmentId) {
            $staffQuery->where('department_id', $departmentId);
        }

        if ($employmentType) {
            $staffQuery->where('employment_type', $employmentType);
        }

        if ($search) {
            $staffQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $allStaff = $staffQuery->get();

        // ២. គណនាស្ថិតិ Metric Cards
        $totalStaffCount = $allStaff->count();
        $presentCount = 0;
        $lateCount = 0;
        $onTimeCount = 0;
        $incompleteOrAbsentCount = 0;

        $recordsData = $allStaff->map(function ($staff) use ($selectedDate, &$presentCount, &$lateCount, &$onTimeCount, &$incompleteOrAbsentCount) {
            $record = $staff->attendanceRecords->first();
            $morningSession = $record?->sessions->where('session_type', 'MORNING')->first();
            $afternoonSession = $record?->sessions->where('session_type', 'AFTERNOON')->first();

            // កំណត់កាលវិភាគការងាររបស់បុគ្គលិកជាក់ស្តែងសម្រាប់ថ្ងៃនេះ
            $assignment = $staff->scheduleAssignments
                ->where('effective_date', '<=', $selectedDate)
                ->filter(function ($a) use ($selectedDate) {
                    return is_null($a->end_date) || $a->end_date >= $selectedDate;
                })
                ->sortByDesc('effective_date')
                ->first();

            $schedule = $assignment?->workSchedule;
            $hasMorningSchedule = $schedule ? $schedule->sessions->contains('session_type', 'MORNING') : true;
            $hasAfternoonSchedule = $schedule ? $schedule->sessions->contains('session_type', 'AFTERNOON') : true;

            $status = 'ABSENT';
            $totalLate = $record ? $record->total_late_minutes : 0;

            if ($record) {
                if ($record->overall_status === 'EXCUSED') {
                    $status = 'EXCUSED';
                } elseif ($record->overall_status === 'ABSENT') {
                    $status = 'ABSENT';
                    $incompleteOrAbsentCount++;
                } elseif ($record->overall_status === 'INCOMPLETE') {
                    $status = 'INCOMPLETE';
                    $incompleteOrAbsentCount++;
                } elseif ($record->overall_status === 'LATE' || $totalLate > 0) {
                    $status = 'LATE';
                    $presentCount++;
                    $lateCount++;
                } else {
                    $status = 'ON_TIME';
                    $presentCount++;
                    $onTimeCount++;
                }
            } else {
                $incompleteOrAbsentCount++;
            }

            return (object) [
                'staff' => $staff,
                'record' => $record,
                'morning' => $morningSession,
                'afternoon' => $afternoonSession,
                'has_morning_schedule' => $hasMorningSchedule,
                'has_afternoon_schedule' => $hasAfternoonSchedule,
                'status' => $status,
                'total_late' => $totalLate,
            ];
        });

        // ៣. គណនា Executive KPI Cards ទាំង ៣ (ប្រើ AttendanceRecord Schema ពិតប្រាកដ)
        $punctualityRate = $presentCount > 0
            ? round(($onTimeCount / $presentCount) * 100, 1)
            : 100;

        $selectedCarbon = Carbon::parse($selectedDate);
        $totalLateMinutesMonth = (int) AttendanceRecord::whereYear('attendance_date', $selectedCarbon->year)
            ->whereMonth('attendance_date', $selectedCarbon->month)
            ->sum('total_late_minutes');

        $pendingLeavesCount = LeaveRequest::where('status', 'PENDING')->count();

        // ៤. ទិន្នន័យសម្រាប់ Graph ៧ ថ្ងៃចុងក្រោយ (7-Day Attendance Trend)
        $chartLabels = [];
        $chartOnTime = [];
        $chartLate = [];

        $startDay = $selectedCarbon->copy()->subDays(6)->toDateString();
        $endDay = $selectedCarbon->toDateString();

        $trendCounts = AttendanceRecord::selectRaw('attendance_date, overall_status, COUNT(*) as total')
            ->whereBetween('attendance_date', [$startDay, $endDay])
            ->whereIn('overall_status', ['PRESENT', 'LATE'])
            ->groupBy('attendance_date', 'overall_status')
            ->get()
            ->groupBy(fn ($row) => $row->attendance_date instanceof CarbonInterface
                ? $row->attendance_date->toDateString()
                : (string) $row->attendance_date);

        for ($i = 6; $i >= 0; $i--) {
            $day = $selectedCarbon->copy()->subDays($i);
            $dayString = $day->toDateString();
            $dayRows = $trendCounts->get($dayString, collect());

            $chartLabels[] = $day->format('d M');
            $chartOnTime[] = (int) ($dayRows->firstWhere('overall_status', 'PRESENT')?->total ?? 0);
            $chartLate[] = (int) ($dayRows->firstWhere('overall_status', 'LATE')?->total ?? 0);
        }

        // Filter តាម status បន្ថែមប្រសិនបើមានការជ្រើសរើស
        if ($statusFilter) {
            $recordsData = $recordsData->filter(function ($item) use ($statusFilter) {
                return $item->status === $statusFilter;
            });
        }

        $departments = Department::all();

        return view('admin.attendance.dashboard', compact(
            'recordsData',
            'departments',
            'selectedDate',
            'departmentId',
            'employmentType',
            'statusFilter',
            'search',
            'totalStaffCount',
            'presentCount',
            'lateCount',
            'onTimeCount',
            'incompleteOrAbsentCount',
            'punctualityRate',
            'totalLateMinutesMonth',
            'pendingLeavesCount',
            'chartLabels',
            'chartOnTime',
            'chartLate'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'employment_type' => ['nullable', 'in:FULL_TIME,PART_TIME,INTERN'],
        ]);

        $startDate = $request->input('start_date', now('Asia/Phnom_Penh')->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now('Asia/Phnom_Penh')->toDateString());
        $departmentId = $validated['department_id'] ?? null;
        $employmentType = $validated['employment_type'] ?? null;

        // ទាញយកទិន្នន័យវត្តមានតាមចន្លោះកាលបរិច្ឆេទ
        $query = AttendanceRecord::with(['user.department', 'sessions'])
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->whereHas('user', function ($q) use ($departmentId, $employmentType) {
                if ($departmentId) {
                    $q->where('department_id', $departmentId);
                }
                if ($employmentType) {
                    $q->where('employment_type', $employmentType);
                }
            })
            ->orderBy('attendance_date', 'asc');

        $fileName = "Vattaman_Attendance_Report_{$startDate}_to_{$endDate}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // បញ្ចូល UTF-8 BOM ដើម្បីកុំឱ្យ Excel បែកពុម្ពអក្សរខ្មែរ
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // ក្បាលតារាង (Header Columns)
            fputcsv($handle, [
                'កាលបរិច្ឆេទ',
                'កូដបុគ្គលិក',
                'ឈ្មោះបុគ្គលិក',
                'ដេប៉ាតឺម៉ង់',
                'ប្រភេទការងារ',
                'ព្រឹក ចូល',
                'ព្រឹក ចេញ',
                'ព្រឹក យឺត (នាទី)',
                'រសៀល ចូល',
                'រសៀល ចេញ',
                'រសៀល យឺត (នាទី)',
                'យឺតសរុប (នាទី)',
                'ស្ថានភាពរួម',
            ]);

            // ទាញទិន្នន័យម្តង 200 records (Chunking) ការពារ Memory Exhaustion
            $query->chunk(200, function ($records) use ($handle) {
                foreach ($records as $record) {
                    $morning = $record->sessions->where('session_type', 'MORNING')->first();
                    $afternoon = $record->sessions->where('session_type', 'AFTERNOON')->first();

                    $statusText = match ($record->overall_status) {
                        'PRESENT' => 'មកទាន់ពេល',
                        'LATE' => 'មកយឺត',
                        'INCOMPLETE' => 'មិនពេញលេញ',
                        'EXCUSED' => 'មានច្បាប់',
                        'ABSENT' => 'អវត្តមាន',
                        'ADJUSTED' => 'បានកែសម្រួល',
                        default => $record->overall_status,
                    };

                    fputcsv($handle, [
                        $record->attendance_date->format('Y-m-d'),
                        $record->user?->employee_code ?? 'N/A',
                        $record->user?->name ?? 'N/A',
                        $record->user?->department?->name ?? 'N/A',
                        $record->user?->employment_type_khmer ?? 'N/A',
                        $morning?->check_in_time ?? '--:--',
                        $morning?->check_out_time ?? '--:--',
                        $morning?->late_minutes ?? 0,
                        $afternoon?->check_in_time ?? '--:--',
                        $afternoon?->check_out_time ?? '--:--',
                        $afternoon?->late_minutes ?? 0,
                        $record->total_late_minutes,
                        $statusText,
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * បង្ហាញទំព័ររបាយការណ៍វត្តមានប្រចាំខែទម្រង់ A4 សម្រាប់ Print / PDF
     */
    public function printMonthlyTimesheet(Request $request): View
    {
        $now = Carbon::now('Asia/Phnom_Penh');
        $selectedMonth = $request->input('month', $now->format('Y-m'));

        if (! preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = $now->format('Y-m');
        }

        try {
            $monthCarbon = Carbon::createFromFormat('Y-m', $selectedMonth, 'Asia/Phnom_Penh');
            if ($monthCarbon->format('Y-m') !== $selectedMonth) {
                throw new InvalidArgumentException('Invalid month');
            }
        } catch (InvalidArgumentException) {
            $selectedMonth = $now->format('Y-m');
            $monthCarbon = $now->copy()->startOfMonth();
        }

        [$year, $month] = explode('-', $selectedMonth);
        $departmentId = $request->input('department_id');
        $employmentType = $request->input('employment_type');

        $staffQuery = User::where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('name', 'staff'))
            ->with(['department', 'attendanceRecords' => function ($q) use ($year, $month) {
                $q->whereYear('attendance_date', $year)
                    ->whereMonth('attendance_date', $month);
            }]);

        if ($departmentId) {
            $staffQuery->where('department_id', $departmentId);
        }

        if ($employmentType) {
            $staffQuery->where('employment_type', $employmentType);
        }

        $staffMembers = $staffQuery->orderBy('name', 'asc')->get();

        $timesheetData = $staffMembers->map(function ($staff) {
            $records = $staff->attendanceRecords;

            $onTimeDays = $records->where('overall_status', 'PRESENT')->count();
            $lateDays = $records->where('overall_status', 'LATE')->count();
            $excusedDays = $records->where('overall_status', 'EXCUSED')->count();
            $absentDays = $records->where('overall_status', 'ABSENT')->count();
            $totalLateMinutes = (int) $records->sum('total_late_minutes');
            $totalRecorded = $records->count();

            $attendanceRate = $totalRecorded > 0
                ? (int) round((($onTimeDays + $lateDays) / $totalRecorded) * 100)
                : 0;

            return (object) [
                'staff' => $staff,
                'on_time_days' => $onTimeDays,
                'late_days' => $lateDays,
                'total_late_minutes' => $totalLateMinutes,
                'excused_days' => $excusedDays,
                'absent_days' => $absentDays,
                'total_recorded' => $totalRecorded,
                'rate' => $attendanceRate,
            ];
        });

        $departments = Department::orderBy('name', 'asc')->get();
        $selectedDepartment = $departmentId ? Department::find($departmentId) : null;

        return view('admin.attendance.print', compact(
            'timesheetData',
            'departments',
            'selectedDepartment',
            'selectedMonth',
            'monthCarbon',
            'departmentId',
            'employmentType'
        ));
    }
}
