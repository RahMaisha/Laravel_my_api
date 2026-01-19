<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;

Route::prefix('v1')->group(function () {
    // public POST (anyone can submit a message)
    Route::post('/messages', [MessageController::class, 'store']);

    // protected GET (requires token)
    Route::middleware('auth:sanctum')->get('/messages', [MessageController::class, 'index']);
});
