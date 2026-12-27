<?php

use App\Http\Controllers\LabScheduleController;
use App\Http\Controllers\LaboratoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/laboratorium', [LaboratoryController::class, 'index'])->name('laboratorium.index');
Route::get('/laboratorium/{slug}', [LaboratoryController::class, 'show'])->name('laboratorium.show');
Route::get('/jadwal-lab', [LabScheduleController::class, 'index'])->name('jadwal-lab.index');
