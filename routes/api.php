<?php

use App\Http\Controllers\LeagueController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ScoreboardController;
use Illuminate\Support\Facades\Route;

// Public scoreboard routes
Route::get('/scoreboard', [ScoreboardController::class, 'current']);
Route::get('/scoreboard/{id}', [ScoreboardController::class, 'show']);

// League routes
Route::prefix('leagues')->group(function () {
    Route::get('/', [LeagueController::class, 'index']);
    Route::post('/', [LeagueController::class, 'store']);
    Route::get('/{id}', [LeagueController::class, 'show']);
    Route::put('/{id}', [LeagueController::class, 'update']);
    Route::delete('/{id}', [LeagueController::class, 'destroy']);
    Route::post('/{id}/start', [LeagueController::class, 'start']);
    Route::post('/{id}/end', [LeagueController::class, 'end']);
    Route::post('/{id}/reset', [LeagueController::class, 'reset']);
    Route::post('/{id}/register-teams', [LeagueController::class, 'registerTeams']);
});

// Team routes
Route::prefix('teams')->group(function () {
    Route::get('/', [TeamController::class, 'index']);
    Route::post('/', [TeamController::class, 'store']);
    Route::get('/{id}', [TeamController::class, 'show']);
    Route::put('/{id}', [TeamController::class, 'update']);
    Route::delete('/{id}', [TeamController::class, 'destroy']);
    Route::post('/{id}/change-field-side', [TeamController::class, 'changeFieldSide']);
    Route::put('/{id}/score', [TeamController::class, 'updateScore']);
});

// Player routes
Route::prefix('players')->group(function () {
    Route::get('/', [PlayerController::class, 'index']);
    Route::post('/', [PlayerController::class, 'store']);
    Route::get('/{id}', [PlayerController::class, 'show']);
    Route::put('/{id}', [PlayerController::class, 'update']);
    Route::delete('/{id}', [PlayerController::class, 'destroy']);
    Route::post('/{id}/goal', [PlayerController::class, 'addGoal']);
    Route::post('/{id}/foul', [PlayerController::class, 'addFoul']);
});

// Event routes
Route::prefix('events')->group(function () {
    Route::get('/', [EventController::class, 'index']);
    Route::post('/', [EventController::class, 'store']);
    Route::get('/{id}', [EventController::class, 'show']);
    Route::delete('/{id}', [EventController::class, 'destroy']);
});
