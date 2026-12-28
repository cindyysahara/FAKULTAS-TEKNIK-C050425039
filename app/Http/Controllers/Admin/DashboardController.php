<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Laboratory;
use App\Models\LabSchedule;
use App\Models\Post;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'posts' => Post::query()->count(),
                'announcements' => Announcement::query()->count(),
                'laboratories' => Laboratory::query()->count(),
                'upcomingSchedules' => LabSchedule::query()->upcoming()->count(),
            ],
        ]);
    }
}
