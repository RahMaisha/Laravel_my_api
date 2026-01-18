<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;

// Home page now shows all messages
Route::get('/', [MessageController::class, 'view']);

// Optional: /messages route (can keep or remove)
Route::get('/messages', [MessageController::class, 'view']);
