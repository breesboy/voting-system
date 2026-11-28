<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CandidateController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoterController;
use App\Http\Controllers\VoteController;

Route::redirect('/', '/candidates');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/password', [AuthController::class, 'showPassword']);
    Route::post('/password', [AuthController::class, 'changePassword']);
    Route::post('/candidates/{candidate}/vote', [VoteController::class, 'store']);
    Route::get('/results', [VoteController::class, 'results']);

    Route::get('/candidates', [CandidateController::class, 'index']);

    Route::middleware(IsAdmin::class)->group(function () {
        Route::resource('candidates', CandidateController::class)->except(['index', 'show']);
        Route::resource('voters', VoterController::class)->only(['index', 'edit', 'update', 'destroy']);
    });
});
