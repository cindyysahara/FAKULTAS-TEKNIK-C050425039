@extends('layouts.admin', [
    'title' => 'Kelola Pengumuman',
    'heading' => 'Pengumuman',
    'subheading' => 'Daftar pengumuman resmi Fakultas Teknik.',
])

@section('actions')
    <a href="{{ route('admin.announcements.create') }}" class="inline-flex min-h-11 items-center rounded-md bg-navy-gelap px-4 py-2 font-label text-label-md text-putih-kebiruan transition hover:bg-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
        Tambah Pengumuman
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto rounded-md border border-light-outline-variant bg-putih-kebiruan shadow-sm">
        <table class="min-w-full divide-y divide-light-outline-variant text-left text-body-sm">
            <thead class="bg-latar text-navy-gelap">
                <tr>
                    <th class="px-4 py-3 font-label text-label-md">Judul</th>
                    <th class="px-4 py-3 font-label text-label-md">Penulis</th>
                    <th class="px-4 py-3 font-label text-label-md">Status</th>
                    <th class="px-4 py-3 font-label text-label-md">Tanggal Terbit</th>
                    <th class="px-4 py-3 font-label text-label-md">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($announcements as $announcement)
                    <tr class="align-top">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-navy-gelap">{{ $announcement->title }}</p>
                            <p class="mt-1 text-light-on-surface-variant">{{ $announcement->slug }}</p>
                        </td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ $announcement->user?->name ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <x-admin.publication-badge :published-at="$announcement->published_at" />
                        </td>
                        <td class="px-4 py-3 text-light-on-surface-variant">
                            {{ $announcement->published_at ? $announcement->published_at->format('d/m/Y H:i') : 'Belum dijadwalkan' }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.announcements.edit', $announcement) }}" class="inline-flex min-h-11 items-center rounded-md border border-light-outline px-3 py-2 font-label text-label-sm text-navy-gelap hover:bg-latar">Ubah</a>
                                <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex min-h-11 items-center rounded-md border border-light-error px-3 py-2 font-label text-label-sm text-light-error hover:bg-light-error-container">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-light-on-surface-variant">Belum ada pengumuman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $announcements->links() }}
    </div>
@endsection
