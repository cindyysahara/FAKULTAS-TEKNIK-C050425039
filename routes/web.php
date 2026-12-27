<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\LabScheduleController;
use App\Http\Controllers\LaboratoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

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
