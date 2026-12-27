<?php

namespace App\Http\Controllers;

use App\Models\AttendanceAdjustment;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\WorkSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceAdjustmentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'attendance_date' => ['required', 'date'],
            'session_type' => ['required', 'in:MORNING,AFTERNOON'],
            'check_in_time' => ['nullable', 'date_format:H:i'],
            'check_out_time' => ['nullable', 'date_format:H:i'],
            'late_minutes' => ['nullable', 'integer', 'min:0'],
            'session_status' => ['required', 'in:ON_TIME,LATE,INCOMPLETE,EXCUSED,ABSENT'],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'reason.required' => 'សូមបញ្ជាក់ពីមូលហេតុនៃការកែសម្រួលវត្តមាន',
            'reason.min' => 'មូលហេតុត្រូវមានយ៉ាងតិច ៥ តួអក្សរ',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $user = User::findOrFail($validated['user_id']);
            $date = $validated['attendance_date'];

            // ១. ស្វែងរក ឬបង្កើត AttendanceRecord ប្រចាំថ្ងៃ
            $record = AttendanceRecord::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'attendance_date' => $date,
                ],
                [
                    'work_schedule_id' => WorkSchedule::where('is_active', true)->value('id'),
                    'overall_status' => 'PRESENT',
                    'total_late_minutes' => 0,
                ]
            );

            // ២. ស្វែងរក ឬបង្កើត AttendanceSession
            $session = AttendanceSession::firstOrNew([
                'attendance_record_id' => $record->id,
                'session_type' => $validated['session_type'],
            ]);

            // រក្សាទុកតម្លៃដើមមុនកែប្រែ (Before Values)
            $beforeValues = [
                'check_in_time' => $session->check_in_time,
                'check_out_time' => $session->check_out_time,
                'late_minutes' => $session->late_minutes,
                'session_status' => $session->session_status,
            ];

            // ធ្វើបច្ចុប្បន្នភាព Session
            $session->check_in_time = $validated['check_in_time'] ? Carbon::createFromFormat('H:i', $validated['check_in_time'])->format('H:i:s') : null;
            $session->check_out_time = $validated['check_out_time'] ? Carbon::createFromFormat('H:i', $validated['check_out_time'])->format('H:i:s') : null;
            $session->late_minutes = $validated['late_minutes'] ?? 0;
            $session->session_status = $validated['session_status'];
            $session->save();

            $afterValues = [
                'check_in_time' => $session->check_in_time,
                'check_out_time' => $session->check_out_time,
                'late_minutes' => $session->late_minutes,
                'session_status' => $session->session_status,
            ];

            // ៣. សរុបនាទីយឺត និង Status ឡើងវិញក្នុង AttendanceRecord
            $allSessions = $record->sessions()->get();
            $totalLate = $allSessions->sum('late_minutes');
            $hasLate = $allSessions->contains('session_status', 'LATE');
            $hasIncomplete = $allSessions->contains('session_status', 'INCOMPLETE');
            $hasAbsent = $allSessions->contains('session_status', 'ABSENT');
            $allExcused = $allSessions->isNotEmpty() && $allSessions->every(fn ($s) => $s->session_status === 'EXCUSED');
            $allAbsentOrExcused = $allSessions->isNotEmpty() && $allSessions->every(fn ($s) => in_array($s->session_status, ['ABSENT', 'EXCUSED']));

            $overallStatus = 'PRESENT';
            if ($allExcused) {
                $overallStatus = 'EXCUSED';
            } elseif ($allAbsentOrExcused) {
                $overallStatus = 'ABSENT';
            } elseif ($hasLate) {
                $overallStatus = 'LATE';
            } elseif ($hasIncomplete) {
                $overallStatus = 'INCOMPLETE';
            } elseif ($hasAbsent) {
                $overallStatus = 'ABSENT';
            }

            $record->update([
                'total_late_minutes' => $totalLate,
                'overall_status' => $overallStatus,
            ]);

            // ៤. កត់ត្រាក្នុងតារាង attendance_adjustments
            AttendanceAdjustment::create([
                'attendance_record_id' => $record->id,
                'adjusted_by_user_id' => auth()->id(),
                'before_values' => $beforeValues,
                'after_values' => $afterValues,
                'reason' => $validated['reason'],
            ]);

            // ៥. កត់ត្រាក្នុងតារាង audit_logs សម្រាប់តាមដានសកម្មភាព Admin/HR
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'MANUAL_ATTENDANCE_ADJUSTMENT',
                'entity_type' => AttendanceRecord::class,
                'entity_id' => $record->id,
                'old_values' => $beforeValues,
                'new_values' => array_merge($afterValues, ['reason' => $validated['reason']]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return back()->with('success', "បានកែសម្រួលវត្តមានជូនបុគ្គលិក {$user->name} ដោយជោគជ័យ!");
        });
    }
}
