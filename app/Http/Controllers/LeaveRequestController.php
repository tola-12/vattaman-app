<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    // Admin: បង្ហាញបញ្ជីសំណើសុំច្បាប់ទាំងអស់
    public function index()
    {
        $leaveRequests = LeaveRequest::with(['user.department', 'actionBy'])
            ->orderByRaw("CASE status WHEN 'PENDING' THEN 1 WHEN 'APPROVED' THEN 2 WHEN 'REJECTED' THEN 3 ELSE 4 END")
            ->latest()
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.leaves.index', compact('leaveRequests'));
    }

    // Staff: ដាក់សំណើសុំច្បាប់ថ្មី
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'leave_type' => ['required', 'in:SICK,ANNUAL,PERSONAL,OTHER'],
            'session_type' => ['required', 'in:FULL_DAY,MORNING,AFTERNOON'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:500'],
        ], [
            'end_date.after_or_equal' => 'ថ្ងៃបញ្ចប់ត្រូវតែធំជាង ឬស្មើថ្ងៃចាប់ផ្តើម។',
            'reason.required' => 'សូមបញ្ជាក់មូលហេតុនៃការសុំច្បាប់។',
        ]);

        LeaveRequest::create([
            'user_id' => auth()->id(),
            'leave_type' => $validated['leave_type'],
            'session_type' => $validated['session_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'status' => 'PENDING',
        ]);

        return redirect()->route('staff.dashboard', ['tab' => 'leave'])
            ->with('success', 'សំណើសុំច្បាប់របស់អ្នកត្រូវបានបញ្ជូនទៅកាន់ HR ដោយជោគជ័យ!');
    }

    public function cancel(LeaveRequest $leaveRequest): RedirectResponse
    {
        if ($leaveRequest->user_id !== auth()->id()) {
            abort(403);
        }

        if (! $leaveRequest->isPending()) {
            return redirect()->route('staff.dashboard', ['tab' => 'leave'])
                ->with('error', 'សំណើនេះត្រូវបានចាត់ចែងរួចរាល់ហើយ!');
        }

        $leaveRequest->delete();

        return redirect()->route('staff.dashboard', ['tab' => 'leave'])
            ->with('success', 'បានលុបសំណើសុំច្បាប់រួចរាល់!');
    }

    // Admin: អនុម័ត (Approve) ឬ បដិសេធ (Reject) សំណើសុំច្បាប់
    public function updateStatus(Request $request, LeaveRequest $leaveRequest)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'action_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $status = strtoupper($validated['status']);

        $leaveRequest->update([
            'status' => $status,
            'action_by_user_id' => auth()->id(),
            'action_reason' => $validated['action_reason'] ?? null,
            'action_at' => now(),
        ]);

        $actionText = $status === 'APPROVED' ? 'អនុម័ត (Approved)' : 'បដិសេធ (Rejected)';

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'LEAVE_'.strtoupper($validated['status']),
            'description' => "HR បាន{$actionText} សំណើសុំច្បាប់របស់ {$leaveRequest->user->name} ({$leaveRequest->start_date->format('Y-m-d')} ដល់ {$leaveRequest->end_date->format('Y-m-d')})",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "បាន{$actionText} សំណើសុំច្បាប់ដោយជោគជ័យ!");
    }
}
