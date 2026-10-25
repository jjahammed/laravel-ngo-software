<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Ngo\EmployeeTask;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $employee = auth('staff')->user();

        $tasks = EmployeeTask::where('employee_id', $employee->id)
            ->when($request->status, fn($q) => $q->where('task_status', $request->status))
            ->when($request->priority, fn($q) => $q->where('task_priority', $request->priority))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        $counts = EmployeeTask::where('employee_id', $employee->id)
            ->selectRaw('task_status, COUNT(*) as total')
            ->groupBy('task_status')
            ->pluck('total', 'task_status');

        return view('staff.tasks', compact('tasks', 'counts'));
    }

    public function show(EmployeeTask $task)
    {
        abort_if($task->employee_id !== auth('staff')->id(), 403);

        $task->load('employee');

        return view('staff.task_show', compact('task'));
    }

    public function updateStatus(EmployeeTask $task, Request $request)
    {
        abort_if($task->employee_id !== auth('staff')->id(), 403);

        $validated = $request->validate([
            'task_status' => 'required|in:pending,in_progress,completed,cancelled',
            'remarks' => 'nullable|string',
        ]);

        $task->task_status = $validated['task_status'];
        if (! empty($validated['remarks'])) {
            $task->remarks = $validated['remarks'];
        }

        if ($validated['task_status'] === 'completed') {
            $task->completion_date = now()->toDateString();
        } else {
            $task->completion_date = null;
        }

        $task->save();

        return redirect()->route('staff.tasks.show', $task)->with('success', 'টাস্কের স্ট্যাটাস আপডেট হয়েছে।');
    }
}
