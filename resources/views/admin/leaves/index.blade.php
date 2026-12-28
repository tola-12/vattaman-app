@extends('layouts.admin')

@section('title', 'គ្រប់គ្រងច្បាប់សម្រាក')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">គ្រប់គ្រងច្បាប់សម្រាក</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">ពិនិត្យ យល់ព្រម ឬបដិសេធសំណើសុំច្បាប់សម្រាករបស់បុគ្គលិក Vattaman</p>
        </div>
    </div>

    <!-- Stat Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">រង់ចាំការអនុម័ត (Pending)</p>
                <h3 class="text-2xl font-extrabold text-amber-700 mt-1 font-mono">{{ $pendingCount }} <span class="text-xs font-normal text-slate-400">សំណើ</span></h3>
                <p class="text-[11px] text-amber-600 mt-1 font-medium">ទាមទារការពិនិត្យពី Admin</p>
            </div>
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center shadow-xs">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">បានអនុម័តក្នុងខែនេះ</p>
                <h3 class="text-2xl font-extrabold text-emerald-700 mt-1 font-mono">{{ $approvedThisMonth }} <span class="text-xs font-normal text-slate-400">សំណើ</span></h3>
                <p class="text-[11px] text-emerald-600 mt-1 font-medium">វត្តមាន sync ជា [EXCUSED]</p>
            </div>
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shadow-xs">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-rose-500 uppercase tracking-wider">បានបដិសេធក្នុងខែនេះ</p>
                <h3 class="text-2xl font-extrabold text-rose-600 mt-1 font-mono">{{ $rejectedThisMonth }} <span class="text-xs font-normal text-slate-400">សំណើ</span></h3>
                <p class="text-[11px] text-rose-500 mt-1 font-medium">សំណើដែលពុំត្រូវអនុម័ត</p>
            </div>
            <div class="w-12 h-12 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center shadow-xs">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs">
        <form method="GET" action="{{ route('admin.leaves.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 text-xs font-medium">
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">ស្ថានភាព</label>
                <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                    <option value="ALL" {{ $status === 'ALL' ? 'selected' : '' }}>-- ទាំងអស់ --</option>
                    <option value="PENDING" {{ $status === 'PENDING' ? 'selected' : '' }}>កំពុងរង់ចាំ (Pending)</option>
                    <option value="APPROVED" {{ $status === 'APPROVED' ? 'selected' : '' }}>បានអនុម័ត (Approved)</option>
                    <option value="REJECTED" {{ $status === 'REJECTED' ? 'selected' : '' }}>បានបដិសេធ (Rejected)</option>
                </select>
            </div>

            <div>
                <label class="block text-slate-600 mb-1 font-semibold">ដេប៉ាតឺម៉ង់</label>
                <select name="department_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- ទាំងអស់ --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-slate-600 mb-1 font-semibold">ស្វែងរកបុគ្គលិក</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="ឈ្មោះ ឬកូដបុគ្គលិក..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500 font-medium">
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl transition flex items-center justify-center space-x-1 shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>ច្រោះទិន្នន័យ</span>
                </button>
                <a href="{{ route('admin.leaves.index') }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition" title="សម្អាត Filter">
                    សម្អាត
                </a>
            </div>
        </form>
    </div>

    <!-- Leave Requests Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-center border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-[11px] uppercase tracking-wider font-bold">
                        <th class="px-3 py-3.5 text-left">បុគ្គលិក</th>
                        <th class="px-3 py-3.5 text-center">ប្រភេទច្បាប់</th>
                        <th class="px-3 py-3.5 text-center">កាលបរិច្ឆេទ & វេន</th>
                        <th class="px-3 py-3.5 text-center">មូលហេតុ</th>
                        <th class="px-3 py-3.5 text-center">ស្ថានភាព</th>
                        <th class="px-3 py-3.5 text-center sticky right-0 bg-slate-50 border-l border-slate-200/80">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($leaveRequests as $leave)
                        @php
                            $shortLeaveType = match ($leave->leave_type) {
                                'SICK' => 'ច្បាប់ឈឺ',
                                'ANNUAL' => 'ប្រចាំឆ្នាំ',
                                'PERSONAL' => 'ធុរៈផ្ទាល់ខ្លួន',
                                'OTHER' => 'ផ្សេងៗ',
                                default => (string) $leave->leave_type,
                            };
                            $shortSessionType = match ($leave->session_type) {
                                'FULL_DAY' => 'ពេញមួយថ្ងៃ',
                                'MORNING' => 'ពេលព្រឹក',
                                'AFTERNOON' => 'ពេលរសៀល',
                                default => (string) ($leave->session_type ?? 'ពេញមួយថ្ងៃ'),
                            };
                        @endphp
                        <tr class="group hover:bg-slate-50/80 transition">
                            <td class="px-3 py-3 max-w-[200px] text-left">
                                <div class="flex items-center justify-start space-x-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs flex-shrink-0">
                                        {{ mb_substr($leave->user?->name ?? 'U', 0, 1) }}
                                    </div>
                                    <div class="min-w-0 text-left">
                                        <div class="font-bold text-slate-800 truncate" title="{{ $leave->user?->name }}">{{ $leave->user?->name }}</div>
                                        <div class="text-[11px] text-slate-400 truncate" title="{{ $leave->user?->employee_code }} • {{ $leave->user?->department?->name ?? 'មិនទាន់កំណត់' }}">
                                            {{ $leave->user?->employee_code }} • {{ $leave->user?->department?->name ?? 'មិនទាន់កំណត់' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap text-center">
                                <span title="{{ $leave->leave_type_khmer }}"
                                    class="px-2 py-1 text-[11px] rounded-full font-bold {{ $leave->leave_type === 'SICK' ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($leave->leave_type === 'ANNUAL' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-purple-50 text-purple-700 border border-purple-200') }}">
                                    {{ $shortLeaveType }}
                                </span>
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap text-center">
                                <div class="font-bold text-slate-800 font-mono text-[11px]">
                                    {{ $leave->start_date->format('d/m/Y') }}
                                    @if($leave->start_date->toDateString() !== $leave->end_date->toDateString())
                                        – {{ $leave->end_date->format('d/m/Y') }}
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-500 font-medium" title="{{ $leave->session_type_khmer }}">{{ $shortSessionType }}</div>
                            </td>
                            <td class="px-3 py-3 max-w-[180px] text-center">
                                <p class="text-xs text-slate-700 truncate" title="{{ $leave->reason }}">{{ $leave->reason }}</p>
                                @if($leave->action_reason)
                                    <p class="text-[11px] text-slate-400 mt-0.5 truncate" title="កំណត់សម្គាល់ HR៖ {{ $leave->action_reason }}">
                                        HR៖ {{ $leave->action_reason }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-center whitespace-nowrap">
                                @if($leave->isPending())
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        ● កំពុងរង់ចាំ
                                    </span>
                                @elseif($leave->isApproved())
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        ✓ បានអនុម័ត
                                    </span>
                                @elseif($leave->isRejected())
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        ✕ បានបដិសេធ
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        {{ $leave->status }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-center whitespace-nowrap space-x-1 sticky right-0 bg-white group-hover:bg-slate-50 border-l border-slate-100">
                                @if($leave->isPending())
                                    <!-- Approve Form -->
                                    <form action="{{ route('admin.leaves.approve', $leave) }}" method="POST" class="inline"
                                        onsubmit="return confirm('តើអ្នកពិតជាចង់អនុម័តច្បាប់សម្រាកនេះមែនទេ? ប្រព័ន្ធនឹងកត់ត្រាវត្តមានថ្ងៃនោះជា [EXCUSED] ដោយស្វ័យប្រវត្តិ។')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-[11px] font-bold transition shadow-xs">
                                            យល់ព្រម
                                        </button>
                                    </form>

                                    <!-- Reject Button (Trigger Modal) -->
                                    <button type="button" onclick="openRejectModal({{ $leave->id }}, {{ Js::from($leave->user?->name ?? '') }})"
                                        class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl text-[11px] font-bold transition">
                                        បដិសេធ
                                    </button>
                                @else
                                    <span class="text-[11px] text-slate-400">
                                        {{ $leave->actionBy?->name ?? 'Admin' }} ({{ $leave->action_at?->format('d/m H:i') }})
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-slate-400 text-xs">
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
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4 animate-scaleUp">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900">បដិសេធសំណើសុំច្បាប់</h3>
            <button type="button" onclick="closeRejectModal()" class="text-slate-400 hover:text-slate-600 text-sm p-1">✕</button>
        </div>

        <form id="rejectForm" method="POST" action="" class="space-y-4 text-xs">
            @csrf
            @method('PATCH')

            <p class="text-slate-600">
                តើអ្នកពិតជាចង់បដិសេធសំណើសុំច្បាប់របស់បុគ្គលិក <strong id="rejectStaffName" class="text-slate-900 font-bold"></strong> នេះមែនទេ?
            </p>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">មូលហេតុនៃការបដិសេធ *</label>
                <textarea name="action_reason" required rows="3" placeholder="សូមបញ្ជាក់មូលហេតុនៃការបដិសេធ..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-rose-500 bg-slate-50"></textarea>
            </div>

            <div class="flex items-center space-x-2 pt-2">
                <button type="button" onclick="closeRejectModal()"
                    class="flex-1 py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition text-center">
                    បោះបង់
                </button>
                <button type="submit"
                    class="flex-1 py-2.5 px-3 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl transition shadow-sm text-center">
                    បញ្ជាក់ការបដិសេធ
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const rejectUrlTemplate = @json(route('admin.leaves.reject', ['leaveRequest' => '__ID__']));

    function openRejectModal(leaveId, staffName) {
        document.getElementById('rejectStaffName').innerText = staffName;
        document.getElementById('rejectForm').action = rejectUrlTemplate.replace('__ID__', leaveId);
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
