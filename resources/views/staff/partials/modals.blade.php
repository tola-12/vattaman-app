<!-- Mobile "More" Bottom Sheet (Calendar, History, Report, Password, Admin) -->
<div id="moreSheet" class="hidden fixed inset-0 z-50 md:hidden bg-slate-950/60 backdrop-blur-xs flex items-end" onclick="if (event.target === this) closeMoreSheet()">
    <div class="w-full rounded-t-3xl bg-white p-5 pb-[calc(1.25rem+env(safe-area-inset-bottom))] shadow-2xl space-y-4">
        <div class="mx-auto h-1.5 w-10 rounded-full bg-slate-200"></div>
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">ម៉ឺនុយបន្ថែម</h3>
            <button type="button" onclick="closeMoreSheet()" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700">✕</button>
        </div>

        <div class="grid grid-cols-3 gap-2.5 text-xs font-semibold">
            <button type="button" onclick="switchTab('calendar'); closeMoreSheet();"
                class="flex flex-col items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50 p-3.5 text-slate-700 active:scale-[0.97]">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>ប្រតិទិន</span>
            </button>
            <button type="button" onclick="switchTab('history'); closeMoreSheet();"
                class="flex flex-col items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50 p-3.5 text-slate-700 active:scale-[0.97]">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>ប្រវត្តិ</span>
            </button>
            <button type="button" onclick="switchTab('report'); closeMoreSheet();"
                class="flex flex-col items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50 p-3.5 text-slate-700 active:scale-[0.97]">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>របាយការណ៍</span>
            </button>
        </div>

        <div class="border-t border-slate-100 pt-3 space-y-2 text-xs font-semibold">
            @if(auth()->user()->isHrAdmin() || auth()->user()->isSystemAdmin())
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center justify-between rounded-xl bg-blue-50 px-4 py-3 text-blue-700">
                    <span>ផ្ទាំងគ្រប់គ្រង Admin</span>
                    <span>→</span>
                </a>
            @endif
            <button type="button" onclick="closeMoreSheet(); document.getElementById('passwordModal').classList.remove('hidden');"
                class="w-full flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3 text-slate-700">
                <span>ប្តូរពាក្យសម្ងាត់</span>
                <span>→</span>
            </button>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center rounded-xl bg-rose-50 px-4 py-3 text-rose-600 font-bold">
                    ចាកចេញពីប្រព័ន្ធ
                </button>
            </form>
        </div>
    </div>
</div>

<!-- QR Scanner Modal -->
<div id="scannerModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4" onclick="if (event.target === this) closeScannerModal()">
    <div class="bg-white rounded-3xl max-w-md w-full p-5 sm:p-6 shadow-2xl border border-slate-100 flex flex-col items-center relative">
        <button type="button" onclick="closeScannerModal()"
            class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 p-2 rounded-xl hover:bg-slate-100 transition"
            title="បិទកាមេរ៉ា">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="w-full text-center mb-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 mx-auto flex items-center justify-center mb-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
            </div>
            <h3 class="text-base font-bold text-slate-900">ម៉ាស៊ីនស្កេន QR Code</h3>
            <p class="text-xs text-slate-400">តម្រង់កាមេរ៉ាទៅកាន់ QR Code នៅលើផ្ទាំង Kiosk</p>
            <div class="mt-2">
                <span id="scannerStatusBadge" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                    ● កំពុងបើកកាមេរ៉ា...
                </span>
            </div>
        </div>

        <div class="w-full aspect-square max-w-[280px] bg-slate-950 rounded-2xl overflow-hidden relative border-2 border-slate-800 shadow-inner flex items-center justify-center">
            <div id="reader" class="w-full h-full"></div>
            <div id="scannerLaser" class="scanner-laser hidden"></div>
            <div id="scannerPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 p-4 text-center">
                <svg class="w-10 h-10 text-slate-600 animate-spin mb-2" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <p class="text-xs">កំពុងដំណើរការកាមេរ៉ា...</p>
            </div>
        </div>

        <div id="scanResultBox" class="w-full mt-4 hidden p-3.5 rounded-2xl text-xs border transition"></div>

        <div class="w-full mt-4">
            <button type="button" onclick="closeScannerModal()"
                class="w-full py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl text-xs transition">
                បិទកាមេរ៉ា
            </button>
        </div>
    </div>
</div>

<!-- New Task Modal -->
<div id="newTaskModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4" onclick="if (event.target === this) closeNewTaskModal()">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-100 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900">បន្ថែមកិច្ចការ / ផែនការថ្មី</h3>
            <button type="button" onclick="closeNewTaskModal()" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">✕</button>
        </div>

        <form action="{{ route('staff.tasks.store') }}" method="POST" class="space-y-3.5 text-xs">
            @csrf

            <div>
                <label class="block font-semibold text-slate-700 mb-1">ឈ្មោះកិច្ចការ *</label>
                <input type="text" name="title" required placeholder="ឧ. រៀបចំរបាយការណ៍សង្ខេបប្រចាំខែ"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 font-medium">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">ដំណាក់កាល *</label>
                    <select name="timeframe" id="modalTaskTimeframe" required
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 font-medium">
                        <option value="day">ថ្ងៃនេះ (Day)</option>
                        <option value="week">សប្តាហ៍នេះ (Week)</option>
                        <option value="month">ខែនេះ (Month)</option>
                        <option value="year">ឆ្នាំនេះ (Year)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">អាទិភាព *</label>
                    <select name="priority" required
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50 font-medium">
                        <option value="low">ធម្មតា (Low)</option>
                        <option value="medium" selected>មធ្យម (Medium)</option>
                        <option value="high">ខ្ពស់ (High)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">កាលកំណត់</label>
                <input type="date" name="due_date" value="{{ now('Asia/Phnom_Penh')->toDateString() }}"
                    class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50">
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">ការពិពណ៌នាបន្ថែម</label>
                <textarea name="description" rows="2" placeholder="ព័ត៌មានលម្អិត..."
                    class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 bg-slate-50"></textarea>
            </div>

            <div class="pt-2 flex items-center gap-2">
                <button type="button" onclick="closeNewTaskModal()"
                    class="flex-1 py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition">
                    បោះបង់
                </button>
                <button type="submit"
                    class="flex-1 py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition shadow-sm">
                    រក្សាទុក
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Change Password Modal -->
<div id="passwordModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4" onclick="if (event.target === this) this.classList.add('hidden')">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-100 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-800">ប្តូរពាក្យសម្ងាត់ផ្ទាល់ខ្លួន</h3>
            <button type="button" onclick="document.getElementById('passwordModal').classList.add('hidden')"
                class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">✕</button>
        </div>

        <form action="{{ route('staff.password.update') }}" method="POST" class="space-y-3.5 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium text-slate-700 mb-1">ពាក្យសម្ងាត់បច្ចុប្បន្ន *</label>
                <input type="password" name="current_password" required placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">ពាក្យសម្ងាត់ថ្មី (យ៉ាងតិច ៦ តួ) *</label>
                <input type="password" name="password" required placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">បញ្ជាក់ពាក្យសម្ងាត់ថ្មី *</label>
                <input type="password" name="password_confirmation" required placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="pt-2 flex items-center gap-2">
                <button type="button" onclick="document.getElementById('passwordModal').classList.add('hidden')"
                    class="flex-1 py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition">
                    បោះបង់
                </button>
                <button type="submit"
                    class="flex-1 py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition shadow-sm">
                    រក្សាទុក
                </button>
            </div>
        </form>
    </div>
</div>
