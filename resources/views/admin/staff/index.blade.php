@extends('layouts.admin')

@section('title', 'គ្រប់គ្រងបុគ្គលិក')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">គ្រប់គ្រងបុគ្គលិក</h1>
            <p class="text-sm text-slate-500">បញ្ជីឈ្មោះគណនី និងតួនាទីបុគ្គលិក FLC ទាំងអស់</p>
        </div>
        <a href="{{ route('admin.staff.create') }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm shadow-md shadow-blue-500/20 transition flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>បន្ថែមបុគ្គលិកថ្មី</span>
        </a>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200">
        <form method="GET" action="{{ route('admin.staff.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <input type="text" name="search" value="{{ $search }}" placeholder="ស្វែងរកតាម ឈ្មោះ, អ៊ីមែល, ឬកូដ..."
                       class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <select name="department_id" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- គ្រប់ដេប៉ាតឺម៉ង់ទាំងអស់ --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex space-x-2">
                <button type="submit" class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm rounded-xl transition">ស្វែងរក</button>
                <a href="{{ route('admin.staff.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm rounded-xl transition">កំណត់ឡើងវិញ</a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                        <th class="p-4 font-semibold">កូដបុគ្គលិក</th>
                        <th class="p-4 font-semibold">ឈ្មោះបុគ្គលិក</th>
                        <th class="p-4 font-semibold">ដេប៉ាតឺម៉ង់</th>
                        <th class="p-4 font-semibold">តួនាទី</th>
                        <th class="p-4 font-semibold">ស្ថានភាព</th>
                        <th class="p-4 font-semibold text-right">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-4 font-medium text-slate-800">{{ $user->employee_code }}</td>
                            <td class="p-4">
                                <div class="font-medium text-slate-800">{{ $user->name }}</div>
                                <div class="text-xs text-slate-400">{{ $user->email }}</div>
                            </td>
                            <td class="p-4 text-slate-600">{{ $user->department?->name ?? 'មិនទាន់កំណត់' }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 text-xs rounded-full font-medium {{ $user->isStaff() ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                                    {{ $user->role->display_name }}
                                </span>
                            </td>
                            <td class="p-4">
                                @if($user->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        ● សកម្ម
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">
                                        ● ផ្អាក
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.staff.edit', $user) }}" class="text-blue-600 hover:text-blue-800 font-medium text-xs">កែសម្រួល</a>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.staff.toggle', $user) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-medium {{ $user->is_active ? 'text-amber-600 hover:text-amber-800' : 'text-emerald-600 hover:text-emerald-800' }}" onclick="return confirm('តើអ្នកពិតជាចង់ផ្លាស់ប្តូរស្ថានភាពគណនីនេះមែនទេ?')">
                                            {{ $user->is_active ? 'ផ្អាក' : 'បើក' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.staff.destroy', $user) }}" method="POST" class="inline delete-staff-form"
                                        data-name="{{ $user->name }}"
                                        data-has-records="{{ $user->attendance_records_count > 0 ? 'true' : 'false' }}"
                                        data-records-count="{{ $user->attendance_records_count }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-800 transition" title="លុបបុគ្គលិក">
                                            លុប
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">មិនមានទិន្នន័យបុគ្គលិកឡើយ។</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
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
                    confirmMsg = `បុគ្គលិក [${name}] មានប្រវត្តិវត្តមានចំនួន ${count} ថ្ងៃក្នុងប្រព័ន្ធ។\n\nប្រព័ន្ធនឹងទប់ស្កាត់ការលុបនេះ ដើម្បីការពារប្រវត្តិទិន្នន័យ។ តើអ្នកចង់បន្តដើម្បីមើលការណែនាំផ្អាកដំណើរការ (Suspend) ដែរឬទេ?`;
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
