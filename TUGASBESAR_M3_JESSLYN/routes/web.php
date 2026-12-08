
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KosController;
use App\Http\Controllers\AuthController;

// Register
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout']);

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

   // User dan Admin boleh melihat daftar kamar
Route::get('/kos', [KosController::class, 'index'])
    ->name('kos.index');

// Halaman utama diarahkan ke daftar kamar
Route::get('/', function () {
    return redirect()->route('kos.index');
});

    // Khusus Admin
    Route::middleware('admin')->group(function () {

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
});
