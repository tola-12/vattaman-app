@extends('layouts.admin')

@section('title', 'ការកំណត់ប្រព័ន្ធ')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">ការកំណត់ប្រព័ន្ធ (System Settings)</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">គ្រប់គ្រងសុពលភាព QR Code នៅការិយាល័យ និងក្បួនគណនាវត្តមាន</p>
    </div>

    <div class="bg-white p-6 sm:p-7 rounded-3xl border border-slate-200/90 shadow-xs">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6 text-xs sm:text-sm">
            @csrf
            @method('PUT')

            <!-- Section 1: Dynamic QR Code -->
            <div class="space-y-3">
                <h2 class="text-sm sm:text-base font-bold text-slate-900 flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                        📺
                    </div>
                    <span>ការកំណត់ QR Code នៅការិយាល័យ</span>
                </h2>
                
                <div class="space-y-4 bg-slate-50/80 p-5 rounded-2xl border border-slate-100">
                    <div>
                        @php
                            $currentSeconds = (int) ($settings['qr.rotation_seconds'] ?? 30);
                            $currentMinutes = round($currentSeconds / 60, 2);
                        @endphp
                        <label class="block font-bold text-slate-700 mb-1">
                            រយៈពេលផ្លាស់ប្តូរ QR Code ម្តង (គិតជា នាទី) *
                        </label>
                        <div class="flex items-center space-x-3">
                            <input type="number" step="0.1" name="qr_rotation_minutes" value="{{ old('qr_rotation_minutes', $currentMinutes) }}" required
                                class="w-40 px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 bg-white focus:ring-2 focus:ring-blue-500 font-mono">
                            <span class="text-xs text-slate-500">នាទី (ឧ. 0.5 = 30 វិនាទី, 1 = 60 វិនាទី)</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1.5">
                            បច្ចុប្បន្នស្មើនឹង <strong class="text-blue-600">{{ $currentSeconds }} វិនាទី</strong>។ កាលណារយៈពេលកាន់តែខ្លី សុវត្ថិភាពទប់ស្កាត់ការផ្ញើរូបថត QR តគ្នាកាន់តែខ្ពស់។
                        </p>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">
                            រយៈពេលរង់ចាំរវាងការស្កេន Check-in និង Check-out (Cooldown) *
                        </label>
                        <div class="flex items-center space-x-3">
                            <input type="number" name="scan_cooldown_minutes" value="{{ old('scan_cooldown_minutes', $settings['scan.cooldown_minutes'] ?? 2) }}" required
                                class="w-40 px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 bg-white focus:ring-2 focus:ring-blue-500 font-mono">
                            <span class="text-xs text-slate-500">នាទី</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">ការពារបុគ្គលិកចុចស្កេនច្រឡំ Check-out ភ្លាមៗក្រោយ Check-in។</p>
                    </div>
                </div>
            </div>

            <!-- Section 2: Late Attendance Logic -->
            <div class="space-y-3 pt-2">
                <h2 class="text-sm sm:text-base font-bold text-slate-900 flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold">
                        ⏰
                    </div>
                    <span>ក្បួនគណនាពេលមកយឺត (Late Logic)</span>
                </h2>

                <div class="space-y-4 bg-slate-50/80 p-5 rounded-2xl border border-slate-100">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">របៀបគណនាយឺត (Late Mode) *</label>
                        <select name="late_mode" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 bg-white focus:ring-2 focus:ring-blue-500">
                            <option value="flag_after" {{ ($settings['late.mode'] ?? '') == 'flag_after' ? 'selected' : '' }}>
                                Mode B (FLC Standard): បើលើសកំណត់ គិតយឺតរាប់ពីម៉ោងដើម (08:00 ឬ 14:00) មកវិញ
                            </option>
                            <option value="exact" {{ ($settings['late.mode'] ?? '') == 'exact' ? 'selected' : '' }}>
                                Exact Mode: គិតយឺតចាប់ពីនាទីដែលលើសប៉ុណ្ណោះ
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">
                            ចំនួននាទីកំណត់ថាយឺត (Threshold Minutes / Grace Period) *
                        </label>
                        <div class="flex items-center space-x-3">
                            <input type="number" name="late_threshold_minutes" value="{{ old('late_threshold_minutes', $settings['late.threshold_minutes'] ?? 30) }}" required
                                class="w-40 px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 bg-white focus:ring-2 focus:ring-blue-500 font-mono">
                            <span class="text-xs text-slate-500">នាទី</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">ឧទាហរណ៍៖ កំណត់ 30 នាទី មានន័យថាស្កេនក្រោយម៉ោង 08:30 ឬ 14:30 ទើបប្រព័ន្ធគិតថាយឺត។</p>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit"
                    class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm rounded-xl shadow-md shadow-blue-500/20 transition flex items-center space-x-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>រក្សាទុកការកំណត់</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
