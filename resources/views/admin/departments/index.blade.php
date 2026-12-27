@extends('layouts.admin')

@section('title', 'គ្រប់គ្រងដេប៉ាតឺម៉ង់')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-xl font-bold text-slate-800">គ្រប់គ្រងដេប៉ាតឺម៉ង់ / ផ្នែក (Departments)</h1>
        <p class="text-xs text-slate-500">បង្កើត និងកំណត់រចនាសម្ព័ន្ធផ្នែកនានានៅក្នុងស្ថាប័នរបស់អ្នក</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left: Add New Department Form -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="text-base font-bold text-slate-800 mb-1">បន្ថែមដេប៉ាតឺម៉ង់ថ្មី</h2>
        <p class="text-xs text-slate-500 mb-4">បំពេញកូដ និងឈ្មោះផ្នែកខាងក្រោម</p>

        <form action="{{ route('admin.departments.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">កូដដេប៉ាតឺម៉ង់ (Code)</label>
                <input type="text" name="code" placeholder="ឧ. MKT, IT, HR" maxlength="20"
                    class="w-full rounded-xl border-slate-300 text-sm uppercase focus:ring-blue-500 focus:border-blue-500" required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">ឈ្មោះដេប៉ាតឺម៉ង់ (Department Name)</label>
                <input type="text" name="name" placeholder="ឧ. ទីផ្សារ និងទំនាក់ទំនង (Marketing)"
                    class="w-full rounded-xl border-slate-300 text-sm focus:ring-blue-500 focus:border-blue-500" required>
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 bg-gradient-to-r from-blue-600 to-emerald-600 hover:opacity-95 text-white font-semibold rounded-xl text-sm shadow-sm transition">
                + រក្សាទុកដេប៉ាតឺម៉ង់
            </button>
        </form>
    </div>

    <!-- Right: Departments List Table -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase">
                        <th class="py-3.5 px-4">កូដ (Code)</th>
                        <th class="py-3.5 px-4">ឈ្មោះដេប៉ាតឺម៉ង់</th>
                        <th class="py-3.5 px-4 text-center">ចំនួនបុគ្គលិក</th>
                        <th class="py-3.5 px-4 text-right">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($departments as $dept)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 font-bold text-xs border border-blue-100">
                                    {{ $dept->code }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-medium text-slate-800">{{ $dept->name }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                                    {{ $dept->users_count }} នាក់
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center space-x-2">
                                    <button type="button"
                                        onclick="openEditDeptModal({{ $dept->id }}, {{ Js::from($dept->code) }}, {{ Js::from($dept->name) }})"
                                        class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                                        កែប្រែ
                                    </button>

                                    @if($dept->users_count === 0)
                                        <form action="{{ route('admin.departments.destroy', $dept) }}" method="POST"
                                            onsubmit="return confirm('តើអ្នកពិតជាចង់លុបដេប៉ាតឺម៉ង់នេះមែនទេ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold transition">
                                                លុប
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400 text-sm">មិនទាន់មានទិន្នន័យដេប៉ាតឺម៉ង់នៅឡើយទេ។</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div id="editDeptModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
        <h3 class="text-base font-bold text-slate-800 mb-4">កែប្រែដេប៉ាតឺម៉ង់</h3>
        <form id="editDeptForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">កូដដេប៉ាតឺម៉ង់</label>
                <input type="text" id="edit_dept_code" name="code" class="w-full rounded-xl border-slate-300 text-sm uppercase" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">ឈ្មោះដេប៉ាតឺម៉ង់</label>
                <input type="text" id="edit_dept_name" name="name" class="w-full rounded-xl border-slate-300 text-sm" required>
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="closeEditDeptModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 text-xs font-semibold">បោះបង់</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold">រក្សាទុក</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditDeptModal(id, code, name) {
    document.getElementById('editDeptForm').action = `/admin/departments/${id}`;
    document.getElementById('edit_dept_code').value = code;
    document.getElementById('edit_dept_name').value = name;
    document.getElementById('editDeptModal').classList.remove('hidden');
}
function closeEditDeptModal() {
    document.getElementById('editDeptModal').classList.add('hidden');
}
</script>
@endsection
