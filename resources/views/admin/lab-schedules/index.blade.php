@extends('layouts.admin', [
    'title' => 'Kelola Jadwal Lab',
    'heading' => 'Jadwal Laboratorium',
    'subheading' => 'Daftar jadwal pemakaian laboratorium.',
])

@section('actions')
    <a href="{{ route('admin.lab-schedules.create') }}" class="inline-flex min-h-11 items-center rounded-md bg-navy-gelap px-4 py-2 font-label text-label-md text-putih-kebiruan transition hover:bg-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
        Tambah Jadwal
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto rounded-md border border-light-outline-variant bg-putih-kebiruan shadow-sm">
        <table class="min-w-full divide-y divide-light-outline-variant text-left text-body-sm">
            <thead class="bg-latar text-navy-gelap">
                <tr>
                    <th class="px-4 py-3 font-label text-label-md">Laboratorium</th>
                    <th class="px-4 py-3 font-label text-label-md">Kegiatan</th>
                    <th class="px-4 py-3 font-label text-label-md">Tanggal & Waktu</th>
                    <th class="px-4 py-3 font-label text-label-md">Status</th>
                    <th class="px-4 py-3 font-label text-label-md">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($schedules as $schedule)
                    <tr class="align-top">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-navy-gelap">{{ $schedule->laboratory?->name ?? '-' }}</p>
                            <p class="mt-1 text-light-on-surface-variant">{{ $schedule->borrower }}</p>
                        </td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ $schedule->activity }}</td>
                        <td class="px-4 py-3 text-light-on-surface-variant">
                            <p>{{ $schedule->date?->translatedFormat('d M Y') }}</p>
                            <p class="mt-1">{{ \Illuminate\Support\Str::of($schedule->start_time)->substr(0, 5) }}–{{ \Illuminate\Support\Str::of($schedule->end_time)->substr(0, 5) }} WIB</p>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $statusClasses = match ($schedule->status) {
                                    \App\Models\LabSchedule::STATUS_SELESAI => 'bg-light-surface-container text-light-on-surface-variant border-light-outline-variant',
                                    \App\Models\LabSchedule::STATUS_BATAL => 'bg-light-error-container text-light-on-error-container border-light-error',
                                    default => 'bg-info-container text-on-info-container border-info',
                                };
                                $statusLabel = match ($schedule->status) {
                                    \App\Models\LabSchedule::STATUS_SELESAI => 'Selesai',
                                    \App\Models\LabSchedule::STATUS_BATAL => 'Batal',
                                    default => 'Terjadwal',
                                };
                            @endphp
                            <span class="inline-flex rounded-full border px-3 py-1 font-label text-label-sm {{ $statusClasses }}">{{ $statusLabel }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.lab-schedules.edit', $schedule) }}" class="inline-flex min-h-11 items-center rounded-md border border-light-outline px-3 py-2 font-label text-label-sm text-navy-gelap hover:bg-latar">Ubah</a>
                                <form method="POST" action="{{ route('admin.lab-schedules.destroy', $schedule) }}" onsubmit="return confirm('Hapus jadwal ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex min-h-11 items-center rounded-md border border-light-error px-3 py-2 font-label text-label-sm text-light-error hover:bg-light-error-container">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-light-on-surface-variant">Belum ada jadwal laboratorium.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $schedules->links() }}
    </div>
@endsection
