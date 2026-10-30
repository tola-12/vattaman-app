<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $response->assertSee('ស្កេនវត្តមាន - FLC Staff');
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
}
