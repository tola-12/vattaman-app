<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use App\Models\UserScheduleAssignment;
use App\Models\WorkSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffEmploymentTypeTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected Role $staffRole;

    protected Department $department;

    protected WorkSchedule $fullTimeSchedule;

    protected WorkSchedule $partTimeMorningSchedule;

    protected WorkSchedule $partTimeAfternoonSchedule;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $adminRole = Role::where('name', 'system_admin')->first();
        $this->staffRole = Role::where('name', 'staff')->first();
        $this->department = Department::first();

        $this->admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'department_id' => $this->department->id,
            'employee_code' => 'FLC-ADM-001',
            'is_active' => true,
            'employment_type' => 'FULL_TIME',
        ]);

        $this->fullTimeSchedule = WorkSchedule::where('name', 'like', '%Full-Time%')->first();
        $this->partTimeMorningSchedule = WorkSchedule::where('name', 'like', '%ព្រឹក%')->first();
        $this->partTimeAfternoonSchedule = WorkSchedule::where('name', 'like', '%រសៀល%')->first();
    }

    public function test_admin_can_filter_staff_list_by_employment_type(): void
    {
        $fullTimeStaff = User::factory()->create([
            'name' => 'សុខ ពេញម៉ោង',
            'employee_code' => 'FLC-FT-001',
            'role_id' => $this->staffRole->id,
            'department_id' => $this->department->id,
            'employment_type' => 'FULL_TIME',
            'is_active' => true,
        ]);

        $partTimeStaff = User::factory()->create([
            'name' => 'ចាន់ ក្រៅម៉ោង',
            'employee_code' => 'FLC-PT-001',
            'role_id' => $this->staffRole->id,
            'department_id' => $this->department->id,
            'employment_type' => 'PART_TIME',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.staff.index', [
            'employment_type' => 'PART_TIME',
        ]));

        $response->assertOk();
        $response->assertSee('ចាន់ ក្រៅម៉ោង');
        $response->assertSee('FLC-PT-001');
        $response->assertDontSee('សុខ ពេញម៉ោង');
    }

    public function test_admin_can_create_part_time_staff_with_schedule(): void
    {
        $data = [
            'employee_code' => 'FLC-PT-NEW',
            'name' => 'ជា ក្រៅម៉ោងព្រឹក',
            'email' => 'pt_morning@flc.edu.kh',
            'phone_number' => '012998877',
            'password' => 'password123',
            'role_id' => $this->staffRole->id,
            'department_id' => $this->department->id,
            'employment_type' => 'PART_TIME',
            'work_schedule_id' => $this->partTimeMorningSchedule->id,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.staff.store'), $data);

        $response->assertRedirect(route('admin.staff.index'));
        $this->assertDatabaseHas('users', [
            'employee_code' => 'FLC-PT-NEW',
            'name' => 'ជា ក្រៅម៉ោងព្រឹក',
            'email' => 'pt_morning@flc.edu.kh',
            'employment_type' => 'PART_TIME',
        ]);

        $createdUser = User::where('employee_code', 'FLC-PT-NEW')->first();
        $this->assertNotNull($createdUser);
        $this->assertTrue($createdUser->isPartTime());
        $this->assertSame('ក្រៅម៉ោង', $createdUser->employment_type_khmer);

        $this->assertDatabaseHas('user_schedule_assignments', [
            'user_id' => $createdUser->id,
            'work_schedule_id' => $this->partTimeMorningSchedule->id,
        ]);
    }

    public function test_admin_can_update_staff_employment_type(): void
    {
        $staff = User::factory()->create([
            'name' => 'ឡុង វិបុល',
            'employee_code' => 'FLC-UPDATE-001',
            'email' => 'update_staff@flc.edu.kh',
            'role_id' => $this->staffRole->id,
            'department_id' => $this->department->id,
            'employment_type' => 'FULL_TIME',
            'is_active' => true,
        ]);

        $updateData = [
            'employee_code' => 'FLC-UPDATE-001',
            'name' => 'ឡុង វិបុល',
            'email' => 'update_staff@flc.edu.kh',
            'phone_number' => '098112233',
            'role_id' => $this->staffRole->id,
            'department_id' => $this->department->id,
            'employment_type' => 'PART_TIME',
            'work_schedule_id' => $this->partTimeMorningSchedule->id,
            'is_active' => 1,
        ];

        $response = $this->actingAs($this->admin)->put(route('admin.staff.update', $staff), $updateData);

        $response->assertRedirect(route('admin.staff.index'));
        $this->assertDatabaseHas('users', [
            'id' => $staff->id,
            'employment_type' => 'PART_TIME',
        ]);
    }

    public function test_part_time_morning_staff_dashboard_shows_only_morning_shift(): void
    {
        $ptStaff = User::factory()->create([
            'name' => 'កែវ មករា',
            'employee_code' => 'FLC-PT-AM',
            'role_id' => $this->staffRole->id,
            'department_id' => $this->department->id,
            'employment_type' => 'PART_TIME',
            'is_active' => true,
        ]);

        UserScheduleAssignment::create([
            'user_id' => $ptStaff->id,
            'work_schedule_id' => $this->partTimeMorningSchedule->id,
            'effective_date' => now('Asia/Phnom_Penh')->subDays(5)->toDateString(),
        ]);

        $response = $this->actingAs($ptStaff)->get('/staff/dashboard');

        $response->assertOk();
        $response->assertSee('កែវ មករា');
        $response->assertSee('ក្រៅម៉ោង');
        $response->assertSee('វេនព្រឹក (08:00 - 12:00)');
        $response->assertDontSee('វេនរសៀល (14:00 - 18:00)');
    }

    public function test_admin_attendance_dashboard_displays_na_badge_for_unscheduled_sessions(): void
    {
        $ptStaff = User::factory()->create([
            'name' => 'ស៊ឹម កក្កដា',
            'employee_code' => 'FLC-PT-KDA',
            'role_id' => $this->staffRole->id,
            'department_id' => $this->department->id,
            'employment_type' => 'PART_TIME',
            'is_active' => true,
        ]);

        UserScheduleAssignment::create([
            'user_id' => $ptStaff->id,
            'work_schedule_id' => $this->partTimeMorningSchedule->id,
            'effective_date' => now('Asia/Phnom_Penh')->subDays(2)->toDateString(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.attendance.dashboard'));

        $response->assertOk();
        $response->assertSee('ស៊ឹម កក្កដា');
        $response->assertSee('ក្រៅម៉ោង');
        $response->assertSee('N/A (ក្រៅកាលវិភាគ)');
    }

    public function test_admin_attendance_dashboard_can_filter_by_employment_type(): void
    {
        $ftStaff = User::factory()->create([
            'name' => 'ហេង ពេញម៉ោង',
            'employee_code' => 'FLC-FT-FILTER',
            'role_id' => $this->staffRole->id,
            'department_id' => $this->department->id,
            'employment_type' => 'FULL_TIME',
            'is_active' => true,
        ]);

        $ptStaff = User::factory()->create([
            'name' => 'សេង ក្រៅម៉ោង',
            'employee_code' => 'FLC-PT-FILTER',
            'role_id' => $this->staffRole->id,
            'department_id' => $this->department->id,
            'employment_type' => 'PART_TIME',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.attendance.dashboard', [
            'employment_type' => 'PART_TIME',
        ]));

        $response->assertOk();
        $response->assertSee('សេង ក្រៅម៉ោង');
        $response->assertDontSee('ហេង ពេញម៉ោង');
    }

    public function test_admin_can_export_csv_with_employment_type(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.attendance.export', [
            'employment_type' => 'FULL_TIME',
        ]));

        $response->assertOk();
        $this->assertTrue($response->headers->contains('content-type', 'text/csv; charset=UTF-8'));
    }

    public function test_admin_can_view_printable_timesheet_with_employment_type(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.attendance.print', [
            'employment_type' => 'FULL_TIME',
        ]));

        $response->assertOk();
        $response->assertSee('ប្រភេទការងារទាំងអស់');
        $response->assertSee('ប្រភេទ');
    }
}
