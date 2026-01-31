<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
//use Illuminate\Validation\ValidationException;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()//: JsonResponse
    {
        return TaskResource::collection(Task::paginate(10));
    }

   
    public function store(StoreTaskRequest $request)
    {
        $task = Task::create($request->validated());
        return (new TaskResource($task))->response()->setStatusCode(201); // Статус с 200 до канонов REST - 201
    }

    public function show(Task $task)//: JsonResponse
    {
        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        return new TaskResource($task);
        // или return TaskResource::make($task);
    }

    public function destroy(Task $task)
    {
        $task->delete();           // теперь и далее - soft delete
        return response()->noContent();  // 204
    }
    
}
