<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('beranda');

Route::get('/proyek', [ProjectController::class, 'index'])->name('proyek.index');
Route::get('/proyek/{slug}', [ProjectController::class, 'show'])->name('proyek.show');

Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('berita.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('pengumuman.show');

// Tampilan login saja: belum ada autentikasi (dikerjakan di tahap backend).
Route::view('/login', 'auth.login')->name('login');

// PERINGATAN: route admin di bawah ini BELUM dilindungi autentikasi maupun middleware peran.
// Lindungi dengan middleware auth dan role pada tahap backend.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
});
