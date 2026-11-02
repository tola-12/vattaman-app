<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPrintTimesheetTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $staff;

    protected Department $department;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $adminRole = Role::where('name', 'system_admin')->first();
        $staffRole = Role::where('name', 'staff')->first();
        $this->department = Department::first();

        $this->admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'department_id' => $this->department->id,
            'employee_code' => 'ADMIN-PRINT-01',
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $this->department->id,
            'employee_code' => 'STAFF-PRINT-01',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_view_printable_timesheet(): void
    {
        $defaultSchedule = WorkSchedule::first();

        AttendanceRecord::create([
            'user_id' => $this->staff->id,
            'work_schedule_id' => $defaultSchedule->id,
            'attendance_date' => '2026-11-02',
            'overall_status' => 'PRESENT',
            'total_late_minutes' => 0,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.attendance.print', [
            'month' => '2026-11',
            'department_id' => $this->department->id,
        ]));

        $response->assertOk();
        $response->assertSee('តារាងសង្ខេបវត្តមានបុគ្គលិកប្រចាំខែ');
        $response->assertSee('មជ្ឈមណ្ឌលអ្នកដឹកនាំជំនាន់ក្រោយ');
        $response->assertSee($this->staff->name);
        $response->assertSee($this->staff->employee_code);
        $response->assertSee('អ្នករៀបចំរបាយការណ៍');
        $response->assertSee('បានអនុម័តដោយ');
    }

    public function test_staff_cannot_access_printable_timesheet(): void
    {
        $response = $this->actingAs($this->staff)->get(route('admin.attendance.print'));

        $response->assertForbidden();
    }
}
