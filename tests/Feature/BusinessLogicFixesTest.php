<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\Department;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\Role;
use App\Models\User;
use App\Models\UserScheduleAssignment;
use App\Models\WorkSchedule;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class BusinessLogicFixesTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $adminRole = Role::where('name', 'system_admin')->first();
        $staffRole = Role::where('name', 'staff')->first();
        $dept = Department::first();

        $this->admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'department_id' => $dept->id,
            'employee_code' => 'ADMIN-TEST-BL',
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $dept->id,
            'employee_code' => 'STAFF-TEST-BL',
            'is_active' => true,
        ]);
    }

    public function test_mark_absent_skips_weekends(): void
    {
        // 2026-11-08 is a Sunday
        $sunday = '2026-11-08';

        Artisan::call('attendance:mark-absent', ['date' => $sunday]);

        // Ensure no absent records were created for Sunday
        $this->assertDatabaseMissing('attendance_records', [
            'attendance_date' => $sunday,
        ]);
    }

    public function test_mark_absent_skips_public_holidays(): void
    {
        $holidayDate = '2026-11-09'; // Monday

        Holiday::create([
            'holiday_date' => $holidayDate,
            'title' => 'ទិវាបុណ្យឯករាជ្យជាតិ',
        ]);

        Artisan::call('attendance:mark-absent', ['date' => $holidayDate]);

        // Ensure no absent records were created for the holiday
        $this->assertDatabaseMissing('attendance_records', [
            'attendance_date' => $holidayDate,
        ]);
    }

    public function test_mark_absent_creates_excused_record_for_approved_leave(): void
    {
        $workday = '2026-11-10'; // Tuesday

        LeaveRequest::create([
            'user_id' => $this->staff->id,
            'leave_type' => 'ANNUAL',
            'start_date' => '2026-11-10',
            'end_date' => '2026-11-10',
            'session_type' => 'FULL_DAY',
            'reason' => 'សម្រាកប្រចាំឆ្នាំ',
            'status' => 'APPROVED',
        ]);

        Artisan::call('attendance:mark-absent', ['date' => $workday]);

        // Should be marked EXCUSED, not ABSENT
        $record = AttendanceRecord::where('user_id', $this->staff->id)
            ->whereDate('attendance_date', $workday)
            ->first();

        $this->assertNotNull($record);
        $this->assertEquals('EXCUSED', $record->overall_status);
    }

    public function test_mark_absent_marks_absent_on_regular_workday(): void
    {
        $workday = '2026-11-11'; // Wednesday

        Artisan::call('attendance:mark-absent', ['date' => $workday]);

        $record = AttendanceRecord::where('user_id', $this->staff->id)
            ->whereDate('attendance_date', $workday)
            ->first();

        $this->assertNotNull($record);
        $this->assertEquals('ABSENT', $record->overall_status);
    }

    public function test_setting_update_creates_audit_log(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'qr_rotation_minutes' => 1,
            'late_threshold_minutes' => 25,
            'late_mode' => 'flag_after',
            'scan_cooldown_minutes' => 3,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->admin->id,
            'action' => 'SETTINGS_UPDATED',
        ]);
    }

    public function test_afternoon_check_in_never_stores_negative_late_minutes(): void
    {
        $schedule = WorkSchedule::first();
        UserScheduleAssignment::create([
            'user_id' => $this->staff->id,
            'work_schedule_id' => $schedule->id,
            'effective_date' => '2026-12-13',
            'end_date' => null,
        ]);

        $this->travelTo(Carbon::create(2026, 12, 13, 18, 1, 35, 'Asia/Phnom_Penh'));

        $result = app(AttendanceService::class)->recordAttendance($this->staff, '127.0.0.1', 'PHPUnit');

        $this->assertSame('CHECK_IN', $result['type']);
        $this->assertGreaterThanOrEqual(0, $result['late_minutes']);
        $this->assertDatabaseHas('attendance_sessions', [
            'session_type' => 'AFTERNOON',
            'late_minutes' => $result['late_minutes'],
            'session_status' => 'LATE',
        ]);
    }

    public function test_dashboard_correctly_displays_excused_status(): void
    {
        $date = '2026-11-12';
        $defaultSchedule = WorkSchedule::first();

        AttendanceRecord::create([
            'user_id' => $this->staff->id,
            'work_schedule_id' => $defaultSchedule->id,
            'attendance_date' => $date,
            'overall_status' => 'EXCUSED',
            'total_late_minutes' => 0,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.attendance.dashboard', ['date' => $date]));

        $response->assertOk();
        $response->assertSee('សុំច្បាប់');
    }
}
