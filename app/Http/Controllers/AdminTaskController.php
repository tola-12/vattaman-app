<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminTaskController extends Controller
{
    /**
     * Display a listing of all staff tasks and progress.
     */
    public function index(Request $request): View
    {
        $timeframe = $request->input('timeframe');
        $status = $request->input('status');
        $userId = $request->input('user_id');
        $departmentId = $request->input('department_id');

        $query = Task::with(['user.department']);

        if ($timeframe && in_array($timeframe, ['day', 'week', 'month', 'year'])) {
            $query->where('timeframe', $timeframe);
        }

        if ($status && in_array($status, ['pending', 'completed'])) {
            $query->where('status', $status);
        }

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($departmentId) {
            $query->whereHas('user', fn ($q) => $q->where('department_id', $departmentId));
        }

        $tasks = $query->orderBy('due_date', 'asc')
            ->orderBy('created_at', 'desc')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        // Task Overview Statistics
        $allTasksQuery = Task::query();
        $totalTasksCount = (clone $allTasksQuery)->count();
        $completedTasksCount = (clone $allTasksQuery)->where('status', 'completed')->count();
        $pendingTasksCount = (clone $allTasksQuery)->where('status', 'pending')->count();
        $completionRate = $totalTasksCount > 0 ? (int) round(($completedTasksCount / $totalTasksCount) * 100) : 0;

        $staffList = User::where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('name', 'staff'))
            ->orderBy('name', 'asc')
            ->get();

        $departments = Department::orderBy('name', 'asc')->get();

        return view('admin.tasks.index', compact(
            'tasks',
            'timeframe',
            'status',
            'userId',
            'departmentId',
            'totalTasksCount',
            'completedTasksCount',
            'pendingTasksCount',
            'completionRate',
            'staffList',
            'departments'
        ));
    }
}
