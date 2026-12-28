<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaboratoryIndexRequest;
use App\Models\Laboratory;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class LaboratoryController extends Controller
{
    private const PER_PAGE = 6;

    public function index(LaboratoryIndexRequest $request): View
    {
        $programs = StudyProgram::query()->orderBy('name')->pluck('name', 'slug');

        $prodiInput = (string) ($request->validated('prodi') ?: 'all');
        $filters = [
            'q' => trim((string) $request->validated('q', '')),
            'prodi' => $prodiInput === 'all' || $programs->has($prodiInput) ? $prodiInput : 'all',
        ];

        $totalLabs = Laboratory::query()->count();

        $paginator = Laboratory::query()
            ->with('studyProgram')
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $keyword = '%'.mb_strtolower($filters['q']).'%';
                $query->where(function (Builder $subQuery) use ($keyword): void {
                    $subQuery->whereRaw('LOWER(name) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(location) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(head_name) LIKE ?', [$keyword]);
                });
            })
            ->when($filters['prodi'] !== 'all', fn (Builder $query): Builder => $query->whereHas(
                'studyProgram',
                fn (Builder $programQuery): Builder => $programQuery->where('slug', $filters['prodi'])
            ))
            ->orderBy('name')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('laboratorium.index', [
            'paginator' => $paginator,
            'filters' => $filters,
            'programs' => $programs,
            'totalLabs' => $totalLabs,
        ]);
    }

    public function show(string $slug): View
    {
        $lab = Laboratory::query()->with('studyProgram')->where('slug', $slug)->firstOrFail();

        $schedules = $lab->labSchedules()
            ->with('laboratory')
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('laboratorium.show', [
            'lab' => $lab,
            'schedules' => $schedules,
        ]);
    }
}
