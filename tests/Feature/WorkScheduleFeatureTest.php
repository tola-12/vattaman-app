<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkScheduleFeatureTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $adminRole = Role::where('name', 'system_admin')->firstOrFail();
        $staffRole = Role::where('name', 'staff')->firstOrFail();

        $this->admin = User::factory()->create(['role_id' => $adminRole->id]);
        $this->staff = User::factory()->create(['role_id' => $staffRole->id]);
    }

    public function test_admin_can_view_schedules_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.schedules.index'));

        $response->assertOk();
    }

    public function test_staff_cannot_access_admin_schedules(): void
    {
        $response = $this->actingAs($this->staff)->get(route('admin.schedules.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_create_work_schedule_with_sessions(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.schedules.store'), [
            'name' => 'Morning & Afternoon Shift',
            'has_morning' => '1',
            'morning_start' => '07:00',
            'morning_end' => '11:00',
            'has_afternoon' => '1',
            'afternoon_start' => '13:00',
            'afternoon_end' => '17:00',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('work_schedules', [
            'name' => 'Morning & Afternoon Shift',
        ]);
        $this->assertDatabaseHas('work_schedule_sessions', [
            'session_type' => 'MORNING',
            'start_time' => '07:00:00',
            'end_time' => '11:00:00',
            'scan_start_time' => '06:30:00',
            'scan_end_time' => '11:30:00',
        ]);
    }

    public function test_store_validates_time_order(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.schedules.store'), [
            'name' => 'Invalid Shift',
            'has_morning' => '1',
            'morning_start' => '11:00',
            'morning_end' => '07:00',
        ]);

        $response->assertSessionHasErrors('morning_end');
    }

    public function test_admin_can_assign_schedule_to_staff(): void
    {
        $schedule = WorkSchedule::firstOrFail();

        $response = $this->actingAs($this->admin)->post(route('admin.schedules.assign'), [
            'user_id' => $this->staff->id,
            'work_schedule_id' => $schedule->id,
            'effective_date' => now()->toDateString(),
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('user_schedule_assignments', [
            'user_id' => $this->staff->id,
            'work_schedule_id' => $schedule->id,
            'end_date' => null,
        ]);
    }
}
