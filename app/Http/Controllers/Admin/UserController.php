<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        $users = User::query()
            ->withCount(['posts', 'announcements'])
            ->orderBy('name')
            ->paginate(10);

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'account' => new User(['role' => User::ROLE_EDITOR]),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        User::query()->create($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'account' => $user,
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $newRole = $data['role'] ?? $user->role;

        if ($user->is($request->user()) && $user->isAdmin() && $newRole !== User::ROLE_ADMIN) {
            return redirect()
                ->route('admin.users.edit', $user)
                ->with('error', 'Anda tidak dapat mengubah peran admin pada akun sendiri.');
        }

        if (
            $user->isAdmin()
            && $newRole !== User::ROLE_ADMIN
            && ! $this->otherAdminExists($user)
        ) {
            return redirect()
                ->route('admin.users.edit', $user)
                ->with('error', 'Minimal harus ada satu akun dengan peran admin.');
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->isAdmin() && ! $this->otherAdminExists($user)) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Minimal harus ada satu akun dengan peran admin.');
        }

        $user->posts()
            ->whereNotNull('image')
            ->pluck('image')
            ->each(fn (?string $image) => $this->deleteStoredImage($image));

        $user->posts()->delete();
        $user->announcements()->delete();
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil dihapus.');
    }

    private function otherAdminExists(User $user): bool
    {
        return User::query()
            ->where('role', User::ROLE_ADMIN)
            ->whereKeyNot($user->getKey())
            ->exists();
    }
}
