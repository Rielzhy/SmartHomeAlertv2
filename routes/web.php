<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\EmergencyContactController;
use App\Http\Controllers\KontakController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::post('/kontak', [KontakController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('kontak.store');

Route::middleware('guest')->group(function () {
    Route::view('/daftar', 'auth.register')->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::view('/masuk', 'auth.login')->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::view('/verifikasi-email', 'auth.verify')->name('verification.notice');
    Route::get('/verifikasi-email/{id}/{hash}', [AuthController::class, 'verify'])
        ->middleware('signed')->name('verification.verify');
    Route::post('/verifikasi-email', [AuthController::class, 'resend'])
        ->middleware('throttle:3,1')->name('verification.send');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');
    Route::get('/pemantauan', [DashboardController::class, 'monitoring'])->name('monitoring');
    Route::get('/peringatan', [DashboardController::class, 'alerts'])->name('alerts');
    Route::get('/riwayat', [DashboardController::class, 'history'])->name('history');
    Route::patch('/peringatan/{alert}', [DashboardController::class, 'resolve'])->whereNumber('alert')->name('alerts.resolve');
    Route::view('/pengaturan', 'settings')->name('settings');

    Route::get('/kontak-darurat', [EmergencyContactController::class, 'index'])->name('contacts.index');
    Route::post('/kontak-darurat', [EmergencyContactController::class, 'store'])->name('contacts.store');
    Route::delete('/kontak-darurat/{contact}', [EmergencyContactController::class, 'destroy'])->whereNumber('contact')->name('contacts.destroy');

    Route::get('/alat', [DeviceController::class, 'index'])->name('devices.index');
    Route::post('/alat', [DeviceController::class, 'store'])->name('devices.store');
    Route::put('/alat/{device}', [DeviceController::class, 'update'])->whereNumber('device')->name('devices.update');
    Route::post('/alat/{device}/token', [DeviceController::class, 'token'])->whereNumber('device')->name('devices.token');
    Route::delete('/alat/{device}', [DeviceController::class, 'destroy'])->whereNumber('device')->name('devices.destroy');
    Route::put('/telegram', [DeviceController::class, 'telegram'])->name('telegram.update');
});
