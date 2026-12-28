<?php

use App\Http\Controllers\Admin\LaboratoryController as AdminLaboratoryController;
use App\Http\Controllers\Admin\LabScheduleController as AdminLabScheduleController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\LabScheduleController;
use App\Http\Controllers\LaboratoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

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
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::resource('laboratories', AdminLaboratoryController::class)->except('show');
        Route::resource('lab-schedules', AdminLabScheduleController::class)
            ->except('show')
            ->parameters(['lab-schedules' => 'lab_schedule']);
    });
});
