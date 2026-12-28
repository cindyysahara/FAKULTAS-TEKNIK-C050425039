@extends('layouts.public')

@section('title', 'Profil Fakultas Teknik — Portal Fakultas Teknik')

@section('content')
    <x-public.page-header
        title="Profil Fakultas Teknik"
        description="Sambutan dekan, visi, misi, serta ikhtisar program studi dan sarana pendukung di lingkungan Fakultas Teknik."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => url('/')],
            ['label' => 'Profil'],
        ]"
    />

    {{-- Sambutan Dekan --}}
    <section class="py-10 lg:py-section bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <img src="{{ \App\Support\MediaUrl::url($profile?->dean_photo, 'images/dekan_portrait.jpg') }}" alt="{{ $profile?->dean_name ?? 'Dekan Fakultas Teknik' }}" class="w-full h-52 lg:h-72 object-cover object-top rounded-md border border-light-outline-variant">
            </div>
            <div class="lg:col-span-8 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                <span class="font-label text-label-sm text-light-secondary">SAMBUTAN DEKAN</span>
                <h2 class="font-title text-title-lg lg:font-headline lg:text-headline-md text-navy-gelap">Selamat Datang di Fakultas Teknik</h2>
                <div class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty whitespace-pre-line">{{ $profile?->greeting ?? 'Informasi sambutan dekan belum tersedia.' }}</div>
                <div class="pt-2 lg:pt-3 border-t border-light-outline-variant flex flex-col gap-gutter-xs">
                    <span class="font-title text-title-md text-navy-gelap">{{ $profile?->dean_name ?? 'Dekan Fakultas Teknik' }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Dekan Fakultas Teknik</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="py-10 lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-stretch">
            <div class="lg:col-span-5 bg-navy-gelap text-putih-kebiruan rounded-md p-5 lg:p-8 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                <span class="font-label text-label-sm text-kuning">VISI FAKULTAS</span>
                <h2 class="font-title text-title-md lg:text-title-lg text-putih-kebiruan text-balance">{{ $profile?->vision ?? 'Data visi fakultas belum tersedia.' }}</h2>
            </div>
            <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 lg:p-8 flex flex-col gap-gutter-sm lg:gap-gutter-md justify-center">
                <span class="font-label text-label-sm text-light-secondary">MISI FAKULTAS</span>
                <ul class="flex flex-col gap-gutter-sm lg:gap-gutter-md">
                    @forelse ($profile?->missionLines() ?? [] as $mission)
                        <li class="flex items-start gap-gutter-sm">
                            <x-public.icon name="check-circle" class="w-5 h-5 text-light-secondary mt-0.5 shrink-0" />
                            <span class="font-body text-body-md text-navy-gelap">{{ $mission }}</span>
                        </li>
                    @empty
                        <li class="font-body text-body-md text-light-on-surface-variant">Data misi fakultas belum tersedia.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </section>

    {{-- Statistik & Program Studi --}}
    <section class="py-10 lg:py-section bg-light-surface-container-lowest border-t border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-md lg:gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-light-secondary">DATA FAKULTAS</span>
                <h2 class="font-headline text-headline-sm lg:text-headline-md text-navy-gelap">Program Studi &amp; Sarana Pendukung</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-sm lg:gap-gutter-md">
                @foreach ($stats as $stat)
                    <div class="bg-latar border border-light-outline-variant rounded-md p-4 lg:p-5 flex flex-col gap-gutter-xs">
                        <span class="font-headline text-headline-sm lg:text-headline-md text-navy-gelap tabular-nums">{{ $stat['value'] }}</span>
                        <span class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant">{{ $stat['label'] }}</span>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg pt-2">
                @forelse ($studyPrograms as $program)
                    <a href="{{ route('program-studi.show', $program->slug) }}" class="bg-latar border border-light-outline-variant rounded-md p-4 lg:p-5 flex flex-col gap-gutter-xs hover:border-navy-gelap transition-colors duration-120">
                        <span class="font-label text-label-sm text-light-secondary">Jenjang {{ $program->degree }} • {{ $program->laboratories_count }} Lab</span>
                        <h3 class="font-title text-title-md text-navy-gelap">{{ $program->name }}</h3>
                    </a>
                @empty
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada data program studi.</p>
                @endforelse
            </div>

            <div class="pt-2 flex flex-wrap gap-gutter-sm">
                <a href="{{ route('program-studi.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-navy-gelap text-putih-kebiruan font-label text-label-md hover:bg-light-primary-container transition-colors duration-120">
                    Lihat Program Studi
                </a>
                <a href="{{ route('fasilitas.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-light-outline-variant text-navy-gelap font-label text-label-md hover:bg-light-surface-container-low transition-colors duration-120">
                    Lihat Fasilitas
                </a>
            </div>
        </div>
    </section>
@endsection
