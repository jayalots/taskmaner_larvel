<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

class TaskService
{
    public function getAllTasks(): Collection
    {
        return Task::with('project', 'assignee', 'creator')->latest()->get();
    }

    public function getTaskById(int $id): ?Task
    {
        return Task::with('project', 'assignee')->findOrFail($id);
    }

    public function getUserTasks(int $userId): Collection
    {
        return Task::where('assigned_to', $userId)
            ->with('project')
            ->latest()
            ->get();
    }

    public function createTask(array $data): Task
    {
        return Task::create($data);
    }

    public function updateTask(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    public function updateStatus(Task $task, string $status): Task
    {
        $task->update(['status' => $status]);
        return $task;
    }

    public function deleteTask(Task $task): bool
    {
        return $task->delete();
    }
}