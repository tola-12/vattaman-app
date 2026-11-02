<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Store a newly created task.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'timeframe' => ['required', 'in:day,week,month,year'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
        ]);

        $task = Auth::user()->tasks()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'timeframe' => $validated['timeframe'],
            'priority' => $validated['priority'],
            'due_date' => $validated['due_date'] ?? null,
            'status' => 'pending',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'បានបង្កើតកិច្ចការថ្មីដោយជោគជ័យ!',
                'task' => $task,
            ]);
        }

        return back()->with('success', 'បានបង្កើតកិច្ចការថ្មីដោយជោគជ័យ!')->with('tab', 'tasks');
    }

    /**
     * Toggle the completion status of a task.
     */
    public function toggle(Task $task, Request $request): RedirectResponse|JsonResponse
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to task');
        }

        $newStatus = $task->status === 'completed' ? 'pending' : 'completed';
        $completedAt = $newStatus === 'completed' ? now() : null;

        $task->update([
            'status' => $newStatus,
            'completed_at' => $completedAt,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'is_completed' => $newStatus === 'completed',
                'message' => $newStatus === 'completed' ? 'កិច្ចការត្រូវបានបញ្ចប់រួចរាល់!' : 'កិច្ចការត្រូវបានដាក់ជាមិនទាន់រួចរាល់!',
            ]);
        }

        return back()->with('success', 'ស្ថានភាពកិច្ចការត្រូវបានផ្លាស់ប្តូរដោយជោគជ័យ!')->with('tab', 'tasks');
    }

    /**
     * Delete a task.
     */
    public function destroy(Task $task, Request $request): RedirectResponse|JsonResponse
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to task');
        }

        $task->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'បានលុបកិច្ចការដោយជោគជ័យ!',
            ]);
        }

        return back()->with('success', 'បានលុបកិច្ចការដោយជោគជ័យ!')->with('tab', 'tasks');
    }
}
