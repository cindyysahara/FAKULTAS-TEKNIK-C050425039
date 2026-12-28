<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Laboratory;
use App\Models\LabSchedule;
use App\Models\Post;
use App\Models\SiteProfile;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'profile' => SiteProfile::query()->first(),
            'heroStats' => [
                ['value' => (string) StudyProgram::query()->count(), 'label' => 'Program Studi', 'accent' => 'text-kuning'],
                ['value' => (string) Laboratory::query()->count(), 'label' => 'Laboratorium', 'accent' => 'text-cyan-terang'],
                ['value' => (string) Facility::query()->count(), 'label' => 'Fasilitas Kampus', 'accent' => 'text-putih-kebiruan'],
                ['value' => (string) LabSchedule::query()->upcoming()->count(), 'label' => 'Jadwal Lab Mendatang', 'accent' => 'text-putih-kebiruan'],
            ],
            'news' => Post::query()->published()->with('user')->latest('published_at')->orderByDesc('id')->limit(3)->get(),
            'announcements' => Announcement::query()->published()->latest('published_at')->orderByDesc('id')->limit(3)->get(),
            'studyPrograms' => StudyProgram::query()->withCount('laboratories')->orderBy('name')->limit(6)->get(),
            'facilities' => Facility::query()->orderBy('name')->limit(4)->get(),
            'featuredLabs' => Laboratory::query()->with('studyProgram')->orderBy('id')->limit(3)->get(),
        ]);
    }
}
