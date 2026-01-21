<?php

namespace App\Http\Controllers;

use App\Http\Requests\InlineUpdateTaskRequest;
use App\Models\ActivityLog;
use App\Models\Task;
use Illuminate\Http\JsonResponse;

class InlineTaskUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(InlineUpdateTaskRequest $request, Task $task): JsonResponse
    {
        $field = $request->validated()['field'];
        $value = $request->validated()['value'];

        $oldValue = $task->{$field};

        $task->update([$field => $value]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'project_id' => $task->project_id,
            'task_id' => $task->id,
            'action' => 'task_updated',
            'changes' => [
                $field => ['old' => $oldValue, 'new' => $value],
            ],
        ]);

        return response()->json([
            'success' => true,
            'task' => $task->load('assignee'),
        ]);
    }
}
