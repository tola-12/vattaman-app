<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Holiday;
use App\Models\WorkSchedule;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StaffDashboardController extends Controller
{
    /**
     * បង្ហាញផ្ទាំងព័ត៌មានបុគ្គលិក កាលវិភាគ ប្រតិទិន កិច្ចការ (To-Do) និងប្រវត្តិវត្តមាន
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $now = Carbon::now('Asia/Phnom_Penh');
        $today = $now->toDateString();

        // ខែដែលបានជ្រើសរើស (លំនាំដើម៖ ខែបច្ចុប្បន្ន)
        $selectedMonth = $request->input('month', $now->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = $now->format('Y-m');
        }

        try {
            $selectedMonthCarbon = Carbon::createFromFormat('Y-m', $selectedMonth, 'Asia/Phnom_Penh');
            if ($selectedMonthCarbon->format('Y-m') !== $selectedMonth) {
                throw new InvalidArgumentException('Invalid month');
            }
        } catch (InvalidArgumentException) {
            $selectedMonth = $now->format('Y-m');
        }

        [$year, $month] = explode('-', $selectedMonth);

        // កំណត់ត្រាវត្តមានថ្ងៃនេះ
        $todayRecord = $user->attendanceRecords()
            ->with(['sessions.events'])
            ->where('attendance_date', $today)
            ->first();

        // ស្ថិតិវត្តមានប្រចាំខែ
        $monthlyRecords = $user->attendanceRecords()
            ->with('sessions')
            ->whereYear('attendance_date', $year)
            ->whereMonth('attendance_date', $month)
            ->get()
            ->keyBy(function ($record) {
                return Carbon::parse($record->attendance_date)->toDateString();
            });

        $stats = [
            'on_time' => $monthlyRecords->where('overall_status', 'PRESENT')->count(),
            'late' => $monthlyRecords->where('overall_status', 'LATE')->count(),
            'late_minutes' => (int) $monthlyRecords->where('overall_status', 'LATE')->sum('total_late_minutes'),
            'absent' => $monthlyRecords->where('overall_status', 'ABSENT')->count(),
            'leave' => $monthlyRecords->where('overall_status', 'EXCUSED')->count(),
            'total_present_days' => $monthlyRecords->whereIn('overall_status', ['PRESENT', 'LATE', 'HALF_DAY'])->count(),
        ];

        // កិច្ចការ និង To-Do List របស់បុគ្គលិក
        $allTasks = $user->tasks()
            ->orderBy('due_date', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        $tasksByTimeframe = [
            'day' => $allTasks->where('timeframe', 'day'),
            'week' => $allTasks->where('timeframe', 'week'),
            'month' => $allTasks->where('timeframe', 'month'),
            'year' => $allTasks->where('timeframe', 'year'),
        ];

        $taskStats = [
            'total' => $allTasks->count(),
            'completed' => $allTasks->where('status', 'completed')->count(),
            'pending' => $allTasks->where('status', 'pending')->count(),
            'rate' => $allTasks->count() > 0 ? (int) round(($allTasks->where('status', 'completed')->count() / $allTasks->count()) * 100) : 0,
        ];

        // ទាញយកថ្ងៃឈប់សម្រាកបុណ្យជាតិ (Holidays) ក្នុងខែនេះ
        $holidays = Holiday::whereYear('holiday_date', $year)
            ->whereMonth('holiday_date', $month)
            ->get()
            ->keyBy(function ($holiday) {
                return Carbon::parse($holiday->holiday_date)->toDateString();
            });

        // រៀបចំប្រតិទិនប្រចាំខែ (Calendar Days Grid)
        $firstDayOfMonth = Carbon::createFromDate((int) $year, (int) $month, 1, 'Asia/Phnom_Penh');
        $daysInMonth = $firstDayOfMonth->daysInMonth;
        $startDayOfWeek = $firstDayOfMonth->dayOfWeekIso; // 1 = Monday, 7 = Sunday

        $calendarDays = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = Carbon::createFromDate((int) $year, (int) $month, $d, 'Asia/Phnom_Penh');
            $dateStr = $date->toDateString();
            $record = $monthlyRecords->get($dateStr);
            $holiday = $holidays->get($dateStr);

            $calendarDays[] = [
                'day' => $d,
                'date' => $dateStr,
                'day_of_week' => $date->dayOfWeekIso,
                'is_today' => $dateStr === $today,
                'is_future' => $date->isFuture(),
                'is_weekend' => $date->isWeekend(),
                'record' => $record,
                'status' => $record?->overall_status,
                'holiday' => $holiday?->title,
                'tasks_count' => $allTasks->filter(function ($t) use ($dateStr) {
                    return $t->due_date && $t->due_date->toDateString() === $dateStr;
                })->count(),
            ];
        }

        // ប្រវត្តិនៃការស្កេនក្នុងខែ
        $historyRecords = $user->attendanceRecords()
            ->with('sessions')
            ->whereYear('attendance_date', $year)
            ->whereMonth('attendance_date', $month)
            ->orderBy('attendance_date', 'desc')
            ->get();

        // ប្រវត្តិនៃការសុំច្បាប់របស់បុគ្គលិកផ្ទាល់
        $myLeaveRequests = $user->leaveRequests()
            ->with('actionBy')
            ->latest()
            ->take(20)
            ->get();

        // ព័ត៌មានម៉ោងប្រទេសកម្ពុជា
        $khmerDays = [
            'Monday' => 'ចន្ទ',
            'Tuesday' => 'អង្គារ',
            'Wednesday' => 'ពុធ',
            'Thursday' => 'ព្រហស្បតិ៍',
            'Friday' => 'សុក្រ',
            'Saturday' => 'សៅរ៍',
            'Sunday' => 'អាទិត្យ',
        ];

        $khmerMonths = [
            1 => 'មករា', 2 => 'កុម្ភៈ', 3 => 'មីនា', 4 => 'មេសា',
            5 => 'ឧសភា', 6 => 'មិថុនា', 7 => 'កក្កដា', 8 => 'សីហា',
            9 => 'កញ្ញា', 10 => 'តុលា', 11 => 'វិច្ឆិកា', 12 => 'ធ្នូ',
        ];

        // កាលវិភាគការងាររបស់បុគ្គលិកជាក់ស្តែង (Work Schedule Sessions)
        $scheduleAssignment = $user->scheduleAssignments()
            ->where('effective_date', '<=', $today)
            ->where(function ($q) use ($today) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
            })
            ->latest('effective_date')
            ->first();

        $activeSchedule = $scheduleAssignment
            ? $scheduleAssignment->workSchedule
            : WorkSchedule::where('is_active', true)->first();

        $activeScheduleSessions = $activeSchedule ? $activeSchedule->sessions : collect();
        $hasMorningSession = $activeScheduleSessions->contains('session_type', 'MORNING');
        $hasAfternoonSession = $activeScheduleSessions->contains('session_type', 'AFTERNOON');

        // Fallback: ប្រសិនបើមិនទាន់មាន Sessions ក្នុង Schedule ឱ្យបង្ហាញទាំងពីរជាលំនាំដើម
        if (! $hasMorningSession && ! $hasAfternoonSession) {
            $hasMorningSession = true;
            $hasAfternoonSession = true;
        }

        $cambodiaTime = [
            'time' => $now->format('h:i:s A'),
            'date_formatted' => 'ថ្ងៃ'.$khmerDays[$now->format('l')].' ទី'.$now->format('d').' ខែ'.$khmerMonths[(int) $now->format('m')].' ឆ្នាំ'.$now->format('Y'),
            'iso_date' => $today,
            'is_morning_shift' => $now->hour >= 8 && $now->hour < 12,
            'is_lunch_break' => $now->hour >= 12 && $now->hour < 14,
            'is_afternoon_shift' => $now->hour >= 14 && $now->hour < 18,
            'current_shift_label' => match (true) {
                $now->hour >= 7 && $now->hour < 12 => $hasMorningSession ? 'វេនព្រឹក (08:00 - 12:00)' : 'ក្រៅម៉ោងការងារ',
                $now->hour >= 12 && $now->hour < 14 => 'សម្រាកថ្ងៃត្រង់ (12:00 - 14:00)',
                $now->hour >= 14 && $now->hour < 18 => $hasAfternoonSession ? 'វេនរសៀល (14:00 - 18:00)' : 'ក្រៅម៉ោងការងារ',
                default => 'ក្រៅម៉ោងការងារ',
            },
        ];

        $activeTab = $request->input('tab', session('tab', 'overview'));

        return view('staff.dashboard', compact(
            'todayRecord',
            'stats',
            'historyRecords',
            'selectedMonth',
            'myLeaveRequests',
            'activeTab',
            'calendarDays',
            'startDayOfWeek',
            'daysInMonth',
            'tasksByTimeframe',
            'taskStats',
            'allTasks',
            'cambodiaTime',
            'activeSchedule',
            'hasMorningSession',
            'hasAfternoonSession'
        ));
    }

    /**
     * ផ្លាស់ប្តូរពាក្យសម្ងាត់ផ្ទាល់ខ្លួនរបស់បុគ្គលិក
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'សូមបញ្ចូលពាក្យសម្ងាត់បច្ចុប្បន្ន',
            'current_password.current_password' => 'ពាក្យសម្ងាត់បច្ចុប្បន្នមិនត្រឹមត្រូវឡើយ',
            'password.required' => 'សូមបញ្ចូលពាក្យសម្ងាត់ថ្មី',
            'password.min' => 'ពាក្យសម្ងាត់ថ្មីត្រូវមានយ៉ាងតិច ៦ តួអក្សរ',
            'password.confirmed' => 'ការបញ្ជាក់ពាក្យសម្ងាត់ថ្មីមិនត្រូវគ្នាឡើយ',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'ពាក្យសម្ងាត់របស់អ្នកត្រូវបានផ្លាស់ប្តូរដោយជោគជ័យ!');
    }

    /**
     * ទាញយករបាយការណ៍វត្តមានប្រចាំខែផ្ទាល់ខ្លួនរបស់បុគ្គលិកជា CSV
     */
    public function exportReport(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $month = $validated['month'] ?? Carbon::now('Asia/Phnom_Penh')->format('Y-m');
        $start = Carbon::createFromFormat('Y-m', $month, 'Asia/Phnom_Penh')->startOfMonth();
        $end = Carbon::createFromFormat('Y-m', $month, 'Asia/Phnom_Penh')->endOfMonth();
        $user = $request->user();

        $records = AttendanceRecord::with('sessions')
            ->where('user_id', $user->id)
            ->whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('attendance_date')
            ->get();

        $fileName = 'vattaman_my_report_'.($user->employee_code ?? $user->id).'_'.$month.'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($records, $user): void {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, ['បុគ្គលិក', $user->name.' ('.($user->employee_code ?? '').')']);
            fputcsv($file, []);
            fputcsv($file, ['កាលបរិច្ឆេទ', 'ព្រឹក ចូល', 'ព្រឹក ចេញ', 'រសៀល ចូល', 'រសៀល ចេញ', 'នាទីយឺត', 'ស្ថានភាព']);

            foreach ($records as $rec) {
                $m = $rec->sessions->where('session_type', 'MORNING')->first();
                $a = $rec->sessions->where('session_type', 'AFTERNOON')->first();

                fputcsv($file, [
                    $rec->attendance_date->format('Y-m-d'),
                    $m?->check_in_time ? Carbon::parse($m->check_in_time)->format('H:i') : '-',
                    $m?->check_out_time ? Carbon::parse($m->check_out_time)->format('H:i') : '-',
                    $a?->check_in_time ? Carbon::parse($a->check_in_time)->format('H:i') : '-',
                    $a?->check_out_time ? Carbon::parse($a->check_out_time)->format('H:i') : '-',
                    (int) $rec->total_late_minutes,
                    $rec->overall_status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
