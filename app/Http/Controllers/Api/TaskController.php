<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Requests\Task\UpdateStatusRequest;
use App\Services\TaskService;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index()
    {
        $tasks = $this->taskService->getAllTasks();
        
        return response()->json([
            'success' => true,
            'data' => $tasks,
        ]);
    }

    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $data['status'] = 'pending';
        
        $task = $this->taskService->createTask($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Task created successfully',
            'data' => $task,
        ], 201);
    }

    public function show(Task $task)
    {
        $task->load('project', 'assignee', 'creator');
        
        return response()->json([
            'success' => true,
            'data' => $task,
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task = $this->taskService->updateTask($task, $request->validated());
        
        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully',
            'data' => $task,
        ]);
    }

    public function destroy(Task $task)
    {
        $this->taskService->deleteTask($task);
        
        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully',
        ]);
    }

    public function updateStatus(UpdateStatusRequest $request, Task $task)
    {
        $task = $this->taskService->updateStatus($task, $request->status);
        
        return response()->json([
            'success' => true,
            'message' => 'Task status updated successfully',
            'data' => $task,
        ]);
    }

    public function myTasks(Request $request)
    {
        $tasks = $this->taskService->getUserTasks($request->user()->id);
        
        return response()->json([
            'success' => true,
            'data' => $tasks,
        ]);
    }
}