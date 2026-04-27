<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Store a newly created task in the database.
     */
    public function store(Request $request, Project $project)
    {
        // Check authorization
        if ($project->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project->tasks()->create($request->only('title', 'description'));

        return redirect()->route('projects.show', $project)->with('success', 'Task created successfully!');
    }

    /**
     * Update the specified task.
     */
    public function update(Request $request, Project $project, Task $task)
    {
        // Check authorization
        if ($project->user_id !== Auth::id() || $task->project_id !== $project->id) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,completed',
        ]);

        $task->update($request->only('title', 'description', 'status'));

        return redirect()->route('projects.show', $project)->with('success', 'Task updated successfully!');
    }

    /**
     * Mark task as pending.
     */
    public function markPending(Project $project, Task $task)
    {
        if ($project->user_id !== Auth::id() || $task->project_id !== $project->id) {
            abort(403, 'Unauthorized');
        }

        $task->update(['status' => 'pending']);

        return redirect()->route('projects.show', $project)->with('success', 'Task marked as pending!');
    }

    /**
     * Mark task as completed.
     */
    public function markCompleted(Project $project, Task $task)
    {
        if ($project->user_id !== Auth::id() || $task->project_id !== $project->id) {
            abort(403, 'Unauthorized');
        }

        $task->update(['status' => 'completed']);

        return redirect()->route('projects.show', $project)->with('success', 'Task marked as completed!');
    }

    /**
     * Remove the specified task from database.
     */
    public function destroy(Project $project, Task $task)
    {
        // Check authorization
        if ($project->user_id !== Auth::id() || $task->project_id !== $project->id) {
            abort(403, 'Unauthorized');
        }

        $task->delete();

        return redirect()->route('projects.show', $project)->with('success', 'Task deleted successfully!');
    }
}