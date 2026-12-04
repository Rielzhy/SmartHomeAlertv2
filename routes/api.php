<?php

use App\Http\Controllers\ReadingController;
use Illuminate\Support\Facades\Route;

Route::post('/readings', [ReadingController::class, 'store'])->middleware('throttle:device');
