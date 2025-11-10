<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\KontakController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MaterisController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PasswordController;


use App\Http\Controllers\Guest\TentangController;
use App\Http\Controllers\Guest\AuthController;
use App\Http\Controllers\Guest\BerandaController;

use App\Http\Controllers\Siswa\HomeController;
use App\Http\Controllers\Siswa\AboutController;
use App\Http\Controllers\Siswa\ContactController;
use App\Http\Controllers\Siswa\BookmarkController;
use App\Http\Controllers\Siswa\MateriController;
use App\Http\Controllers\Siswa\ProfileController;
use App\Http\Controllers\Siswa\ChangePasswordController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==============================
// GUEST ROUTES
// ==============================
Route::get('/', function () { return view('guest.beranda'); })->name('welcome');
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/tentang', [TentangController::class, 'index'])->name('welcome.tentang');

// ==============================
// SISWA ROUTES
// ==============================
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/beranda', [HomeController::class, 'index'])->name('beranda');
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
    Route::get('/tentang', [AboutController::class, 'index'])->name('about');

    // Materi
    Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
    Route::get('/materi/{id}', [MateriController::class, 'show'])->name('materi.detail');

     Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
    Route::delete('/contact/{id}', [ContactController::class, 'destroy'])->name('contact.destroy');


    // Bookmarks
    Route::post('/bookmark/{materi_id}', [BookmarkController::class, 'store'])->name('bookmark.store');
    Route::delete('/bookmark/{materi_id}', [BookmarkController::class, 'destroy'])->name('bookmark.destroy');

    Route::prefix('password')->name('password.')->group(function () {
        Route::get('/{id}/change', [ChangePasswordController::class, 'index'])->name('change-password');
        Route::put('/{id}', [ChangePasswordController::class, 'update'])->name('update');
    });
});

// ==============================
// ADMIN ROUTES
// ==============================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Materi CRUD
    Route::prefix('materi')->name('materi.')->group(function () {
        Route::get('/', [MaterisController::class, 'index'])->name('index');
        Route::get('/create', [MaterisController::class, 'create'])->name('create');
        Route::post('/', [MaterisController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [MaterisController::class, 'edit'])->name('edit');
        Route::put('/{id}', [MaterisController::class, 'update'])->name('update');
        Route::delete('/{id}', [MaterisController::class, 'destroy'])->name('destroy');
    });

    // User CRUD
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
    });

    // Kelas CRUD
    Route::prefix('kelas')->name('kelas.')->group(function () {
        Route::get('/', [KelasController::class, 'index'])->name('index');
        Route::get('/create', [KelasController::class, 'create'])->name('create');
        Route::post('/', [KelasController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [KelasController::class, 'edit'])->name('edit');
        Route::put('/{id}', [KelasController::class, 'update'])->name('update');
        Route::delete('/{id}', [KelasController::class, 'destroy'])->name('destroy');
    });

    // Contact CRUD (pesan siswa)
    Route::prefix('kontak')->name('kontak.')->group(function () {
        Route::get('/', [KontakController::class, 'index'])->name('index');
        Route::get('/{id}', [KontakController::class, 'show'])->name('show');
        Route::delete('/{id}', [KontakController::class, 'destroy'])->name('destroy');
    });

    // Change paasss
    Route::prefix('password')->name('password.')->group(function () {
        Route::get('/{id}/change', [PasswordController::class, 'index'])->name('change-password');
        Route::put('/{id}', [PasswordController::class, 'update'])->name('update');
    });
});
