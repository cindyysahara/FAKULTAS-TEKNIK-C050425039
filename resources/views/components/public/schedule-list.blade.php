@props(['schedules', 'showLab' => true])

@if (count($schedules) === 0)
    <div class="bg-light-surface-container-lowest border border-dashed border-light-outline-variant rounded-md p-8 lg:p-10 flex flex-col items-center text-center gap-gutter-sm">
        <div class="w-12 h-12 rounded-full bg-light-surface-container-low text-navy-gelap flex items-center justify-center">
            <x-public.icon name="event-busy" class="w-6 h-6" />
        </div>
        <h3 class="font-title text-title-md text-navy-gelap">Belum ada jadwal</h3>
        <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
            Belum ada jadwal pemakaian laboratorium untuk filter atau tanggal yang dipilih.
        </p>
    </div>
@else
    {{-- Tabel desktop --}}
    <div class="hidden lg:block w-full overflow-x-auto bg-light-surface-container-lowest border border-light-outline-variant rounded-md">
        <table class="w-full text-left border-collapse">
            <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                <tr>
                    <th scope="col" class="px-5 py-3.5 font-label text-label-md text-navy-gelap">Tanggal</th>
                    <th scope="col" class="px-5 py-3.5 font-label text-label-md text-navy-gelap">Waktu</th>
                    @if ($showLab)
                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-navy-gelap">Laboratorium</th>
                    @endif
                    <th scope="col" class="px-5 py-3.5 font-label text-label-md text-navy-gelap">Kegiatan / Mata Kuliah</th>
                    <th scope="col" class="px-5 py-3.5 font-label text-label-md text-navy-gelap">Penanggung Jawab</th>
                    <th scope="col" class="px-5 py-3.5 font-label text-label-md text-navy-gelap">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @foreach ($schedules as $schedule)
                    <tr class="hover:bg-light-surface-container-low transition-colors duration-120">
                        <td class="px-5 py-4 font-body text-body-md text-navy-gelap tabular-nums whitespace-nowrap">{{ \App\Support\FormatDate::long($schedule->date) }}</td>
                        <td class="px-5 py-4 font-body text-body-md text-navy-gelap tabular-nums whitespace-nowrap">{{ \App\Support\FormatDate::timeRange($schedule->start_time, $schedule->end_time) }}</td>
                        @if ($showLab)
                            <td class="px-5 py-4 font-title text-title-sm text-navy-gelap">
                                @if ($schedule->laboratory)
                                    <a href="{{ route('laboratorium.show', $schedule->laboratory->slug) }}" class="hover:text-light-secondary hover:underline">{{ $schedule->laboratory->name }}</a>
                                @else
                                    <span>-</span>
                                @endif
                            </td>
                        @endif
                        <td class="px-5 py-4 font-title text-title-sm text-navy-gelap">{{ $schedule->activity }}</td>
                        <td class="px-5 py-4 font-body text-body-md text-light-on-surface-variant">{{ $schedule->borrower }}</td>
                        <td class="px-5 py-4"><x-public.status-badge :status="$schedule->status" /></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Kartu mobile --}}
    <div class="flex lg:hidden flex-col gap-gutter-md">
        @foreach ($schedules as $schedule)
            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 flex flex-col gap-gutter-sm">
                <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                    <span class="font-label text-label-sm text-light-secondary tabular-nums">{{ \App\Support\FormatDate::long($schedule->date) }} • {{ \App\Support\FormatDate::timeRange($schedule->start_time, $schedule->end_time) }}</span>
                    <x-public.status-badge :status="$schedule->status" />
                </div>
                @if ($showLab)
                    <h2 class="font-title text-title-md text-navy-gelap">
                        @if ($schedule->laboratory)
                            <a href="{{ route('laboratorium.show', $schedule->laboratory->slug) }}" class="hover:text-light-secondary">{{ $schedule->laboratory->name }}</a>
                        @else
                            <span>-</span>
                        @endif
                    </h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $schedule->activity }}</p>
                @else
                    <h3 class="font-title text-title-sm text-navy-gelap">{{ $schedule->activity }}</h3>
                @endif
                <span class="font-body text-body-sm text-light-on-surface-variant pt-2 border-t border-light-outline-variant">PJ: {{ $schedule->borrower }}</span>
            </article>
        @endforeach
    </div>
@endif
