<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Laboratory;
use App\Models\SiteProfile;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('profil.index', [
            'profile' => SiteProfile::query()->first(),
            'studyPrograms' => StudyProgram::query()->withCount('laboratories')->orderBy('name')->get(),
            'stats' => [
                ['value' => (string) StudyProgram::query()->count(), 'label' => 'Program Studi'],
                ['value' => (string) Laboratory::query()->count(), 'label' => 'Laboratorium'],
                ['value' => (string) Facility::query()->count(), 'label' => 'Fasilitas Kampus'],
            ],
        ]);
    }
}
