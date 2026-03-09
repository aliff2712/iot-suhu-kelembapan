<?php

use App\Http\Controllers\SensorController;
use Illuminate\Support\Facades\Route;

// Endpoint penerima data dari NodeMCU
Route::post('/sensor/suhu', [SensorController::class, 'store']);

// Endpoint AJAX untuk dashboard
Route::get('/sensor/latest',    [SensorController::class, 'latest']);
Route::get('/sensor/chart',     [SensorController::class, 'chartData']);
