<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;

/* ADMIN & PETUGAS */
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;

/* USER */
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\BukuController as UserBukuController;
use App\Http\Controllers\User\PeminjamanController as UserPeminjamanController;
use App\Http\Controllers\User\FavoritController as UserFavoritController;

/* ADMIN */
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\ProfilController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::resource('petugas', PetugasController::class)
            ->except(['show'])
            ->names('admin.petugas');

        Route::resource('pengguna', PenggunaController::class)
            ->except(['show'])
            ->names('pengguna');
    });

/*
|--------------------------------------------------------------------------
| ADMIN + PETUGAS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {

    Route::resource('buku', BukuController::class)->except(['show']);
    Route::resource('peminjaman', PeminjamanController::class)->except(['show']);

    Route::get('/pengembalian', [PengembalianController::class, 'index'])
        ->name('pengembalian.index');

    Route::put('/pengembalian/{peminjaman}', [PengembalianController::class, 'update'])
        ->name('pengembalian.update');

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');
});

/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->group(function () {

        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])
            ->name('petugas.dashboard');
    });

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.') // 🔥 PENTING
    ->group(function () {

        // =========================
        // DASHBOARD
        // =========================
        Route::get('/dashboard', [UserDashboardController::class, 'index'])
            ->name('dashboard');

        // =========================
        // BUKU
        // =========================
        Route::get('/buku', [UserBukuController::class, 'index'])
            ->name('buku.index');

        Route::get('/buku/{buku}', [UserBukuController::class, 'show'])
            ->name('buku.show');

        // =========================
        // PEMINJAMAN
        // =========================
          Route::get('/peminjaman', [UserPeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::post('/peminjaman', [UserPeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::get('/status-peminjaman', [UserPeminjamanController::class, 'status'])->name('peminjaman.status');

        // 🔥 PENGEMBALIAN + RATING (HANYA USER)
        Route::get('/peminjaman/{peminjaman}/kembalikan',
            [UserPeminjamanController::class, 'formPengembalian']
        )->name('pengembalian.form');

        Route::post('/peminjaman/{peminjaman}/kembalikan',
            [UserPeminjamanController::class, 'simpanPengembalian']
        )->name('pengembalian.store');

        // =========================
        // FAVORIT ❤️
        // =========================
        Route::get('/favorit', [UserFavoritController::class, 'index'])
            ->name('favorit.index');

        Route::post('/favorit/{buku}', [UserFavoritController::class, 'store'])
            ->name('favorit.store');
    });



/*
|--------------------------------------------------------------------------
| PROFIL (SEMUA ROLE)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])
        ->name('profil.index');

Route::get('/profile/edit', function () {
    return view('profil.edit');
})->name('profile.edit');

Route::put('/profile/update', [ProfileController::class, 'update'])
    ->name('profile.update');
});
