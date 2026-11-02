@extends('layouts.admin')

@section('title', 'គ្រប់គ្រងដេប៉ាតឺម៉ង់')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">គ្រប់គ្រងដេប៉ាតឺម៉ង់ (Departments)</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">រៀបចំរចនាសម្ព័ន្ធស្ថាប័ន ដេប៉ាតឺម៉ង់ និងតាមដានចំនួនបុគ្គលិកក្នុងផ្នែកនីមួយៗ</p>
        </div>
        <button type="button" onclick="openCreateModal()"
            class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl text-xs sm:text-sm shadow-md shadow-blue-500/20 transition flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>+ បន្ថែមដេប៉ាតឺម៉ង់</span>
        </button>
    </div>

    <!-- Search Bar -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs">
        <form method="GET" action="{{ route('admin.departments.index') }}" class="flex flex-col sm:flex-row gap-3 text-xs font-medium">
            <div class="flex-1">
                <input type="text" name="search" value="{{ $search }}" placeholder="ស្វែងរកតាម ឈ្មោះ ឬកូដដេប៉ាតឺម៉ង់..."
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500 font-medium">
            </div>
            <div class="flex space-x-2">
                <button type="submit"
                    class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition flex items-center space-x-1.5 shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>ស្វែងរក</span>
                </button>
                <a href="{{ route('admin.departments.index') }}"
                    class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition flex items-center justify-center">
                    សម្អាត
                </a>
            </div>
        </form>
    </div>

    <!-- Department Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs uppercase tracking-wider font-bold">
                        <th class="p-4">កូដសម្គាល់</th>
                        <th class="p-4">ឈ្មោះដេប៉ាតឺម៉ង់</th>
                        <th class="p-4 text-center">ចំនួនបុគ្គលិក</th>
                        <th class="p-4 text-right">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($departments as $dept)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-4 font-mono font-bold text-blue-700 text-xs">
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50 border border-blue-200">
                                    {{ $dept->code }}
                                </span>
                            </td>
                            <td class="p-4">
                                <div class="font-bold text-slate-800 text-sm">{{ $dept->name }}</div>
                            </td>
                            <td class="p-4 text-center">
                                <a href="{{ route('admin.staff.index', ['department_id' => $dept->id]) }}"
                                    class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-700 transition"
                                    title="ចុចដើម្បីមើលបុគ្គលិកក្នុងផ្នែកនេះ">
                                    <span>👥</span>
                                    <span>{{ $dept->users_count }} នាក់</span>
                                </a>
                            </td>
                            <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                <button type="button"
                                    onclick="openEditModal({{ $dept->id }}, '{{ addslashes($dept->name) }}', '{{ addslashes($dept->code) }}')"
                                    class="px-2.5 py-1 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg text-xs font-bold transition">
                                    កែសម្រួល
                                </button>

                                <form action="{{ route('admin.departments.destroy', $dept) }}" method="POST" class="inline"
                                    onsubmit="return confirm('តើអ្នកពិតជាចង់លុបដេប៉ាតឺម៉ង់ [{{ addslashes($dept->name) }}] នេះមែនទេ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-2.5 py-1 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg text-xs font-bold transition">
                                        លុប
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-12 text-center text-slate-400 text-xs">
                                មិនមានដេប៉ាតឺម៉ង់ឡើយ។ ចុច «+ បន្ថែមដេប៉ាតឺម៉ង់» ដើម្បីបង្កើតថ្មី!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $departments->links() }}
        </div>
    </div>
</div>

<!-- =========================================================================== -->
<!-- CREATE DEPARTMENT MODAL -->
<!-- =========================================================================== -->
<div id="createModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4 animate-scaleUp">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900">បន្ថែមដេប៉ាតឺម៉ង់ថ្មី</h3>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-600 text-sm p-1">✕</button>
        </div>

        <form method="POST" action="{{ route('admin.departments.store') }}" class="space-y-4 text-xs font-medium">
            @csrf

            <div>
                <label class="block font-bold text-slate-700 mb-1">ឈ្មោះដេប៉ាតឺម៉ង់ *</label>
                <input type="text" name="name" required placeholder="ឧ. Information Technology"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">កូដសម្គាល់ (Code) *</label>
                <input type="text" name="code" required placeholder="ឧ. IT"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 uppercase font-mono">
            </div>

            <div class="flex items-center space-x-2 pt-2">
                <button type="button" onclick="closeCreateModal()"
                    class="flex-1 py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition text-center">
                    បោះបង់
                </button>
                <button type="submit"
                    class="flex-1 py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition shadow-md shadow-blue-500/20 text-center">
                    រក្សាទុក
                </button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================================== -->
<!-- EDIT DEPARTMENT MODAL -->
<!-- =========================================================================== -->
<div id="editModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4 animate-scaleUp">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900">កែសម្រួលដេប៉ាតឺម៉ង់</h3>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-sm p-1">✕</button>
        </div>

        <form id="editForm" method="POST" action="" class="space-y-4 text-xs font-medium">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-bold text-slate-700 mb-1">ឈ្មោះដេប៉ាតឺម៉ង់ *</label>
                <input type="text" name="name" id="editName" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">កូដសម្គាល់ (Code) *</label>
                <input type="text" name="code" id="editCode" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 uppercase font-mono">
            </div>

            <div class="flex items-center space-x-2 pt-2">
                <button type="button" onclick="closeEditModal()"
                    class="flex-1 py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition text-center">
                    បោះបង់
                </button>
                <button type="submit"
                    class="flex-1 py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition shadow-md shadow-blue-500/20 text-center">
                    រក្សាទុកការកែប្រែ
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openCreateModal() {
        document.getElementById('createModal').classList.remove('hidden');
    }
    function closeCreateModal() {
        document.getElementById('createModal').classList.add('hidden');
    }

    function openEditModal(id, name, code) {
        document.getElementById('editForm').action = `/admin/departments/${id}`;
        document.getElementById('editName').value = name;
        document.getElementById('editCode').value = code;
        document.getElementById('editModal').classList.remove('hidden');
    }
    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCreateModal();
            closeEditModal();
        }
    });
</script>
@endpush
@endsection

