@extends('layouts.admin', [
    'title' => 'Kelola Laboratorium',
    'heading' => 'Laboratorium',
    'subheading' => 'Daftar laboratorium Fakultas Teknik.',
])

@section('actions')
    <a href="{{ route('admin.laboratories.create') }}" class="inline-flex min-h-11 items-center rounded-md bg-navy-gelap px-4 py-2 font-label text-label-md text-putih-kebiruan transition hover:bg-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
        Tambah Laboratorium
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto rounded-md border border-light-outline-variant bg-putih-kebiruan shadow-sm">
        <table class="min-w-full divide-y divide-light-outline-variant text-left text-body-sm">
            <thead class="bg-latar text-navy-gelap">
                <tr>
                    <th class="px-4 py-3 font-label text-label-md">Nama</th>
                    <th class="px-4 py-3 font-label text-label-md">Program Studi</th>
                    <th class="px-4 py-3 font-label text-label-md">Kapasitas</th>
                    <th class="px-4 py-3 font-label text-label-md">Jadwal</th>
                    <th class="px-4 py-3 font-label text-label-md">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($laboratories as $laboratory)
                    <tr class="align-top">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-navy-gelap">{{ $laboratory->name }}</p>
                            <p class="mt-1 text-light-on-surface-variant">{{ $laboratory->location }}</p>
                        </td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ $laboratory->studyProgram?->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ $laboratory->capacity }} orang</td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ $laboratory->lab_schedules_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.laboratories.edit', $laboratory) }}" class="inline-flex min-h-11 items-center rounded-md border border-light-outline px-3 py-2 font-label text-label-sm text-navy-gelap hover:bg-latar">Ubah</a>
                                <form method="POST" action="{{ route('admin.laboratories.destroy', $laboratory) }}" onsubmit="return confirm('Hapus laboratorium ini? Jadwal terkait juga akan ikut terhapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex min-h-11 items-center rounded-md border border-light-error px-3 py-2 font-label text-label-sm text-light-error hover:bg-light-error-container">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-light-on-surface-variant">Belum ada data laboratorium.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $laboratories->links() }}
    </div>
@endsection
