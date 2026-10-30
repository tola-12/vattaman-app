<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StaffDashboardController extends Controller
{
    /**
     * បង្ហាញផ្ទាំងព័ត៌មានបុគ្គលិក កាមេរ៉ាស្កេន និងប្រវត្តិវត្តមានប្រចាំខែ
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $today = now('Asia/Phnom_Penh')->toDateString();

        // ខែដែលបានជ្រើសរើស (លំនាំដើម៖ ខែបច្ចុប្បន្ន)
        $selectedMonth = $request->input('month', now('Asia/Phnom_Penh')->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = now('Asia/Phnom_Penh')->format('Y-m');
        }

        [$year, $month] = explode('-', $selectedMonth);

        // កំណត់ត្រាវត្តមានថ្ងៃនេះ
        $todayRecord = $user->attendanceRecords()
            ->with('sessions')
            ->where('attendance_date', $today)
            ->first();

        // ស្ថិតិវត្តមានប្រចាំខែ
        $monthlyQuery = $user->attendanceRecords()
            ->whereYear('attendance_date', $year)
            ->whereMonth('attendance_date', $month);

        $stats = [
            'on_time' => (clone $monthlyQuery)->where('overall_status', 'PRESENT')->count(),
            'late' => (clone $monthlyQuery)->where('overall_status', 'LATE')->count(),
            'late_minutes' => (int) (clone $monthlyQuery)->where('overall_status', 'LATE')->sum('total_late_minutes'),
            'incomplete_or_absent' => (clone $monthlyQuery)->whereIn('overall_status', ['INCOMPLETE', 'ABSENT'])->count(),
        ];

        // បញ្ជីប្រវត្តិនៃការស្កេនក្នុងខែ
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

        $activeTab = $request->input('tab', 'scan');

        return view('staff.dashboard', compact('todayRecord', 'stats', 'historyRecords', 'selectedMonth', 'myLeaveRequests', 'activeTab'));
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
}
