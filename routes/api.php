<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\AdminController;

// ==================== Public Routes (No Auth) ====================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ==================== Protected Routes (Auth Required) ====================
Route::middleware('auth:sanctum')->group(function () {


    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('tasks', TaskController::class);
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus']);
    Route::get('/my-tasks', [TaskController::class, 'myTasks']);
    Route::middleware('admin')->group(function () {
        Route::get('/admin/users', [AdminController::class, 'getAllUsers']);
        Route::get('/admin/overdue-tasks', [AdminController::class, 'getOverdueTasks']);
        Route::patch('/admin/tasks/{task}/close-overdue', [AdminController::class, 'closeOverdueTask']);
        Route::post('/admin/tasks/{task}/assign', [AdminController::class, 'assignTask']);

        Route::patch('/admin/tasks/{task}/close-overdue', [AdminController::class, 'closeOverdueTask']);
        Route::get('/admin/overdue-tasks', [AdminController::class, 'getOverdueTasks']);
        Route::post('/admin/tasks/{task}/assign', [AdminController::class, 'assignTask']);
        Route::get('/admin/users', [AdminController::class, 'getAllUsers']);
    });
});
