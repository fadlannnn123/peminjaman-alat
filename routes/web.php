<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlatController;
use App\Models\Alat;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// =====================
// HALAMAN AWAL
// =====================
Route::get('/', function () {
    return redirect()->route('login');
});

// =====================
// ROUTE BUTUH LOGIN
// =====================
Route::middleware('auth')->group(function () {

    // =====================
    // DASHBOARD ADMIN
    // =====================
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalAlat'       => Alat::count(),
            'sedangDipinjam'  => 0, // nanti diisi dari tabel peminjaman
            'dikembalikan'    => 0,
        ]);
    })->name('dashboard');

    // =====================
    // DATA ALAT (CRUD ADMIN)
    // =====================
    Route::get('/alat', [AlatController::class, 'index'])
        ->name('alat.index');

    Route::post('/alat', [AlatController::class, 'store'])
        ->name('alat.store');

    Route::get('/alat/{alat}/edit', [AlatController::class, 'edit'])
        ->name('alat.edit');

    Route::put('/alat/{alat}', [AlatController::class, 'update'])
        ->name('alat.update');

    Route::delete('/alat/{alat}', [AlatController::class, 'destroy'])
        ->name('alat.destroy');

    // =====================
    // PROFILE USER (BREEZE)
    // =====================
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// =====================
// AUTH ROUTES
// =====================
require __DIR__.'/auth.php';

// =====================
// FALLBACK
// =====================
Route::fallback(function () {
    return redirect()->route('login');
});
