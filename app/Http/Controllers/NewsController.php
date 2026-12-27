<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsIndexRequest;
use App\Support\PaginatorFactory;
use App\Support\SampleContentData;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    private const PER_PAGE = 6;

    public function index(NewsIndexRequest $request): View
    {
        $categories = SampleContentData::newsCategories();
        $filters = [
            'q' => trim((string) $request->validated('q', '')),
            'kategori' => (string) $request->validated('kategori', 'semua'),
        ];
        if (! array_key_exists($filters['kategori'], $categories)) {
            $filters['kategori'] = 'semua';
        }

        $news = array_values(array_filter(
            SampleContentData::news(),
            function (array $item) use ($filters): bool {
                $matchCategory = $filters['kategori'] === 'semua' || $item['categoryKey'] === $filters['kategori'];
                $matchQuery = $filters['q'] === ''
                    || str_contains(strtolower($item['title'].' '.$item['excerpt'].' '.$item['category']), strtolower($filters['q']));

                return $matchCategory && $matchQuery;
            }
        ));

        $paginator = PaginatorFactory::make(
            $news,
            self::PER_PAGE,
            (int) $request->validated('page', 1),
            route('berita.index')
        );

        return view('berita.index', [
            'paginator' => $paginator,
            'filters' => $filters,
            'categories' => $categories,
        ]);
    }

    public function show(string $slug): View
    {
        $news = SampleContentData::findNewsBySlug($slug);
        abort_if($news === null, 404, 'Berita tidak ditemukan.');

        return view('berita.show', [
            'news' => $news,
            'relatedNews' => SampleContentData::relatedNews($slug),
        ]);
    }
}
