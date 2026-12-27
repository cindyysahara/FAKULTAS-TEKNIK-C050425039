@extends('layouts.public')

@section('title', $lab['name'].' — Portal Fakultas Teknik')

@section('content')
    {{-- Breadcrumb & Title --}}
    <section class="bg-navy-gelap text-putih-kebiruan border-b border-light-primary-container">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-5 lg:py-8 flex flex-col gap-gutter-sm">
            <div class="hidden lg:flex items-center justify-between gap-gutter-md">
                <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-body text-body-sm text-putih-kebiruan opacity-95">
                    <a href="{{ url('/') }}" class="hover:text-cyan-terang transition-colors duration-120">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('laboratorium.index') }}" class="hover:text-cyan-terang transition-colors duration-120">Laboratorium</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-cyan-terang">{{ $lab['name'] }}</span>
                </nav>
                <a href="{{ route('laboratorium.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-cyan-terang hover:underline">
                    <x-public.icon name="arrow-back" class="w-[18px] h-[18px]" />
                    <span>Kembali ke Direktori</span>
                </a>
            </div>

            <a href="{{ route('laboratorium.index') }}" class="lg:hidden inline-flex items-center gap-gutter-xs font-label text-label-sm text-cyan-terang">
                <x-public.icon name="arrow-back" class="w-4 h-4" />
                <span>Kembali ke Direktori</span>
            </a>

            <div class="flex items-center gap-gutter-sm pt-1">
                <span class="px-2.5 lg:px-3 py-0.5 lg:py-1 rounded-full bg-light-primary-container border border-cyan-terang font-label text-label-sm text-cyan-terang">{{ $lab['programLabel'] }}</span>
                <span class="px-2.5 lg:px-3 py-0.5 lg:py-1 rounded-full bg-kuning text-on-kuning font-label text-label-sm">Aktif</span>
            </div>

            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-putih-kebiruan lg:pt-2">{{ $lab['name'] }}</h1>
        </div>
    </section>

    {{-- Photo & Lab Info --}}
    <section class="py-5 lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-start">
            <div class="lg:col-span-7 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                    <img src="{{ $lab['image'] }}" alt="{{ $lab['imageAlt'] }}" class="w-full h-48 lg:h-[380px] object-cover">
                </div>

                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                    <h2 class="font-title text-title-md lg:font-headline lg:text-headline-sm text-navy-gelap">Deskripsi Laboratorium</h2>
                    <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty">{{ $lab['description'] }}</p>
                    <div class="pt-3 border-t border-light-outline-variant flex flex-col gap-gutter-sm">
                        <h3 class="font-title text-title-sm text-navy-gelap">Perangkat &amp; Fasilitas Utama</h3>
                        <ul class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
                            @foreach ($lab['equipment'] as $item)
                                <li class="flex items-center gap-gutter-xs">
                                    <x-public.icon name="check-circle" class="w-[18px] h-[18px] text-light-secondary" />
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                <h2 class="font-title text-title-md lg:font-headline lg:text-headline-sm text-navy-gelap pb-2 lg:pb-3 border-b border-light-outline-variant">Informasi Laboratorium</h2>

                <dl class="flex flex-col gap-gutter-sm lg:gap-gutter-md">
                    @php
                        $infoRows = [
                            ['icon' => 'school', 'label' => 'Program Studi', 'value' => $lab['programLabel']],
                            ['icon' => 'location', 'label' => 'Lokasi', 'value' => $lab['location']],
                            ['icon' => 'user', 'label' => 'Kepala Laboratorium', 'value' => $lab['head']],
                            ['icon' => 'badge', 'label' => 'Laboran / Teknisi', 'value' => $lab['technician']],
                            ['icon' => 'users', 'label' => 'Kapasitas Ruang', 'value' => $lab['capacity'].' Mahasiswa'],
                            ['icon' => 'schedule', 'label' => 'Jam Operasional', 'value' => $lab['hours']],
                        ];
                    @endphp
                    @foreach ($infoRows as $row)
                        <div class="flex items-center justify-between gap-gutter-sm lg:items-start lg:justify-start lg:gap-gutter-sm">
                            <x-public.icon name="{{ $row['icon'] }}" class="hidden lg:block w-5 h-5 text-light-secondary mt-0.5" />
                            <div class="flex flex-col lg:gap-gutter-xs">
                                <dt class="font-body text-body-sm lg:font-label lg:text-label-sm text-light-on-surface-variant">{{ $row['label'] }}</dt>
                                <dd class="font-title text-title-sm text-navy-gelap text-right lg:text-left tabular-nums">{{ $row['value'] }}</dd>
                            </div>
                        </div>
                    @endforeach
                </dl>

                <div class="pt-3 lg:pt-4 border-t border-light-outline-variant lg:bg-light-surface-container-low lg:rounded lg:p-4">
                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $lab['adminNote'] }}</p>
                </div>
            </aside>
        </div>
    </section>

    {{-- Jadwal Pinjam Lab Ini --}}
    <section class="pb-10 lg:pb-14 bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-md">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-gutter-sm lg:gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-title text-title-lg lg:font-headline lg:text-headline-md text-navy-gelap">Jadwal Pinjam Laboratorium</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Daftar penggunaan ruang terjadwal untuk laboratorium ini.
                    </p>
                </div>
                <a href="{{ route('jadwal-lab.index', ['lab' => $lab['slug']]) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md lg:text-label-lg text-light-secondary hover:underline">
                    <span>Lihat Jadwal Semua Lab</span>
                    <x-public.icon name="arrow-forward" class="w-[18px] h-[18px]" />
                </a>
            </div>

            <x-public.schedule-list :schedules="$schedules" :showLab="false" />
        </div>
    </section>
@endsection
