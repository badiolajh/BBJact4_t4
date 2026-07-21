<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\AuthController;
use App\Http\Controllers\Api\studentController;

Route::post('/register',[AuthController::class,'register']);
Route::post('/login', [AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function()
{

    Route::get('/logout',[AuthController::class,'logout']);

    Route::get('/students',[studentController::class, 'index']);
    Route::get('/students/{student}', [studentController::class, 'show']);

    Route::post('/students',[studentController::class, 'store']);

    Route::put('/students/{student}', [studentController::class, 'update']);

    Route::patch('/students/{student}', [studentController::class, 'updatePartial']);

    Route::delete('/students/{student}', [studentController::class, 'destroy']);
});
