<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudyProgramIndexRequest;
use App\Support\SampleContentData;
use Illuminate\Contracts\View\View;

class StudyProgramController extends Controller
{
    public function index(StudyProgramIndexRequest $request): View
    {
        $filters = [
            'q' => trim((string) $request->validated('q', '')),
            'filter' => (string) $request->validated('filter', 'semua'),
        ];
        if (! in_array($filters['filter'], ['semua', 's1', 'unggul'], true)) {
            $filters['filter'] = 'semua';
        }

        $programs = array_values(array_filter(
            SampleContentData::studyPrograms(),
            function (array $program) use ($filters): bool {
                $matchFilter = match ($filters['filter']) {
                    's1' => $program['degree'] === 'S1',
                    'unggul' => $program['accreditationShort'] === 'Unggul',
                    default => true,
                };
                $matchQuery = $filters['q'] === '' || str_contains($program['searchText'], strtolower($filters['q']));

                return $matchFilter && $matchQuery;
            }
        ));

        return view('program-studi.index', [
            'programs' => $programs,
            'filters' => $filters,
            'totalPrograms' => count(SampleContentData::studyPrograms()),
        ]);
    }

    public function show(string $slug): View
    {
        $program = SampleContentData::findStudyProgramBySlug($slug);
        abort_if($program === null, 404, 'Program studi tidak ditemukan.');

        return view('program-studi.show', [
            'program' => $program,
        ]);
    }
}
