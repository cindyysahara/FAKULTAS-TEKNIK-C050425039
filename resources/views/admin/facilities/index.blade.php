@extends('layouts.admin', [
    'title' => 'Kelola Fasilitas',
    'heading' => 'Fasilitas',
    'subheading' => 'Daftar fasilitas penunjang di Fakultas Teknik.',
])

@section('actions')
    <a href="{{ route('admin.facilities.create') }}" class="inline-flex min-h-11 items-center rounded-md bg-navy-gelap px-4 py-2 font-label text-label-md text-putih-kebiruan transition hover:bg-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
        Tambah Fasilitas
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto rounded-md border border-light-outline-variant bg-putih-kebiruan shadow-sm">
        <table class="min-w-full divide-y divide-light-outline-variant text-left text-body-sm">
            <thead class="bg-latar text-navy-gelap">
                <tr>
                    <th class="px-4 py-3 font-label text-label-md">Nama Fasilitas</th>
                    <th class="px-4 py-3 font-label text-label-md">Deskripsi</th>
                    <th class="px-4 py-3 font-label text-label-md">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($facilities as $facility)
                    <tr class="align-top">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-navy-gelap">{{ $facility->name }}</p>
                            <p class="mt-1 text-light-on-surface-variant">{{ $facility->slug }}</p>
                        </td>
                        <td class="max-w-md px-4 py-3 text-light-on-surface-variant">
                            {{ \Illuminate\Support\Str::limit($facility->description, 100) }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.facilities.edit', $facility) }}" class="inline-flex min-h-11 items-center rounded-md border border-light-outline px-3 py-2 font-label text-label-sm text-navy-gelap hover:bg-latar">Ubah</a>
                                <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex min-h-11 items-center rounded-md border border-light-error px-3 py-2 font-label text-label-sm text-light-error hover:bg-light-error-container">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-light-on-surface-variant">Belum ada fasilitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $facilities->links() }}
    </div>
@endsection
