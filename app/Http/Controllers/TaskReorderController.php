<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskReorderController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'task_ids' => ['required', 'array'],
            'task_ids.*' => ['exists:tasks,id'],
        ]);

        $project = Project::findOrFail($validated['project_id']);
        $this->authorize('update', $project);

        foreach ($validated['task_ids'] as $index => $taskId) {
            $project->tasks()->where('id', $taskId)->update([
                'sort_order' => $index,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tasks reordered successfully.',
        ]);
    }
}
