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
                                Mode B (Vattaman Standard): បើលើសកំណត់ គិតយឺតរាប់ពីម៉ោងដើម (08:00 ឬ 14:00) មកវិញ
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

            <!-- Section 3: GPS Geofencing -->
            <div class="space-y-3 pt-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm sm:text-base font-bold text-slate-900 flex items-center space-x-2">
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                            📍
                        </div>
                        <span>ទីតាំងការិយាល័យ & GPS Geofencing</span>
                    </h2>

                    <button type="button" onclick="fillOfficeGps()"
                        class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-xs font-semibold transition">
                        📍 ទាញយកទីតាំងបច្ចុប្បន្ន
                    </button>
                </div>

                <div class="space-y-4 bg-slate-50/80 p-5 rounded-2xl border border-slate-100">
                    <label class="inline-flex items-center space-x-2.5 cursor-pointer">
                        <input type="hidden" name="geofence_enabled" value="0">
                        <input type="checkbox" name="geofence_enabled" value="1"
                            {{ old('geofence_enabled', $settings['geofence.enabled'] ?? '0') == '1' ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span class="font-bold text-slate-700">បើកដំណើរការការផ្ទៀងផ្ទាត់ទីតាំង GPS ពេលបុគ្គលិកស្កេន</span>
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Latitude ការិយាល័យ</label>
                            <input type="number" step="any" id="geofenceOfficeLat" name="geofence_office_lat"
                                value="{{ old('geofence_office_lat', $settings['geofence.office_lat'] ?? '') }}"
                                placeholder="11.5564"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 bg-white focus:ring-2 focus:ring-blue-500 font-mono">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Longitude ការិយាល័យ</label>
                            <input type="number" step="any" id="geofenceOfficeLng" name="geofence_office_lng"
                                value="{{ old('geofence_office_lng', $settings['geofence.office_lng'] ?? '') }}"
                                placeholder="104.9282"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 bg-white focus:ring-2 focus:ring-blue-500 font-mono">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">រង្វង់អនុញ្ញាត (ម៉ែត្រ)</label>
                            <input type="number" name="geofence_radius_meters"
                                value="{{ old('geofence_radius_meters', $settings['geofence.radius_meters'] ?? 150) }}"
                                min="10" max="5000"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 bg-white focus:ring-2 focus:ring-blue-500 font-mono">
                        </div>
                    </div>
                    <p id="geofenceStatus" class="text-[11px] text-slate-400">
                        នៅពេលបើក បុគ្គលិកត្រូវស្ថិតនៅក្នុងរង្វង់ម៉ែត្រដែលបានកំណត់ ទើបស្កេនវត្តមានបាន។
                    </p>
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

@push('scripts')
<script>
    function fillOfficeGps() {
        const status = document.getElementById('geofenceStatus');
        if (!navigator.geolocation) {
            status.textContent = 'Browser របស់អ្នកមិនគាំទ្រ GPS ទេ។';
            return;
        }
        status.textContent = 'កំពុងទាញយកទីតាំងបច្ចុប្បន្ន...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                document.getElementById('geofenceOfficeLat').value = pos.coords.latitude.toFixed(6);
                document.getElementById('geofenceOfficeLng').value = pos.coords.longitude.toFixed(6);
                status.textContent = '✓ បានបំពេញទីតាំងការិយាល័យរួចរាល់ — សូមចុច «រក្សាទុកការកំណត់»។';
                status.className = 'text-[11px] text-emerald-600 font-medium';
            },
            (err) => {
                status.textContent = 'មិនអាចទាញយក GPS បានទេ៖ ' + err.message;
                status.className = 'text-[11px] text-rose-600';
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    }
</script>
@endpush
@endsection
