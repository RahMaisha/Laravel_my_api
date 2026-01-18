<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;

Route::prefix('v1')->group(function () {
    Route::post('/messages', [MessageController::class, 'store']);
    Route::get('/messages', [MessageController::class, 'index']);
});
