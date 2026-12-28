<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\LeaveRequest;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // ១. ធានាថាមាន Roles មូលដ្ឋាន
        $adminRole = Role::firstOrCreate(['name' => 'system_admin'], ['display_name' => 'អ្នកគ្រប់គ្រងប្រព័ន្ធ']);
        $hrRole = Role::firstOrCreate(['name' => 'hr_admin'], ['display_name' => 'ប្រធានរដ្ឋបាល / HR']);
        $staffRole = Role::firstOrCreate(['name' => 'staff'], ['display_name' => 'បុគ្គលិក']);

        // ២. បង្កើត ៣ ផ្នែក (Departments)
        $deptOps = Department::firstOrCreate(
            ['code' => 'OPS'],
            ['name' => 'ប្រតិបត្តិការ និងលក់ (Operations & Sales)']
        );
        $deptIt = Department::firstOrCreate(
            ['code' => 'IT'],
            ['name' => 'បច្ចេកវិទ្យា (IT & Digital)']
        );
        $deptFin = Department::firstOrCreate(
            ['code' => 'FIN'],
            ['name' => 'ហិរញ្ញវត្ថុ និងរដ្ឋបាល (Finance & Admin)']
        );
        $departments = [$deptOps->id, $deptIt->id, $deptFin->id];

        // ៣. បង្កើតគណនី Admin សម្រាប់ Demo
        $admin = User::firstOrCreate(
            ['email' => 'admin@vattaman.kh'],
            [
                'name' => 'ហោ តុលា (Admin)',
                'employee_code' => 'VTM-ADM-001',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'department_id' => $deptIt->id,
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'hr@vattaman.kh'],
            [
                'name' => 'សុខ ម៉ាលី (HR)',
                'employee_code' => 'VTM-HR-001',
                'password' => Hash::make('password123'),
                'role_id' => $hrRole->id,
                'department_id' => $deptFin->id,
                'is_active' => true,
            ]
        );

        // ៤. បង្កើតបុគ្គលិក ១៥ នាក់
        $staffNames = [
            'កែវ វិសាល', 'សុខ ចន្ទា', 'លី សុជាតា', 'ចាន់ ដារ៉ា', 'ពេជ្រ សុវណ្ណារី',
            'ហេង បញ្ញា', 'ម៉ៅ ស្រីនិច', 'គង់ ពិសិដ្ឋ', 'អ៊ុក សុភា', 'នួន វណ្ណៈ',
            'ស៊ុន រតនា', 'ផាន់ សុខលី', 'យ៉ន មករា', 'ឈុន ស្រីពៅ', 'តាន់ វិបុល',
        ];

        $hasEmploymentType = Schema::hasColumn('users', 'employment_type');
        $staffUsers = [];

        foreach ($staffNames as $index => $name) {
            $num = str_pad($index + 1, 3, '0', STR_PAD_LEFT);
            $userData = [
                'name' => $name,
                'employee_code' => "VTM-ST-{$num}",
                'password' => Hash::make('password123'),
                'role_id' => $staffRole->id,
                'department_id' => $departments[$index % 3],
                'is_active' => true,
            ];

            if ($hasEmploymentType) {
                $userData['employment_type'] = $index % 4 === 0 ? 'PART_TIME' : 'FULL_TIME';
            }

            $staffUsers[] = User::firstOrCreate(
                ['email' => "staff{$num}@vattaman.kh"],
                $userData
            );
        }

        // កូអរដោនេការិយាល័យគោល (បាត់ដំបង)
        $officeLat = 13.095720;
        $officeLng = 103.202205;

        // ពិនិត្យ Columns ក្នុង attendance_records និង attendance_sessions
        $recordColumns = Schema::getColumnListing('attendance_records');
        $sessionColumns = Schema::getColumnListing('attendance_sessions');

        // ៥. បង្កើតទិន្នន័យវត្តមាន ៣០ ថ្ងៃចុងក្រោយ (រួមទាំងថ្ងៃនេះ)
        for ($daysAgo = 29; $daysAgo >= 0; $daysAgo--) {
            $date = Carbon::now('Asia/Phnom_Penh')->subDays($daysAgo);

            // រំលងថ្ងៃអាទិត្យ
            if ($date->isSunday()) {
                continue;
            }

            $dateString = $date->toDateString();

            foreach ($staffUsers as $staff) {
                // ឱកាស 92% ដែលបុគ្គលិកមកធ្វើការ
                if (rand(1, 100) > 92) {
                    continue;
                }

                // ឱកាស 20% មកយឺតពេលព្រឹក (5 ដល់ 25 នាទី)
                $isLateMorning = rand(1, 100) <= 20;
                $morningLateMinutes = $isLateMorning ? rand(5, 25) : 0;

                $morningIn = $date->copy()->setTime(8, 0, 0)->addMinutes($isLateMorning ? $morningLateMinutes : -rand(5, 25));
                $morningOut = $date->copy()->setTime(12, rand(0, 10), 0);

                // ពេលរសៀល (ប្រសិនបើថ្ងៃនេះ កុំទាន់បំពេញ check_out រសៀល ដើម្បីឱ្យមើលទៅ Realistic)
                $afternoonIn = $date->copy()->setTime(13, 30, 0)->subMinutes(rand(2, 12));
                $afternoonOut = $daysAgo === 0 ? null : $date->copy()->setTime(17, rand(0, 15), 0);

                // ឱកាស 5% ដែលស្កេននៅក្រៅរង្វង់ GPS (Out of Range)
                $isOutOfRange = rand(1, 100) <= 5;
                $scanLat = $isOutOfRange ? $officeLat + 0.0045 : $officeLat + (rand(-3, 3) / 100000);
                $scanLng = $isOutOfRange ? $officeLng + 0.0045 : $officeLng + (rand(-3, 3) / 100000);

                $overallStatus = $isLateMorning ? 'LATE' : 'PRESENT';

                // រៀបចំទិន្នន័យសម្រាប់ attendance_records
                $recordPayload = [
                    'overall_status' => $overallStatus,
                    'total_late_minutes' => $morningLateMinutes,
                ];

                if (in_array('latitude', $recordColumns)) {
                    $recordPayload['latitude'] = $scanLat;
                }
                if (in_array('longitude', $recordColumns)) {
                    $recordPayload['longitude'] = $scanLng;
                }
                if (in_array('is_out_of_range', $recordColumns)) {
                    $recordPayload['is_out_of_range'] = $isOutOfRange;
                }

                $attendanceRecord = AttendanceRecord::updateOrCreate(
                    [
                        'user_id' => $staff->id,
                        'attendance_date' => $dateString,
                    ],
                    $recordPayload
                );

                // បង្កើត MORNING Session
                $morningPayload = [
                    'check_in_time' => $morningIn->format('H:i:s'),
                    'check_out_time' => $morningOut->format('H:i:s'),
                    'late_minutes' => $morningLateMinutes,
                ];
                if (in_array('session_status', $sessionColumns)) {
                    $morningPayload['session_status'] = $isLateMorning ? 'LATE' : 'ON_TIME';
                }
                if (in_array('latitude', $sessionColumns)) {
                    $morningPayload['latitude'] = $scanLat;
                    $morningPayload['longitude'] = $scanLng;
                }

                AttendanceSession::updateOrCreate(
                    [
                        'attendance_record_id' => $attendanceRecord->id,
                        'session_type' => 'MORNING',
                    ],
                    $morningPayload
                );

                // បង្កើត AFTERNOON Session
                $afternoonPayload = [
                    'check_in_time' => $afternoonIn->format('H:i:s'),
                    'check_out_time' => $afternoonOut ? $afternoonOut->format('H:i:s') : null,
                    'late_minutes' => 0,
                ];
                if (in_array('session_status', $sessionColumns)) {
                    $afternoonPayload['session_status'] = 'ON_TIME';
                }
                if (in_array('latitude', $sessionColumns)) {
                    $afternoonPayload['latitude'] = $scanLat;
                    $afternoonPayload['longitude'] = $scanLng;
                }

                AttendanceSession::updateOrCreate(
                    [
                        'attendance_record_id' => $attendanceRecord->id,
                        'session_type' => 'AFTERNOON',
                    ],
                    $afternoonPayload
                );

                // កត់ត្រា GPS Flag ចូល Audit Log បើស្កេនក្រៅរង្វង់
                if ($isOutOfRange) {
                    $auditColumns = Schema::getColumnListing('audit_logs');
                    $auditPayload = [
                        'user_id' => $staff->id,
                        'action' => 'GPS_OUT_OF_RANGE',
                        'entity_type' => AttendanceRecord::class,
                        'entity_id' => $attendanceRecord->id,
                        'created_at' => $morningIn,
                        'updated_at' => $morningIn,
                        'new_values' => ['is_out_of_range' => true],
                    ];
                    if (in_array('description', $auditColumns)) {
                        $auditPayload['description'] = "បុគ្គលិក {$staff->name} បានស្កេននៅចម្ងាយ ~520m ពីការិយាល័យ (លើសដែនកំណត់ 100m)";
                    }
                    if (in_array('ip_address', $auditColumns)) {
                        $auditPayload['ip_address'] = '192.168.1.'.rand(10, 250);
                    }

                    AuditLog::create($auditPayload);
                }
            }
        }

        // ៦. បង្កើតសំណើសុំច្បាប់ឈប់សម្រាកគំរូចំនួន ៦ សំណើ (Pending, Approved, Rejected)
        $sampleLeaves = [
            ['user' => $staffUsers[0], 'type' => 'SICK', 'session' => 'FULL_DAY', 'days' => 1, 'status' => 'PENDING', 'reason' => 'គ្រុនក្តៅ និងទៅពិនិត្យសុខភាពនៅមន្ទីរពេទ្យ'],
            ['user' => $staffUsers[1], 'type' => 'ANNUAL', 'session' => 'FULL_DAY', 'days' => 2, 'status' => 'PENDING', 'reason' => 'សុំច្បាប់ប្រចាំឆ្នាំទៅចូលរួមពិធីមង្គលការបងប្រុសនៅខេត្តសៀមរាប'],
            ['user' => $staffUsers[2], 'type' => 'PERSONAL', 'session' => 'MORNING', 'days' => 0, 'status' => 'PENDING', 'reason' => 'សុំច្បាប់ពេលព្រឹកដើម្បីទៅធ្វើអត្តសញ្ញាណប័ណ្ណ'],
            ['user' => $staffUsers[3], 'type' => 'SICK', 'session' => 'FULL_DAY', 'days' => -3, 'status' => 'APPROVED', 'reason' => 'ឈឺធ្មេញត្រូវទៅជួបពេទ្យ'],
            ['user' => $staffUsers[4], 'type' => 'ANNUAL', 'session' => 'AFTERNOON', 'days' => -5, 'status' => 'APPROVED', 'reason' => 'ធុរៈគ្រួសារពេលរសៀល'],
            ['user' => $staffUsers[5], 'type' => 'PERSONAL', 'session' => 'FULL_DAY', 'days' => -2, 'status' => 'REJECTED', 'reason' => 'សុំឈប់សម្រាកបន្ទាន់ដោយគ្មានអ្នកជំនួសការងារ'],
        ];

        foreach ($sampleLeaves as $item) {
            $start = Carbon::now('Asia/Phnom_Penh')->addDays($item['days']);
            LeaveRequest::create([
                'user_id' => $item['user']->id,
                'leave_type' => $item['type'],
                'session_type' => $item['session'],
                'start_date' => $start->toDateString(),
                'end_date' => $start->toDateString(),
                'reason' => $item['reason'],
                'status' => $item['status'],
                'action_by_user_id' => $item['status'] !== 'PENDING' ? $admin->id : null,
                'action_at' => $item['status'] !== 'PENDING' ? now() : null,
            ]);
        }
    }
}
