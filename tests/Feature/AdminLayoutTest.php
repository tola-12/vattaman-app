<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_staff_user_cannot_access_admin_dashboard(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();

        $user = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'employee_code' => 'FLC-TEST-01',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertForbidden();
    }

    public function test_admin_can_access_dashboard_and_layout_renders_correctly(): void
    {
        $adminRole = Role::where('name', 'system_admin')->first();
        $department = Department::first();

        $admin = User::factory()->create([
            'name' => 'សុខ ចាន់ដារា',
            'role_id' => $adminRole->id,
            'department_id' => $department->id,
            'employee_code' => 'FLC-ADMIN-01',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertOk();
        $response->assertSee('FLC Admin');
        $response->assertSee('វត្តមានបុគ្គលិក');
        $response->assertSee('គ្រប់គ្រងបុគ្គលិក');
        $response->assertSee('ដេប៉ាតឺម៉ង់');
        $response->assertSee('ថ្ងៃបុណ្យជាតិ');
        $response->assertSee('ស្ថិតិ');
        $response->assertSee('របាយការណ៍');
        $response->assertSee('តាមដានកិច្ចការ');
        $response->assertSee('សុខ ចាន់ដារា');
        $response->assertSee($adminRole->display_name);
        $response->assertSee('csrf-token');
    }
}
