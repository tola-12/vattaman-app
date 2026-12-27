@extends('layouts.admin')

@section('title', 'ផ្ទាំងគ្រប់គ្រងទូទៅ (Dashboard)')

@section('content')
@php
    $todayStr = \Carbon\Carbon::now('Asia/Phnom_Penh')->toDateString();
    $totalStaffCount = $totalStaff ?? rescue(fn () => \App\Models\User::whereHas('role', fn ($q) => $q->where('name', 'staff'))->count(), 0);
    $activeStaffCount = $activeStaff ?? rescue(fn () => \App\Models\User::whereHas('role', fn ($q) => $q->where('name', 'staff'))->where('is_active', true)->count(), 0);
    $deptCount = $totalDepartments ?? rescue(fn () => \App\Models\Department::count(), 0);
    $pendingLeavesCount = rescue(fn () => \App\Models\LeaveRequest::where('status', 'PENDING')->count(), 0);
    $todayPresentCount = rescue(fn () => \App\Models\AttendanceRecord::where('attendance_date', $todayStr)->whereIn('overall_status', ['PRESENT', 'LATE'])->count(), 0);
    $punctualityRate = $todayPresentCount > 0
        ? round((rescue(fn () => \App\Models\AttendanceRecord::where('attendance_date', $todayStr)->where('overall_status', 'PRESENT')->count(), 0) / $todayPresentCount) * 100, 1)
        : 100;
@endphp

<div class="space-y-6">
    <!-- Welcome Header Banner (Vattaman Blue & Emerald Green Theme) -->
    <div class="bg-gradient-to-r from-blue-600 to-emerald-600 rounded-3xl p-6 sm:p-8 text-white shadow-lg shadow-emerald-500/15 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-2">
            <div class="inline-flex items-center space-x-2 px-3 py-1 bg-white/15 backdrop-blur rounded-full text-xs font-medium text-emerald-50">
                <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                <span>ប្រព័ន្ធដំណើរការប្រក្រតី • GPS Geofencing Active</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold">សួស្តី, {{ auth()->user()?->name }} 👋</h1>
            <p class="text-blue-50 text-sm max-w-xl">
                សូមស្វាគមន៍មកកាន់ប្រព័ន្ធគ្រប់គ្រងវត្តមានបុគ្គលិកឆ្លាតវៃ <strong>Vattaman</strong>។ អ្នកអាចតាមដានវត្តមានប្រចាំថ្ងៃ អនុម័តច្បាប់ និងបើកអេក្រង់ QR Kiosk បានភ្លាមៗ។
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.qr.kiosk') }}" target="_blank"
               class="px-5 py-3 bg-white text-blue-700 hover:bg-blue-50 font-semibold rounded-2xl text-sm shadow-md transition flex items-center space-x-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                </svg>
                <span>បើកផ្ទាំង QR Kiosk</span>
            </a>
            <a href="{{ route('admin.staff.create') }}"
               class="px-5 py-3 bg-white/15 hover:bg-white/25 border border-white/25 text-white font-semibold rounded-2xl text-sm transition flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>បន្ថែមបុគ្គលិក</span>
            </a>
        </div>
    </div>

    <!-- Executive KPI Stats Grid (4 Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Punctuality Rate -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">អត្រាគោរពពេលវេលា</p>
                <h3 class="text-2xl font-bold text-emerald-600 mt-1">{{ $punctualityRate }}%</h3>
                <p class="text-xs text-slate-400 mt-1">វត្តមានថ្ងៃនេះ៖ {{ $todayPresentCount }} នាក់</p>
            </div>
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Staff Count -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">បុគ្គលិកសរុប</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $totalStaffCount }}</h3>
                <p class="text-xs text-emerald-600 mt-1 flex items-center space-x-1">
                    <span>● សកម្ម៖ {{ $activeStaffCount }} នាក់</span>
                </p>
            </div>
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Pending Leave Requests -->
        <a href="{{ route('admin.leaves.index') }}" class="bg-white p-6 rounded-2xl border border-slate-200/80 hover:border-amber-300 shadow-sm flex items-center justify-between transition group">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">សំណើសុំច្បាប់រង់ចាំ</p>
                <h3 class="text-2xl font-bold text-amber-600 mt-1">{{ $pendingLeavesCount }} <span class="text-xs font-medium text-slate-400">សំណើ</span></h3>
                <p class="text-xs text-blue-600 group-hover:underline mt-1">ពិនិត្យ និងអនុម័ត &rarr;</p>
            </div>
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        </a>

        <!-- Departments Count -->
        <a href="{{ route('admin.departments.index') }}" class="bg-white p-6 rounded-2xl border border-slate-200/80 hover:border-blue-300 shadow-sm flex items-center justify-between transition group">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">ដេប៉ាតឺម៉ង់</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $deptCount }}</h3>
                <p class="text-xs text-slate-400 group-hover:text-blue-600 mt-1">គ្រប់គ្រងផ្នែក &rarr;</p>
            </div>
            <div class="w-12 h-12 bg-sky-50 text-sky-600 rounded-2xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
        </a>
    </div>

    <!-- Quick Shortcuts & Current User Info -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Quick Links -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
            <h2 class="text-base font-bold text-slate-800">សកម្មភាពរហ័ស (Quick Actions)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <a href="{{ route('admin.attendance.dashboard') }}"
                   class="p-4 rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50/40 transition group">
                    <div class="font-semibold text-slate-800 text-sm group-hover:text-emerald-700 flex items-center justify-between">
                        <span>របាយការណ៍វត្តមាន & ក្រាហ្វិក</span>
                        <span class="text-slate-400 group-hover:text-emerald-600">&rarr;</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">មើលស្ថិតិប្រចាំថ្ងៃ ក្រាហ្វិក 7 ថ្ងៃ និង Export CSV</p>
                </a>

                <a href="{{ route('admin.leaves.index') }}"
                   class="p-4 rounded-xl border border-slate-200 hover:border-amber-500 hover:bg-amber-50/40 transition group">
                    <div class="font-semibold text-slate-800 text-sm group-hover:text-amber-700 flex items-center justify-between">
                        <span>សំណើសុំច្បាប់ឈប់សម្រាក</span>
                        <span class="text-slate-400 group-hover:text-amber-600">&rarr;</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">ពិនិត្យ អនុម័ត ឬបដិសេធសំណើរបស់បុគ្គលិក</p>
                </a>

                <a href="{{ route('admin.schedules.index') }}"
                   class="p-4 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 transition group">
                    <div class="font-semibold text-slate-800 text-sm group-hover:text-blue-600 flex items-center justify-between">
                        <span>ម៉ោងធ្វើការ (Work Shifts)</span>
                        <span class="text-slate-400 group-hover:text-blue-600">&rarr;</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">បង្កើត និងកំណត់វេនធ្វើការជូនបុគ្គលិក</p>
                </a>

                <a href="{{ route('staff.dashboard') }}"
                   class="p-4 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 transition group">
                    <div class="font-semibold text-slate-800 text-sm group-hover:text-blue-600 flex items-center justify-between">
                        <span>ផ្ទាំងស្កេនបុគ្គលិក (Staff PWA)</span>
                        <span class="text-slate-400 group-hover:text-blue-600">&rarr;</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">សាកល្បងស្កេន QR និងមើលកំណត់ត្រា ៤ វេន</p>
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
                    <span class="font-mono font-semibold text-blue-700">{{ auth()->user()?->employee_code ?? 'N/A' }}</span>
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
                        <span>RBAC, GPS Geofencing & Dynamic QR សកម្ម</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
