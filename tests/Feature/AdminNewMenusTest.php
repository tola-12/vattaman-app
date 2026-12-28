<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Holiday;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNewMenusTest extends TestCase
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
            'employee_code' => 'ADMIN-TEST-01',
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $dept->id,
            'employee_code' => 'STAFF-TEST-01',
            'is_active' => true,
        ]);
    }

    public function test_staff_cannot_access_new_admin_routes(): void
    {
        $this->actingAs($this->staff)->get(route('admin.departments.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('admin.holidays.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('admin.analytics.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('admin.tasks.index'))->assertForbidden();
    }

    public function test_admin_can_view_departments_and_create_department(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.departments.index'));
        $response->assertOk();
        $response->assertSee('គ្រប់គ្រងដេប៉ាតឺម៉ង់');

        $storeResponse = $this->actingAs($this->admin)->post(route('admin.departments.store'), [
            'name' => 'ផ្នែកស្រាវជ្រាវ & អភិវឌ្ឍន៍',
            'code' => 'RND',
        ]);

        $storeResponse->assertRedirect(route('admin.departments.index'));
        $this->assertDatabaseHas('departments', [
            'name' => 'ផ្នែកស្រាវជ្រាវ & អភិវឌ្ឍន៍',
            'code' => 'RND',
        ]);
    }

    public function test_admin_can_update_department(): void
    {
        $department = Department::create([
            'name' => 'ផ្នែកទីផ្សារចាស់',
            'code' => 'MKTG-OLD',
        ]);

        $updateResponse = $this->actingAs($this->admin)->put(route('admin.departments.update', $department), [
            'name' => 'ផ្នែកទីផ្សារថ្មី',
            'code' => 'MKTG-NEW',
        ]);

        $updateResponse->assertRedirect(route('admin.departments.index'));
        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'ផ្នែកទីផ្សារថ្មី',
            'code' => 'MKTG-NEW',
        ]);
    }

    public function test_admin_cannot_delete_department_with_assigned_users(): void
    {
        $dept = Department::first();

        $response = $this->actingAs($this->admin)->delete(route('admin.departments.destroy', $dept));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('departments', ['id' => $dept->id]);
    }

    public function test_admin_can_delete_empty_department(): void
    {
        $dept = Department::create([
            'name' => 'ផ្នែកបណ្ដោះអាសន្ន',
            'code' => 'TMP',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.departments.destroy', $dept));
        $response->assertRedirect(route('admin.departments.index'));
        $this->assertDatabaseMissing('departments', ['id' => $dept->id]);
    }

    public function test_admin_can_view_and_manage_holidays(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.holidays.index'));
        $response->assertOk();
        $response->assertSee('កាលវិភាគថ្ងៃបុណ្យជាតិ');

        // Store new holiday
        $storeResponse = $this->actingAs($this->admin)->post(route('admin.holidays.store'), [
            'holiday_date' => '2026-11-20',
            'title' => 'ពិធីបុណ្យសាកល្បង',
        ]);

        $storeResponse->assertRedirect(route('admin.holidays.index', ['year' => 2026]));
        $this->assertDatabaseHas('holidays', [
            'title' => 'ពិធីបុណ្យសាកល្បង',
        ]);

        $holiday = Holiday::where('title', 'ពិធីបុណ្យសាកល្បង')->first();
        $this->assertNotNull($holiday);
        $this->assertEquals('2026-11-20', Carbon::parse($holiday->holiday_date)->format('Y-m-d'));

        $deleteResponse = $this->actingAs($this->admin)->delete(route('admin.holidays.destroy', $holiday));
        $deleteResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('holidays', ['id' => $holiday->id]);
    }

    public function test_admin_can_view_analytics_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.analytics.index', ['month' => '2026-11']));
        $response->assertOk();
        $response->assertSee('ស្ថិតិ & របាយការណ៍');
        $response->assertSee('អត្រាមកទាន់ពេល');
        $response->assertSee('អត្រាមកយឺត');
    }

    public function test_admin_can_view_qr_kiosk(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.qr.kiosk'));

        $response->assertOk();
        $response->assertSee('QR Attendance Kiosk');
        $response->assertSee('Fullscreen Mode');
        $response->assertSee(route('admin.qr.kiosk', ['mode' => 'tv']), false);
        $response->assertSee(route('admin.qr.active-token'), false);
    }

    public function test_admin_can_view_qr_kiosk_in_tv_mode(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.qr.kiosk', ['mode' => 'tv']));

        $response->assertOk();
        $response->assertSee('QR Attendance Kiosk');
        $response->assertSee('Fullscreen TV');
        $response->assertSee(route('admin.qr.active-token'), false);
    }

    public function test_admin_can_get_active_qr_token(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('admin.qr.active-token'));

        $response->assertOk();
        $response->assertJsonStructure([
            'qr_svg',
            'seconds_remaining',
            'expires_at',
        ]);
        $response->assertJson(fn ($json) => $json->whereType('qr_svg', 'string')
            ->whereType('seconds_remaining', 'integer')
            ->whereType('expires_at', 'string')
            ->etc()
        );
    }

    public function test_admin_can_view_tasks_overview_and_filter(): void
    {
        Task::create([
            'user_id' => $this->staff->id,
            'title' => 'រៀបចំរបាយការណ៍សង្ខេប',
            'timeframe' => 'day',
            'priority' => 'high',
            'status' => 'pending',
            'due_date' => Carbon::now('Asia/Phnom_Penh')->format('Y-m-d'),
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.tasks.index'));
        $response->assertOk();
        $response->assertSee('តាមដានកិច្ចការបុគ្គលិក');
        $response->assertSee('រៀបចំរបាយការណ៍សង្ខេប');
        $response->assertSee(route('admin.tasks.index'), false);

        // Filter by timeframe
        $filterResponse = $this->actingAs($this->admin)->get(route('admin.tasks.index', ['timeframe' => 'day']));
        $filterResponse->assertOk();
        $filterResponse->assertSee('រៀបចំរបាយការណ៍សង្ខេប');
    }
}
