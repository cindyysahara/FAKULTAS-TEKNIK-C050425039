<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsIndexRequest;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class NewsController extends Controller
{
    private const PER_PAGE = 6;

    public function index(NewsIndexRequest $request): View
    {
        $yearInput = $request->validated('tahun');
        $filters = [
            'q' => trim((string) $request->validated('q', '')),
            'tahun' => $yearInput !== null ? (string) $yearInput : '',
        ];

        $paginator = Post::query()
            ->published()
            ->with('user')
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $keyword = '%'.mb_strtolower($filters['q']).'%';
                $query->where(function (Builder $subQuery) use ($keyword): void {
                    $subQuery->whereRaw('LOWER(title) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(excerpt) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(body) LIKE ?', [$keyword]);
                });
            })
            ->when($filters['tahun'] !== '', fn (Builder $query): Builder => $query->whereYear('published_at', (int) $filters['tahun']))
            ->latest('published_at')
            ->orderByDesc('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('berita.index', [
            'paginator' => $paginator,
            'filters' => $filters,
            'years' => $this->publishedYears(),
        ]);
    }

    public function show(string $slug): View
    {
        $news = Post::query()->published()->with('user')->where('slug', $slug)->firstOrFail();

        $relatedNews = Post::query()
            ->published()
            ->where('id', '!=', $news->id)
            ->latest('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('berita.show', [
            'news' => $news,
            'relatedNews' => $relatedNews,
        ]);
    }

    /**
     * Daftar tahun terbit berita yang sudah terbit, urut terbaru.
     *
     * @return array<int, string>
     */
    private function publishedYears(): array
    {
        return Post::query()
            ->published()
            ->pluck('published_at')
            ->map(fn ($date): string => substr((string) $date, 0, 4))
            ->filter(fn (string $year): bool => ctype_digit($year))
            ->unique()
            ->sortDesc()
            ->values()
            ->all();
    }
}
