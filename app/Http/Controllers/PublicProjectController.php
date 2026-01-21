<?php

namespace App\Http\Controllers;

use App\Models\PublicLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class PublicProjectController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $token): Response
    {
        $publicLink = PublicLink::where('token', $token)->firstOrFail();

        abort_unless($publicLink->isValid(), 403, 'This link is no longer valid.');

        if ($publicLink->password) {
            $request->validate([
                'password' => ['required', 'string'],
            ]);

            if (! Hash::check($request->input('password'), $publicLink->password)) {
                return Inertia::render('Public/PasswordPrompt', [
                    'token' => $token,
                    'error' => 'Invalid password.',
                ]);
            }
        }

        $project = $publicLink->project;
        $project->load('owner');

        $tasks = $project->tasks()
            ->where('is_client_visible', true)
            ->with('assignee')
            ->orderBy('sort_order')
            ->get([
                'id',
                'title',
                'description',
                'phase',
                'priority',
                'status',
                'assignee_id',
                'start_date',
                'due_date',
                'progress',
            ]);

        return Inertia::render('Public/Project', [
            'project' => [
                'name' => $project->name,
                'client_name' => $project->client_name,
                'description' => $project->description,
                'status' => $project->status,
            ],
            'tasks' => $tasks,
        ]);
    }
}
