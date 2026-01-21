<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PublicLinkController extends Controller
{
    /**
     * Generate a new public link for a project.
     */
    public function store(Request $request, Project $project): JsonResponse
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'password' => ['nullable', 'string', 'min:6'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        // Delete existing public link if any
        $project->publicLink()?->delete();

        $publicLink = $project->publicLink()->create([
            'password' => isset($validated['password']) ? Hash::make($validated['password']) : null,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => true,
        ]);

        return response()->json([
            'token' => $publicLink->token,
            'url' => route('public.project', $publicLink->token),
            'expires_at' => $publicLink->expires_at?->format('Y-m-d H:i:s'),
            'has_password' => ! is_null($publicLink->password),
        ]);
    }

    /**
     * Update an existing public link.
     */
    public function update(Request $request, Project $project): JsonResponse
    {
        $this->authorize('update', $project);

        $publicLink = $project->publicLink;

        abort_unless($publicLink, 404, 'Public link not found.');

        $validated = $request->validate([
            'password' => ['nullable', 'string', 'min:6'],
            'expires_at' => ['nullable', 'date', 'after:now'],
            'is_active' => ['boolean'],
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = $validated['password'] ? Hash::make($validated['password']) : null;
        }

        $publicLink->update($validated);

        return response()->json([
            'token' => $publicLink->token,
            'url' => route('public.project', $publicLink->token),
            'expires_at' => $publicLink->expires_at?->format('Y-m-d H:i:s'),
            'has_password' => ! is_null($publicLink->password),
            'is_active' => $publicLink->is_active,
        ]);
    }

    /**
     * Delete a public link.
     */
    public function destroy(Project $project): JsonResponse
    {
        $this->authorize('update', $project);

        $project->publicLink()?->delete();

        return response()->json(['message' => 'Public link deleted successfully.']);
    }
}
