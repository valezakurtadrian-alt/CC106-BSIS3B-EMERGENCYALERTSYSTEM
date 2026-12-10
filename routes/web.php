<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RecipientAlertController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:sender')->prefix('sender')->name('sender.')->group(function () {
        Route::resource('alerts', AlertController::class);
        Route::patch('alerts/{alert}/transition', [AlertController::class, 'transition'])->name('alerts.transition');
        Route::resource('users', UserManagementController::class)->except(['show']);
    });

    Route::middleware('role:recipient')->prefix('recipient')->name('recipient.')->group(function () {
        Route::get('alerts', [RecipientAlertController::class, 'index'])->name('alerts.index');
        Route::post('alerts/{alert}/acknowledge', [RecipientAlertController::class, 'acknowledge'])->name('alerts.acknowledge');
    });
});