<?php

namespace App\Http\Controllers;

use App\Http\Requests\FacilityIndexRequest;
use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class FacilityController extends Controller
{
    private const PER_PAGE = 6;

    public function index(FacilityIndexRequest $request): View
    {
        $filters = [
            'q' => trim((string) $request->validated('q', '')),
        ];

        $paginator = Facility::query()
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $keyword = '%'.mb_strtolower($filters['q']).'%';
                $query->where(function (Builder $subQuery) use ($keyword): void {
                    $subQuery->whereRaw('LOWER(name) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(description) LIKE ?', [$keyword]);
                });
            })
            ->orderBy('name')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('fasilitas.index', [
            'paginator' => $paginator,
            'filters' => $filters,
        ]);
    }
}
