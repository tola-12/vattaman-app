@extends('layouts.admin')

@section('title', 'កែសម្រួលព័ត៌មានបុគ្គលិក')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">កែសម្រួលព័ត៌មានបុគ្គលិក</h1>
            <p class="text-sm text-slate-500">{{ $staff->name }} ({{ $staff->employee_code }})</p>
        </div>
        <a href="{{ route('admin.staff.index') }}" class="text-sm text-slate-600 hover:text-slate-800">← ត្រឡប់ក្រោយ</a>
    </div>

    @if ($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 text-sm rounded-xl">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <form method="POST" action="{{ route('admin.staff.update', $staff) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">កូដសម្គាល់បុគ្គលិក *</label>
                    <input type="text" name="employee_code" value="{{ old('employee_code', $staff->employee_code) }}" required
                           class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ឈ្មោះបុគ្គលិក *</label>
                    <input type="text" name="name" value="{{ old('name', $staff->name) }}" required
                           class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">អាសយដ្ឋានអ៊ីមែល *</label>
                    <input type="email" name="email" value="{{ old('email', $staff->email) }}" required
                           class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">លេខទូរស័ព្ទ</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $staff->phone_number) }}"
                           class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ពាក្យសម្ងាត់ថ្មី (ទុកទំនេរបើមិនចង់ប្តូរ)</label>
                <input type="password" name="password" placeholder="••••••••"
                       class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">តួនាទី (Role) *</label>
                    <select name="role_id" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id', $staff->role_id) == $role->id ? 'selected' : '' }}>{{ $role->display_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ដេប៉ាតឺម៉ង់</label>
                    <select name="department_id" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">-- ជ្រើសរើសដេប៉ាតឺម៉ង់ --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', $staff->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ប្រភេទការងារ *</label>
                    <select name="employment_type" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 font-semibold">
                        <option value="FULL_TIME" {{ old('employment_type', $staff->employment_type) === 'FULL_TIME' ? 'selected' : '' }}>🔵 ពេញម៉ោង (Full-Time)</option>
                        <option value="PART_TIME" {{ old('employment_type', $staff->employment_type) === 'PART_TIME' ? 'selected' : '' }}>🟡 ក្រៅម៉ោង (Part-Time)</option>
                        <option value="INTERN" {{ old('employment_type', $staff->employment_type) === 'INTERN' ? 'selected' : '' }}>🟢 កម្មសិក្សា (Intern)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">កាលវិភាគការងារ *</label>
                    <select name="work_schedule_id" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 font-semibold">
                        @foreach($schedules as $schedule)
                            <option value="{{ $schedule->id }}" {{ (old('work_schedule_id', $currentSchedule?->work_schedule_id) == $schedule->id) ? 'selected' : '' }}>{{ $schedule->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ស្ថានភាពគណនី *</label>
                    <select name="is_active" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="1" {{ old('is_active', $staff->is_active) ? 'selected' : '' }}>សកម្ម (Active)</option>
                        <option value="0" {{ !old('is_active', $staff->is_active) ? 'selected' : '' }}>ផ្អាកដំណើរការ (Inactive)</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route('admin.staff.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm rounded-xl">បោះបង់</a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-xl shadow-md shadow-blue-500/20">កែប្រែទិន្នន័យ</button>
            </div>
        </form>
    </div>
</div>
@endsection
