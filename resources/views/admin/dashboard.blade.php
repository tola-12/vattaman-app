@extends('layouts.admin')

@section('title', 'ផ្ទាំងគ្រប់គ្រងទូទៅ (Dashboard)')

@section('content')
<div class="space-y-6">
    <!-- Welcome Header Banner -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-3xl p-6 sm:p-8 text-white shadow-lg shadow-blue-500/10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-2">
            <div class="inline-flex items-center space-x-2 px-3 py-1 bg-white/15 backdrop-blur rounded-full text-xs font-medium text-blue-100">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>ប្រព័ន្ធដំណើរការប្រក្រតី</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold">សួស្តី, {{ auth()->user()?->name }} 👋</h1>
            <p class="text-blue-100 text-sm max-w-xl">
                សូមស្វាគមន៍មកកាន់ប្រព័ន្ធគ្រប់គ្រងវត្តមានបុគ្គលិក FLC Attendance System។ អ្នកអាចគ្រប់គ្រងបុគ្គលិក និងបើកផ្ទាំង QR ស្កេនវត្តមានបានយ៉ាងងាយស្រួល។
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.qr.kiosk') }}" target="_blank"
               class="px-5 py-3 bg-white text-blue-700 hover:bg-blue-50 font-semibold rounded-2xl text-sm shadow-md transition flex items-center space-x-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                </svg>
                <span>បើកផ្ទាំង QR Kiosk</span>
            </a>
            <a href="{{ route('admin.staff.create') }}"
               class="px-5 py-3 bg-blue-500/30 hover:bg-blue-500/40 border border-white/20 text-white font-semibold rounded-2xl text-sm transition flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>បន្ថែមបុគ្គលិក</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <!-- Staff Count -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">បុគ្គលិកសរុប</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $totalStaff ?? rescue(fn () => \App\Models\User::count(), 0) }}</h3>
                <p class="text-xs text-emerald-600 mt-1 flex items-center space-x-1">
                    <span>● សកម្ម៖ {{ $activeStaff ?? rescue(fn () => \App\Models\User::where('is_active', true)->count(), 0) }} នាក់</span>
                </p>
            </div>
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Departments Count -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">ដេប៉ាតឺម៉ង់</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $totalDepartments ?? rescue(fn () => \App\Models\Department::count(), 0) }}</h3>
                <p class="text-xs text-slate-400 mt-1">រៀបចំតាមរចនាសម្ព័ន្ធស្ថាប័ន</p>
            </div>
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
        </div>

        <!-- QR Kiosk Quick Access -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Dynamic QR Kiosk</p>
                <h3 class="text-base font-bold text-slate-800 mt-1">កូដប្តូររៀងរាល់ 30s</h3>
                <a href="{{ route('admin.qr.kiosk') }}" target="_blank" class="text-xs text-blue-600 hover:text-blue-700 font-medium mt-1 inline-flex items-center space-x-1">
                    <span>បើកដំណើរការ Kiosk</span>
                    <span>→</span>
                </a>
            </div>
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Quick Shortcuts & Current User Info -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Quick Links -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
            <h2 class="text-base font-bold text-slate-800">សកម្មភាពរហ័ស</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <a href="{{ route('admin.staff.index') }}"
                   class="p-4 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 transition group">
                    <div class="font-semibold text-slate-800 text-sm group-hover:text-blue-600 flex items-center justify-between">
                        <span>បញ្ជីបុគ្គលិក</span>
                        <span class="text-slate-400 group-hover:text-blue-600">→</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">មើល និងកែសម្រួលគណនីបុគ្គលិកទាំងអស់</p>
                </a>

                <a href="{{ route('admin.staff.create') }}"
                   class="p-4 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 transition group">
                    <div class="font-semibold text-slate-800 text-sm group-hover:text-blue-600 flex items-center justify-between">
                        <span>បន្ថែមបុគ្គលិកថ្មី</span>
                        <span class="text-slate-400 group-hover:text-blue-600">→</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">បង្កើតគណនី និងកំណត់ម៉ោងធ្វើការ</p>
                </a>

                <a href="{{ route('admin.qr.kiosk') }}" target="_blank"
                   class="p-4 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 transition group">
                    <div class="font-semibold text-slate-800 text-sm group-hover:text-blue-600 flex items-center justify-between">
                        <span>ផ្ទាំង QR Kiosk ពេញអេក្រង់</span>
                        <span class="text-slate-400 group-hover:text-blue-600">↗</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">សម្រាប់ដាក់បញ្ចាំងលើ Tablet ឬអេក្រង់មុខការិយាល័យ</p>
                </a>

                <a href="{{ route('staff.dashboard') }}"
                   class="p-4 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 transition group">
                    <div class="font-semibold text-slate-800 text-sm group-hover:text-blue-600 flex items-center justify-between">
                        <span>ផ្ទាំងស្កេនផ្ទាល់ខ្លួន</span>
                        <span class="text-slate-400 group-hover:text-blue-600">→</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">ចូលមើលទំព័របុគ្គលិក និងសាកល្បងស្កេន</p>
                </a>
            </div>
        </div>

        <!-- Security & Info Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
            <h2 class="text-base font-bold text-slate-800">ព័ត៌មានគណនីបច្ចុប្បន្ន</h2>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500">ឈ្មោះអ្នកប្រើប្រាស់</span>
                    <span class="font-semibold text-slate-800">{{ auth()->user()?->name }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500">កូដសម្គាល់</span>
                    <span class="font-mono text-slate-800">{{ auth()->user()?->employee_code ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500">អ៊ីមែល</span>
                    <span class="text-slate-800">{{ auth()->user()?->email }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500">តួនាទី (Role)</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                        {{ auth()->user()?->role?->display_name ?? 'Admin' }}
                    </span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-slate-500">ការការពារសុវត្ថិភាព</span>
                    <span class="text-xs text-emerald-600 font-medium flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span>RBAC & QR Time-based OTP សកម្ម</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
