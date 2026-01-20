<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ApiKeyController;

// Root route: redirect to log in or messages if already authenticated
Route::get('/', function () {
    return Auth::check() ? redirect('/messages') : redirect('/login');
});
use App\Http\Controllers\Auth\RegisterController;

Route::get('/register', [RegisterController::class, 'showRegisterForm'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->middleware('guest');

// Login routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protect messages page with auth middleware
Route::middleware('auth')->group(function () {
    Route::get('/messages', [MessageController::class, 'view']);
});


Route::middleware('auth')->group(function () {
    Route::post('/api-keys', [ApiKeyController::class, 'store']);
});

// Test mail route (optional)
Route::get('/test-mail', function () {
    $message = new \App\Models\Message([
        'name' => 'Test',
        'phone' => '0000000',
        'email' => 'test@example.com',
        'message' => 'Hello'
    ]);

    \Illuminate\Support\Facades\Mail::to('maisharahman0101@gmail.com')
        ->send(new \App\Mail\MessageReceivedMail($message));

    return 'Mail Sent!';
});
