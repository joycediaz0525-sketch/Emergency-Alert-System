<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/alerts');

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:8,1')
        ->name('login.attempt');
});

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard redirect
    Route::redirect('/dashboard', '/alerts')
        ->name('dashboard');

    // Alerts list
    Route::get('/alerts', [AlertController::class, 'index'])
        ->name('alerts.index');

    // Authorized Sender only
    Route::middleware('role:authorized_sender')->group(function () {

        // Create Alert
        Route::get('/alerts/create', [AlertController::class, 'create'])
            ->name('alerts.create');

        Route::post('/alerts', [AlertController::class, 'store'])
            ->name('alerts.store');

        // Edit Alert
        Route::get('/alerts/{alert}/edit', [AlertController::class, 'edit'])
            ->name('alerts.edit');

        Route::put('/alerts/{alert}', [AlertController::class, 'update'])
            ->name('alerts.update');

        // Review Alert
        Route::patch('/alerts/{alert}/review', [AlertController::class, 'review'])
            ->name('alerts.review');

        // Publish Alert
        Route::patch('/alerts/{alert}/publish', [AlertController::class, 'publish'])
            ->name('alerts.publish');

        // Cancel Alert
        Route::patch('/alerts/{alert}/cancel', [AlertController::class, 'cancel'])
            ->name('alerts.cancel');

        // Delete Alert
        Route::delete('/alerts/{alert}', [AlertController::class, 'destroy'])
            ->name('alerts.destroy');
    });

    // Recipient acknowledgment
    Route::post('/alerts/{alert}/acknowledge', [AlertController::class, 'acknowledge'])
        ->middleware('role:recipient')
        ->name('alerts.acknowledge');

    // Alert details
    Route::get('/alerts/{alert}', [AlertController::class, 'show'])
        ->name('alerts.show');
});
