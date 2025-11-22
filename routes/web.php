<?php

use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

// Define your routes for the module
Route::get('/', [UserProfileController::class, 'index']);
Route::get('/users', [UserProfileController::class, 'index'])->name('users.index');
Route::get('/users/{user}', [UserProfileController::class, 'show'])->name('users.show');