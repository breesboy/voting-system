<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CandidateController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoterController;
use App\Http\Controllers\VoteController;
use App\Http\Middleware\VotingLock;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\ResultController;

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
    Route::get('/results', [ResultController::class, 'current']);
    Route::get('/elections', [ResultController::class, 'index']);
    Route::get('/elections/{election}', [ResultController::class, 'show']);
    Route::get('/candidates', [CandidateController::class, 'index']);

    Route::middleware(IsAdmin::class)->group(function () {
        Route::post('/election/start', [ElectionController::class, 'start']);
        Route::post('/election/end', [ElectionController::class, 'end']);
        Route::post('/election/reset', [ElectionController::class, 'reset']);
        Route::resource('candidates', CandidateController::class)->except(['index', 'show'])->middleware(VotingLock::class);
        Route::get('/voters', [VoterController::class, 'index']);
        Route::resource('voters', VoterController::class)->only(['edit', 'update', 'destroy'])->middleware(VotingLock::class);
    });
});
