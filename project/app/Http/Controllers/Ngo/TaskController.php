<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Employee;
use App\Models\Ngo\EmployeeTask;
use Illuminate\Http\Request;

class TaskController extends NgoBaseController
{
    public function index(Request $request)
    {
        $tasks = EmployeeTask::with('employee')
            ->when($request->employee_id, fn($q) => $q->where('employee_id', $request->employee_id))
            ->when($request->task_status, fn($q) => $q->where('task_status', $request->task_status))
            ->when($request->task_priority, fn($q) => $q->where('task_priority', $request->task_priority))
            ->when($request->search, fn($q, $s) => $q->where(fn($q2) =>
                $q2->where('task_number', 'like', "%$s%")
                    ->orWhere('title', 'like', "%$s%")
            ))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $employees = Employee::where('status', 'active')->orderBy('name')->get();

        return view('ngo.tasks.index', compact('tasks', 'employees'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'active')->orderBy('name')->get();

        return view('ngo.tasks.form', [
            'task' => new EmployeeTask(),
            'employees' => $employees,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->taskRules());

        $validated['task_number'] = EmployeeTask::generateTaskNumber();
        $validated['assigned_by'] = auth('admin')->id();

        $task = EmployeeTask::create($validated);
        $this->audit('create', 'Task', "Task {$task->task_number} — {$task->title}");

        return $this->success('Task assigned.', redirect()->route('ngo.tasks.show', $task));
    }

    public function show(EmployeeTask $task)
    {
        $task->load('employee');

        return view('ngo.tasks.show', compact('task'));
    }

    public function updateStatus(Request $request, EmployeeTask $task)
    {
        $validated = $request->validate([
            'task_status' => 'required|in:pending,in_progress,completed,cancelled',
            'completion_date' => 'nullable|date',
            'remarks' => 'nullable|string',
        ]);

        if ($validated['task_status'] === 'completed' && empty($validated['completion_date'])) {
            $validated['completion_date'] = today()->toDateString();
        }

        $task->update($validated);
        $this->audit('status', 'Task', "Task {$task->task_number} → {$validated['task_status']}");

        return $this->success('Task status updated.');
    }

    private function taskRules(): array
    {
        return [
            'employee_id' => 'required|exists:employees,id',
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'task_priority' => 'required|in:low,medium,high,urgent',
            'task_start_date' => 'nullable|date',
            'task_end_date' => 'nullable|date|after_or_equal:task_start_date',
            'task_status' => 'nullable|in:pending,in_progress,completed,cancelled',
            'remarks' => 'nullable|string',
        ];
    }
}
