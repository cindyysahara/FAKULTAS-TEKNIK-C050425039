<?php

namespace App\Http\Controllers;

use App\Http\Requests\LabScheduleIndexRequest;
use App\Models\Laboratory;
use App\Models\LabSchedule;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class LabScheduleController extends Controller
{
    private const PER_PAGE = 8;

    public function index(LabScheduleIndexRequest $request): View
    {
        $labs = Laboratory::query()->orderBy('name')->get(['id', 'name', 'slug']);

        $labInput = (string) ($request->validated('lab') ?: 'all');
        $filters = [
            'lab' => $labInput === 'all' || $labs->contains('slug', $labInput) ? $labInput : 'all',
            'date' => (string) ($request->validated('date') ?: ''),
        ];

        $paginator = LabSchedule::query()
            ->with('laboratory')
            ->when($filters['lab'] !== 'all', fn (Builder $query): Builder => $query->whereHas(
                'laboratory',
                fn (Builder $labQuery): Builder => $labQuery->where('slug', $filters['lab'])
            ))
            ->when($filters['date'] !== '', fn (Builder $query): Builder => $query->whereDate('date', $filters['date']))
            ->orderBy('date')
            ->orderBy('start_time')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('jadwal-lab.index', [
            'paginator' => $paginator,
            'filters' => $filters,
            'labs' => $labs,
        ]);
    }
}
