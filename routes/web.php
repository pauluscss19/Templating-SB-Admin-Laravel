<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Route Dashboard
Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

// Route CRUD Users
Route::resource('users', UserController::class);
