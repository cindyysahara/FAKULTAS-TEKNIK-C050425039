@extends('layouts.admin', [
    'title' => 'Kelola Program Studi',
    'heading' => 'Program Studi',
    'subheading' => 'Daftar program studi di lingkungan Fakultas Teknik.',
])

@section('actions')
    <a href="{{ route('admin.study-programs.create') }}" class="inline-flex min-h-11 items-center rounded-md bg-navy-gelap px-4 py-2 font-label text-label-md text-putih-kebiruan transition hover:bg-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
        Tambah Program Studi
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto rounded-md border border-light-outline-variant bg-putih-kebiruan shadow-sm">
        <table class="min-w-full divide-y divide-light-outline-variant text-left text-body-sm">
            <thead class="bg-latar text-navy-gelap">
                <tr>
                    <th class="px-4 py-3 font-label text-label-md">Nama Program Studi</th>
                    <th class="px-4 py-3 font-label text-label-md">Jenjang</th>
                    <th class="px-4 py-3 font-label text-label-md">Jumlah Lab</th>
                    <th class="px-4 py-3 font-label text-label-md">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($programs as $program)
                    <tr class="align-top">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-navy-gelap">{{ $program->name }}</p>
                            <p class="mt-1 text-light-on-surface-variant">{{ $program->slug }}</p>
                        </td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ $program->degree }}</td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ $program->laboratories_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.study-programs.edit', $program) }}" class="inline-flex min-h-11 items-center rounded-md border border-light-outline px-3 py-2 font-label text-label-sm text-navy-gelap hover:bg-latar">Ubah</a>
                                <form method="POST" action="{{ route('admin.study-programs.destroy', $program) }}" onsubmit="return confirm('Hapus program studi ini? Program studi yang masih memiliki laboratorium tidak dapat dihapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex min-h-11 items-center rounded-md border border-light-error px-3 py-2 font-label text-label-sm text-light-error hover:bg-light-error-container">Hapus</button>
                                </form>
                            </div>
                            @if ($program->laboratories_count > 0)
                                <p class="mt-2 text-body-sm text-light-on-surface-variant">Masih terhubung dengan laboratorium.</p>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-light-on-surface-variant">Belum ada program studi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $programs->links() }}
    </div>
@endsection
