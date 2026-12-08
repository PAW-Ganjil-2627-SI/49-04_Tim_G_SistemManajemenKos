<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HousekeeperController;
use App\Http\Controllers\PenghuniController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // ===== Modul A: Master Kamar (Je) =====
    // Tambahkan route Master Kamar di bagian ini.

    // ===== Modul B: Data Penghuni (Jdm) =====
    // Tambahkan route Data Penghuni di bagian ini.
    Route::resource('penghuni', PenghuniController::class)
        ->except('destroy')
        ->middleware('role:admin,penghuni');
    Route::delete('penghuni/{penghuni}', [PenghuniController::class, 'destroy'])
        ->name('penghuni.destroy')
        ->middleware('role:admin');

    // ===== Modul C: Housekeeper (Iq) =====
    // Tambahkan route Housekeeper di bagian ini.
    Route::resource('housekeepers', HousekeeperController::class);

    // ===== Modul D: Inventaris Aset (Sas) =====
    Route::get('/', [AssetController::class, 'index'])
        ->middleware('role:admin,housekeeper,penghuni')
        ->name('assets.index');
    Route::resource('assets', AssetController::class)
        ->except('index')
        ->middleware('role:admin');
});