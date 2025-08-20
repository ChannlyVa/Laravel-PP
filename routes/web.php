<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', fn() => view('auths.login'))->name('login-form');
Route::get('/login', [AuthController::class, 'loginForm'])->name('login-form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register-form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

// Logged-in users
Route::middleware('auth.checker')->group(function () {

    // Logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Categories
    Route::resource('/category', CategoryController::class);

    // Articles
    Route::resource('/article', ArticleController::class);

    // Roles
    Route::resource('/role', RoleController::class);

    // Users
    Route::resource('/user', UserController::class);

    // Permissions
    // Route::resource('/permission', PermissionController::class);

    // User profile
    Route::get('/profile', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');

    // Dashboard (admin permission)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('auth.checker:view_dashboard');
});
