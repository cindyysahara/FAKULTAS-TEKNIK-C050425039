<?php

namespace App\Http\Controllers;

use App\Http\Requests\LabScheduleIndexRequest;
use App\Support\SampleLabData;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;

class LabScheduleController extends Controller
{
    private const PER_PAGE = 8;

    public function index(LabScheduleIndexRequest $request): View
    {
        $filters = [
            'lab' => (string) $request->validated('lab', 'all'),
            'date' => (string) $request->validated('date', ''),
        ];

        $labs = SampleLabData::laboratories();
        $schedules = array_values(array_filter(
            SampleLabData::schedules(),
            function (array $schedule) use ($filters): bool {
                $matchLab = $filters['lab'] === 'all'
                    || $schedule['labSlug'] === $filters['lab']
                    || $schedule['labName'] === $filters['lab'];
                $matchDate = $filters['date'] === '' || $schedule['date'] === $filters['date'];

                return $matchLab && $matchDate;
            }
        ));

        $page = max(1, (int) $request->validated('page', 1));
        $paginator = new LengthAwarePaginator(
            array_slice($schedules, ($page - 1) * self::PER_PAGE, self::PER_PAGE),
            count($schedules),
            self::PER_PAGE,
            $page,
            ['path' => route('jadwal-lab.index')]
        );
        $paginator->withQueryString();

        return view('jadwal-lab.index', [
            'paginator' => $paginator,
            'filters' => $filters,
            'labs' => $labs,
        ]);
    }
}
