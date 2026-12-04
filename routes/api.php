<?php

use App\Http\Controllers\Api\TelemetryController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [TelemetryController::class, 'register']);
Route::get('/stages', [TelemetryController::class, 'indexStages']);
Route::post('/telemetry', [TelemetryController::class, 'store']);
Route::post('/reset-progress', [TelemetryController::class, 'resetProgress']);
Route::get('/players/{username}/progress', [TelemetryController::class, 'getProgress']);
Route::get('/leaderboard', [TelemetryController::class, 'leaderboard']);