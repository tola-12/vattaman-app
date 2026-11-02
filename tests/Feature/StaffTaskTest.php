<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffTaskTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_staff_can_view_tasks_and_calendar_on_dashboard(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();

        $staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        Task::create([
            'user_id' => $staff->id,
            'title' => 'រៀបចំរបាយការណ៍សប្តាហ៍',
            'timeframe' => 'week',
            'priority' => 'high',
            'status' => 'pending',
            'due_date' => now('Asia/Phnom_Penh')->toDateString(),
        ]);

        $response = $this->actingAs($staff)->get(route('staff.dashboard'));

        $response->assertOk();
        $response->assertSee('To-Do List');
        $response->assertSee('រៀបចំរបាយការណ៍សប្តាហ៍');
        $response->assertSee('ប្រតិទិនការងារ (Calendar)');
        $response->assertSee('ម៉ោងស្តង់ដារកម្ពុជា');
    }

    public function test_staff_can_create_a_task_for_different_timeframes(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();

        $staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($staff)->post(route('staff.tasks.store'), [
            'title' => 'រៀនជំនាញថ្មីប្រចាំឆ្នាំ',
            'description' => 'រៀន Laravel និង Vue',
            'timeframe' => 'year',
            'priority' => 'medium',
            'due_date' => now('Asia/Phnom_Penh')->addMonths(3)->toDateString(),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tasks', [
            'user_id' => $staff->id,
            'title' => 'រៀនជំនាញថ្មីប្រចាំឆ្នាំ',
            'timeframe' => 'year',
            'priority' => 'medium',
            'status' => 'pending',
        ]);
    }

    public function test_staff_can_toggle_task_completion(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();

        $staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        $task = Task::create([
            'user_id' => $staff->id,
            'title' => 'កិច្ចការតេស្ត toggle',
            'timeframe' => 'day',
            'priority' => 'low',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($staff)->patchJson(route('staff.tasks.toggle', $task));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'is_completed' => true,
        ]);

        $this->assertEquals('completed', $task->fresh()->status);
        $this->assertNotNull($task->fresh()->completed_at);
    }

    public function test_staff_cannot_toggle_another_users_task(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();

        $staff1 = User::factory()->create(['role_id' => $staffRole->id, 'department_id' => $department->id]);
        $staff2 = User::factory()->create(['role_id' => $staffRole->id, 'department_id' => $department->id]);

        $task = Task::create([
            'user_id' => $staff1->id,
            'title' => 'កិច្ចការ Staff 1',
            'timeframe' => 'day',
            'priority' => 'medium',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($staff2)->patchJson(route('staff.tasks.toggle', $task));

        $response->assertForbidden();
    }

    public function test_staff_can_delete_their_task(): void
    {
        $staffRole = Role::where('name', 'staff')->first();
        $department = Department::first();

        $staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        $task = Task::create([
            'user_id' => $staff->id,
            'title' => 'កិច្ចការដែលត្រូវលុប',
            'timeframe' => 'day',
            'priority' => 'low',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($staff)->delete(route('staff.tasks.destroy', $task));

        $response->assertRedirect();
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}
