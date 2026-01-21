<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create sample projects
        $project1 = Project::factory()->create([
            'name' => 'Website Redesign',
            'client_name' => 'Acme Corp',
            'description' => 'Complete redesign of the company website with modern UI/UX',
            'status' => 'in_progress',
            'owner_id' => $user->id,
        ]);

        $project2 = Project::factory()->create([
            'name' => 'Mobile App Development',
            'client_name' => 'TechStart Inc',
            'description' => 'Native mobile application for iOS and Android',
            'status' => 'planning',
            'owner_id' => $user->id,
        ]);

        // Create tasks for project 1
        Task::factory()->count(5)->create([
            'project_id' => $project1->id,
            'assignee_id' => $user->id,
        ]);

        // Create tasks for project 2
        Task::factory()->count(3)->create([
            'project_id' => $project2->id,
        ]);
    }
}
