<?php

namespace App\Console\Commands;

use App\Models\AttendanceRecord;
use App\Models\User;
use App\Models\WorkSchedule;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MarkDailyAbsentStaff extends Command
{
    protected $signature = 'attendance:mark-absent {date?}';

    protected $description = 'សម្គាល់ស្ថានភាព ABSENT ដោយស្វ័យប្រវត្តិចំពោះបុគ្គលិកដែលមិនបានស្កេនវត្តមានប្រចាំថ្ងៃ';

    public function handle()
    {
        $targetDate = $this->argument('date')
            ? Carbon::parse($this->argument('date'), 'Asia/Phnom_Penh')->toDateString()
            : Carbon::now('Asia/Phnom_Penh')->toDateString();

        $this->info("ចាប់ផ្តើមដំណើរការពិនិត្យអវត្តមានសម្រាប់កាលបរិច្ឆេទ៖ {$targetDate}");

        // ១. ទាញយកបុគ្គលិកសកម្មទាំងអស់ដែលមាន Role ជា staff
        $staffUsers = User::where('is_active', true)
            ->whereHas('role', function ($q) {
                $q->where('name', 'staff');
            })
            ->get();

        $defaultScheduleId = WorkSchedule::where('is_active', true)->value('id');
        $markedCount = 0;

        foreach ($staffUsers as $staff) {
            // ២. ពិនិត្យមើលថាតើបុគ្គលិកនេះមាន AttendanceRecord ក្នុងថ្ងៃនោះឬនៅ
            $existingRecord = AttendanceRecord::where('user_id', $staff->id)
                ->where('attendance_date', $targetDate)
                ->first();

            if (! $existingRecord) {
                // ប្រសិនបើគ្មានកំណត់ត្រាស្កេនសោះ បង្កើត Record ជា ABSENT
                AttendanceRecord::create([
                    'user_id' => $staff->id,
                    'work_schedule_id' => $defaultScheduleId,
                    'attendance_date' => $targetDate,
                    'overall_status' => 'ABSENT',
                    'total_late_minutes' => 0,
                ]);

                $markedCount++;
            }
        }

        $this->info("បានកត់ត្រា ABSENT ជូនបុគ្គលិកចំនួន {$markedCount} នាក់ដោយជោគជ័យ។");

        return Command::SUCCESS;
    }
}
