<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPasswordTest extends TestCase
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
            'employee_code' => 'ADMIN-PWD-01',
            'password' => Hash::make('old-password-123'),
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $dept->id,
            'employee_code' => 'STAFF-PWD-01',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_update_own_password(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.profile.password'), [
            'current_password' => 'old-password-123',
            'password' => 'new-secure-password-456',
            'password_confirmation' => 'new-secure-password-456',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->admin->refresh();
        $this->assertTrue(Hash::check('new-secure-password-456', $this->admin->password));

        // Ensure audit log is created
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->admin->id,
            'action' => 'ADMIN_PASSWORD_CHANGED',
        ]);
    }

    public function test_admin_password_update_fails_with_invalid_current_password(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.profile.password'), [
            'current_password' => 'wrong-current-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

        $response->assertSessionHasErrors(['current_password']);

        $this->admin->refresh();
        $this->assertTrue(Hash::check('old-password-123', $this->admin->password));
    }

    public function test_staff_cannot_access_admin_password_update(): void
    {
        $response = $this->actingAs($this->staff)->put(route('admin.profile.password'), [
            'current_password' => 'some-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

        $response->assertForbidden();
    }
}
