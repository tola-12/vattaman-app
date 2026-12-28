<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Role;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\AttendanceService;
use App\Services\QrTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class GeofencingFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $staff;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $adminRole = Role::where('name', 'system_admin')->firstOrFail();
        $staffRole = Role::where('name', 'staff')->firstOrFail();
        $department = Department::firstOrFail();

        $this->admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'role_id' => $staffRole->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_save_geofencing_settings_with_audit_log(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'qr_rotation_minutes' => 1,
            'late_threshold_minutes' => 15,
            'late_mode' => 'flag_after',
            'scan_cooldown_minutes' => 2,
            'geofence_enabled' => '1',
            'geofence_office_lat' => 11.5564,
            'geofence_office_lng' => 104.9282,
            'geofence_radius_meters' => 120,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertSame('1', SystemSetting::get('geofence.enabled'));
        $this->assertSame('11.5564', SystemSetting::get('geofence.office_lat'));
        $this->assertSame('104.9282', SystemSetting::get('geofence.office_lng'));
        $this->assertSame('120', SystemSetting::get('geofence.radius_meters'));

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->admin->id,
            'action' => 'SETTINGS_UPDATED',
        ]);
    }

    public function test_enabling_geofencing_requires_office_coordinates(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'qr_rotation_minutes' => 1,
            'late_threshold_minutes' => 15,
            'late_mode' => 'flag_after',
            'scan_cooldown_minutes' => 2,
            'geofence_enabled' => '1',
            'geofence_office_lat' => '',
            'geofence_office_lng' => '',
            'geofence_radius_meters' => 150,
        ]);

        $response->assertSessionHasErrors(['geofence_office_lat', 'geofence_office_lng']);
    }

    public function test_scan_succeeds_without_gps_when_geofencing_is_disabled(): void
    {
        SystemSetting::updateOrCreate(['key' => 'geofence.enabled'], ['value' => '0']);
        $tokenData = app(QrTokenService::class)->generateToken($this->admin->id);

        $this->mock(AttendanceService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('recordAttendance')->once()->andReturn([
                'message' => 'ស្កេនជោគជ័យ',
            ]);
        });

        $response = $this->actingAs($this->staff)->postJson(route('staff.scan.verify'), [
            'qr_token' => $tokenData['raw_token'],
        ]);

        $response->assertOk()->assertJson(['success' => true]);
    }

    public function test_scan_fails_when_geofencing_enabled_and_gps_missing(): void
    {
        SystemSetting::updateOrCreate(['key' => 'geofence.enabled'], ['value' => '1']);
        SystemSetting::updateOrCreate(['key' => 'geofence.office_lat'], ['value' => '11.5564']);
        SystemSetting::updateOrCreate(['key' => 'geofence.office_lng'], ['value' => '104.9282']);
        SystemSetting::updateOrCreate(['key' => 'geofence.radius_meters'], ['value' => '150']);

        $tokenData = app(QrTokenService::class)->generateToken($this->admin->id);

        $response = $this->actingAs($this->staff)->postJson(route('staff.scan.verify'), [
            'qr_token' => $tokenData['raw_token'],
        ]);

        $response->assertUnprocessable()
            ->assertJson(['success' => false]);
        $this->assertStringContainsString('GPS', $response->json('message'));
    }

    public function test_scan_fails_when_staff_is_outside_office_radius(): void
    {
        SystemSetting::updateOrCreate(['key' => 'geofence.enabled'], ['value' => '1']);
        SystemSetting::updateOrCreate(['key' => 'geofence.office_lat'], ['value' => '11.5564']);
        SystemSetting::updateOrCreate(['key' => 'geofence.office_lng'], ['value' => '104.9282']);
        SystemSetting::updateOrCreate(['key' => 'geofence.radius_meters'], ['value' => '150']);

        $tokenData = app(QrTokenService::class)->generateToken($this->admin->id);

        // ~1.1 km away from office coordinates
        $response = $this->actingAs($this->staff)->postJson(route('staff.scan.verify'), [
            'qr_token' => $tokenData['raw_token'],
            'latitude' => 11.5664,
            'longitude' => 104.9282,
        ]);

        $response->assertUnprocessable()
            ->assertJson(['success' => false]);
        $this->assertStringContainsString('150m', $response->json('message'));
    }

    public function test_scan_succeeds_when_staff_is_inside_office_radius(): void
    {
        SystemSetting::updateOrCreate(['key' => 'geofence.enabled'], ['value' => '1']);
        SystemSetting::updateOrCreate(['key' => 'geofence.office_lat'], ['value' => '11.5564']);
        SystemSetting::updateOrCreate(['key' => 'geofence.office_lng'], ['value' => '104.9282']);
        SystemSetting::updateOrCreate(['key' => 'geofence.radius_meters'], ['value' => '150']);

        $tokenData = app(QrTokenService::class)->generateToken($this->admin->id);

        $this->mock(AttendanceService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('recordAttendance')->once()->andReturn([
                'message' => 'ស្កេនជោគជ័យ',
            ]);
        });

        // ~22 m away from office coordinates
        $response = $this->actingAs($this->staff)->postJson(route('staff.scan.verify'), [
            'qr_token' => $tokenData['raw_token'],
            'latitude' => 11.5566,
            'longitude' => 104.9282,
        ]);

        $response->assertOk()->assertJson(['success' => true]);
    }
}
