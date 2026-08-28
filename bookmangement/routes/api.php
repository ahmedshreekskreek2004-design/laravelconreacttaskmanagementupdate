<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Models\Task;


Route::post('/tasks', [TaskController::class, 'store']);
Route::delete('/tasks', [TaskController::class, 'destroy']);
Route::put('/tasks', [TaskController::class, 'update']);
