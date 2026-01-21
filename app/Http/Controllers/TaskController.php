<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Project $project): InertiaResponse
    {
        $this->authorize('view', $project);

        $tasks = $project->tasks()
            ->with('assignee')
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Projects/Show', [
            'project' => $project,
            'tasks' => $tasks,
            'permissions' => [
                'canEdit' => auth()->user()->can('update', $project),
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $project = Project::findOrFail($request->validated()['project_id']);
        $this->authorize('update', $project);

        $maxSortOrder = $project->tasks()->max('sort_order') ?? 0;

        $task = Task::create([
            ...$request->validated(),
            'sort_order' => $maxSortOrder + 1,
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'project_id' => $project->id,
            'task_id' => $task->id,
            'action' => 'task_created',
            'changes' => ['title' => $task->title],
        ]);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task): InertiaResponse
    {
        $this->authorize('view', $task);

        return Inertia::render('Tasks/Show', [
            'task' => $task->load(['assignee', 'project']),
            'permissions' => [
                'canEdit' => auth()->user()->can('update', $task),
                'canDelete' => auth()->user()->can('delete', $task),
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $changes = [];
        foreach ($request->validated() as $key => $value) {
            if ($task->{$key} !== $value) {
                $changes[$key] = ['old' => $task->{$key}, 'new' => $value];
            }
        }

        $task->update($request->validated());

        if (! empty($changes)) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'project_id' => $task->project_id,
                'task_id' => $task->id,
                'action' => 'task_updated',
                'changes' => $changes,
            ]);
        }

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'project_id' => $task->project_id,
            'task_id' => $task->id,
            'action' => 'task_deleted',
            'changes' => ['title' => $task->title],
        ]);

        $task->delete();

        return back();
    }
}
