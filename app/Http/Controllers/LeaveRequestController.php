<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveRequestController extends Controller
{
    /**
     * ទទួលពាក្យសុំច្បាប់សម្រាកពីបុគ្គលិក
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'leave_type' => ['required', 'in:SICK,ANNUAL,PERSONAL,OTHER'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'session_type' => ['required', 'in:FULL_DAY,MORNING,AFTERNOON'],
            'reason' => ['required', 'string', 'max:1000'],
        ], [
            'leave_type.required' => 'សូមជ្រើសរើសប្រភេទច្បាប់សម្រាក',
            'start_date.required' => 'សូមជ្រើសរើសកាលបរិច្ឆេទចាប់ផ្តើម',
            'end_date.required' => 'សូមជ្រើសរើសកាលបរិច្ឆេទបញ្ចប់',
            'end_date.after_or_equal' => 'កាលបរិច្ឆេទបញ្ចប់ត្រូវតែស្មើ ឬក្រោយថ្ងៃចាប់ផ្តើម',
            'session_type.required' => 'សូមជ្រើសរើសវេនសម្រាក',
            'reason.required' => 'សូមបញ្ជាក់មូលហេតុនៃការសុំច្បាប់',
            'reason.max' => 'មូលហេតុមិនអាចលើសពី ១០០០ តួអក្សរឡើយ',
        ]);

        LeaveRequest::create([
            'user_id' => Auth::id(),
            'leave_type' => $validated['leave_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'session_type' => $validated['session_type'],
            'reason' => $validated['reason'],
            'status' => 'PENDING',
        ]);

        return redirect()->route('staff.dashboard', ['tab' => 'leave'])
            ->with('success', 'សំណើសុំច្បាប់របស់អ្នកត្រូវបានបញ្ជូនដោយជោគជ័យ! សូមរង់ចាំការពិនិត្យពី HR/Admin។');
    }

    /**
     * បុគ្គលិកលុបចោលសំណើសុំច្បាប់របស់ខ្លួនឯង (លុះត្រាតែស្ថានភាពនៅតែ PENDING)
     */
    public function cancel(LeaveRequest $leaveRequest): RedirectResponse
    {
        if ($leaveRequest->user_id !== Auth::id()) {
            abort(403, 'លោកអ្នកមិនមានសិទ្ធិលុបសំណើនេះឡើយ!');
        }

        if (! $leaveRequest->isPending()) {
            return back()->with('error', 'លោកអ្នកមិនអាចលុបចោលសំណើដែលត្រូវបានអនុម័ត ឬបដិសេធរួចហើយឡើយ!');
        }

        $leaveRequest->delete();

        return redirect()->route('staff.dashboard', ['tab' => 'leave'])
            ->with('success', 'បានលុបចោលសំណើសុំច្បាប់សម្រាកដោយជោគជ័យ!');
    }
}
