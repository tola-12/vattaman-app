@extends('layouts.admin')

@section('title', 'គ្រប់គ្រងច្បាប់សម្រាក')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">គ្រប់គ្រងច្បាប់សម្រាក (Leave Requests)</h1>
            <p class="text-sm text-slate-500">ពិនិត្យ យល់ព្រម ឬបដិសេធសំណើសុំច្បាប់សម្រាករបស់បុគ្គលិក</p>
        </div>
    </div>

    <!-- Stat Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider">រង់ចាំការអនុម័ត (Pending)</p>
                <h3 class="text-2xl font-bold text-amber-700 mt-1">{{ $pendingCount }} សំណើ</h3>
            </div>
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">បានអនុម័តក្នុងខែនេះ</p>
                <h3 class="text-2xl font-bold text-emerald-700 mt-1">{{ $approvedThisMonth }} សំណើ</h3>
            </div>
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-rose-500 uppercase tracking-wider">បានបដិសេធក្នុងខែនេះ</p>
                <h3 class="text-2xl font-bold text-rose-600 mt-1">{{ $rejectedThisMonth }} សំណើ</h3>
            </div>
            <div class="w-12 h-12 bg-rose-50 text-rose-500 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('admin.leaves.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">ស្ថានភាព</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="ALL" {{ $status === 'ALL' ? 'selected' : '' }}>-- ទាំងអស់ --</option>
                    <option value="PENDING" {{ $status === 'PENDING' ? 'selected' : '' }}>កំពុងរង់ចាំ (Pending)</option>
                    <option value="APPROVED" {{ $status === 'APPROVED' ? 'selected' : '' }}>បានអនុម័ត (Approved)</option>
                    <option value="REJECTED" {{ $status === 'REJECTED' ? 'selected' : '' }}>បានបដិសេធ (Rejected)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">ដេប៉ាតឺម៉ង់</label>
                <select name="department_id" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">-- ទាំងអស់ --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">ស្វែងរកបុគ្គលិក</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="ឈ្មោះ ឬកូដបុគ្គលិក..."
                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-xl transition">
                    ច្រោះទិន្នន័យ
                </button>
                <a href="{{ route('admin.leaves.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm transition">
                    សម្អាត
                </a>
            </div>
        </form>
    </div>

    <!-- Leave Requests Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                        <th class="p-4 font-semibold">បុគ្គលិក</th>
                        <th class="p-4 font-semibold">ប្រភេទច្បាប់</th>
                        <th class="p-4 font-semibold">កាលបរិច្ឆេទ & វេន</th>
                        <th class="p-4 font-semibold">មូលហេតុ</th>
                        <th class="p-4 font-semibold text-center">ស្ថានភាព</th>
                        <th class="p-4 font-semibold text-right">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($leaveRequests as $leave)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-4 whitespace-nowrap">
                                <div class="font-medium text-slate-800">{{ $leave->user?->name }}</div>
                                <div class="text-xs text-slate-400">
                                    {{ $leave->user?->employee_code }} • {{ $leave->user?->department?->name ?? 'មិនទាន់កំណត់' }}
                                </div>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 text-xs rounded-full font-medium {{ $leave->leave_type === 'SICK' ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($leave->leave_type === 'ANNUAL' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-purple-50 text-purple-700 border border-purple-200') }}">
                                    {{ $leave->leave_type_khmer }}
                                </span>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <div class="font-medium text-slate-800">
                                    {{ $leave->start_date->format('d/m/Y') }} 
                                    @if($leave->start_date->toDateString() !== $leave->end_date->toDateString())
                                        - {{ $leave->end_date->format('d/m/Y') }}
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500">{{ $leave->session_type_khmer }}</div>
                            </td>
                            <td class="p-4 max-w-xs">
                                <p class="text-xs text-slate-700 truncate" title="{{ $leave->reason }}">{{ $leave->reason }}</p>
                                @if($leave->action_reason)
                                    <p class="text-[11px] text-slate-400 mt-0.5 truncate" title="កំណត់សម្គាល់ HR៖ {{ $leave->action_reason }}">
                                        HR៖ {{ $leave->action_reason }}
                                    </p>
                                @endif
                            </td>
                            <td class="p-4 text-center whitespace-nowrap">
                                @if($leave->status === 'PENDING')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        ● កំពុងរង់ចាំ
                                    </span>
                                @elseif($leave->status === 'APPROVED')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        ● បានអនុម័ត
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        ● បានបដិសេធ
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-right whitespace-nowrap space-x-2">
                                @if($leave->isPending())
                                    <!-- Approve Form -->
                                    <form action="{{ route('admin.leaves.approve', $leave) }}" method="POST" class="inline"
                                        onsubmit="return confirm('តើអ្នកពិតជាចង់អនុម័តច្បាប់សម្រាកនេះមែនទេ? ប្រព័ន្ធនឹងកត់ត្រាវត្តមានថ្ងៃនោះជា [EXCUSED] ដោយស្វ័យប្រវត្តិ។')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-medium transition shadow-xs">
                                            យល់ព្រម
                                        </button>
                                    </form>

                                    <!-- Reject Button (Trigger Modal) -->
                                    <button type="button" onclick="openRejectModal({{ $leave->id }}, '{{ addslashes($leave->user?->name) }}')"
                                        class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-xs font-medium transition">
                                        បដិសេធ
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400">
                                        {{ $leave->actionBy?->name ?? 'Admin' }} ({{ $leave->action_at?->format('d/m H:i') }})
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                មិនមានសំណើសុំច្បាប់សម្រាកក្នុងលក្ខខណ្ឌនេះឡើយ។
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $leaveRequests->links() }}
        </div>
    </div>
</div>

<!-- Reject Reason Modal -->
<div id="rejectModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800">បដិសេធសំណើសុំច្បាប់</h3>
            <button type="button" onclick="closeRejectModal()" class="text-slate-400 hover:text-slate-600 text-sm p-1">✕</button>
        </div>

        <form id="rejectForm" method="POST" action="" class="space-y-4 text-xs">
            @csrf
            @method('PATCH')

            <p class="text-slate-600">
                តើអ្នកពិតជាចង់បដិសេធសំណើសុំច្បាប់របស់បុគ្គលិក <strong id="rejectStaffName" class="text-slate-800"></strong> នេះមែនទេ?
            </p>

            <div>
                <label class="block font-medium text-slate-700 mb-1">មូលហេតុនៃការបដិសេធ *</label>
                <textarea name="action_reason" required rows="3" placeholder="សូមបញ្ជាក់មូលហេតុនៃការបដិសេធ..."
                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-rose-500"></textarea>
            </div>

            <div class="flex items-center space-x-2 pt-2">
                <button type="button" onclick="closeRejectModal()"
                    class="flex-1 py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-xl transition text-center">
                    បោះបង់
                </button>
                <button type="submit"
                    class="flex-1 py-2.5 px-3 bg-rose-600 hover:bg-rose-700 text-white font-medium rounded-xl transition shadow-sm text-center">
                    បញ្ជាក់ការបដិសេធ
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openRejectModal(leaveId, staffName) {
        document.getElementById('rejectStaffName').innerText = staffName;
        document.getElementById('rejectForm').action = `/admin/leaves/${leaveId}/reject`;
        document.getElementById('rejectModal').classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeRejectModal();
        }
    });

    document.getElementById('rejectModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeRejectModal();
        }
    });
</script>
@endpush
@endsection

