<?php

namespace App\Console\Commands;

use App\Models\AttendanceRecord;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\WorkSchedule;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MarkDailyAbsentStaff extends Command
{
    protected $signature = 'attendance:mark-absent {date?}';

    protected $description = 'សម្គាល់ស្ថានភាព ABSENT ដោយស្វ័យប្រវត្តិចំពោះបុគ្គលិកដែលមិនបានស្កេនវត្តមានប្រចាំថ្ងៃ (រំលងថ្ងៃចុងសប្តាហ៍ ថ្ងៃបុណ្យ និងការសុំច្បាប់)';

    public function handle()
    {
        $targetCarbon = $this->argument('date')
            ? Carbon::parse($this->argument('date'), 'Asia/Phnom_Penh')
            : Carbon::now('Asia/Phnom_Penh');

        $targetDate = $targetCarbon->toDateString();

        $this->info("ចាប់ផ្តើមដំណើរការពិនិត្យអវត្តមានសម្រាប់កាលបរិច្ឆេទ៖ {$targetDate}");

        // ១. ពិនិត្យមើលថាតើជាថ្ងៃចុងសប្តាហ៍ (សៅរ៍ ឬអាទិត្យ) ដែរឬទេ
        if ($targetCarbon->isWeekend()) {
            $this->info("កាលបរិច្ឆេទ {$targetDate} គឺជាថ្ងៃចុងសប្តាហ៍ (Weekend)។ ប្រព័ន្ធរំលងការកត់ត្រា ABSENT។");

            return Command::SUCCESS;
        }

        // ២. ពិនិត្យមើលថាតើជាថ្ងៃឈប់សម្រាកបុណ្យជាតិ (Public Holiday) ដែរឬទេ
        $holiday = Holiday::whereDate('holiday_date', $targetDate)->first();
        if ($holiday) {
            $this->info("កាលបរិច្ឆេទ {$targetDate} គឺជាថ្ងៃបុណ្យជាតិ [{$holiday->title}]។ ប្រព័ន្ធរំលងការកត់ត្រា ABSENT។");

            return Command::SUCCESS;
        }

        // ៣. ទាញយកបុគ្គលិកសកម្មទាំងអស់ដែលមាន Role ជា staff
        $staffUsers = User::where('is_active', true)
            ->whereHas('role', function ($q) {
                $q->where('name', 'staff');
            })
            ->with(['scheduleAssignments' => function ($q) use ($targetDate) {
                $q->where('effective_date', '<=', $targetDate)
                    ->where(function ($sub) use ($targetDate) {
                        $sub->whereNull('end_date')->orWhere('end_date', '>=', $targetDate);
                    })
                    ->orderByDesc('effective_date')
                    ->orderByDesc('id');
            }])
            ->get();

        $defaultScheduleId = WorkSchedule::where('is_active', true)->value('id');
        $existingUserIds = AttendanceRecord::where('attendance_date', $targetDate)
            ->pluck('user_id')
            ->flip();
        $approvedLeaveUserIds = LeaveRequest::where('status', 'APPROVED')
            ->whereDate('start_date', '<=', $targetDate)
            ->whereDate('end_date', '>=', $targetDate)
            ->pluck('user_id')
            ->flip();

        $markedAbsentCount = 0;
        $markedExcusedCount = 0;

        foreach ($staffUsers as $staff) {
            if ($existingUserIds->has($staff->id)) {
                continue;
            }

            $scheduleId = $staff->scheduleAssignments->first()?->work_schedule_id ?? $defaultScheduleId;

            if ($approvedLeaveUserIds->has($staff->id)) {
                AttendanceRecord::create([
                    'user_id' => $staff->id,
                    'work_schedule_id' => $scheduleId,
                    'attendance_date' => $targetDate,
                    'overall_status' => 'EXCUSED',
                    'total_late_minutes' => 0,
                ]);
                $markedExcusedCount++;
            } else {
                AttendanceRecord::create([
                    'user_id' => $staff->id,
                    'work_schedule_id' => $scheduleId,
                    'attendance_date' => $targetDate,
                    'overall_status' => 'ABSENT',
                    'total_late_minutes' => 0,
                ]);
                $markedAbsentCount++;
            }
        }

        $this->info("បានកត់ត្រាជោគជ័យ៖ ABSENT ចំនួន {$markedAbsentCount} នាក់ និង EXCUSED (ច្បាប់អនុម័ត) ចំនួន {$markedExcusedCount} នាក់។");

        return Command::SUCCESS;
    }
}
