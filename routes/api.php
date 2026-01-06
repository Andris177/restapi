<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DirectorController;
use App\Http\Controllers\ActorController;

Route::get('/movies', [MovieController::class, 'index']);

Route::post('/users/login', [UsersController::class, 'login']);

Route::get('categories', [CategoryController::class, 'index']);
Route::get('directors', [DirectorController::class, 'index']);
Route::get('actors', [ActorController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/movies', [MovieController::class, 'store']);
    Route::patch('/movies/{id}', [MovieController::class, 'update']);
    Route::delete('/movies/{id}', [MovieController::class, 'destroy']);

    Route::post('categories', [CategoryController::class, 'store']);
    Route::patch('categories/{id}', [CategoryController::class, 'update']);
    Route::delete('categories/{id}', [CategoryController::class, 'destroy']);

    Route::post('directors', [DirectorController::class, 'store']);
    Route::patch('directors/{id}', [DirectorController::class, 'update']);
    Route::delete('directors/{id}', [DirectorController::class, 'destroy']);

    Route::post('actors', [ActorController::class, 'store']);
    Route::patch('actors/{id}', [ActorController::class, 'update']);
    Route::delete('actors/{id}', [ActorController::class, 'destroy']);

    Route::get('/users', [UsersController::class, 'index']);
});
