<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // GET: /api/tasks — ambil semua tugas
    public function index()
    {
        return response()->json(
            Task::orderBy('created_at', 'desc')->get()
        );
    }

    // GET: /api/tasks/{task} — ambil detail satu tugas
    public function show(Task $task)
    {
        return response()->json($task);
    }

    // POST: /api/tasks — tambah tugas
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date',
        ]);

        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'is_completed' => false,
        ]);

        return response()->json($task, 201);
    }

    // PUT / PATCH: /api/tasks/{task} — update tugas
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date',
            'is_completed' => 'boolean',
        ]);

        $task->update($request->only([
            'title',
            'description',
            'deadline',
            'is_completed',
        ]));

        return response()->json($task);
    }

    // DELETE: /api/tasks/{task}
    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(null, 204);
    }
}
