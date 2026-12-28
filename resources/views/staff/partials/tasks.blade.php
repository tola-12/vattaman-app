<div id="tabContentTasks" class="tab-content hidden space-y-5">
    <!-- Planner Header -->
    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900">ផែនការ & To-Do List</h2>
            <p class="text-xs text-slate-500 mt-0.5">រៀបចំកិច្ចការប្រចាំថ្ងៃ សប្តាហ៍ ខែ និងឆ្នាំ</p>
        </div>

        <button type="button" onclick="openNewTaskModal('day')"
            class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl text-xs sm:text-sm font-bold shadow-sm transition active:scale-[0.98]">
            <span>+ បង្កើតកិច្ចការថ្មី</span>
        </button>
    </div>

    <!-- Segmented Timeframe Switcher -->
    <div class="bg-slate-200/75 p-1 rounded-2xl grid grid-cols-4 gap-1 text-xs font-bold">
        @foreach(['day' => 'ថ្ងៃ', 'week' => 'សប្តាហ៍', 'month' => 'ខែ', 'year' => 'ឆ្នាំ'] as $tfKey => $tfShort)
            <button type="button" id="timeframeBtn{{ ucfirst($tfKey) }}" onclick="switchTimeframe('{{ $tfKey }}')"
                class="timeframe-btn py-2 px-1 text-center rounded-xl transition {{ $tfKey === 'day' ? 'bg-white text-blue-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                <span>{{ $tfShort }}</span>
                <span class="ml-0.5 text-[10px] font-mono opacity-70">({{ $tasksByTimeframe[$tfKey]->count() }})</span>
            </button>
        @endforeach
    </div>

    <!-- Timeframe Lists -->
    @foreach(['day' => 'កិច្ចការប្រចាំថ្ងៃ', 'week' => 'កិច្ចការប្រចាំសប្តាហ៍', 'month' => 'កិច្ចការប្រចាំខែ', 'year' => 'ផែនការប្រចាំឆ្នាំ'] as $tfKey => $tfLabel)
        <div id="timeframeContent_{{ $tfKey }}" class="timeframe-content {{ $tfKey === 'day' ? '' : 'hidden' }}">
            <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs space-y-3">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-800">{{ $tfLabel }}</h3>
                    <button type="button" onclick="openNewTaskModal('{{ $tfKey }}')" class="text-xs text-blue-600 font-bold hover:underline">
                        + បន្ថែម
                    </button>
                </div>

                <div class="space-y-2.5">
                    @forelse($tasksByTimeframe[$tfKey] as $task)
                        <div data-task-row="{{ $task->id }}"
                            class="p-4 rounded-2xl border flex items-start justify-between gap-3 transition {{ $task->isCompleted() ? 'bg-slate-50/80 border-slate-200' : 'bg-white border-slate-200/90 hover:border-blue-300' }}">
                            <label class="flex items-start gap-3 flex-1 min-w-0 cursor-pointer">
                                <input type="checkbox" data-task-check="{{ $task->id }}" {{ $task->isCompleted() ? 'checked' : '' }}
                                    onchange="toggleTask({{ $task->id }})"
                                    class="w-4 h-4 mt-0.5 text-blue-600 rounded border-slate-300 focus:ring-blue-500 flex-shrink-0">
                                <div class="min-w-0">
                                    <p data-task-title="{{ $task->id }}" class="text-xs sm:text-sm font-semibold break-words {{ $task->isCompleted() ? 'text-slate-400 line-through' : 'text-slate-800' }}">
                                        {{ $task->title }}
                                    </p>
                                    @if($task->description)
                                        <p class="text-xs text-slate-500 mt-0.5 break-words">{{ $task->description }}</p>
                                    @endif
                                    @if($task->due_date)
                                        <p class="text-[11px] text-slate-400 mt-1 font-mono">
                                            ⏰ {{ $task->due_date->format('d/m/Y') }}
                                        </p>
                                    @endif
                                </div>
                            </label>

                            <div class="flex items-center gap-2 flex-shrink-0">
                                @if($task->priority === 'high')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">ខ្ពស់</span>
                                @elseif($task->priority === 'medium')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">មធ្យម</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">ធម្មតា</span>
                                @endif

                                <form action="{{ route('staff.tasks.destroy', $task) }}" method="POST" class="inline"
                                    onsubmit="return confirm('តើអ្នកពិតជាចង់លុបកិច្ចការនេះមែនទេ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-300 hover:bg-rose-50 hover:text-rose-600 transition" title="លុបកិច្ចការ">
                                        ✕
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-200 py-10 text-center text-slate-400 text-xs">
                            <p>មិនទាន់មានកិច្ចការក្នុងផ្នែកនេះនៅឡើយទេ។</p>
                            <button type="button" onclick="openNewTaskModal('{{ $tfKey }}')" class="mt-2 text-blue-600 font-bold hover:underline">
                                + បន្ថែមកិច្ចការដំបូង
                            </button>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endforeach
</div>
