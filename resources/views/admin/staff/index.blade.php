@extends('layouts.admin')

@section('title', 'គ្រប់គ្រងបុគ្គលិក')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">គ្រប់គ្រងបុគ្គលិក</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">បញ្ជីឈ្មោះគណនី ដេប៉ាតឺម៉ង់ និងតួនាទីបុគ្គលិក Vattaman ទាំងអស់</p>
        </div>
        <a href="{{ route('admin.staff.create') }}"
            class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-emerald-600 hover:opacity-95 text-white font-bold rounded-2xl text-xs sm:text-sm shadow-md shadow-emerald-500/20 transition flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>បន្ថែមបុគ្គលិកថ្មី</span>
        </a>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs">
        <form method="GET" action="{{ route('admin.staff.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 text-xs font-medium">
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">ស្វែងរកបុគ្គលិក</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="ឈ្មោះ, អ៊ីមែល, ឬកូដសម្គាល់..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500 font-medium">
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">ដេប៉ាតឺម៉ង់</label>
                <select name="department_id"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- គ្រប់ដេប៉ាតឺម៉ង់ទាំងអស់ --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">ប្រភេទការងារ</label>
                <select name="employment_type"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- គ្រប់ប្រភេទការងារ --</option>
                    <option value="FULL_TIME" {{ $employmentType === 'FULL_TIME' ? 'selected' : '' }}>ពេញម៉ោង (Full-Time)</option>
                    <option value="PART_TIME" {{ $employmentType === 'PART_TIME' ? 'selected' : '' }}>ក្រៅម៉ោង (Part-Time)</option>
                    <option value="INTERN" {{ $employmentType === 'INTERN' ? 'selected' : '' }}>កម្មសិក្សា (Intern)</option>
                </select>
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit"
                    class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition flex items-center justify-center space-x-1.5 shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>ស្វែងរក</span>
                </button>
                <a href="{{ route('admin.staff.index') }}"
                    class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition" title="សម្អាត Filter">
                    សម្អាត
                </a>
            </div>
        </form>
    </div>

    <!-- Staff Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-[11px] uppercase tracking-wider font-bold">
                        <th class="px-3.5 py-3.5 whitespace-nowrap">កូដបុគ្គលិក</th>
                        <th class="px-3.5 py-3.5">ឈ្មោះបុគ្គលិក</th>
                        <th class="px-3.5 py-3.5 whitespace-nowrap">ដេប៉ាតឺម៉ង់</th>
                        <th class="px-3.5 py-3.5 text-center whitespace-nowrap">ប្រភេទការងារ</th>
                        <th class="px-3.5 py-3.5 whitespace-nowrap">តួនាទី</th>
                        <th class="px-3.5 py-3.5 text-center whitespace-nowrap">ស្ថានភាព</th>
                        <th class="px-3.5 py-3.5 text-right whitespace-nowrap sticky right-0 bg-slate-50 border-l border-slate-200/80">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        <tr class="group hover:bg-slate-50/80 transition">
                            <td class="px-3.5 py-3 font-mono font-bold text-blue-700 whitespace-nowrap text-xs">{{ $user->employee_code }}</td>
                            <td class="px-3.5 py-3 max-w-[230px]">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-blue-100 to-emerald-100 text-blue-700 font-bold flex items-center justify-center text-xs flex-shrink-0">
                                        {{ mb_substr($user->name, 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-800 truncate" title="{{ $user->name }}">{{ $user->name }}</div>
                                        <div class="text-[11px] text-slate-400 truncate" title="{{ $user->email }}">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3.5 py-3 text-slate-600 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-medium text-[11px]">
                                    {{ $user->department?->name ?? 'មិនទាន់កំណត់' }}
                                </span>
                            </td>
                            <td class="px-3.5 py-3 text-center whitespace-nowrap">
                                @if(strtoupper((string) $user->employment_type) === 'PART_TIME')
                                    <span class="px-2.5 py-1 text-[11px] rounded-full font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        🟡 ក្រៅម៉ោង
                                    </span>
                                @elseif(strtoupper((string) $user->employment_type) === 'INTERN')
                                    <span class="px-2.5 py-1 text-[11px] rounded-full font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        🟢 កម្មសិក្សា
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-[11px] rounded-full font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        🔵 ពេញម៉ោង
                                    </span>
                                @endif
                            </td>
                            <td class="px-3.5 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-1 text-[11px] rounded-full font-bold {{ $user->isStaff() ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ $user->role?->display_name ?? 'បុគ្គលិក' }}
                                </span>
                            </td>
                            <td class="px-3.5 py-3 text-center whitespace-nowrap">
                                @if($user->is_active)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        ● សកម្ម
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        ● ផ្អាក
                                    </span>
                                @endif
                            </td>
                            <td class="px-3.5 py-3 text-right space-x-1 whitespace-nowrap sticky right-0 bg-white group-hover:bg-slate-50 border-l border-slate-100">
                                @if(! $user->isSystemAdmin() || auth()->user()?->isSystemAdmin())
                                    <a href="{{ route('admin.staff.edit', $user) }}"
                                        class="inline-block px-2.5 py-1 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg text-[11px] font-bold transition">
                                        កែសម្រួល
                                    </a>

                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.staff.toggle', $user) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition {{ $user->is_active ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}"
                                                onclick="return confirm('តើអ្នកពិតជាចង់ផ្លាស់ប្តូរស្ថានភាពគណនីនេះមែនទេ?')">
                                                {{ $user->is_active ? 'ផ្អាក' : 'បើក' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.staff.destroy', $user) }}" method="POST" class="inline delete-staff-form"
                                            data-name="{{ $user->name }}"
                                            data-has-records="{{ $user->attendance_records_count > 0 ? 'true' : 'false' }}"
                                            data-records-count="{{ $user->attendance_records_count }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg text-[11px] font-bold transition" title="លុបបុគ្គលិក">
                                                លុប
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <span class="text-[11px] text-slate-400">ការពារ</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-12 text-center text-slate-400 text-xs">
                                <p>មិនមានទិន្នន័យបុគ្គលិកឡើយ។</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.delete-staff-form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                const name = this.dataset.name || 'បុគ្គលិក';
                const hasRecords = this.dataset.hasRecords === 'true';
                const count = this.dataset.recordsCount || 0;

                let confirmMsg = `តើអ្នកពិតជាចង់លុបគណនីបុគ្គលិក [${name}] នេះមែនទេ? សកម្មភាពនេះមិនអាចត្រឡប់វិញបានឡើយ។`;
                if (hasRecords) {
                    confirmMsg = `បុគ្គលិក [${name}] មានប្រវត្តិវត្តមានចំនួន ${count} ថ្ងៃក្នុងប្រព័ន្ធ។\n\nប្រព័ន្ធនឹងទប់ស្កាត់ការលុបនេះ ដើម្បីការពារប្រវត្តិទិន្នន័យ (Audit Safeguard)។ តើអ្នកចង់បន្តដើម្បីមើលការណែនាំផ្អាកដំណើរការ (Suspend) ដែរឬទេ?`;
                }

                if (!confirm(confirmMsg)) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
@endpush
@endsection
