<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function getAllUsers()
    {
        $users = User::select('id', 'name', 'email', 'role')->get();
        
        return response()->json([
            'success' => true,
            'data' => $users,
        ]);
    }


    public function getOverdueTasks()
    {
        $tasks = Task::where('status', 'overdue')
            ->with('project', 'assignee')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $tasks,
        ]);
    }


    public function closeOverdueTask(Task $task)
    {
        if ($task->status !== 'overdue') {
            return response()->json([
                'success' => false,
                'message' => 'Task is not overdue',
            ], 400);
        }
        
        $task->update(['status' => 'done']);
        
        return response()->json([
            'success' => true,
            'message' => 'Overdue task closed successfully',
            'data' => $task,
        ]);
    }


    public function assignTask(Request $request, Task $task)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);
        
        $task->update(['assigned_to' => $request->assigned_to]);
        
        return response()->json([
            'success' => true,
            'message' => 'Task assigned successfully',
            'data' => $task,
        ]);
    }
}