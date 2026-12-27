<?php

use App\Http\Controllers\AdminLeaveController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AdminTaskController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AttendanceAdjustmentController;
use App\Http\Controllers\AttendanceDashboardController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\QrAttendanceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\WorkScheduleController;
use App\Models\AttendanceRecord;
use App\Services\VattamanAiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// -----------------------------------------------------------------------------
// Public Routes (Guests Only)
// -----------------------------------------------------------------------------
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();

        return $user->isStaff()
            ? redirect()->route('staff.dashboard')
            : redirect()->route('admin.attendance.dashboard');
    }

    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// -----------------------------------------------------------------------------
// Authenticated Routes (Staff & Admins)
// -----------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // -------------------------------------------------------------------------
    // 1. Staff Routes (អាចចូលបានទាំង Staff និង Admin ដើម្បីតេស្ត)
    // -------------------------------------------------------------------------
    Route::middleware('role:staff,hr_admin,system_admin')->prefix('staff')->name('staff.')->group(function () {
        Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
        Route::put('/password', [StaffDashboardController::class, 'updatePassword'])->name('password.update');
        Route::post('/scan/verify', [QrAttendanceController::class, 'verifyScan'])->name('scan.verify');
        Route::get('/report/export', function (Request $request) {
            $validated = $request->validate([
                'month' => ['nullable', 'date_format:Y-m'],
            ]);

            $month = $validated['month'] ?? Carbon::now('Asia/Phnom_Penh')->format('Y-m');
            $start = Carbon::createFromFormat('Y-m', $month, 'Asia/Phnom_Penh')->startOfMonth();
            $end = Carbon::createFromFormat('Y-m', $month, 'Asia/Phnom_Penh')->endOfMonth();
            $user = auth()->user();

            $records = AttendanceRecord::with('sessions')
                ->where('user_id', $user->id)
                ->whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])
                ->orderBy('attendance_date')
                ->get();

            $fileName = 'vattaman_my_report_'.($user->employee_code ?? $user->id).'_'.$month.'.csv';
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            ];

            $callback = function () use ($records, $user) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                fputcsv($file, ['បុគ្គលិក', $user->name.' ('.($user->employee_code ?? '').')']);
                fputcsv($file, []);
                fputcsv($file, ['កាលបរិច្ឆេទ', 'ព្រឹក ចូល', 'ព្រឹក ចេញ', 'រសៀល ចូល', 'រសៀល ចេញ', 'នាទីយឺត', 'ស្ថានភាព']);

                foreach ($records as $rec) {
                    $m = $rec->sessions->where('session_type', 'MORNING')->first();
                    $a = $rec->sessions->where('session_type', 'AFTERNOON')->first();

                    fputcsv($file, [
                        $rec->attendance_date->format('Y-m-d'),
                        $m?->check_in_time ? Carbon::parse($m->check_in_time)->format('H:i') : '-',
                        $m?->check_out_time ? Carbon::parse($m->check_out_time)->format('H:i') : '-',
                        $a?->check_in_time ? Carbon::parse($a->check_in_time)->format('H:i') : '-',
                        $a?->check_out_time ? Carbon::parse($a->check_out_time)->format('H:i') : '-',
                        (int) $rec->total_late_minutes,
                        $rec->overall_status,
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        })->name('report.export');

        // Leave Requests
        Route::post('/leave-requests', [LeaveRequestController::class, 'store'])->name('leave.store');
        Route::delete('/leave-requests/{leaveRequest}', [LeaveRequestController::class, 'cancel'])->name('leave.cancel');

        // Staff Tasks & To-Do Planner
        Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
        Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
        Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    });

    // -------------------------------------------------------------------------
    // 2. Admin & HR Routes (គ្រប់គ្រងក្នុង Group តែមួយ គ្មានការស្ទួន)
    // -------------------------------------------------------------------------
    Route::middleware('role:hr_admin,system_admin')->prefix('admin')->name('admin.')->group(function () {

        // Dashboards
        Route::get('/dashboard', [AttendanceDashboardController::class, 'index'])->name('dashboard');
        Route::get('/attendance/dashboard', [AttendanceDashboardController::class, 'index'])->name('attendance.dashboard');

        // Attendance Actions: Export CSV & Manual Adjustment
        Route::get('/attendance/export', [AttendanceDashboardController::class, 'exportCsv'])->name('attendance.export');
        Route::get('/attendance/print', [AttendanceDashboardController::class, 'printMonthlyTimesheet'])->name('attendance.print');
        Route::post('/attendance/adjust', [AttendanceAdjustmentController::class, 'store'])->name('attendance.adjust');

        // Leave Management (ពិនិត្យ & អនុម័តច្បាប់ឈប់សម្រាក)
        Route::get('/leaves', [AdminLeaveController::class, 'index'])->name('leaves.index');
        Route::patch('/leaves/{leaveRequest}/approve', [AdminLeaveController::class, 'approve'])->name('leaves.approve');
        Route::patch('/leaves/{leaveRequest}/reject', [AdminLeaveController::class, 'reject'])->name('leaves.reject');

        // Staff CRUD Management
        Route::resource('staff', StaffController::class)->except(['show']);
        Route::patch('staff/{staff}/toggle', [StaffController::class, 'toggleStatus'])->name('staff.toggle');

        // Department Management (ដេប៉ាតឺម៉ង់)
        Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
        Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
        Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
        Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');

        // Public Holidays Calendar (ថ្ងៃបុណ្យជាតិ)
        Route::get('/holidays', [HolidayController::class, 'index'])->name('holidays.index');
        Route::post('/holidays', [HolidayController::class, 'store'])->name('holidays.store');
        Route::delete('/holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');

        // Analytics & Reports (ស្ថិតិ & របាយការណ៍)
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

        // Staff Tasks Overview (តាមដានកិច្ចការបុគ្គលិក)
        Route::get('/tasks', [AdminTaskController::class, 'index'])->name('tasks.index');

        // Dynamic QR Office Kiosk
        Route::get('/qr/kiosk', [QrAttendanceController::class, 'showKiosk'])->name('qr.kiosk');
        Route::get('/qr/active-token', [QrAttendanceController::class, 'getActiveToken'])->name('qr.active-token');

        // Audit Logs (ប្រវត្តិកែប្រែវត្តមាន)
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

        // System Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Admin Profile & Password
        Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');

        // Work Schedules
        Route::get('/schedules', [WorkScheduleController::class, 'index'])->name('schedules.index');
        Route::post('/schedules', [WorkScheduleController::class, 'store'])->name('schedules.store');
        Route::post('/schedules/assign', [WorkScheduleController::class, 'assignToStaff'])->name('schedules.assign');
    });

    Route::post('/ai/chat', function (Request $request, VattamanAiService $aiService) {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $reply = $aiService->ask($request->user(), $validated['message']);

        return response()->json([
            'success' => true,
            'reply' => $reply,
        ]);
    })->middleware('throttle:30,1')->name('ai.chat');
});
