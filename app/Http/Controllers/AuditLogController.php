<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->input('user_id');
        $action = $request->input('action');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $logs = AuditLog::with('user')
            ->when($userId, function ($query, $userId) {
                $query->where('user_id', $userId);
            })
            ->when($action, function ($query, $action) {
                $query->where('action', $action);
            })
            ->when($startDate, function ($query, $startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            })
            ->when($endDate, function ($query, $endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        // ទាញយក Admin/HR សម្រាប់ដាក់ក្នុង Filter Dropdown
        $admins = User::whereHas('role', function ($q) {
            $q->whereIn('name', ['system_admin', 'hr_admin']);
        })->get();

        // ប្រភេទ Actions ដែលមានក្នុងប្រព័ន្ធ
        $actions = AuditLog::select('action')->distinct()->pluck('action');

        return view('admin.audit-logs.index', compact('logs', 'admins', 'actions', 'userId', 'action', 'startDate', 'endDate'));
    }
}
