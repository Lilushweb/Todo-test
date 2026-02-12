<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TasksController;

Route::get('/tasks', [TasksController::class, 'index']);
Route::get('/tasks/{task}', [TasksController::class, 'getById']);
Route::post('/tasks', [TasksController::class, 'store']);
Route::put('/tasks/{task}', [TasksController::class, 'update']);
Route::delete('/tasks/{task}', [TasksController::class, 'delete']);
