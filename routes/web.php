<?php

use App\Http\Controllers\SensorController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [SensorController::class, 'dashboard'])->name('dashboard');

// Redirect root ke dashboard
Route::redirect('/', '/dashboard');
