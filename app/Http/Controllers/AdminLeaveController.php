<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\LeaveRequest;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminLeaveController extends Controller
{
    /**
     * បង្ហាញបញ្ជីពាក្យសុំច្បាប់សម្រាកទាំងអស់សម្រាប់ HR / Admin
     */
    public function index(Request $request): View
    {
        $allowedStatuses = ['ALL', 'PENDING', 'APPROVED', 'REJECTED'];
        $rawStatus = strtoupper((string) $request->input('status', 'ALL'));
        $status = in_array($rawStatus, $allowedStatuses, true) ? $rawStatus : 'ALL';
        $departmentId = $request->input('department_id');
        $search = $request->input('search');

        $query = LeaveRequest::with(['user.department', 'user.role', 'actionBy'])
            ->when($status !== 'ALL', function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($departmentId, function ($q) use ($departmentId) {
                $q->whereHas('user', function ($uq) use ($departmentId) {
                    $uq->where('department_id', $departmentId);
                });
            })
            ->when($search, function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%")
                        ->orWhere('employee_code', 'like', "%{$search}%");
                });
            });

        $leaveRequests = $query->latest()->orderByDesc('id')->paginate(15)->withQueryString();

        $departments = Department::all();

        // ស្ថិតិសង្ខេប
        $pendingCount = LeaveRequest::where('status', 'PENDING')->count();
        $approvedThisMonth = LeaveRequest::where('status', 'APPROVED')
            ->whereMonth('start_date', now('Asia/Phnom_Penh')->month)
            ->whereYear('start_date', now('Asia/Phnom_Penh')->year)
            ->count();
        $rejectedThisMonth = LeaveRequest::where('status', 'REJECTED')
            ->whereMonth('start_date', now('Asia/Phnom_Penh')->month)
            ->whereYear('start_date', now('Asia/Phnom_Penh')->year)
            ->count();

        return view('admin.leaves.index', compact(
            'leaveRequests',
            'departments',
            'status',
            'departmentId',
            'search',
            'pendingCount',
            'approvedThisMonth',
            'rejectedThisMonth'
        ));
    }

    /**
     * អនុម័តសំណើសុំច្បាប់ និងកត់ត្រាវត្តមានជា EXCUSED ដោយស្វ័យប្រវត្តិ
     */
    public function approve(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $validated = $request->validate([
            'action_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $processed = DB::transaction(function () use ($leaveRequest, $validated, $request): bool {
            $locked = LeaveRequest::whereKey($leaveRequest->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isPending()) {
                return false;
            }

            $locked->update([
                'status' => 'APPROVED',
                'action_by_user_id' => Auth::id(),
                'action_at' => now(),
                'action_reason' => $validated['action_reason'] ?? 'បានអនុម័ត',
            ]);

            // កត់ត្រាវត្តមានជា EXCUSED គ្រប់ថ្ងៃធ្វើការដែលបានសុំច្បាប់
            $period = CarbonPeriod::create($locked->start_date, $locked->end_date);
            foreach ($period as $date) {
                if ($date->isWeekend()) {
                    continue;
                }

                $dateStr = $date->toDateString();

                $record = AttendanceRecord::firstOrCreate(
                    [
                        'user_id' => $locked->user_id,
                        'attendance_date' => $dateStr,
                    ],
                    [
                        'overall_status' => 'EXCUSED',
                        'total_late_minutes' => 0,
                    ]
                );

                if (in_array($locked->session_type, ['FULL_DAY', 'MORNING'])) {
                    AttendanceSession::updateOrCreate(
                        ['attendance_record_id' => $record->id, 'session_type' => 'MORNING'],
                        ['session_status' => 'EXCUSED']
                    );
                }

                if (in_array($locked->session_type, ['FULL_DAY', 'AFTERNOON'])) {
                    AttendanceSession::updateOrCreate(
                        ['attendance_record_id' => $record->id, 'session_type' => 'AFTERNOON'],
                        ['session_status' => 'EXCUSED']
                    );
                }

                $allSessions = $record->sessions()->get();
                if ($locked->session_type === 'FULL_DAY' || $allSessions->every(fn ($s) => $s->session_status === 'EXCUSED')) {
                    $record->update(['overall_status' => 'EXCUSED']);
                }
            }

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'LEAVE_APPROVED',
                'entity_type' => LeaveRequest::class,
                'entity_id' => $locked->id,
                'old_values' => ['status' => 'PENDING'],
                'new_values' => [
                    'status' => 'APPROVED',
                    'staff_name' => $locked->user?->name,
                    'leave_type' => $locked->leave_type,
                    'dates' => $locked->start_date->format('d/m/Y').' - '.$locked->end_date->format('d/m/Y'),
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return true;
        });

        if (! $processed) {
            return back()->with('error', 'សំណើសុំច្បាប់នេះត្រូវបានចាត់ចែងរួចរាល់ហើយ!');
        }

        return back()->with('success', "បានអនុម័តច្បាប់សម្រាកជូនបុគ្គលិក [{$leaveRequest->user?->name}] ដោយជោគជ័យ! ប្រព័ន្ធបានកត់ត្រាវត្តមានជា [EXCUSED] រួចរាល់។");
    }

    /**
     * បដិសេធសំណើសុំច្បាប់
     */
    public function reject(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $validated = $request->validate([
            'action_reason' => ['required', 'string', 'max:500'],
        ], [
            'action_reason.required' => 'សូមបញ្ជាក់មូលហេតុនៃការបដិសេធ',
            'action_reason.max' => 'មូលហេតុមិនអាចលើសពី ៥០០ តួអក្សរឡើយ',
        ]);

        $processed = DB::transaction(function () use ($leaveRequest, $validated, $request): bool {
            $locked = LeaveRequest::whereKey($leaveRequest->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isPending()) {
                return false;
            }

            $locked->update([
                'status' => 'REJECTED',
                'action_by_user_id' => Auth::id(),
                'action_at' => now(),
                'action_reason' => $validated['action_reason'],
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'LEAVE_REJECTED',
                'entity_type' => LeaveRequest::class,
                'entity_id' => $locked->id,
                'old_values' => ['status' => 'PENDING'],
                'new_values' => [
                    'status' => 'REJECTED',
                    'staff_name' => $locked->user?->name,
                    'reason' => $validated['action_reason'],
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return true;
        });

        if (! $processed) {
            return back()->with('error', 'សំណើសុំច្បាប់នេះត្រូវបានចាត់ចែងរួចរាល់ហើយ!');
        }

        return back()->with('success', "បានបដិសេធសំណើសុំច្បាប់សម្រាករបស់បុគ្គលិក [{$leaveRequest->user?->name}] រួចរាល់!");
    }
}
