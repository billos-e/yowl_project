<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvisController;



Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/avis', [AvisController::class, 'index']);
Route::get('/avis/{avis}', [AvisController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/avis', [AvisController::class, 'store']);
    Route::put('/avis/{avis}', [AvisController::class, 'update']);
    Route::delete('/avis/{avis}', [AvisController::class, 'destroy']);


});


