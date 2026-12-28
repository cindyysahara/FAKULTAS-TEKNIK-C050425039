<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudyProgramIndexRequest;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class StudyProgramController extends Controller
{
    private const PER_PAGE = 6;

    public function index(StudyProgramIndexRequest $request): View
    {
        $degrees = StudyProgram::query()
            ->select('degree')
            ->distinct()
            ->orderBy('degree')
            ->pluck('degree');

        $filterInput = (string) $request->validated('filter', 'semua');
        $filter = 'semua';
        if (mb_strtolower($filterInput) !== 'semua' && $filterInput !== '') {
            $matchedDegree = $degrees->first(
                fn (string $degree): bool => mb_strtolower($degree) === mb_strtolower($filterInput)
            );
            $filter = is_string($matchedDegree) ? $matchedDegree : 'semua';
        }

        $filters = [
            'q' => trim((string) $request->validated('q', '')),
            'filter' => $filter,
        ];

        $paginator = StudyProgram::query()
            ->withCount('laboratories')
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $keyword = '%'.mb_strtolower($filters['q']).'%';
                $query->where(function (Builder $subQuery) use ($keyword): void {
                    $subQuery->whereRaw('LOWER(name) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(description) LIKE ?', [$keyword]);
                });
            })
            ->when($filters['filter'] !== 'semua', fn (Builder $query): Builder => $query->whereRaw('LOWER(degree) = ?', [mb_strtolower($filters['filter'])]))
            ->orderBy('name')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('program-studi.index', [
            'paginator' => $paginator,
            'filters' => $filters,
            'degrees' => $degrees,
            'totalPrograms' => StudyProgram::query()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $program = StudyProgram::query()
            ->with(['laboratories' => fn ($query) => $query->orderBy('name')])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('program-studi.show', [
            'program' => $program,
        ]);
    }
}
