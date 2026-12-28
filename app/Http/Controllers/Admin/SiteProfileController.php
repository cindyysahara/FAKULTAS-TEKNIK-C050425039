<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteProfileRequest;
use App\Models\SiteProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;

class SiteProfileController extends Controller
{
    use HandlesImageUploads;

    public function edit(): View
    {
        return view('admin.site-profile.edit', [
            'profile' => SiteProfile::query()->firstOrNew(['id' => 1]),
        ]);
    }

    public function update(SiteProfileRequest $request): RedirectResponse
    {
        $profile = SiteProfile::query()->firstOrNew(['id' => 1]);

        $data = Arr::except($request->validated(), ['dean_photo', 'remove_dean_photo']);
        $data = array_merge($data, $this->handleImageField(
            $request,
            'dean_photo',
            'remove_dean_photo',
            $profile->dean_photo,
            'site-profile'
        ));

        $profile->fill($data)->save();

        return redirect()
            ->route('admin.site-profile.edit')
            ->with('status', 'Profil fakultas berhasil diperbarui.');
    }
}
