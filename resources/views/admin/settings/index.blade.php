@extends('layouts.admin')

@section('title', 'ការកំណត់ប្រព័ន្ធ')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">ការកំណត់ប្រព័ន្ធ (System Settings)</h1>
        <p class="text-sm text-slate-500">គ្រប់គ្រងសុពលភាព QR Code និងក្បួនគណនាវត្តមាន</p>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Section 1: Dynamic QR Code -->
            <div>
                <h2 class="text-base font-semibold text-slate-800 mb-3 flex items-center space-x-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    <span>ការកំណត់ QR Code នៅការិយាល័យ</span>
                </h2>
                <div class="space-y-4 bg-slate-50 p-4 rounded-xl border border-slate-100">
                    <div>
                        @php
                            $currentSeconds = (int) ($settings['qr.rotation_seconds'] ?? 30);
                            $currentMinutes = round($currentSeconds / 60, 2);
                        @endphp
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            រយៈពេលផ្លាស់ប្តូរ QR Code ម្តង (គិតជា នាទី) *
                        </label>
                        <div class="flex items-center space-x-3">
                            <input type="number" step="0.1" name="qr_rotation_minutes" value="{{ old('qr_rotation_minutes', $currentMinutes) }}" required
                                   class="w-40 px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                            <span class="text-sm text-slate-500">នាទី (ឧ. 0.5 = 30 វិនាទី, 15 = 15 នាទី)</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">
                            បច្ចុប្បន្នស្មើនឹង <strong>{{ $currentSeconds }} វិនាទី</strong>។ កាលណារយៈពេលកាន់តែយូរ ភាពងាយស្រួលកាន់តែខ្ពស់ តែសុវត្ថិភាពទប់ស្កាត់ការផ្ញើរូបថត QR តគ្នានឹងថយចុះ។
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            រយៈពេលរង់ចាំរវាងការស្កេន Check-in និង Check-out (Cooldown) *
                        </label>
                        <div class="flex items-center space-x-3">
                            <input type="number" name="scan_cooldown_minutes" value="{{ old('scan_cooldown_minutes', $settings['scan.cooldown_minutes'] ?? 2) }}" required
                                   class="w-40 px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                            <span class="text-sm text-slate-500">នាទី</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">ការពារបុគ្គលិកចុចស្កេនច្រឡំ Check-out ភ្លាមៗក្រោយ Check-in។</p>
                    </div>
                </div>
            </div>

            <!-- Section 2: Late Attendance Logic -->
            <div>
                <h2 class="text-base font-semibold text-slate-800 mb-3 flex items-center space-x-2">
                    <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>ក្បួនគណនាពេលមកយឺត (Late Logic)</span>
                </h2>
                <div class="space-y-4 bg-slate-50 p-4 rounded-xl border border-slate-100">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">របៀបគណនាយឺត (Late Mode) *</label>
                        <select name="late_mode" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="flag_after" {{ ($settings['late.mode'] ?? '') == 'flag_after' ? 'selected' : '' }}>
                                Mode B (FLC Standard): បើលើសកំណត់ គិតយឺតរាប់ពីម៉ោងដើម (08:00 ឬ 14:00) មកវិញ
                            </option>
                            <option value="exact" {{ ($settings['late.mode'] ?? '') == 'exact' ? 'selected' : '' }}>
                                Exact Mode: គិតយឺតចាប់ពីនាទីដែលលើសប៉ុណ្ណោះ
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            ចំនួននាទីកំណត់ថាយឺត (Threshold Minutes) *
                        </label>
                        <div class="flex items-center space-x-3">
                            <input type="number" name="late_threshold_minutes" value="{{ old('late_threshold_minutes', $settings['late.threshold_minutes'] ?? 30) }}" required
                                   class="w-40 px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                            <span class="text-sm text-slate-500">នាទី</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">ឧទាហរណ៍៖ កំណត់ 30 នាទី មានន័យថាស្កេនក្រោយម៉ោង 08:30 ឬ 14:30 ទើបប្រព័ន្ធគិតថាយឺត។</p>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-xl shadow-md shadow-blue-500/20 transition">
                    រក្សាទុកការកំណត់
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
