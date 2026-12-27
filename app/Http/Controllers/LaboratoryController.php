<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaboratoryIndexRequest;
use App\Support\PaginatorFactory;
use App\Support\SampleLabData;
use Illuminate\Contracts\View\View;

class LaboratoryController extends Controller
{
    private const PER_PAGE = 6;

    public function index(LaboratoryIndexRequest $request): View
    {
        $filters = [
            'q' => trim((string) $request->validated('q', '')),
            'prodi' => (string) $request->validated('prodi', 'all'),
        ];

        $programs = SampleLabData::studyPrograms();
        $totalLabs = count(SampleLabData::laboratories());

        $labs = array_values(array_filter(
            SampleLabData::laboratories(),
            function (array $lab) use ($filters): bool {
                $matchProdi = $filters['prodi'] === 'all' || $lab['program'] === $filters['prodi'];
                $matchQuery = $filters['q'] === '' || str_contains($lab['searchText'], strtolower($filters['q']));

                return $matchProdi && $matchQuery;
            }
        ));

        $paginator = PaginatorFactory::make(
            $labs,
            self::PER_PAGE,
            (int) $request->validated('page', 1),
            route('laboratorium.index')
        );

        return view('laboratorium.index', [
            'paginator' => $paginator,
            'filters' => $filters,
            'programs' => $programs,
            'totalLabs' => $totalLabs,
        ]);
    }

    public function show(string $slug): View
    {
        $lab = SampleLabData::findBySlug($slug);
        abort_if($lab === null, 404, 'Laboratorium tidak ditemukan.');

        $schedules = SampleLabData::schedulesForLab($lab['slug']);

        return view('laboratorium.show', [
            'lab' => $lab,
            'schedules' => $schedules,
        ]);
    }
}
