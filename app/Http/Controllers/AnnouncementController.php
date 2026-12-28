<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnnouncementIndexRequest;
use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class AnnouncementController extends Controller
{
    private const PER_PAGE = 6;

    public function index(AnnouncementIndexRequest $request): View
    {
        $filters = [
            'q' => trim((string) $request->validated('q', '')),
        ];

        $paginator = Announcement::query()
            ->published()
            ->with('user')
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $keyword = '%'.mb_strtolower($filters['q']).'%';
                $query->where(function (Builder $subQuery) use ($keyword): void {
                    $subQuery->whereRaw('LOWER(title) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(body) LIKE ?', [$keyword]);
                });
            })
            ->latest('published_at')
            ->orderByDesc('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('pengumuman.index', [
            'paginator' => $paginator,
            'filters' => $filters,
        ]);
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::query()
            ->published()
            ->with('user')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pengumuman.show', [
            'announcement' => $announcement,
        ]);
    }
}
