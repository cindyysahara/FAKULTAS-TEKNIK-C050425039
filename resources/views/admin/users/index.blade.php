@extends('layouts.admin', [
    'title' => 'Kelola Pengguna',
    'heading' => 'Pengguna',
    'subheading' => 'Daftar akun admin dan editor portal.',
])

@section('actions')
    <a href="{{ route('admin.users.create') }}" class="inline-flex min-h-11 items-center rounded-md bg-navy-gelap px-4 py-2 font-label text-label-md text-putih-kebiruan transition hover:bg-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
        Tambah Pengguna
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto rounded-md border border-light-outline-variant bg-putih-kebiruan shadow-sm">
        <table class="min-w-full divide-y divide-light-outline-variant text-left text-body-sm">
            <thead class="bg-latar text-navy-gelap">
                <tr>
                    <th class="px-4 py-3 font-label text-label-md">Nama</th>
                    <th class="px-4 py-3 font-label text-label-md">Peran</th>
                    <th class="px-4 py-3 font-label text-label-md">Konten</th>
                    <th class="px-4 py-3 font-label text-label-md">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($users as $user)
                    <tr class="align-top">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-navy-gelap">{{ $user->name }}</p>
                            <p class="mt-1 text-light-on-surface-variant">{{ $user->email }}</p>
                        </td>
                        <td class="px-4 py-3">
                            @if ($user->isAdmin())
                                <span class="inline-flex rounded-full border border-info bg-info-container px-3 py-1 font-label text-label-sm text-on-info-container">Admin</span>
                            @else
                                <span class="inline-flex rounded-full border border-light-outline-variant bg-light-surface-container px-3 py-1 font-label text-label-sm text-light-on-surface-variant">Editor</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-light-on-surface-variant">
                            {{ $user->posts_count }} berita, {{ $user->announcements_count }} pengumuman
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex min-h-11 items-center rounded-md border border-light-outline px-3 py-2 font-label text-label-sm text-navy-gelap hover:bg-latar">Ubah</a>
                                @if ($user->is(auth()->user()))
                                    <span class="inline-flex min-h-11 items-center px-2 text-body-sm text-light-on-surface-variant">Akun Anda</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini? Berita dan pengumuman yang dibuat olehnya juga akan ikut terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-11 items-center rounded-md border border-light-error px-3 py-2 font-label text-label-sm text-light-error hover:bg-light-error-container">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-light-on-surface-variant">Belum ada pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
@endsection
