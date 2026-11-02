<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Permission;
use App\Models\Role;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Models\WorkScheduleSession;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialSystemSeeder extends Seeder
{
    public function run(): void
    {
        // ១. បង្កើត Roles[cite: 5, 7]
        $adminRole = Role::create([
            'name' => 'system_admin',
            'display_name' => 'អ្នកគ្រប់គ្រងប្រព័ន្ធ (System Admin)',
            'description' => 'មានសិទ្ធិពេញលេញលើប្រព័ន្ធទាំងមូល',
        ]);

        $hrRole = Role::create([
            'name' => 'hr_admin',
            'display_name' => 'ធនធានមនុស្ស (HR / Admin)',
            'description' => 'គ្រប់គ្រងបុគ្គលិក វត្តមាន និងរបាយការណ៍',
        ]);

        $staffRole = Role::create([
            'name' => 'staff',
            'display_name' => 'បុគ្គលិក (Staff)',
            'description' => 'ស្កេនវត្តមាន និងមើលប្រវត្តិផ្ទាល់ខ្លួន',
        ]);

        // ២. បង្កើត Permissions[cite: 5, 6, 7]
        $permissions = [
            'attendance.scan' => 'ស្កេន QR វត្តមាន',
            'attendance.view_own' => 'មើលវត្តមានផ្ទាល់ខ្លួន',
            'attendance.view_all' => 'មើលវត្តមានបុគ្គលិកទាំងអស់',
            'attendance.adjust' => 'កែសម្រួលវត្តមានដោយដៃ',
            'staff.manage' => 'គ្រប់គ្រងព័ត៌មានបុគ្គលិក',
            'schedule.manage' => 'គ្រប់គ្រងកាលវិភាគការងារ',
            'report.export' => 'ទាញយករបាយការណ៍',
            'system.manage' => 'គ្រប់គ្រងការកំណត់ប្រព័ន្ធ និង Audit Logs',
        ];

        foreach ($permissions as $name => $displayName) {
            $perm = Permission::create(['name' => $name, 'display_name' => $displayName]);
            // បែងចែក Permission តាម Role[cite: 5, 6]
            $adminRole->permissions()->attach($perm);
            if (in_array($name, ['attendance.view_all', 'attendance.adjust', 'staff.manage', 'report.export', 'attendance.view_own'])) {
                $hrRole->permissions()->attach($perm);
            }
            if (in_array($name, ['attendance.scan', 'attendance.view_own'])) {
                $staffRole->permissions()->attach($perm);
            }
        }

        // ៣. បង្កើត Departments គំរូ[cite: 7]
        $itDept = Department::create(['name' => 'ផ្នែកព័ត៌មានវិទ្យា (IT)', 'code' => 'IT']);
        $admDept = Department::create(['name' => 'រដ្ឋបាល និងហិរញ្ញវត្ថុ', 'code' => 'ADM']);
        $eduDept = Department::create(['name' => 'ផ្នែកអប់រំ និងបណ្តុះបណ្តាល', 'code' => 'EDU']);

        // ៤. បង្កើត Work Schedules របស់ FLC (Full-Time, Part-Time ព្រឹក, Part-Time រសៀល)[cite: 4, 7, 10]
        $schedule = WorkSchedule::create([
            'name' => 'FLC Standard Full-Time (Mon-Fri 08:00-12:00 & 14:00-18:00)',
            'is_active' => true,
        ]);

        // Session ព្រឹក៖ 08:00 - 12:00 (Scan window: 07:30 - 12:30)[cite: 4, 10]
        WorkScheduleSession::create([
            'work_schedule_id' => $schedule->id,
            'session_type' => 'MORNING',
            'start_time' => '08:00:00',
            'end_time' => '12:00:00',
            'scan_start_time' => '07:30:00',
            'scan_end_time' => '12:30:00',
        ]);

        // Session រសៀល៖ 14:00 - 18:00 (Scan window: 13:30 - 18:30)[cite: 4, 10]
        WorkScheduleSession::create([
            'work_schedule_id' => $schedule->id,
            'session_type' => 'AFTERNOON',
            'start_time' => '14:00:00',
            'end_time' => '18:00:00',
            'scan_start_time' => '13:30:00',
            'scan_end_time' => '18:30:00',
        ]);

        // Part-Time Morning Schedule (តែវេនព្រឹក)
        $partTimeMorning = WorkSchedule::create([
            'name' => 'FLC Part-Time វេនព្រឹក (Mon-Fri 08:00 - 12:00)',
            'is_active' => true,
        ]);
        WorkScheduleSession::create([
            'work_schedule_id' => $partTimeMorning->id,
            'session_type' => 'MORNING',
            'start_time' => '08:00:00',
            'end_time' => '12:00:00',
            'scan_start_time' => '07:30:00',
            'scan_end_time' => '12:30:00',
        ]);

        // Part-Time Afternoon Schedule (តែវេនរសៀល)
        $partTimeAfternoon = WorkSchedule::create([
            'name' => 'FLC Part-Time វេនរសៀល (Mon-Fri 14:00 - 18:00)',
            'is_active' => true,
        ]);
        WorkScheduleSession::create([
            'work_schedule_id' => $partTimeAfternoon->id,
            'session_type' => 'AFTERNOON',
            'start_time' => '14:00:00',
            'end_time' => '18:00:00',
            'scan_start_time' => '13:30:00',
            'scan_end_time' => '18:30:00',
        ]);

        // ៥. បង្កើត System Settings ស្នូល (Mode B: Late លើស 30 នាទី គិតពីដើម)[cite: 5, 7, 10]
        $settings = [
            ['key' => 'late.mode', 'value' => 'flag_after', 'description' => 'របៀបគណនាយឺត: flag_after (លើស 30 នាទី គិតពីម៉ោងដើម)'],
            ['key' => 'late.threshold_minutes', 'value' => '30', 'description' => 'ចំនួននាទីកំណត់ថាយឺត'],
            ['key' => 'qr.rotation_seconds', 'value' => '30', 'description' => 'រយៈពេលផ្លាស់ប្តូរ QR Token (វិនាទី)'],
            ['key' => 'scan.cooldown_minutes', 'value' => '2', 'description' => 'រយៈពេលរង់ចាំរវាងការស្កេនជាប់គ្នា'],
        ];

        foreach ($settings as $setting) {
            SystemSetting::create($setting);
        }

        // ៦. បង្កើត Default System Admin Account[cite: 5, 7]
        User::create([
            'role_id' => $adminRole->id,
            'department_id' => $itDept->id,
            'employee_code' => 'FLC-001',
            'name' => 'FLC Admin',
            'email' => 'admin@flc.org.kh',
            'phone_number' => '012345678',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);
    }
}
