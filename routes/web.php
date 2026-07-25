<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| Web & API Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return response()->json([
        'message' => 'Backend Fad Task API is running successfully!',
        'version' => '1.0.0',
        'endpoints' => [
            'POST /login'  => 'User Authentication',
            'GET /tasks'   => 'Get all tasks',
            'POST /tasks'  => 'Create a new task',
        ]
    ]);
});

// Authentication Endpoint
Route::post('/login', [AuthController::class, 'login']);
Route::post('/api/login', [AuthController::class, 'login']);

// Tasks Endpoints
Route::get('/tasks', [TaskController::class, 'index']);
Route::get('/api/tasks', [TaskController::class, 'index']);

Route::post('/tasks', [TaskController::class, 'store']);
Route::post('/api/tasks', [TaskController::class, 'store']);
