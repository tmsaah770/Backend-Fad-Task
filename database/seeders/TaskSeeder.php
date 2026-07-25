<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test user for POST /login
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('password123'),
            ]
        );

        // Create sample tasks for GET /tasks
        Task::firstOrCreate(
            ['title' => 'Design API Endpoints'],
            [
                'description' => 'Draft and specify GET /tasks, POST /tasks, and POST /login endpoints.',
                'status'      => 'completed',
            ]
        );

        Task::firstOrCreate(
            ['title' => 'Build Laravel Backend'],
            [
                'description' => 'Implement AuthController, TaskController, and MySQL database connection.',
                'status'      => 'in_progress',
            ]
        );

        Task::firstOrCreate(
            ['title' => 'Test API with Postman'],
            [
                'description' => 'Import postman_collection.json and verify all API endpoints return valid JSON.',
                'status'      => 'pending',
            ]
        );
    }
}
