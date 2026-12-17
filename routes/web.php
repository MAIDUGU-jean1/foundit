<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', [FrontendController::class, 'landing'])->name('landing');

// Authentication Pages
Route::get('/login', [FrontendController::class, 'login'])->name('login');
Route::get('/register', [FrontendController::class, 'register'])->name('register');
Route::get('/forgot-password', [FrontendController::class, 'forgotPassword'])->name('password.request');
Route::get('/reset-password', [FrontendController::class, 'resetPassword'])->name('password.reset');
Route::get('/verify-email', [FrontendController::class, 'verifyEmail'])->name('verification.notice');

// User Portal Routes
Route::get('/dashboard', [FrontendController::class, 'userDashboard'])->name('user.dashboard');
Route::get('/items', [FrontendController::class, 'browseItems'])->name('items.index');
Route::get('/items/{id}', [FrontendController::class, 'itemDetail'])->whereNumber('id')->name('items.show');
Route::get('/report/lost', [FrontendController::class, 'reportLost'])->name('report.lost');
Route::get('/report/found', [FrontendController::class, 'reportFound'])->name('report.found');
Route::get('/claims', [FrontendController::class, 'userClaims'])->name('user.claims');
Route::get('/my-reports', [FrontendController::class, 'myReports'])->name('user.reports');
Route::get('/notifications', [FrontendController::class, 'userNotifications'])->name('user.notifications');
Route::get('/profile', [FrontendController::class, 'userProfile'])->name('user.profile');

// Admin Portal Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [FrontendController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/items', [FrontendController::class, 'adminItems'])->name('items');
    Route::get('/claims', [FrontendController::class, 'adminClaims'])->name('claims');
    Route::get('/recoveries', [FrontendController::class, 'adminRecoveries'])->name('recoveries');
    Route::get('/users', [FrontendController::class, 'adminUsers'])->name('users');
    Route::get('/categories', [FrontendController::class, 'adminCategories'])->name('categories');
    Route::get('/locations', [FrontendController::class, 'adminLocations'])->name('locations');
    Route::get('/notifications', [FrontendController::class, 'adminNotifications'])->name('notifications');
    Route::get('/profile', [FrontendController::class, 'adminProfile'])->name('profile');
});
