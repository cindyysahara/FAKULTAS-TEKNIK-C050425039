<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLaboratoryRequest;
use App\Http\Requests\Admin\UpdateLaboratoryRequest;
use App\Models\Laboratory;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class LaboratoryController extends Controller
{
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
        $data = $request->validated();
        $data['image'] = $this->storeImage($request);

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
        $data = $request->validated();
        $oldImage = $laboratory->image;
        $newImage = $this->storeImage($request);

        if ($newImage !== null) {
            $data['image'] = $newImage;
        } else {
            unset($data['image']);
        }

        $laboratory->update($data);

        if ($newImage !== null && $oldImage) {
            Storage::disk($this->mediaDisk())->delete($oldImage);
        }

        return redirect()
            ->route('admin.laboratories.index')
            ->with('status', 'Laboratorium berhasil diperbarui.');
    }

    public function destroy(Laboratory $laboratory): RedirectResponse
    {
        $image = $laboratory->image;
        $laboratory->delete();

        if ($image) {
            Storage::disk($this->mediaDisk())->delete($image);
        }

        return redirect()
            ->route('admin.laboratories.index')
            ->with('status', 'Laboratorium berhasil dihapus.');
    }

    private function storeImage(StoreLaboratoryRequest|UpdateLaboratoryRequest $request): ?string
    {
        $file = $request->file('image');

        if ($file === null) {
            return null;
        }

        return $file->store('laboratories', $this->mediaDisk());
    }

    private function mediaDisk(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }
}
