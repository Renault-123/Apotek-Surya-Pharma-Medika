<?php

use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Staff\DashboardController;
use App\Http\Controllers\Staff\UserController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::view('/selamat-datang', 'auth.welcome')->name('welcome');
Route::view('/profil-apotek', 'pages.about')->name('about');

$soon = fn () => redirect()->route('login')->with('error', 'Fitur ini belum aktif pada versi praktikum.');
Route::get('/lupa-pin', $soon)->name('password.request');
Route::get('/masuk-google', $soon)->name('google.soon');

// SEMENTARA: dihapus Anggota 2 saat membuat route home miliknya (lihat F2.2)
Route::get('/', fn () => redirect()->route('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
    Route::get('/staf/masuk', [AuthController::class, 'showStaffLogin'])->name('staff.login');
    Route::post('/staf/masuk', [AuthController::class, 'staffLogin']);
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('/akun', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/akun', [ProfileController::class, 'update'])->name('profile.update');
});

// Area staf (Kasir dan Owner)
Route::middleware(['auth', 'role:kasir,owner'])->prefix('staf')->group(function () {
    Route::get('/ringkasan', [DashboardController::class, 'index'])->name('dashboard');
});

// Khusus Owner
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::resource('/staf/pengguna', UserController::class)
        ->parameters(['pengguna' => 'user'])->names('users')->except('show');
    Route::get('/api/pengguna', [UserApiController::class, 'index'])->name('api.users.index');
    Route::get('/api/pengguna/{user}', [UserApiController::class, 'show'])->name('api.users.show');
});
