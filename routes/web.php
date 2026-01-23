<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckAuth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

Route::middleware([CheckAuth::class])->group(function () {
    Route::get('/', function () {
        return redirect()->route('users.index');
    });
    Route::resource('users', UserController::class);
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::post('/register', [AuthController::class, 'register']);
Route::resource('users', UserController::class);