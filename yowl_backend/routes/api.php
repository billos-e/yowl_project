<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', [UserController::class, 'index'])->name('user.fetch');
Route::post('/user', [UserController::class, 'store'])->name('user.create');

Route::middleware('auth:sanctum')->group(function () {
    // need to be either admin or authenticated user

    Route::put('/user/{user}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('user.delete');
});
