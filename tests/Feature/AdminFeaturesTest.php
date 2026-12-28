<?php

namespace Tests\Feature;

use App\Models\AttendanceAdjustment;
use App\Models\AttendanceRecord;
use App\Models\Department;
use App\Models\Role;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFeaturesTest extends TestCase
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
            'employee_code' => 'FLC-ADM-001',
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $dept->id,
            'employee_code' => 'FLC-STF-001',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_view_attendance_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.attendance.dashboard'));

        $response->assertOk();
        $response->assertSee('ផ្ទាំងតាមដានវត្តមានផ្ទាល់');
        $response->assertSee($this->staff->name);
        $response->assertViewHas('chartLabels', fn ($labels) => count($labels) === 7);
        $response->assertViewHas('chartOnTime', fn ($values) => count($values) === 7);
        $response->assertViewHas('chartLate', fn ($values) => count($values) === 7);
    }

    public function test_admin_can_export_attendance_csv(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.attendance.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_attendance_export_rejects_invalid_date_range(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.attendance.export', [
            'start_date' => '2026-12-12',
            'end_date' => '2026-12-01',
        ]));

        $response->assertSessionHasErrors('end_date');
    }

    public function test_admin_can_manually_adjust_attendance(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.attendance.adjust'), [
            'user_id' => $this->staff->id,
            'attendance_date' => now('Asia/Phnom_Penh')->toDateString(),
            'session_type' => 'MORNING',
            'check_in_time' => '08:00',
            'check_out_time' => '12:00',
            'late_minutes' => 0,
            'session_status' => 'ON_TIME',
            'reason' => 'បុគ្គលិកភ្លេចស្កេន តែបានមកធ្វើការទាន់ពេល',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('attendance_sessions', [
            'session_type' => 'MORNING',
            'session_status' => 'ON_TIME',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->admin->id,
            'action' => 'MANUAL_ATTENDANCE_ADJUSTMENT',
        ]);
    }

    public function test_admin_can_view_audit_logs(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.audit-logs.index'));

        $response->assertOk();
        $response->assertSee('កំណត់ត្រាសវនកម្ម');
    }

    public function test_admin_can_view_settings_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.settings.index'));

        $response->assertOk();
        $response->assertSee('ការកំណត់ប្រព័ន្ធ');
    }

    public function test_admin_can_update_system_settings(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'qr_rotation_minutes' => 1, // 60 seconds
            'late_threshold_minutes' => 30,
            'late_mode' => 'flag_after',
            'scan_cooldown_minutes' => 2,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('60', SystemSetting::get('qr.rotation_seconds'));
        $this->assertEquals('30', SystemSetting::get('late.threshold_minutes'));
    }

    public function test_admin_cannot_delete_self(): void
    {
        $response = $this->actingAs($this->admin)->delete(route('admin.staff.destroy', $this->admin));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_admin_cannot_delete_staff_with_attendance_records(): void
    {
        AttendanceRecord::create([
            'user_id' => $this->staff->id,
            'attendance_date' => now()->toDateString(),
            'overall_status' => 'PRESENT',
            'total_late_minutes' => 0,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.staff.destroy', $this->staff));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->staff->id]);
    }

    public function test_admin_can_delete_staff_without_attendance_records(): void
    {
        $newStaff = User::factory()->create([
            'role_id' => Role::where('name', 'staff')->first()->id,
            'department_id' => Department::first()->id,
            'employee_code' => 'FLC-DEL-001',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.staff.destroy', $newStaff));

        $response->assertRedirect(route('admin.staff.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $newStaff->id]);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->admin->id,
            'action' => 'USER_DELETED',
            'entity_id' => $newStaff->id,
        ]);
    }

    public function test_admin_cannot_delete_user_who_made_attendance_adjustments(): void
    {
        $adjuster = User::factory()->create([
            'role_id' => Role::where('name', 'hr_admin')->first()->id,
            'department_id' => Department::first()->id,
            'employee_code' => 'FLC-HR-DEL',
            'is_active' => true,
        ]);

        $record = AttendanceRecord::create([
            'user_id' => $this->staff->id,
            'attendance_date' => now()->toDateString(),
            'overall_status' => 'PRESENT',
            'total_late_minutes' => 0,
        ]);

        AttendanceAdjustment::create([
            'attendance_record_id' => $record->id,
            'adjusted_by_user_id' => $adjuster->id,
            'before_values' => ['session_status' => 'LATE'],
            'after_values' => ['session_status' => 'ON_TIME'],
            'reason' => 'តេស្តប្រព័ន្ធ',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.staff.destroy', $adjuster));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $adjuster->id]);
    }

    public function test_staff_pagination_page_two_is_deterministic_and_renders_error_flash(): void
    {
        $staffRole = Role::where('name', 'staff')->firstOrFail();
        $department = Department::firstOrFail();
        $sameTimestamp = now()->startOfMinute();

        User::factory()->count(12)->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'is_active' => true,
            'created_at' => $sameTimestamp,
            'updated_at' => $sameTimestamp,
        ]);

        $pageOne = $this->actingAs($this->admin)->get(route('admin.staff.index', ['page' => 1]));
        $pageOne->assertOk();
        $pageOneIds = collect($pageOne->viewData('users')->items())->pluck('id');

        $pageTwo = $this->actingAs($this->admin)
            ->withSession(['error' => 'Test staff error message'])
            ->get(route('admin.staff.index', ['page' => 2]));

        $pageTwo->assertOk();
        $pageTwo->assertSee('Test staff error message');
        $pageTwoIds = collect($pageTwo->viewData('users')->items())->pluck('id');

        $this->assertNotEmpty($pageTwoIds);
        $this->assertCount(0, $pageOneIds->intersect($pageTwoIds));
    }
}
