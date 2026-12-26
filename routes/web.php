<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\SiteProfileController as AdminSiteProfileController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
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

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('berita', AdminNewsController::class)
        ->except(['show'])
        ->parameters(['berita' => 'news']);

    Route::resource('pengumuman', AdminAnnouncementController::class)
        ->except(['show'])
        ->parameters(['pengumuman' => 'announcement']);

    Route::resource('proyek', AdminProjectController::class)
        ->except(['show'])
        ->parameters(['proyek' => 'project']);

    Route::resource('tag', AdminTagController::class)
        ->except(['show'])
        ->parameters(['tag' => 'tag']);

    Route::middleware('role:admin')->group(function () {
        Route::resource('pengguna', AdminUserController::class)
            ->except(['show'])
            ->parameters(['pengguna' => 'user']);

        Route::resource('program-studi', AdminStudyProgramController::class)
            ->except(['show'])
            ->parameters(['program-studi' => 'studyProgram']);

        Route::resource('fasilitas', AdminFacilityController::class)
            ->except(['show'])
            ->parameters(['fasilitas' => 'facility']);

        Route::get('/profil', [AdminSiteProfileController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [AdminSiteProfileController::class, 'update'])->name('profil.update');
    });
});
