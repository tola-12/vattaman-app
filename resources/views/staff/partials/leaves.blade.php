<div id="tabContentLeave" class="tab-content hidden space-y-5">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        <!-- Leave Request Form -->
        <section class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-xs space-y-4 lg:sticky lg:top-24">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-slate-900">ស្នើសុំច្បាប់សម្រាក</h2>
                    <p class="text-xs text-slate-400">ផ្ញើទៅកាន់ HR / Admin ដើម្បីពិនិត្យ</p>
                </div>
            </div>

            <form action="{{ route('staff.leave.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">ប្រភេទច្បាប់ *</label>
                    <select name="leave_type" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 font-medium">
                        <option value="SICK">ច្បាប់ឈឺ (Sick Leave)</option>
                        <option value="ANNUAL">ច្បាប់ប្រចាំឆ្នាំ (Annual Leave)</option>
                        <option value="PERSONAL" selected>ធុរៈផ្ទាល់ខ្លួន (Personal Leave)</option>
                        <option value="OTHER">ផ្សេងៗ (Other)</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">ចាប់ពីថ្ងៃ *</label>
                        <input type="date" name="start_date" required value="{{ now('Asia/Phnom_Penh')->toDateString() }}"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">ដល់ថ្ងៃ *</label>
                        <input type="date" name="end_date" required value="{{ now('Asia/Phnom_Penh')->toDateString() }}"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">វេនសម្រាក *</label>
                    <select name="session_type" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 font-medium">
                        @if($hasMorningSession && $hasAfternoonSession)
                            <option value="FULL_DAY" selected>ពេញមួយថ្ងៃ (Full Day)</option>
                            <option value="MORNING">វេនព្រឹក (08:00 - 12:00)</option>
                            <option value="AFTERNOON">វេនរសៀល (14:00 - 18:00)</option>
                        @elseif($hasMorningSession)
                            <option value="MORNING" selected>វេនព្រឹក (08:00 - 12:00)</option>
                        @elseif($hasAfternoonSession)
                            <option value="AFTERNOON" selected>វេនរសៀល (14:00 - 18:00)</option>
                        @else
                            <option value="FULL_DAY" selected>ពេញមួយថ្ងៃ</option>
                        @endif
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">មូលហេតុ *</label>
                    <textarea name="reason" required rows="3" placeholder="សូមបញ្ជាក់មូលហេតុ..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50"></textarea>
                </div>

                <button type="submit"
                    class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition active:scale-[0.98] flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    <span>ផ្ញើសំណើសុំច្បាប់</span>
                </button>
            </form>
        </section>

        <!-- My Leaves History -->
        <section class="lg:col-span-2 bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h2 class="text-sm sm:text-base font-bold text-slate-900">ប្រវត្តិពាក្យសុំច្បាប់របស់ខ្ញុំ</h2>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600">
                    {{ $myLeaveRequests->count() }} សំណើ
                </span>
            </div>

            <div class="space-y-3">
                @forelse($myLeaveRequests as $leave)
                    <div class="p-4 bg-slate-50/70 rounded-2xl border border-slate-200/70 space-y-2.5 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-bold text-slate-800 font-mono">
                                {{ $leave->start_date->format('d/m/Y') }}
                                @if($leave->start_date->toDateString() !== $leave->end_date->toDateString())
                                    – {{ $leave->end_date->format('d/m/Y') }}
                                @endif
                            </span>

                            @if ($leave->isPending())
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">● កំពុងរង់ចាំ</span>
                            @elseif ($leave->isApproved())
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">✓ បានអនុម័ត</span>
                            @elseif ($leave->isRejected())
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">✕ បានបដិសេធ</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">{{ $leave->status }}</span>
                            @endif
                        </div>

                        <div class="text-slate-500 flex flex-wrap justify-between items-center gap-2 text-[11px]">
                            <span>{{ $leave->leave_type_khmer }} • {{ $leave->session_type_khmer }}</span>
                            @if($leave->isPending())
                                <form action="{{ route('staff.leave.cancel', $leave) }}" method="POST" class="inline"
                                    onsubmit="return confirm('តើអ្នកពិតជាចង់បោះបង់សំណើសុំច្បាប់នេះមែនទេ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 font-bold transition">
                                        បោះបង់
                                    </button>
                                </form>
                            @endif
                        </div>

                        <p class="text-slate-700 bg-white p-3 rounded-xl border border-slate-200/60 text-xs">
                            {{ $leave->reason }}
                        </p>

                        @if($leave->action_reason && ! $leave->isPending())
                            <p class="text-[11px] {{ $leave->isRejected() ? 'text-rose-600' : 'text-emerald-700' }} px-1">
                                <strong>កំណត់សម្គាល់ HR៖</strong> {{ $leave->action_reason }}
                            </p>
                        @endif
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-200 py-12 text-center text-slate-400 text-xs">
                        មិនទាន់មានប្រវត្តិសុំច្បាប់នៅឡើយទេ។
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</div>
