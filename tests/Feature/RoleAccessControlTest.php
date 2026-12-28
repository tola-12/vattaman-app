<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected User $systemAdmin;

    protected User $hrAdmin;

    protected User $staff;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $department = Department::firstOrFail();

        $this->systemAdmin = User::factory()->create([
            'role_id' => Role::where('name', 'system_admin')->firstOrFail()->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        $this->hrAdmin = User::factory()->create([
            'role_id' => Role::where('name', 'hr_admin')->firstOrFail()->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'role_id' => Role::where('name', 'staff')->firstOrFail()->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);
    }

    public function test_staff_cannot_access_admin_routes(): void
    {
        $this->actingAs($this->staff)->get(route('admin.attendance.dashboard'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('admin.staff.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('admin.settings.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('admin.audit-logs.index'))->assertForbidden();
    }

    public function test_hr_admin_can_access_hr_routes_but_not_system_settings_or_audit_logs(): void
    {
        $dashboard = $this->actingAs($this->hrAdmin)->get(route('admin.attendance.dashboard'));
        $dashboard->assertOk();
        $dashboard->assertDontSee(route('admin.settings.index'));
        $dashboard->assertDontSee(route('admin.audit-logs.index'));

        $this->actingAs($this->hrAdmin)->get(route('admin.staff.index'))->assertOk();
        $this->actingAs($this->hrAdmin)->get(route('admin.leaves.index'))->assertOk();
        $this->actingAs($this->hrAdmin)->get(route('admin.analytics.index'))->assertOk();
        $this->actingAs($this->hrAdmin)->get(route('admin.holidays.index'))->assertOk();

        $this->actingAs($this->hrAdmin)->get(route('admin.settings.index'))->assertForbidden();
        $this->actingAs($this->hrAdmin)->put(route('admin.settings.update'), [])->assertForbidden();
        $this->actingAs($this->hrAdmin)->get(route('admin.audit-logs.index'))->assertForbidden();
    }

    public function test_hr_admin_cannot_edit_or_toggle_system_admin_account(): void
    {
        $this->actingAs($this->hrAdmin)->get(route('admin.staff.edit', $this->systemAdmin))->assertForbidden();
        $this->actingAs($this->hrAdmin)->patch(route('admin.staff.toggle', $this->systemAdmin))->assertForbidden();

        $this->assertTrue($this->systemAdmin->fresh()->is_active);
    }

    public function test_hr_admin_does_not_see_system_admin_role_option_on_staff_create(): void
    {
        $response = $this->actingAs($this->hrAdmin)->get(route('admin.staff.create'));

        $response->assertOk();
        $response->assertDontSee('System Admin');
    }

    public function test_system_admin_can_access_settings_audit_logs_and_see_system_menu(): void
    {
        $settings = $this->actingAs($this->systemAdmin)->get(route('admin.settings.index'));
        $settings->assertOk();
        $settings->assertSee(route('admin.settings.index'));
        $settings->assertSee(route('admin.audit-logs.index'));

        $this->actingAs($this->systemAdmin)->get(route('admin.audit-logs.index'))->assertOk();
    }
}
