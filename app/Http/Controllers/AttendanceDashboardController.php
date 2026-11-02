<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Department;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceDashboardController extends Controller
{
    public function index(Request $request)
    {
        // យកកាលបរិច្ឆេទដែលបានជ្រើសរើស ឬថ្ងៃនេះជាលំនាំដើម (Asia/Phnom_Penh)
        $selectedDate = $request->input('date', Carbon::now('Asia/Phnom_Penh')->toDateString());
        $departmentId = $request->input('department_id');
        $statusFilter = $request->input('status');
        $search = $request->input('search');

        // ១. ទាញយកបុគ្គលិកសកម្មទាំងអស់
        $staffQuery = User::where('is_active', true)
            ->whereHas('role', function ($q) {
                $q->where('name', 'staff');
            })
            ->with(['department', 'attendanceRecords' => function ($query) use ($selectedDate) {
                $query->where('attendance_date', $selectedDate)->with('sessions');
            }]);

        if ($departmentId) {
            $staffQuery->where('department_id', $departmentId);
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

        $recordsData = $allStaff->map(function ($staff) use (&$presentCount, &$lateCount, &$onTimeCount, &$incompleteOrAbsentCount) {
            $record = $staff->attendanceRecords->first();
            $morningSession = $record?->sessions->where('session_type', 'MORNING')->first();
            $afternoonSession = $record?->sessions->where('session_type', 'AFTERNOON')->first();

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
                    $presentCount++;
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
                'status' => $status,
                'total_late' => $totalLate,
            ];
        });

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
            'statusFilter',
            'search',
            'totalStaffCount',
            'presentCount',
            'lateCount',
            'onTimeCount',
            'incompleteOrAbsentCount'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $startDate = $request->input('start_date', now('Asia/Phnom_Penh')->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now('Asia/Phnom_Penh')->toDateString());
        $departmentId = $request->input('department_id');

        // ទាញយកទិន្នន័យវត្តមានតាមចន្លោះកាលបរិច្ឆេទ
        $query = AttendanceRecord::with(['user.department', 'sessions'])
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->whereHas('user', function ($q) use ($departmentId) {
                if ($departmentId) {
                    $q->where('department_id', $departmentId);
                }
            })
            ->orderBy('attendance_date', 'asc');

        $fileName = "FLC_Attendance_Report_{$startDate}_to_{$endDate}.csv";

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
}
