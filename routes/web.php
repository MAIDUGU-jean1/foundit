<?php

use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public Landing & Public Item Directory
Route::get('/', [FrontendController::class, 'landing'])->name('landing');
Route::get('/items', [FrontendController::class, 'browseItems'])->name('items.index');
Route::get('/items/{id}', [FrontendController::class, 'itemDetail'])->whereNumber('id')->name('items.show');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token?}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    // Dedicated Administrator Login
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.attempt');
});

// Shared Authenticated Actions
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/verify-email', [AuthController::class, 'showVerifyEmail'])->name('verification.notice');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerification'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Authenticated User Portal Routes
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', [FrontendController::class, 'userDashboard'])->name('user.dashboard');
    Route::get('/report/lost', [FrontendController::class, 'reportLost'])->name('report.lost');
    Route::get('/report/found', [FrontendController::class, 'reportFound'])->name('report.found');
    Route::get('/claims', [FrontendController::class, 'userClaims'])->name('user.claims');
    Route::get('/my-reports', [FrontendController::class, 'myReports'])->name('user.reports');
    Route::get('/notifications', [FrontendController::class, 'userNotifications'])->name('user.notifications');
    Route::get('/profile', [FrontendController::class, 'userProfile'])->name('user.profile');
});

// Authenticated Administrator Portal Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [FrontendController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/items', [FrontendController::class, 'adminItems'])->name('items');
    Route::get('/claims', [FrontendController::class, 'adminClaims'])->name('claims');
    Route::get('/recoveries', [FrontendController::class, 'adminRecoveries'])->name('recoveries');

    // Database-backed User Management + Search
    Route::get('/users', [UserManagementController::class, 'index'])->name('users');
    Route::patch('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');

    Route::get('/categories', [FrontendController::class, 'adminCategories'])->name('categories');
    Route::get('/locations', [FrontendController::class, 'adminLocations'])->name('locations');
    Route::get('/notifications', [FrontendController::class, 'adminNotifications'])->name('notifications');
    Route::get('/profile', [FrontendController::class, 'adminProfile'])->name('profile');
});
