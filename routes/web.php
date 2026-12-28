<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\LaboratoryController as AdminLaboratoryController;
use App\Http\Controllers\Admin\LabScheduleController as AdminLabScheduleController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\SiteProfileController as AdminSiteProfileController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LabScheduleController;
use App\Http\Controllers\LaboratoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('program-studi.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('program-studi.show');
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('fasilitas.index');
Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('berita.show');
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('pengumuman.show');
Route::get('/laboratorium', [LaboratoryController::class, 'index'])->name('laboratorium.index');
Route::get('/laboratorium/{slug}', [LaboratoryController::class, 'show'])->name('laboratorium.show');
Route::get('/jadwal-lab', [LabScheduleController::class, 'index'])->name('jadwal-lab.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::middleware('role:admin,editor')->group(function () {
        Route::resource('posts', AdminPostController::class)->except('show');
        Route::resource('announcements', AdminAnnouncementController::class)->except('show');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('laboratories', AdminLaboratoryController::class)->except('show');
        Route::resource('lab-schedules', AdminLabScheduleController::class)
            ->except('show')
            ->parameters(['lab-schedules' => 'lab_schedule']);
        Route::resource('study-programs', AdminStudyProgramController::class)
            ->except('show')
            ->parameters(['study-programs' => 'study_program']);
        Route::resource('facilities', AdminFacilityController::class)->except('show');
        Route::resource('users', AdminUserController::class)->except('show');

        Route::get('site-profile', [AdminSiteProfileController::class, 'edit'])->name('site-profile.edit');
        Route::match(['put', 'patch'], 'site-profile', [AdminSiteProfileController::class, 'update'])
            ->name('site-profile.update');
    });
});
