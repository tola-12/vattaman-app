<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertViewIs('auth.login');
        $response->assertSee('ចូលប្រើប្រាស់');
    }

    public function test_welcome_page_links_to_login(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee(route('login'), false);
    }

    public function test_post_logout_logs_out_and_redirects_to_login(): void
    {
        $this->seed();

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
        $this->assertGuest();

        $loginPage = $this->followRedirects($response);
        $loginPage->assertOk();
        $loginPage->assertSee('អ្នកបានចាកចេញពីប្រព័ន្ធដោយជោគជ័យ។');
    }

    public function test_staff_login_redirects_to_staff_dashboard(): void
    {
        $this->seed();
        $staff = User::factory()->create([
            'role_id' => Role::where('name', 'staff')->firstOrFail()->id,
            'department_id' => Department::firstOrFail()->id,
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);

        $response = $this->post(route('login'), [
            'email' => $staff->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('staff.dashboard'));
        $this->assertAuthenticatedAs($staff);
    }

    public function test_hr_admin_login_redirects_to_admin_attendance_dashboard(): void
    {
        $this->seed();
        $hrAdmin = User::factory()->create([
            'role_id' => Role::where('name', 'hr_admin')->firstOrFail()->id,
            'department_id' => Department::firstOrFail()->id,
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);

        $response = $this->post(route('login'), [
            'email' => $hrAdmin->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.attendance.dashboard'));
        $this->assertAuthenticatedAs($hrAdmin);
    }

    public function test_invalid_password_fails_and_preserves_email(): void
    {
        $this->seed();
        $staff = User::factory()->create([
            'role_id' => Role::where('name', 'staff')->firstOrFail()->id,
            'department_id' => Department::firstOrFail()->id,
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);

        $response = $this->post(route('login'), [
            'email' => $staff->email,
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $response->assertSessionHasInput('email', $staff->email);
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login_and_preserves_email(): void
    {
        $this->seed();
        $staff = User::factory()->create([
            'role_id' => Role::where('name', 'staff')->firstOrFail()->id,
            'department_id' => Department::firstOrFail()->id,
            'password' => Hash::make('secret123'),
            'is_active' => false,
        ]);

        $response = $this->post(route('login'), [
            'email' => $staff->email,
            'password' => 'secret123',
        ]);

        $response->assertSessionHasErrors('email');
        $response->assertSessionHasInput('email', $staff->email);
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $email = 'ratelimit@vattaman.kh';

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), [
                'email' => $email,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post(route('login'), [
            'email' => $email,
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('វិនាទី', session('errors')->first('email'));
    }
}
