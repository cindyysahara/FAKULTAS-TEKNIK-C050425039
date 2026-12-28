<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLaboratoryRequest;
use App\Http\Requests\Admin\UpdateLaboratoryRequest;
use App\Models\Laboratory;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;

class LaboratoryController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        $laboratories = Laboratory::query()
            ->with('studyProgram')
            ->withCount('labSchedules')
            ->latest()
            ->paginate(10);

        return view('admin.laboratories.index', [
            'laboratories' => $laboratories,
        ]);
    }

    public function create(): View
    {
        return view('admin.laboratories.create', [
            'laboratory' => new Laboratory(),
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreLaboratoryRequest $request): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['image', 'remove_image']);
        $data = array_merge($data, $this->handleImageField($request, 'image', 'remove_image', null, 'laboratories'));

        Laboratory::query()->create($data);

        return redirect()
            ->route('admin.laboratories.index')
            ->with('status', 'Laboratorium berhasil ditambahkan.');
    }

    public function edit(Laboratory $laboratory): View
    {
        return view('admin.laboratories.edit', [
            'laboratory' => $laboratory,
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateLaboratoryRequest $request, Laboratory $laboratory): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['image', 'remove_image']);
        $data = array_merge($data, $this->handleImageField($request, 'image', 'remove_image', $laboratory->image, 'laboratories'));

        $laboratory->update($data);

        return redirect()
            ->route('admin.laboratories.index')
            ->with('status', 'Laboratorium berhasil diperbarui.');
    }

    public function destroy(Laboratory $laboratory): RedirectResponse
    {
        $image = $laboratory->image;
        $laboratory->delete();

        $this->deleteStoredImage($image);

        return redirect()
            ->route('admin.laboratories.index')
            ->with('status', 'Laboratorium berhasil dihapus.');
    }
}
