<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $tasks = Task::whereHas('employees.company', function($query) {
            $query->where('user_id', Auth::id());
        })->with('employees')->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $employees = Employee::whereHas('company', function($query) {
            $query->where('user_id', Auth::id());
        })->get();
        return view('tasks.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_completed' => 'sometimes|boolean',
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id',
        ]);

        foreach ($validated['employee_ids'] as $id) {
            $employee = Employee::findOrFail($id);
            $this->authorize('update', $employee);
        }

        $task = Task::create($validated);
        $task->employees()->attach($validated['employee_ids']);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        $employees = Employee::whereHas('company', function($query) {
            $query->where('user_id', Auth::id());
        })->get();
        return view('tasks.edit', compact('task', 'employees'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_completed' => 'sometimes|boolean',
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id',
        ]);

        foreach ($validated['employee_ids'] as $id) {
            $employee = Employee::findOrFail($id);
            $this->authorize('update', $employee);
        }

        $validated['is_completed'] = $request->has('is_completed');

        $task->update($validated);
        $task->employees()->sync($validated['employee_ids']);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }
}
