<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_guest_is_redirected_to_login_when_accessing_staff_dashboard(): void
    {
        $response = $this->get('/staff/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_staff_can_view_staff_dashboard_with_user_info_and_attendance_card(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();

        $staff = User::factory()->create([
            'name' => 'សុខ វិបុល',
            'employee_code' => 'FLC-005',
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($staff)->get('/staff/dashboard');

        $response->assertOk();
        $response->assertSee('ស្កេនវត្តមាន - Vattaman Staff');
        $response->assertSee('សុខ វិបុល');
        $response->assertSee('FLC-005');
        $response->assertSee('ម៉ាស៊ីនស្កេន QR Code');
        $response->assertSee('កំណត់ត្រាវត្តមានថ្ងៃនេះ');
        $response->assertSee('វេនព្រឹក (08:00 - 12:00)');
        $response->assertSee('វេនរសៀល (14:00 - 18:00)');
        $response->assertDontSee('href="'.route('admin.dashboard').'"', false);
    }

    public function test_admin_can_view_staff_dashboard_and_has_link_to_admin_portal(): void
    {
        $adminRole = Role::where('name', 'system_admin')->first();
        $department = Department::first();

        $admin = User::factory()->create([
            'name' => 'អ៊ុំ សារ៉េត',
            'employee_code' => 'FLC-ADM-99',
            'role_id' => $adminRole->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get('/staff/dashboard');

        $response->assertOk();
        $response->assertSee('អ៊ុំ សារ៉េត');
        $response->assertSee(route('admin.dashboard'));
    }

    public function test_scan_verify_requires_qr_token(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();

        $staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($staff)->postJson(route('staff.scan.verify'), []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['qr_token']);
    }

    public function test_scan_verify_rejects_invalid_qr_token(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();

        $staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($staff)->postJson(route('staff.scan.verify'), [
            'qr_token' => 'INVALID_EXPIRED_TOKEN',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);
    }

    public function test_staff_dashboard_shows_monthly_history_and_statistics(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();

        $staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        AttendanceRecord::create([
            'user_id' => $staff->id,
            'attendance_date' => now('Asia/Phnom_Penh')->toDateString(),
            'overall_status' => 'PRESENT',
            'total_late_minutes' => 0,
        ]);

        $response = $this->actingAs($staff)->get(route('staff.dashboard'));

        $response->assertOk();
        $response->assertSee('ប្រវត្តិប្រចាំខែ');
        $response->assertSee('ជ្រើសរើសខែមើលវត្តមាន');
        $response->assertSee('● មកទាន់ពេល');
        $response->assertSee('របាយការណ៍');
        $response->assertSee('tabContentReport', false);
    }

    public function test_staff_dashboard_falls_back_for_invalid_month(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();

        $staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($staff)->get(route('staff.dashboard', [
            'month' => '2026-99',
        ]));

        $response->assertOk();
        $response->assertViewHas('selectedMonth', now('Asia/Phnom_Penh')->format('Y-m'));
    }

    public function test_staff_report_export_requires_authentication(): void
    {
        $response = $this->get(route('staff.report.export', ['month' => '2026-12']));

        $response->assertRedirect(route('login'));
    }

    public function test_staff_can_export_monthly_report_as_csv(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();
        $staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        AttendanceRecord::create([
            'user_id' => $staff->id,
            'attendance_date' => '2026-12-12',
            'overall_status' => 'PRESENT',
            'total_late_minutes' => 0,
        ]);

        $response = $this->actingAs($staff)->get(route('staff.report.export', [
            'month' => '2026-12',
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_staff_can_update_password_successfully(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();

        $staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'password' => Hash::make('oldpassword123'),
            'is_active' => true,
        ]);

        $response = $this->actingAs($staff)->put(route('staff.password.update'), [
            'current_password' => 'oldpassword123',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $staff->refresh();
        $this->assertTrue(Hash::check('newpassword456', $staff->password));
    }

    public function test_staff_cannot_update_password_with_incorrect_current_password(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();

        $staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'password' => Hash::make('oldpassword123'),
            'is_active' => true,
        ]);

        $response = $this->actingAs($staff)->put(route('staff.password.update'), [
            'current_password' => 'wrongpassword',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ]);

        $response->assertSessionHasErrors(['current_password']);
    }
}
