<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScreeningController;

Route::get('/', [ScreeningController::class, 'index']);
Route::post('/screen', [ScreeningController::class, 'screen']);
