<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Department;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    /**
     * Display the analytics and reports dashboard.
     */
    public function index(Request $request): View
    {
        $now = Carbon::now('Asia/Phnom_Penh');
        $selectedMonth = $request->input('month', $now->format('Y-m'));

        if (! preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = $now->format('Y-m');
        }

        [$year, $month] = explode('-', $selectedMonth);

        // ១. កំណត់ត្រាវត្តមានទាំងអស់ក្នុងខែ
        $monthlyRecords = AttendanceRecord::with(['user.department', 'sessions'])
            ->whereYear('attendance_date', $year)
            ->whereMonth('attendance_date', $month)
            ->get();

        $totalRecords = $monthlyRecords->count();
        $onTimeCount = $monthlyRecords->where('overall_status', 'PRESENT')->count();
        $lateCount = $monthlyRecords->where('overall_status', 'LATE')->count();
        $leaveCount = $monthlyRecords->where('overall_status', 'EXCUSED')->count();
        $absentCount = $monthlyRecords->where('overall_status', 'ABSENT')->count();
        $totalLateMinutes = (int) $monthlyRecords->where('overall_status', 'LATE')->sum('total_late_minutes');

        $onTimeRate = $totalRecords > 0 ? (int) round(($onTimeCount / $totalRecords) * 100) : 0;
        $lateRate = $totalRecords > 0 ? (int) round(($lateCount / $totalRecords) * 100) : 0;

        // ២. បុគ្គលិកឆ្នើមដែលមកទាន់ពេលច្រើនជាងគេ (Top 5 Punctual Staff)
        $topPunctualStaff = User::where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('name', 'staff'))
            ->with(['department', 'attendanceRecords' => function ($q) use ($year, $month) {
                $q->whereYear('attendance_date', $year)
                    ->whereMonth('attendance_date', $month)
                    ->where('overall_status', 'PRESENT');
            }])
            ->get()
            ->map(function ($staff) {
                return (object) [
                    'staff' => $staff,
                    'on_time_days' => $staff->attendanceRecords->count(),
                ];
            })
            ->sortByDesc('on_time_days')
            ->take(5);

        // ៣. បុគ្គលិកដែលមានចំនួននាទីយឺតច្រើនជាងគេក្នុងខែ (Top 5 Late Minutes)
        $topLateStaff = User::where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('name', 'staff'))
            ->with(['department', 'attendanceRecords' => function ($q) use ($year, $month) {
                $q->whereYear('attendance_date', $year)
                    ->whereMonth('attendance_date', $month)
                    ->where('overall_status', 'LATE');
            }])
            ->get()
            ->map(function ($staff) {
                return (object) [
                    'staff' => $staff,
                    'late_days' => $staff->attendanceRecords->count(),
                    'total_late_minutes' => (int) $staff->attendanceRecords->sum('total_late_minutes'),
                ];
            })
            ->filter(fn ($item) => $item->total_late_minutes > 0)
            ->sortByDesc('total_late_minutes')
            ->take(5);

        // ៤. ស្ថិតិវត្តមានតាមដេប៉ាតឺម៉ង់នីមួយៗ (Department Breakdown)
        $departmentStats = Department::withCount(['users' => fn ($q) => $q->where('is_active', true)])
            ->get()
            ->map(function ($dept) use ($monthlyRecords) {
                $deptRecords = $monthlyRecords->filter(fn ($r) => $r->user?->department_id === $dept->id);
                $total = $deptRecords->count();
                $onTime = $deptRecords->where('overall_status', 'PRESENT')->count();

                return (object) [
                    'name' => $dept->name,
                    'code' => $dept->code,
                    'staff_count' => $dept->users_count,
                    'attendance_records' => $total,
                    'on_time_count' => $onTime,
                    'rate' => $total > 0 ? (int) round(($onTime / $total) * 100) : 0,
                ];
            });

        return view('admin.analytics.index', compact(
            'selectedMonth',
            'totalRecords',
            'onTimeCount',
            'lateCount',
            'leaveCount',
            'absentCount',
            'totalLateMinutes',
            'onTimeRate',
            'lateRate',
            'topPunctualStaff',
            'topLateStaff',
            'departmentStats'
        ));
    }
}
