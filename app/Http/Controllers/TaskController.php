<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Display only the logged-in user's tasks
    public function index(Request $request)
    {
        $userTasks = auth()->user()->tasks();

        $query = auth()->user()->tasks();

        // Filter tasks by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search tasks by title or description
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        $tasks = $query->latest()->paginate(5)->withQueryString();

        // Dashboard statistics
        $totalTasks = $userTasks->count();

        $pendingTasks = auth()->user()->tasks()
            ->where('status', 'pending')->count();

        $inProgressTasks = auth()->user()->tasks()
            ->where('status', 'in progress')->count();

        $completedTasks = auth()->user()->tasks()
            ->where('status', 'completed')->count();

        $overdueTasks = auth()->user()->tasks()
            ->whereDate('due_date', '<', now()->toDateString())
            ->where('status', '!=', 'completed')
            ->count();

        return view('tasks.index', compact(
            'tasks',
            'totalTasks',
            'pendingTasks',
            'inProgressTasks',
            'completedTasks',
            'overdueTasks'
        ));
    }

    // Store a new task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in progress,completed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        auth()->user()->tasks()->create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    // Show the edit form
    public function edit(Task $task)
    {
        $task = auth()->user()->tasks()->findOrFail($task->id);

        return view('tasks.edit', compact('task'));
    }

    // Update an existing task
    public function update(Request $request, Task $task)
    {
        $task = auth()->user()->tasks()->findOrFail($task->id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in progress,completed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    // Delete a task
    public function destroy(Task $task)
    {
        $task = auth()->user()->tasks()->findOrFail($task->id);

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }

    // Mark a task as completed
    public function complete(Task $task)
    {
        $task = auth()->user()->tasks()->findOrFail($task->id);

        $task->update([
            'status' => 'completed'
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task marked as completed!');
    }
}
