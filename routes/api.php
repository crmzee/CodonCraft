<?php

use App\Http\Controllers\Api\TelemetryController;
use Illuminate\Support\Facades\Route;

Route::get('/stages', [TelemetryController::class, 'indexStages']);
Route::post('/telemetry', [TelemetryController::class, 'store']);
// Route::post('/verify-stage-code', [TelemetryController::class, 'verifyCode']);
Route::get('/students/{student_id}/progress', [TelemetryController::class, 'getProgress']);