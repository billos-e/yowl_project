<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ReportController;



Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/avis', [AvisController::class, 'index']);
Route::get('/avis/{avis}', [AvisController::class, 'show']);
Route::get('/avis/{avis}/vote', [VoteController::class, 'getVotes']);


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/avis', [AvisController::class, 'store']);
    Route::put('/avis/{avis}', [AvisController::class, 'update']);
    Route::delete('/avis/{avis}', [AvisController::class, 'destroy']);
    Route::post('/avis/{avis}/vote', [VoteController::class, 'store']);
    Route::get('/user/{user}', [AvisController::class, 'getAvisByUser']);
    Route::get('/userVote/{user}', [VoteController::class, 'getVoteByUser']);
    Route::get('/allVotes',[VoteController::class, 'getAllVotes'] );



    Route::post('/users/{id}/follow', [FollowController::class, 'follow']);
    Route::delete('/users/{id}/unfollow', [FollowController::class, 'unfollow']);
    Route::get('/is-following/{id}', [FollowController::class, 'isFollowing']);


    Route::get('/users/{id}/followers', [FollowController::class, 'followers']);
    Route::get('/users/{id}/followings', [FollowController::class, 'followings']);

    Route::post('/avis/{avis_id}/report', [ReportController::class, 'report']);


    Route::get('/avis/{avis_id}/has-reported', [ReportController::class, 'hasReported']);


    Route::get('/reports', [ReportController::class, 'index']);

});


Route::prefix('/user')->controller(UserController::class)->name('user.')->group(function() {

    Route::get('/', 'index')->name('fetch');
    Route::get('/{id}/info', 'show')->name('info');
    Route::post('/', 'store')->name('create');

    Route::middleware('auth:sanctum')->group(function () {
        // need to be either admin or authenticated user

        Route::put('/{id}', 'update')->name('update');
        Route::put('/{id}/password', 'change_password')->name('change_password');

        // admin only
        Route::delete('/{id}', 'destroy')->name('delete');
        Route::put('/{id}/toggle_role', 'toggle_role')->name('toggle_role');
    });
});

// email verfication

Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->name('verification.verify');

Route::middleware('auth:sanctum')->group(function () {
});
Route::post('/email/resend', [EmailVerificationController::class, 'resend'])
    ->name('verification.resend');

// reinitialisation mdp
Route::post('/password/forgot', [PasswordResetController::class, 'sendResetLink']);
Route::post('/password/reset', [PasswordResetController::class, 'reset']);
