<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('/user')->controller(UserController::class)->name('user.')->group(function() {

    Route::get('/', 'index')->name('fetch');
    Route::post('/', 'store')->name('create');

    Route::middleware('auth:sanctum')->group(function () {
        // need to be either admin or authenticated user

        Route::put('/{user}', 'update')->name('update');
        Route::delete('/{user}', 'destroy')->name('delete');
    });
});
