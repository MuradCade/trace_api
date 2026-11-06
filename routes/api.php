<?php

use App\Http\Controllers\v1\authentication\AuthController;
use App\Http\Controllers\v1\Milestones\MilestoneController;
use App\Http\Controllers\v1\projects\ProjectController;
use App\Http\Controllers\v1\Tasks\TaskController;
use Illuminate\Support\Facades\Route;

Route::post('/v1/register', [AuthController::class, 'register'])->name('register');
Route::post('/v1/login', [AuthController::class, 'login'])->name('login');

Route::prefix('/v1/')->middleware('auth:sanctum')->group(function () {

    Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
    Route::post('/project/create', [ProjectController::class, 'store'])->name('project.store');
    Route::get('/project/{id}/show', [ProjectController::class, 'show'])->name('project.show');
    Route::put('/project/{id}/update', [ProjectController::class, 'update'])->name('project.update');
    Route::delete('/project/{id}/destroy', [ProjectController::class, 'destroy'])->name('project.delete');

    Route::get('/milestone', [MilestoneController::class, 'index'])->name('milestone.index');
    Route::post('/milestone/{project_id}/create', [MilestoneController::class, 'store'])->name('milestone.store');
    Route::get('/milestone/{id}/show', [MilestoneController::class, 'show'])->name('milestone.show');
    Route::put('/milestone/{id}/update', [MilestoneController::class, 'update'])->name('milestone.update');
    Route::delete('/milestone/{id}/destroy', [MilestoneController::class, 'destroy'])->name('milestone.delete');

    Route::get('/task', [TaskController::class, 'index'])->name('task.index');
    Route::post('/task/{milestone_id}/create', [TaskController::class, 'store'])->name('task.store');
    Route::get('/task/{id}/show', [TaskController::class, 'show'])->name('task.show');
    Route::put('/task/{id}/update', [TaskController::class, 'update'])->name('task.update');
    Route::delete('/task/{id}/destroy', [TaskController::class, 'destroy'])->name('task.delete');
});
