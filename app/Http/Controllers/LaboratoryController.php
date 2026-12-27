<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaboratoryIndexRequest;
use App\Support\SampleLabData;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;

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

        $page = max(1, (int) $request->validated('page', 1));
        $paginator = new LengthAwarePaginator(
            array_slice($labs, ($page - 1) * self::PER_PAGE, self::PER_PAGE),
            count($labs),
            self::PER_PAGE,
            $page,
            ['path' => route('laboratorium.index')]
        );
        $paginator->withQueryString();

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
