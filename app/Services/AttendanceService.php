<?php

namespace App\Services;

use App\Models\AttendanceEvent;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Models\WorkScheduleSession;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    /**
     * ដំណើរការកត់ត្រាវត្តមាន Check-in ឬ Check-out ដោយប្រើ DB Transaction & Lock
     */
    public function recordAttendance(User $user, ?string $ipAddress = null, ?string $userAgent = null): array
    {
        return DB::transaction(function () use ($user, $ipAddress, $userAgent) {
            $now = Carbon::now('Asia/Phnom_Penh');
            $today = $now->toDateString();
            $currentTimeStr = $now->toTimeString(); // 'H:i:s'

            // ១. ទាញយក Work Schedule សកម្មរបស់បុគ្គលិក[cite: 7]
            $schedule = $this->getUserSchedule($user, $today);
            if (! $schedule) {
                throw new Exception('មិនមានកាលវិភាគការងារដែលត្រូវអនុវត្តសម្រាប់ថ្ងៃនេះឡើយ!');
            }

            // ២. កំណត់ Session ព្រឹក ឬរសៀល (ផ្អែកលើ Scan Window)
            $matchedSession = $this->resolveActiveSession($schedule, $currentTimeStr);
            if (! $matchedSession) {
                throw new Exception('បច្ចុប្បន្នមិនស្ថិតក្នុងចន្លោះពេលអនុញ្ញាតឱ្យស្កេន (Scan Window) ណាមួយឡើយ!');
            }

            // ៣. ទាញយក ឬបង្កើត AttendanceRecord ប្រចាំថ្ងៃ (Lock for update ដើម្បីការពារ Concurrency)[cite: 2, 7]
            $attendanceRecord = AttendanceRecord::where('user_id', $user->id)
                ->where('attendance_date', $today)
                ->lockForUpdate()
                ->first();

            if (! $attendanceRecord) {
                $attendanceRecord = AttendanceRecord::create([
                    'user_id' => $user->id,
                    'work_schedule_id' => $schedule->id,
                    'attendance_date' => $today,
                    'overall_status' => 'PRESENT',
                    'total_late_minutes' => 0,
                ]);
            }

            // ៤. ទាញយក ឬបង្កើត AttendanceSession សម្រាប់ Session ជាក់ស្តែង[cite: 7]
            $attendanceSession = AttendanceSession::where('attendance_record_id', $attendanceRecord->id)
                ->where('session_type', $matchedSession->session_type)
                ->lockForUpdate()
                ->first();

            if (! $attendanceSession) {
                $attendanceSession = AttendanceSession::create([
                    'attendance_record_id' => $attendanceRecord->id,
                    'session_type' => $matchedSession->session_type,
                    'session_status' => 'INCOMPLETE',
                ]);
            }

            // ៥. ពិនិត្យសកម្មភាពស្កេន (Check-in ឬ Check-out)
            // ប្រសិនបើមិនទាន់ Check-in ទេ -> កត់ត្រា CHECK-IN
            if (is_null($attendanceSession->check_in_time)) {
                return $this->handleCheckIn($attendanceRecord, $attendanceSession, $matchedSession, $now, $user, $ipAddress, $userAgent);
            }

            // ប្រសិនបើបាន Check-in រួចហើយ តែមិនទាន់ Check-out -> កត់ត្រា CHECK-OUT
            if (is_null($attendanceSession->check_out_time)) {
                return $this->handleCheckOut($attendanceRecord, $attendanceSession, $matchedSession, $now, $user, $ipAddress, $userAgent);
            }

            // ប្រសិនបើបាន Check-in និង Check-out រួចរាល់ទាំងពីរ -> បដិសេធការស្កេនលើកទី ៣
            throw new Exception("អ្នកបានស្កេនបញ្ចប់វត្តមានសម្រាប់វេន {$matchedSession->session_type} រួចរាល់ហើយ!");
        });
    }

    /**
     * ដំណើរការ Check-in និងគណនា Late តាម Mode B
     */
    protected function handleCheckIn(
        AttendanceRecord $record,
        AttendanceSession $session,
        WorkScheduleSession $matchedSession,
        Carbon $now,
        User $user,
        ?string $ipAddress,
        ?string $userAgent
    ): array {
        $scheduledStartTime = Carbon::parse($now->toDateString().' '.$matchedSession->start_time, 'Asia/Phnom_Penh');
        $thresholdMinutes = (int) SystemSetting::get('late.threshold_minutes', 30); // 30 នាទី

        $lateMinutes = 0;
        $sessionStatus = 'ON_TIME';

        // គណនាយឺតតាម Mode B (Flag after threshold):[cite: 5, 10]
        // បើស្កេនលើស Scheduled Start Time + 30 នាទី -> គិតយឺតរាប់ពី Scheduled Start Time មកវិញ[cite: 5, 10]
        $lateCutoff = $scheduledStartTime->copy()->addMinutes($thresholdMinutes);

        if ($now->greaterThan($lateCutoff)) {
            // គិតចំនួននាទីយឺតរាប់ពី 08:00 ឬ 14:00 (កាត់វិនាទីចោល)[cite: 5, 10]
            $lateMinutes = max(0, (int) floor(($now->getTimestamp() - $scheduledStartTime->getTimestamp()) / 60));
            $sessionStatus = 'LATE';
        }

        // Update AttendanceSession[cite: 7]
        $session->update([
            'check_in_time' => $now->toTimeString(),
            'late_minutes' => $lateMinutes,
            'session_status' => $sessionStatus,
        ]);

        // បង្កើត Event កត់ត្រាចូល[cite: 7]
        AttendanceEvent::create([
            'attendance_session_id' => $session->id,
            'user_id' => $user->id,
            'event_type' => 'CHECK_IN',
            'recorded_at' => $now->copy()->setTimezone('UTC'), // រក្សាទុកជា UTC[cite: 7]
            'source' => 'QR_SCAN',
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        // Update សរុបនាទីយឺត និង Status ក្នុង AttendanceRecord ប្រចាំថ្ងៃ[cite: 7]
        $this->syncOverallAttendanceRecord($record);

        $msg = "Check-in វេន {$matchedSession->session_type} ជោគជ័យ!";
        if ($sessionStatus === 'LATE') {
            $msg .= " (អ្នកមកយឺតចំនួន {$lateMinutes} នាទី)";
        }

        return [
            'type' => 'CHECK_IN',
            'session' => $matchedSession->session_type,
            'time' => $now->format('H:i:s'),
            'late_minutes' => $lateMinutes,
            'status' => $sessionStatus,
            'message' => $msg,
        ];
    }

    /**
     * ដំណើរការ Check-out ជាមួយ Cooldown ២ នាទី
     */
    protected function handleCheckOut(
        AttendanceRecord $record,
        AttendanceSession $session,
        WorkScheduleSession $matchedSession,
        Carbon $now,
        User $user,
        ?string $ipAddress,
        ?string $userAgent
    ): array {
        // ពិនិត្យ Cooldown ២ នាទី រវាង Check-in និង Check-out[cite: 4]
        $checkInDateTime = Carbon::parse($record->attendance_date->toDateString().' '.$session->check_in_time, 'Asia/Phnom_Penh');
        $cooldownMinutes = (int) SystemSetting::get('scan.cooldown_minutes', 2);

        if ($now->diffInSeconds($checkInDateTime) < ($cooldownMinutes * 60)) {
            $remainingSeconds = ($cooldownMinutes * 60) - $now->diffInSeconds($checkInDateTime);
            throw new Exception("សូមរង់ចាំរយៈពេល {$remainingSeconds} វិនាទីទៀត ទើបអាចស្កេន Check-out បាន!");
        }

        $scheduledEndTime = Carbon::parse($now->toDateString().' '.$matchedSession->end_time, 'Asia/Phnom_Penh');
        $earlyLeaveMinutes = 0;

        // ពិនិត្យការចេញមុនម៉ោង (Early Leave)
        if ($now->lessThan($scheduledEndTime)) {
            $earlyLeaveMinutes = max(0, (int) floor(($scheduledEndTime->getTimestamp() - $now->getTimestamp()) / 60));
        }

        // Update AttendanceSession[cite: 7]
        $session->update([
            'check_out_time' => $now->toTimeString(),
            'early_leave_minutes' => $earlyLeaveMinutes,
            'session_status' => ($session->session_status === 'LATE') ? 'LATE' : 'ON_TIME',
        ]);

        // បង្កើត Event កត់ត្រាចេញ[cite: 7]
        AttendanceEvent::create([
            'attendance_session_id' => $session->id,
            'user_id' => $user->id,
            'event_type' => 'CHECK_OUT',
            'recorded_at' => $now->copy()->setTimezone('UTC'), // UTC[cite: 7]
            'source' => 'QR_SCAN',
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        $this->syncOverallAttendanceRecord($record);

        $msg = "Check-out វេន {$matchedSession->session_type} ជោគជ័យ!";
        if ($earlyLeaveMinutes > 0) {
            $msg .= " (ចេញមុនម៉ោង {$earlyLeaveMinutes} នាទី)";
        }

        return [
            'type' => 'CHECK_OUT',
            'session' => $matchedSession->session_type,
            'time' => $now->format('H:i:s'),
            'early_leave_minutes' => $earlyLeaveMinutes,
            'status' => $session->session_status,
            'message' => $msg,
        ];
    }

    /**
     * គណនា និង Update សរុបស្ថានភាពប្រចាំថ្ងៃ[cite: 7]
     */
    protected function syncOverallAttendanceRecord(AttendanceRecord $record): void
    {
        $sessions = $record->sessions()->get();
        $totalLate = $sessions->sum('late_minutes');

        $hasLate = $sessions->contains('session_status', 'LATE');
        $hasIncomplete = $sessions->contains('check_out_time', null);

        $overallStatus = 'PRESENT';
        if ($hasLate) {
            $overallStatus = 'LATE';
        } elseif ($hasIncomplete) {
            $overallStatus = 'INCOMPLETE';
        }

        $record->update([
            'total_late_minutes' => $totalLate,
            'overall_status' => $overallStatus,
        ]);
    }

    /**
     * កំណត់ Session ដែលត្រូវនឹងម៉ោងជាក់ស្តែង[cite: 4]
     */
    protected function resolveActiveSession(WorkSchedule $schedule, string $currentTime): ?WorkScheduleSession
    {
        return $schedule->sessions()
            ->where('scan_start_time', '<=', $currentTime)
            ->where('scan_end_time', '>=', $currentTime)
            ->first();
    }

    /**
     * ទាញយក Work Schedule របស់បុគ្គលិក[cite: 7]
     */
    protected function getUserSchedule(User $user, string $date): ?WorkSchedule
    {
        $assignment = $user->scheduleAssignments()
            ->where('effective_date', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $date);
            })
            ->latest('effective_date')
            ->first();
        if ($assignment) {
            return $assignment->workSchedule;
        }

        // ប្រសិនបើគ្មាន assignment យក Schedule សកម្មដំបូងគេធ្វើជា Default[cite: 7]
        return WorkSchedule::where('is_active', true)->first();
    }
}
