<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\LeaveRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class VattamanAiService
{
    public function ask(User $user, string $question): string
    {
        $tz = 'Asia/Phnom_Penh';
        $today = Carbon::now($tz);
        $todayStr = $today->toDateString();
        $roleName = $user->role?->name ?? 'staff';
        $isAdmin = in_array($roleName, ['system_admin', 'hr_admin'], true);
        $prefersEnglish = $this->isMostlyEnglish($question);

        $context = $isAdmin
            ? $this->buildAdminContext($todayStr, $today)
            : $this->buildStaffContext($user, $todayStr, $today, $tz);

        $apiKey = config('services.gemini.key');
        if (! empty($apiKey)) {
            $reply = $this->callGeminiApi($apiKey, $user, $isAdmin, $prefersEnglish, $context, $question);
            if ($reply !== null && trim($reply) !== '') {
                return trim($reply);
            }
        }

        return $this->buildSmartFallback($user, $isAdmin, $prefersEnglish, $context, $question);
    }

    protected function isMostlyEnglish(string $text): bool
    {
        $hasKhmer = preg_match('/[\x{1780}-\x{17FF}]/u', $text) === 1;
        if ($hasKhmer) {
            return false;
        }

        return preg_match('/[A-Za-z]{2,}/', $text) === 1;
    }

    protected function buildStaffContext(User $user, string $todayStr, Carbon $today, string $tz): array
    {
        $assignment = $user->scheduleAssignments()
            ->where('effective_date', '<=', $todayStr)
            ->where(function ($q) use ($todayStr) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $todayStr);
            })
            ->with('workSchedule.sessions')
            ->latest('effective_date')
            ->first();

        $schedMorning = $assignment?->workSchedule?->sessions->where('session_type', 'MORNING')->first();
        $schedAfternoon = $assignment?->workSchedule?->sessions->where('session_type', 'AFTERNOON')->first();

        $todayRec = AttendanceRecord::with('sessions')
            ->where('user_id', $user->id)
            ->where('attendance_date', $todayStr)
            ->first();

        $monthlyRecs = AttendanceRecord::where('user_id', $user->id)
            ->whereYear('attendance_date', $today->year)
            ->whereMonth('attendance_date', $today->month)
            ->get();

        $leaves = LeaveRequest::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $morning = $todayRec?->sessions->where('session_type', 'MORNING')->first();
        $afternoon = $todayRec?->sessions->where('session_type', 'AFTERNOON')->first();
        $fmt = fn ($t) => $t ? Carbon::parse($t, $tz)->format('h:i A') : 'Not scanned';

        return [
            'role' => 'staff',
            'name' => $user->name,
            'employee_code' => $user->employee_code ?? 'STAFF',
            'department' => $user->department?->name ?? 'General',
            'shift_name' => $assignment?->workSchedule?->name ?? 'Standard Shift',
            'morning_shift' => $schedMorning
                ? Carbon::parse($schedMorning->start_time)->format('h:i A').' - '.Carbon::parse($schedMorning->end_time)->format('h:i A')
                : '08:00 AM - 12:00 PM',
            'afternoon_shift' => $schedAfternoon
                ? Carbon::parse($schedAfternoon->start_time)->format('h:i A').' - '.Carbon::parse($schedAfternoon->end_time)->format('h:i A')
                : '01:30 PM - 05:30 PM',
            'today_status' => $todayRec?->overall_status ?? 'NOT_SCANNED',
            'today_late_minutes' => (int) ($todayRec?->total_late_minutes ?? 0),
            'today_morning_in' => $fmt($morning?->check_in_time),
            'today_morning_out' => $fmt($morning?->check_out_time),
            'today_afternoon_in' => $fmt($afternoon?->check_in_time),
            'today_afternoon_out' => $fmt($afternoon?->check_out_time),
            'month_records_count' => $monthlyRecs->count(),
            'month_worked_days' => $monthlyRecs->whereIn('overall_status', ['PRESENT', 'LATE', 'HALF_DAY'])->count(),
            'month_late_minutes' => (int) $monthlyRecs->sum('total_late_minutes'),
            'leave_counts' => [
                'pending' => $leaves->where('status', 'PENDING')->count(),
                'approved' => $leaves->where('status', 'APPROVED')->count(),
                'rejected' => $leaves->where('status', 'REJECTED')->count(),
            ],
            'recent_leaves' => $leaves->map(fn ($l) => [
                'type' => $l->leave_type,
                'status' => $l->status,
                'from' => optional($l->start_date)->format('Y-m-d'),
                'to' => optional($l->end_date)->format('Y-m-d'),
            ])->values()->all(),
        ];
    }

    protected function buildAdminContext(string $todayStr, Carbon $today): array
    {
        $activeStaff = User::whereHas('role', fn ($q) => $q->where('name', 'staff'))
            ->where('is_active', true)
            ->count();

        $todayRecs = AttendanceRecord::with('user')
            ->where('attendance_date', $todayStr)
            ->get();

        $presentCount = $todayRecs->whereIn('overall_status', ['PRESENT', 'LATE', 'HALF_DAY'])->count();
        $lateRecs = $todayRecs->where('overall_status', 'LATE');
        $pendingLeaves = LeaveRequest::where('status', 'PENDING')->count();

        $monthRecs = AttendanceRecord::whereYear('attendance_date', $today->year)
            ->whereMonth('attendance_date', $today->month)
            ->get();

        return [
            'role' => 'admin',
            'date' => $todayStr,
            'active_staff_count' => $activeStaff,
            'today_present_count' => $presentCount,
            'today_late_count' => $lateRecs->count(),
            'today_late_staff' => $lateRecs->map(fn ($r) => [
                'name' => $r->user?->name ?? 'Staff',
                'late_minutes' => (int) $r->total_late_minutes,
            ])->values()->all(),
            'pending_leave_requests' => $pendingLeaves,
            'month_total_late_minutes' => (int) $monthRecs->sum('total_late_minutes'),
        ];
    }

    protected function callGeminiApi(
        string $apiKey,
        User $user,
        bool $isAdmin,
        bool $prefersEnglish,
        array $context,
        string $question
    ): ?string {
        $langInstruction = $prefersEnglish
            ? 'Reply in clear, helpful English.'
            : 'Reply in natural Khmer, keeping technical terms like QR, GPS, CSV, Leave, and Shift clear when helpful.';

        $systemPrompt = implode("\n", [
            'You are Vattaman AI Assistant for Vattaman, a smart attendance and leave management PWA for Cambodian MSMEs.',
            $langInstruction,
            'Rules:',
            '1. Answer ONLY from the verified context and Vattaman product facts (4 daily scans: morning in/out, afternoon in/out; 30-second rotating QR tokens; GPS geofencing; digital leave requests; CSV reports).',
            '2. Never invent numbers, names, or records not in context.',
            '3. Respect role boundaries: staff only see their own data; admin sees organization summary data.',
            '4. Keep responses concise, accurate, and easy to read in a chat widget.',
            'Context JSON: '.json_encode($context, JSON_UNESCAPED_UNICODE),
        ]);

        try {
            $response = Http::timeout(10)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => $systemPrompt."\n\nUser ({$user->name}): ".$question],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'maxOutputTokens' => 512,
                    ],
                ]
            );

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text');
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }

    protected function buildSmartFallback(
        User $user,
        bool $isAdmin,
        bool $prefersEnglish,
        array $ctx,
        string $question
    ): string {
        $q = mb_strtolower($question);

        $isLateQ = str_contains($q, 'យឺត') || str_contains($q, 'late') || str_contains($q, 'punctual');
        $isLeaveQ = str_contains($q, 'ច្បាប់') || str_contains($q, 'leave');
        $isShiftQ = str_contains($q, 'វេន') || str_contains($q, 'ម៉ោងធ្វើការ') || str_contains($q, 'shift') || str_contains($q, 'schedule');
        $isScanQ = str_contains($q, 'ស្កេន') || str_contains($q, 'qr') || str_contains($q, 'gps') || str_contains($q, 'scan');

        if ($isAdmin) {
            if ($isLateQ) {
                if (empty($ctx['today_late_staff'])) {
                    return $prefersEnglish
                        ? 'No staff members are marked late today.'
                        : 'ថ្ងៃនេះមិនទាន់មានបុគ្គលិកស្កេនយឺតនៅឡើយទេ។';
                }
                $list = collect($ctx['today_late_staff'])
                    ->map(fn ($s) => "{$s['name']} ({$s['late_minutes']}m)")
                    ->implode(', ');

                return $prefersEnglish
                    ? "Today's late count: {$ctx['today_late_count']} ({$list}). Monthly late minutes so far: {$ctx['month_total_late_minutes']}m."
                    : "ថ្ងៃនេះមានបុគ្គលិកយឺត {$ctx['today_late_count']} នាក់៖ {$list}។ នាទីយឺតសរុបក្នុងខែនេះ៖ {$ctx['month_total_late_minutes']} នាទី។";
            }

            if ($isLeaveQ) {
                return $prefersEnglish
                    ? "There are currently {$ctx['pending_leave_requests']} pending leave request(s) awaiting review."
                    : "បច្ចុប្បន្នមានសំណើសុំច្បាប់ដែលកំពុងរង់ចាំពិនិត្យចំនួន {$ctx['pending_leave_requests']} សំណើ។";
            }

            return $prefersEnglish
                ? "Today's summary ({$ctx['date']}): {$ctx['today_present_count']}/{$ctx['active_staff_count']} active staff present, {$ctx['today_late_count']} late, and {$ctx['pending_leave_requests']} pending leave request(s)."
                : "សង្ខេបវត្តមានថ្ងៃនេះ ({$ctx['date']})៖\n• មកធ្វើការ៖ {$ctx['today_present_count']}/{$ctx['active_staff_count']} នាក់\n• យឺតថ្ងៃនេះ៖ {$ctx['today_late_count']} នាក់\n• សំណើច្បាប់រង់ចាំ៖ {$ctx['pending_leave_requests']} សំណើ";
        }

        if ($isLateQ) {
            return $prefersEnglish
                ? "Today you have {$ctx['today_late_minutes']} late minute(s), and {$ctx['month_late_minutes']} late minute(s) total this month."
                : "ថ្ងៃនេះអ្នកមាននាទីយឺត {$ctx['today_late_minutes']} នាទី ហើយសរុបប្រចាំខែនេះគឺ {$ctx['month_late_minutes']} នាទី។";
        }

        if ($isLeaveQ) {
            $p = $ctx['leave_counts']['pending'];
            $a = $ctx['leave_counts']['approved'];

            return $prefersEnglish
                ? "Your leave summary: {$p} pending, {$a} approved. You can submit or cancel pending requests in the Leaves tab."
                : "សង្ខេបច្បាប់របស់អ្នក៖ កំពុងរង់ចាំ {$p} សំណើ និងបានអនុម័ត {$a} សំណើ។ អ្នកអាចដាក់ស្នើ ឬលុបសំណើដែលកំពុងរង់ចាំបាននៅ Tab «សុំច្បាប់»។";
        }

        if ($isShiftQ) {
            return $prefersEnglish
                ? "Your shift ({$ctx['shift_name']}): Morning {$ctx['morning_shift']}, Afternoon {$ctx['afternoon_shift']}."
                : "វេនធ្វើការរបស់អ្នក ({$ctx['shift_name']})៖\n• ពេលព្រឹក៖ {$ctx['morning_shift']}\n• ពេលរសៀល៖ {$ctx['afternoon_shift']}";
        }

        if ($isScanQ) {
            return $prefersEnglish
                ? 'Enable Camera and GPS location, scan the rotating 30-second QR code on the Kiosk inside the office radius, and complete up to 4 daily scans.'
                : 'សូមបើក Camera និង GPS Location លើឧបករណ៍ រួចស្កេនកូដ QR ដែលប្តូររៀងរាល់ 30 វិនាទីលើ Kiosk ក្នុងរង្វង់ទីតាំងការិយាល័យ (ស្កេនបានរហូតដល់ ៤ ដង/ថ្ងៃ)។';
        }

        return $prefersEnglish
            ? "Hi {$ctx['name']}! Today ({$ctx['today_status']}, {$ctx['today_late_minutes']}m late): Morning {$ctx['today_morning_in']} - {$ctx['today_morning_out']}, Afternoon {$ctx['today_afternoon_in']} - {$ctx['today_afternoon_out']}. Worked {$ctx['month_worked_days']} day(s) this month."
            : "សួស្តី {$ctx['name']}! វត្តមានថ្ងៃនេះរបស់អ្នក៖\n• ព្រឹក៖ {$ctx['today_morning_in']} – {$ctx['today_morning_out']}\n• រសៀល៖ {$ctx['today_afternoon_in']} – {$ctx['today_afternoon_out']}\n• ស្ថានភាព៖ {$ctx['today_status']} (យឺត {$ctx['today_late_minutes']} នាទី)\n• ខែនេះមកធ្វើការបាន៖ {$ctx['month_worked_days']} ថ្ងៃ";
    }
}
