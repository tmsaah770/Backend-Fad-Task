<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    /**
     * Get list of all tasks.
     * GET /tasks or GET /api/tasks
     */
    public function index(Request $request)
    {
        $query = Task::query();

        // Optional status filter if provided in query string (e.g. ?status=pending)
        if ($request->has('status') && in_array($request->status, ['pending', 'in_progress', 'completed'])) {
            $query->where('status', $request->status);
        }

        $tasks = $query->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Tasks retrieved successfully',
            'count'   => $tasks->count(),
            'data'    => $tasks
        ], 200);
    }

    /**
     * Create a new task.
     * POST /tasks or POST /api/tasks
     */
    public function store(Request $request)
    {
        // Payload validation
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:pending,in_progress,completed',
        ], [
            'title.required' => 'The task title is required.',
            'title.max'      => 'The task title cannot exceed 255 characters.',
            'status.in'      => 'The status must be one of: pending, in_progress, completed.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors'  => $validator->errors()
            ], 422);
        }

        $task = Task::create([
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => $request->status ?? 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully',
            'data'    => $task
        ], 201);
    }
}
