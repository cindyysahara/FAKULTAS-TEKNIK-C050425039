<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;

class FacilityController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        $facilities = Facility::query()
            ->orderBy('name')
            ->paginate(10);

        return view('admin.facilities.index', [
            'facilities' => $facilities,
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.create', [
            'facility' => new Facility(),
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['image', 'remove_image']);
        $data = array_merge($data, $this->handleImageField($request, 'image', 'remove_image', null, 'facilities'));

        Facility::query()->create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', [
            'facility' => $facility,
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['image', 'remove_image']);
        $data = array_merge($data, $this->handleImageField($request, 'image', 'remove_image', $facility->image, 'facilities'));

        $facility->update($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $image = $facility->image;
        $facility->delete();

        $this->deleteStoredImage($image);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }
}
