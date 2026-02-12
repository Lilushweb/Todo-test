<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaginationRequest;
use App\Http\Requests\Task\CreateTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Database\Eloquent\ModelNotFoundException;
class TasksController extends Controller
{
    public function index(PaginationRequest $request)
    {
        $paginate = $request->validated();
        $tasks = Task::paginate(
            $paginate['per_page'],
            ['*'],
            'page',
            $paginate['page']
        );
        return response()->json($tasks);
    }

    public function store(CreateTaskRequest $request)
    {
        $validatedData = $request->validated();

        $task = Task::create($validatedData);
        return response()->json($task, 201);
    }

    public function getById(Task $task)
    {
        return response()->json($task);
    }
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $validatedData = $request->validated();

        $task->update($validatedData);
        return response()->json($task);
    }
    public function delete(Task $task)
    {
        $task->delete();
        return response()->json(['message' => 'Task deleted successfully'], 204);
    }
}

