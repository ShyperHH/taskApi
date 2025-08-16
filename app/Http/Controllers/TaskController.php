<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    public function index(): \Illuminate\Database\Eloquent\Collection
    {
        return Task::all();
    }

    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string|in:new,in_progress,completed'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }


        $task = Task::create($request->all());

        return response()->json($task, 201);
    }

    public function show(string $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Задача не найдена.'], 404);
        }

        return $task;
    }

    public function update(Request $request, string $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Задача не найдена.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string|in:new,in_progress,completed'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $task->update($request->all());
        return $task;
    }

    public function destroy(string $id): \Illuminate\Http\JsonResponse
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Задача не найдена.'], 404);
        }

        $task->delete();
        return response()->json(['message' => 'Задача удалена.']);
    }
}
