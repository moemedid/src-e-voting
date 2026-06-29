<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LiveDashboardController;

Route::get('/live-dashboard', [LiveDashboardController::class, 'index']);
Route::get('/public-stats', [LiveDashboardController::class, 'publicStats']);