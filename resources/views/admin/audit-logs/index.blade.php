@extends('layouts.admin')

@section('title', 'កំណត់ត្រាសវនកម្ម (Audit Logs)')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">កំណត់ត្រាសវនកម្ម (Audit Logs)</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">តាមដានប្រវត្តិសកម្មភាព ការកែប្រែទិន្នន័យ និងសវនកម្មវត្តមានក្នុងប្រព័ន្ធ</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs">
        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 text-xs font-medium">
            <div>
                <label class="block text-slate-600 mb-1 font-semibold">អ្នកអនុវត្ត (User)</label>
                <select name="user_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- ទាំងអស់ --</option>
                    @foreach($admins as $admin)
                        <option value="{{ $admin->id }}" {{ $userId == $admin->id ? 'selected' : '' }}>{{ $admin->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-slate-600 mb-1 font-semibold">ប្រភេទសកម្មភាព (Action)</label>
                <select name="action" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- ទាំងអស់ --</option>
                    @foreach($actions as $act)
                        <option value="{{ $act }}" {{ $action == $act ? 'selected' : '' }}>{{ $act }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-slate-600 mb-1 font-semibold">ចាប់ពីថ្ងៃ</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500 font-medium">
            </div>

            <div>
                <label class="block text-slate-600 mb-1 font-semibold">ដល់ថ្ងៃ</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-slate-50 focus:ring-2 focus:ring-blue-500 font-medium">
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl transition flex items-center justify-center space-x-1 shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>ស្វែងរក</span>
                </button>
                <a href="{{ route('admin.audit-logs.index') }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition" title="សម្អាត Filter">
                    សម្អាត
                </a>
            </div>
        </form>
    </div>

    <!-- Logs Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs uppercase tracking-wider font-bold">
                        <th class="p-4">កាលបរិច្ឆេទ</th>
                        <th class="p-4">អ្នកធ្វើសកម្មភាព</th>
                        <th class="p-4">សកម្មភាព</th>
                        <th class="p-4">ព័ត៌មានលម្អិតនៃការកែប្រែ</th>
                        <th class="p-4 text-right">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-4 font-mono text-xs text-slate-500 whitespace-nowrap">
                                {{ $log->created_at->timezone('Asia/Phnom_Penh')->format('d-m-Y H:i:s') }}
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $log->user?->name ?? 'System' }}</div>
                                <div class="text-[11px] text-slate-400 font-medium">{{ $log->user?->role?->display_name ?? 'N/A' }}</div>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 text-xs rounded-full font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="p-4">
                                <div class="space-y-1.5 text-xs max-w-xl">
                                    @if(!empty($log->new_values['reason']))
                                        <div class="text-slate-800 bg-amber-50/80 p-2.5 rounded-xl border border-amber-200">
                                            <span class="font-bold text-amber-900">មូលហេតុ៖</span> {{ is_scalar($log->new_values['reason']) ? $log->new_values['reason'] : json_encode($log->new_values['reason'], JSON_UNESCAPED_UNICODE) }}
                                        </div>
                                    @endif

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] font-mono">
                                        <!-- Old Values -->
                                        <div class="bg-rose-50/50 p-2.5 rounded-xl border border-rose-100">
                                            <span class="font-bold text-rose-700 block mb-1">តម្លៃដើម (Before):</span>
                                            @if($log->old_values)
                                                @foreach($log->old_values as $k => $v)
                                                    <div>{{ $k }}: <span class="text-slate-600">{{ is_null($v) ? 'null' : (is_scalar($v) ? $v : json_encode($v, JSON_UNESCAPED_UNICODE)) }}</span></div>
                                                @endforeach
                                            @else
                                                <span class="text-slate-400">គ្មាន</span>
                                            @endif
                                        </div>

                                        <!-- New Values -->
                                        <div class="bg-emerald-50/50 p-2.5 rounded-xl border border-emerald-100">
                                            <span class="font-bold text-emerald-700 block mb-1">តម្លៃថ្មី (After):</span>
                                            @if($log->new_values)
                                                @foreach($log->new_values as $k => $v)
                                                    @if($k !== 'reason')
                                                        <div>{{ $k }}: <span class="text-slate-900 font-bold">{{ is_null($v) ? 'null' : (is_scalar($v) ? $v : json_encode($v, JSON_UNESCAPED_UNICODE)) }}</span></div>
                                                    @endif
                                                @endforeach
                                            @else
                                                <span class="text-slate-400">គ្មាន</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-right font-mono text-xs text-slate-400 whitespace-nowrap">
                                {{ $log->ip_address ?? '127.0.0.1' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-slate-400 text-xs">
                                មិនទាន់មានកំណត់ត្រាសវនកម្មនៅឡើយទេ។
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
