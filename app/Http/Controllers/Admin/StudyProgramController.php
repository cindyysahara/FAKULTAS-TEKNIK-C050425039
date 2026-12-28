<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;

class StudyProgramController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        $programs = StudyProgram::query()
            ->withCount('laboratories')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.study-programs.index', [
            'programs' => $programs,
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.create', [
            'program' => new StudyProgram(['degree' => 'S1']),
            'degrees' => $this->degreeOptions(),
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['image', 'remove_image']);
        $data = array_merge($data, $this->handleImageField($request, 'image', 'remove_image', null, 'study-programs'));

        StudyProgram::query()->create($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', [
            'program' => $studyProgram,
            'degrees' => $this->degreeOptions($studyProgram->degree),
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['image', 'remove_image']);
        $data = array_merge($data, $this->handleImageField($request, 'image', 'remove_image', $studyProgram->image, 'study-programs'));

        $studyProgram->update($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        if ($studyProgram->laboratories()->exists()) {
            return redirect()
                ->route('admin.study-programs.index')
                ->with('error', 'Program studi tidak dapat dihapus karena masih memiliki laboratorium.');
        }

        $image = $studyProgram->image;
        $studyProgram->delete();

        $this->deleteStoredImage($image);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }

    /**
     * @return array<int, string>
     */
    private function degreeOptions(?string $current = null): array
    {
        $degrees = ['D3', 'S1', 'D4', 'S2', 'S3'];

        if (is_string($current) && $current !== '' && ! in_array($current, $degrees, true)) {
            $degrees[] = $current;
        }

        return $degrees;
    }
}
