<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ModuleController;


Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
Route::get('/modules', [ModuleController::class, 'index']);
});

Route::post('/modules/{id}/activate', [ModuleController::class, 'activate']);





