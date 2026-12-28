<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLabScheduleRequest;
use App\Http\Requests\Admin\UpdateLabScheduleRequest;
use App\Models\Laboratory;
use App\Models\LabSchedule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class LabScheduleController extends Controller
{
    public function index(): View
    {
        $schedules = LabSchedule::query()
            ->with('laboratory')
            ->orderByDesc('date')
            ->orderBy('start_time')
            ->paginate(10);

        return view('admin.lab-schedules.index', [
            'schedules' => $schedules,
        ]);
    }

    public function create(): View
    {
        return view('admin.lab-schedules.create', [
            'schedule' => new LabSchedule([
                'status' => LabSchedule::STATUS_TERJADWAL,
            ]),
            'laboratories' => Laboratory::query()->orderBy('name')->get(),
            'statuses' => $this->statusOptions(),
        ]);
    }

    public function store(StoreLabScheduleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['start_time'] .= ':00';
        $data['end_time'] .= ':00';

        LabSchedule::query()->create($data);

        return redirect()
            ->route('admin.lab-schedules.index')
            ->with('status', 'Jadwal laboratorium berhasil ditambahkan.');
    }

    public function edit(LabSchedule $labSchedule): View
    {
        return view('admin.lab-schedules.edit', [
            'schedule' => $labSchedule,
            'laboratories' => Laboratory::query()->orderBy('name')->get(),
            'statuses' => $this->statusOptions(),
        ]);
    }

    public function update(UpdateLabScheduleRequest $request, LabSchedule $labSchedule): RedirectResponse
    {
        $data = $request->validated();
        $data['start_time'] .= ':00';
        $data['end_time'] .= ':00';

        $labSchedule->update($data);

        return redirect()
            ->route('admin.lab-schedules.index')
            ->with('status', 'Jadwal laboratorium berhasil diperbarui.');
    }

    public function destroy(LabSchedule $labSchedule): RedirectResponse
    {
        $labSchedule->delete();

        return redirect()
            ->route('admin.lab-schedules.index')
            ->with('status', 'Jadwal laboratorium berhasil dihapus.');
    }

    /**
     * @return array<string, string>
     */
    private function statusOptions(): array
    {
        return [
            LabSchedule::STATUS_TERJADWAL => 'Terjadwal',
            LabSchedule::STATUS_SELESAI => 'Selesai',
            LabSchedule::STATUS_BATAL => 'Batal',
        ];
    }
}
