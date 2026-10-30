<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;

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
        ], [
            'qr_rotation_minutes.required' => 'សូមបញ្ចូលរយៈពេលផ្លាស់ប្តូរ QR',
            'qr_rotation_minutes.min' => 'រយៈពេលផ្លាស់ប្តូរ QR យ៉ាងតិច ០.៥ នាទី (៣០ វិនាទី)',
            'late_threshold_minutes.required' => 'សូមបញ្ចូលកម្រិតនាទីយឺត',
        ]);

        // បម្លែងនាទីទៅជា វិនាទី សម្រាប់រក្សាទុកក្នុង key: qr.rotation_seconds
        $rotationSeconds = (int) round($validated['qr_rotation_minutes'] * 60);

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

        return back()->with('success', 'ការកំណត់ប្រព័ន្ធត្រូវបានរក្សាទុកដោយជោគជ័យ!');
    }
}
