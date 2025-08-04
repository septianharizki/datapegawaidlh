<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UnitKerjaController;
use App\Http\Controllers\PnsController;
use App\Http\Controllers\PppkController;
use App\Http\Controllers\PtkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PenjagaanController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile/change-password', [ProfileController::class, 'showChangePasswordForm'])->name('profile.change-password');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword']);

    Route::middleware('role:Super Admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('unit-kerja', UnitKerjaController::class);
    });

    Route::middleware('role:Admin Dinas')->group(function () {
        Route::resource('pns', PnsController::class);
        Route::resource('pppk', PppkController::class);
        Route::resource('ptk', PtkController::class);

        // Rute untuk Sistem Penjagaan
        Route::prefix('penjagaan')->name('penjagaan.')->group(function () {
            Route::get('/pangkat', [PenjagaanController::class, 'pangkat'])->name('pangkat');
            Route::get('/gaji', [PenjagaanController::class, 'gaji'])->name('gaji');
            Route::get('/pensiun', [PenjagaanController::class, 'pensiun'])->name('pensiun');
            Route::get('/kontrak-pppk', [PenjagaanController::class, 'kontrakPppk'])->name('kontrak.pppk');
            Route::get('/kontrak-ptk', [PenjagaanController::class, 'kontrakPtk'])->name('kontrak.ptk');
        });
    });
});
