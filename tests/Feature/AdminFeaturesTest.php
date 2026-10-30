<?php

namespace Tests\Feature;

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
    }

    public function test_admin_can_export_attendance_csv(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.attendance.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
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
}
