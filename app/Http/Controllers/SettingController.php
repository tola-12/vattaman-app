<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    // បង្ហាញទំព័រ Settings Form
    public function index()
    {
        $settings = SystemSetting::all()->pluck('value', 'key');

        return view('admin.settings.index', compact('settings'));
    }

    // រក្សាទុកការកែប្រែ
    public function update(Request $request)
    {
        $validated = $request->validate([
            'qr_rotation_minutes' => ['required', 'numeric', 'min:0.5', 'max:120'], // ពី 30 វិនាទី (0.5 នាទី) ដល់ 2 ម៉ោង
            'late_threshold_minutes' => ['required', 'integer', 'min:0', 'max:180'],
            'late_mode' => ['required', 'string', 'in:flag_after,exact'],
            'scan_cooldown_minutes' => ['required', 'integer', 'min:0', 'max:60'],
            'geofence_enabled' => ['nullable', 'boolean'],
            'geofence_office_lat' => ['nullable', 'required_if:geofence_enabled,1', 'numeric', 'between:-90,90'],
            'geofence_office_lng' => ['nullable', 'required_if:geofence_enabled,1', 'numeric', 'between:-180,180'],
            'geofence_radius_meters' => ['nullable', 'integer', 'min:10', 'max:5000'],
        ], [
            'qr_rotation_minutes.required' => 'សូមបញ្ចូលរយៈពេលផ្លាស់ប្តូរ QR',
            'qr_rotation_minutes.min' => 'រយៈពេលផ្លាស់ប្តូរ QR យ៉ាងតិច ០.៥ នាទី (៣០ វិនាទី)',
            'late_threshold_minutes.required' => 'សូមបញ្ចូលកម្រិតនាទីយឺត',
            'geofence_office_lat.required_if' => 'សូមបញ្ចូល Latitude ការិយាល័យ នៅពេលបើក GPS Geofencing',
            'geofence_office_lng.required_if' => 'សូមបញ្ចូល Longitude ការិយាល័យ នៅពេលបើក GPS Geofencing',
        ]);

        // បម្លែងនាទីទៅជា វិនាទី សម្រាប់រក្សាទុកក្នុង key: qr.rotation_seconds
        $rotationSeconds = (int) round($validated['qr_rotation_minutes'] * 60);
        $geofenceEnabled = (bool) ($validated['geofence_enabled'] ?? false);
        $geofenceRadius = (int) ($validated['geofence_radius_meters'] ?? 150);

        $oldValues = [
            'qr_rotation_seconds' => SystemSetting::get('qr.rotation_seconds'),
            'late_threshold_minutes' => SystemSetting::get('late.threshold_minutes'),
            'late_mode' => SystemSetting::get('late.mode'),
            'scan_cooldown_minutes' => SystemSetting::get('scan.cooldown_minutes'),
            'geofence_enabled' => SystemSetting::get('geofence.enabled', '0'),
            'geofence_office_lat' => SystemSetting::get('geofence.office_lat'),
            'geofence_office_lng' => SystemSetting::get('geofence.office_lng'),
            'geofence_radius_meters' => SystemSetting::get('geofence.radius_meters', '150'),
        ];

        $hasGeofenceInput = $request->hasAny([
            'geofence_enabled',
            'geofence_office_lat',
            'geofence_office_lng',
            'geofence_radius_meters',
        ]);

        DB::transaction(function () use ($rotationSeconds, $validated, $oldValues, $request, $geofenceEnabled, $geofenceRadius, $hasGeofenceInput) {
            SystemSetting::updateOrCreate(
                ['key' => 'qr.rotation_seconds'],
                ['value' => (string) $rotationSeconds, 'description' => 'រយៈពេលផ្លាស់ប្តូរ QR Token (វិនាទី)']
            );

            SystemSetting::updateOrCreate(
                ['key' => 'late.threshold_minutes'],
                ['value' => (string) $validated['late_threshold_minutes'], 'description' => 'ចំនួននាទីកំណត់ថាយឺត']
            );

            SystemSetting::updateOrCreate(
                ['key' => 'late.mode'],
                ['value' => $validated['late_mode'], 'description' => 'របៀបគណនាយឺត (flag_after = Mode B)']
            );

            SystemSetting::updateOrCreate(
                ['key' => 'scan.cooldown_minutes'],
                ['value' => (string) $validated['scan_cooldown_minutes'], 'description' => 'រយៈពេលរង់ចាំរវាងការស្កេនជាប់គ្នា (នាទី)']
            );

            $newValues = [
                'qr_rotation_seconds' => $rotationSeconds,
                'late_threshold_minutes' => $validated['late_threshold_minutes'],
                'late_mode' => $validated['late_mode'],
                'scan_cooldown_minutes' => $validated['scan_cooldown_minutes'],
            ];

            if ($hasGeofenceInput) {
                SystemSetting::updateOrCreate(
                    ['key' => 'geofence.enabled'],
                    ['value' => $geofenceEnabled ? '1' : '0', 'description' => 'បើក ឬ បិទការផ្ទៀងផ្ទាត់ GPS Geofencing']
                );

                SystemSetting::updateOrCreate(
                    ['key' => 'geofence.office_lat'],
                    ['value' => $validated['geofence_office_lat'] !== null ? (string) $validated['geofence_office_lat'] : null, 'description' => 'Latitude ការិយាល័យ']
                );

                SystemSetting::updateOrCreate(
                    ['key' => 'geofence.office_lng'],
                    ['value' => $validated['geofence_office_lng'] !== null ? (string) $validated['geofence_office_lng'] : null, 'description' => 'Longitude ការិយាល័យ']
                );

                SystemSetting::updateOrCreate(
                    ['key' => 'geofence.radius_meters'],
                    ['value' => (string) $geofenceRadius, 'description' => 'រង្វង់អនុញ្ញាតឱ្យស្កេន (ម៉ែត្រ)']
                );

                $newValues['geofence_enabled'] = $geofenceEnabled ? '1' : '0';
                $newValues['geofence_office_lat'] = $validated['geofence_office_lat'] ?? null;
                $newValues['geofence_office_lng'] = $validated['geofence_office_lng'] ?? null;
                $newValues['geofence_radius_meters'] = $geofenceRadius;
            }

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'SETTINGS_UPDATED',
                'entity_type' => SystemSetting::class,
                'entity_id' => null,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return back()->with('success', 'ការកំណត់ប្រព័ន្ធត្រូវបានរក្សាទុកដោយជោគជ័យ!');
    }
}
