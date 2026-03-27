<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\User\UserDashboardController;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
});

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin full-page (entry point)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});

// User full-page (entry point)
Route::prefix('user')->name('user.')->middleware(['auth', 'role.user'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
});

// ===== AJAX Routes =====
Route::prefix('ajax')->middleware('auth')->group(function () {

    // Admin AJAX
    Route::middleware('admin')->group(function () {
        Route::get('/admin/dashboard',        [AdminDashboardController::class, 'ajax']);
        Route::get('/admin/users',            [UserManagementController::class, 'ajaxIndex']);
        Route::post('/admin/users',           [UserManagementController::class, 'ajaxStore']);
        Route::put('/admin/users/{user}',     [UserManagementController::class, 'ajaxUpdate']);
        Route::delete('/admin/users/{user}',  [UserManagementController::class, 'ajaxDestroy']);
        Route::get('/admin/profile',          [AdminProfileController::class, 'ajaxIndex']);
        Route::put('/admin/profile',          [AdminProfileController::class, 'ajaxUpdate']);
    });

    // User AJAX
    Route::get('/user/dashboard',  [UserDashboardController::class, 'ajax']);
    Route::get('/user/profile',    [UserDashboardController::class, 'ajaxProfile']);
    Route::put('/user/profile',    [UserDashboardController::class, 'ajaxUpdateProfile']);
});