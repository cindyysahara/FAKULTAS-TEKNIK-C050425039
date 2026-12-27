<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnnouncementIndexRequest;
use App\Support\PaginatorFactory;
use App\Support\SampleContentData;
use Illuminate\Contracts\View\View;

class AnnouncementController extends Controller
{
    private const PER_PAGE = 6;

    public function index(AnnouncementIndexRequest $request): View
    {
        $paginator = PaginatorFactory::make(
            SampleContentData::announcements(),
            self::PER_PAGE,
            (int) $request->validated('page', 1),
            route('pengumuman.index')
        );

        return view('pengumuman.index', [
            'paginator' => $paginator,
        ]);
    }

    public function show(string $slug): View
    {
        $announcement = SampleContentData::findAnnouncementBySlug($slug);
        abort_if($announcement === null, 404, 'Pengumuman tidak ditemukan.');

        return view('pengumuman.show', [
            'announcement' => $announcement,
        ]);
    }
}
