<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use function Laravel\Prompts\task;

class TaskController extends Controller {
    public function index (Request $request) {
        $tasks = $request -> user() -> tasks;
            return response()->json([
            "tasks" => $tasks
        ], 200);
    }
    public function store (Request $request) {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'due_date' => 'nullable|date',
        ]);
        $task = $request -> user() -> tasks() -> create($data);
        return response () -> json(['task' => $task], 201);
    }
    public function show (Request $request, $id) {
        $task = $request->user()->tasks()->findOrFail($id);
        return response() -> json(["data" => $task], 200);
    }
    public function update (Request $request, $id) {
        $task = $request -> user() -> tasks() -> findOrFail($id);
        $data = $request -> validate([
            'title' => 'sometimes|string',
            'description' => 'sometimes|nullable|string',
            'status' => 'sometimes|in:pending,in_progress,completed',
            'due_date' => 'sometimes|nullable|date',
        ]);
        $task -> update($data);
        return response() -> json(["data" => $task], 200);
    }
    public function destroy(Request $request, $id) {
        $task = $request -> user() -> tasks() -> findOrFail($id);
        $task -> delete();
        return response() -> json(['message' => "task delete"], 200);
    }
}
