<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HousekeeperController;
use App\Http\Controllers\PenghuniController;
use App\Models\Asset;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KosController;

Route::get('/api/assets', function () {
    return Asset::query()
        ->orderBy('id')
        ->get(['id', 'name', 'category', 'quantity', 'asset_condition', 'status']);
})->name('api.assets.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
   // ===== Modul A: Master Kamar (Je) =====
Route::get('/kos', [KosController::class, 'index'])
    ->name('kos.index');

Route::middleware('role:admin')->group(function () {
    Route::get('/kos/create', [KosController::class, 'create'])
        ->name('kos.create');
    Route::post('/kos', [KosController::class, 'store'])
        ->name('kos.store');
    Route::get('/kos/{id}/edit', [KosController::class, 'edit'])
        ->name('kos.edit');
    Route::put('/kos/{id}', [KosController::class, 'update'])
        ->name('kos.update');
    Route::delete('/kos/{id}', [KosController::class, 'destroy'])
        ->name('kos.destroy');
});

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