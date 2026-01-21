<?php

use App\Http\Controllers\InlineTaskUpdateController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PublicLinkController;
use App\Http\Controllers\PublicProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskReorderController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('projects', ProjectController::class);
    Route::resource('tasks', TaskController::class)->except(['index', 'create', 'edit']);
    Route::get('projects/{project}/tasks', [TaskController::class, 'index'])->name('projects.tasks.index');
    Route::patch('tasks/{task}/inline', InlineTaskUpdateController::class)->name('tasks.inline.update');
    Route::post('tasks/reorder', TaskReorderController::class)->name('tasks.reorder');

    // Public link management
    Route::post('projects/{project}/public-link', [PublicLinkController::class, 'store'])->name('projects.public-link.store');
    Route::patch('projects/{project}/public-link', [PublicLinkController::class, 'update'])->name('projects.public-link.update');
    Route::delete('projects/{project}/public-link', [PublicLinkController::class, 'destroy'])->name('projects.public-link.destroy');
});

// Public routes
Route::get('/p/{token}', PublicProjectController::class)->name('public.project');

require __DIR__.'/settings.php';
