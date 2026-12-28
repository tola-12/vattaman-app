<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\LeaveRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestFeatureTest extends TestCase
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
            'employee_code' => 'FLC-ADM-LV',
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $dept->id,
            'employee_code' => 'FLC-STF-LV',
            'is_active' => true,
        ]);
    }

    public function test_staff_can_submit_leave_request(): void
    {
        $response = $this->actingAs($this->staff)->post(route('staff.leave.store'), [
            'leave_type' => 'SICK',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'session_type' => 'FULL_DAY',
            'reason' => 'ខ្ញុំមានជំងឺផ្តាសាយខ្លាំង ត្រូវសម្រាកពេទ្យ',
        ]);

        $response->assertRedirect(route('staff.dashboard', ['tab' => 'leave']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('leave_requests', [
            'user_id' => $this->staff->id,
            'leave_type' => 'SICK',
            'session_type' => 'FULL_DAY',
            'status' => 'PENDING',
        ]);
    }

    public function test_staff_can_cancel_own_pending_leave_request(): void
    {
        $leave = LeaveRequest::create([
            'user_id' => $this->staff->id,
            'leave_type' => 'PERSONAL',
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'session_type' => 'FULL_DAY',
            'reason' => 'មានធុរៈគ្រួសារ',
            'status' => 'PENDING',
        ]);

        $response = $this->actingAs($this->staff)->delete(route('staff.leave.cancel', $leave));

        $response->assertRedirect(route('staff.dashboard', ['tab' => 'leave']));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('leave_requests', ['id' => $leave->id]);
    }

    public function test_admin_can_view_leave_requests_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.leaves.index'));

        $response->assertOk();
        $response->assertSee('គ្រប់គ្រងច្បាប់សម្រាក');
        $response->assertSee('រង់ចាំការអនុម័ត (Pending)');
    }

    public function test_admin_can_approve_leave_request_and_system_marks_attendance_as_excused(): void
    {
        $weekday = now()->isWeekend() ? now()->nextWeekday()->toDateString() : now()->toDateString();

        $leave = LeaveRequest::create([
            'user_id' => $this->staff->id,
            'leave_type' => 'SICK',
            'start_date' => $weekday,
            'end_date' => $weekday,
            'session_type' => 'FULL_DAY',
            'reason' => 'ឈឺក្បាល',
            'status' => 'PENDING',
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.leaves.approve', $leave), [
            'action_reason' => 'យល់ព្រម សម្រាកឱ្យបានឆាប់ជា',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $leave->refresh();
        $this->assertEquals('APPROVED', $leave->status);
        $this->assertEquals($this->admin->id, $leave->action_by_user_id);

        // ផ្ទៀងផ្ទាត់ថាប្រព័ន្ធបានកត់ត្រាវត្តមានថ្ងៃនោះជា EXCUSED ស្វ័យប្រវត្តិ
        $this->assertDatabaseHas('attendance_records', [
            'user_id' => $this->staff->id,
            'overall_status' => 'EXCUSED',
        ]);

        $this->assertDatabaseHas('attendance_sessions', [
            'session_type' => 'MORNING',
            'session_status' => 'EXCUSED',
        ]);

        $this->assertDatabaseHas('attendance_sessions', [
            'session_type' => 'AFTERNOON',
            'session_status' => 'EXCUSED',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->admin->id,
            'action' => 'LEAVE_APPROVED',
        ]);
    }

    public function test_admin_can_reject_leave_request_with_reason(): void
    {
        $leave = LeaveRequest::create([
            'user_id' => $this->staff->id,
            'leave_type' => 'ANNUAL',
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'session_type' => 'FULL_DAY',
            'reason' => 'ចង់ដើរលេង',
            'status' => 'PENDING',
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.leaves.reject', $leave), [
            'action_reason' => 'ថ្ងៃនេះមានប្រជុំបន្ទាន់ មិនអាចអនុញ្ញាតបានទេ',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $leave->refresh();
        $this->assertEquals('REJECTED', $leave->status);
        $this->assertEquals('ថ្ងៃនេះមានប្រជុំបន្ទាន់ មិនអាចអនុញ្ញាតបានទេ', $leave->action_reason);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->admin->id,
            'action' => 'LEAVE_REJECTED',
        ]);
    }

    public function test_admin_cannot_reject_already_processed_leave_request(): void
    {
        $leave = LeaveRequest::create([
            'user_id' => $this->staff->id,
            'leave_type' => 'ANNUAL',
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'session_type' => 'FULL_DAY',
            'reason' => 'ចង់សម្រាក',
            'status' => 'APPROVED',
            'action_by_user_id' => $this->admin->id,
            'action_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.leaves.reject', $leave), [
            'action_reason' => 'ព្យាយាមបដិសេធឡើងវិញ',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $leave->refresh();
        $this->assertEquals('APPROVED', $leave->status);
        $this->assertDatabaseMissing('audit_logs', [
            'action' => 'LEAVE_REJECTED',
            'entity_id' => $leave->id,
        ]);
    }
}
