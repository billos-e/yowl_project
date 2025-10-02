<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('/user')->controller(UserController::class)->name('user.')->group(function() {

    Route::get('/', 'index')->name('fetch');
    Route::post('/', 'store')->name('create');

    // Route::middleware('auth:sanctum')->group(function () {
        // need to be either admin or authenticated user

        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('delete');
        Route::put('/{id}/password', 'change_password')->name('change_password');

        // admin only
        Route::put('/{id}/toggle_role', 'toggle_role')->name('toggle_role');
    // });
});
