@extends('layouts.public')

@section('title', 'Beranda — Portal Fakultas Teknik')

@section('content')
    {{-- 1. Hero --}}
    <section id="beranda" class="bg-navy-gelap text-putih-kebiruan">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-8 lg:py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-primary-container border border-cyan-terang lg:col-span-7 lg:row-start-1">
                <span class="w-2 h-2 rounded-full bg-cyan-terang" aria-hidden="true"></span>
                <span class="font-label text-label-sm text-cyan-terang">Portal Resmi Fakultas Teknik</span>
            </div>

            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-putih-kebiruan text-balance lg:col-span-7 lg:row-start-2">
                Membangun Rekayasa Masa Depan Berbasis Riset dan Inovasi
            </h1>

            <p class="font-body text-body-md lg:text-body-lg text-putih-kebiruan max-w-prose text-pretty opacity-90 lg:col-span-7 lg:row-start-3">
                Portal resmi Fakultas Teknik untuk akses informasi akademik, direktori program studi, pemantauan jadwal laboratorium, serta berita dan pengumuman terkini bagi sivitas akademika.
            </p>

            <div class="rounded-md lg:rounded-lg overflow-hidden border border-light-primary-container h-44 lg:h-full lg:min-h-[380px] lg:self-stretch lg:col-span-5 lg:col-start-8 lg:row-start-1 lg:row-span-5">
                <img src="{{ asset('images/hero_kampus_teknik.jpg') }}" alt="Gedung utama Fakultas Teknik" class="w-full h-full object-cover">
            </div>

            <div class="flex flex-col lg:flex-row lg:flex-wrap items-stretch lg:items-center gap-gutter-sm lg:gap-gutter-md lg:pt-2 lg:col-span-7 lg:row-start-4">
                <a href="{{ route('program-studi.index') }}" class="w-full lg:w-auto inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded bg-kuning text-on-kuning hover:opacity-90 transition-opacity duration-120">
                    <span class="font-label text-label-lg">Jelajahi Program Studi</span>
                    <x-public.icon name="arrow-forward" class="w-[18px] h-[18px]" />
                </a>
                <a href="{{ route('jadwal-lab.index') }}" class="w-full lg:w-auto inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded border border-cyan-terang text-cyan-terang hover:bg-light-primary-container transition-colors duration-120">
                    <x-public.icon name="calendar" class="w-[18px] h-[18px]" />
                    <span class="font-label text-label-lg">Lihat Jadwal Lab</span>
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md pt-4 lg:pt-6 mt-2 border-t border-light-primary-container lg:col-span-7 lg:row-start-5">
                @foreach ($heroStats as $stat)
                    <div class="flex flex-col gap-gutter-xs {{ $loop->index >= 2 ? 'hidden lg:flex' : '' }}">
                        <span class="font-headline text-headline-sm {{ $stat['accent'] }} tabular-nums">{{ $stat['value'] }}</span>
                        <span class="font-body text-body-sm text-putih-kebiruan opacity-95">{{ $stat['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 2. Sambutan Dekan --}}
    <section id="profil" class="px-gutter-md lg:px-page-margin py-section-sm lg:py-section bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-center">
            <span class="font-label text-label-md text-light-secondary uppercase lg:col-start-5 lg:col-span-8 lg:row-start-1">Sambutan Dekan</span>

            <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-low h-56 lg:h-[360px] lg:col-start-1 lg:col-span-4 lg:row-start-1 lg:row-span-4">
                <img src="{{ \App\Support\MediaUrl::url($profile?->dean_photo, 'images/dekan_portrait.jpg') }}" alt="{{ $profile?->dean_name ?? 'Dekan Fakultas Teknik' }}" class="w-full h-full object-cover object-top">
            </div>

            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-navy-gelap text-balance lg:col-start-5 lg:col-span-8 lg:row-start-2">
                Kolaborasi Sains, Teknologi, dan Pengabdian Masyarakat
            </h2>

            <div class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty whitespace-pre-line lg:col-start-5 lg:col-span-8 lg:row-start-3">{{ $profile?->greeting ?? 'Selamat datang di portal resmi Fakultas Teknik. Informasi akademik, direktori program studi, dan jadwal laboratorium tersedia melalui portal ini.' }}</div>

            <div class="pt-2 flex flex-col gap-gutter-xs lg:col-start-5 lg:col-span-8 lg:row-start-4">
                <span class="font-title text-title-sm lg:text-title-md text-navy-gelap">{{ $profile?->dean_name ?? 'Dekan Fakultas Teknik' }}</span>
                <span class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant">Dekan Fakultas Teknik</span>
            </div>
        </div>
    </section>

    {{-- 3. Berita Terbaru & 4. Pengumuman --}}
    <section id="berita" class="px-gutter-md lg:px-page-margin py-section-sm lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto flex flex-col gap-gutter-md lg:gap-gutter-xl">
            <div class="flex items-end justify-between gap-gutter-sm lg:gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="hidden lg:block font-label text-label-md text-light-secondary uppercase">Kabar Kampus</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-navy-gelap">Berita Terbaru</h2>
                </div>
                <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md lg:text-label-lg text-light-secondary lg:text-navy-gelap hover:text-light-secondary transition-colors duration-120">
                    <span class="lg:hidden">Semua Berita</span>
                    <span class="hidden lg:inline">Lihat Semua Berita</span>
                    <x-public.icon name="arrow-forward" class="w-[16px] h-[16px] lg:w-[18px] lg:h-[18px]" />
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @forelse ($news as $item)
                    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                        <img src="{{ \App\Support\MediaUrl::url($item->image, 'images/berita_'.(($item->id % 3) + 1).'.jpg') }}" alt="{{ $item->title }}" class="w-full h-40 lg:h-48 object-cover">
                        <div class="p-4 lg:p-5 flex-1 flex flex-col justify-between gap-gutter-sm lg:gap-gutter-md">
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="flex flex-wrap items-center gap-gutter-xs lg:justify-between lg:gap-gutter-sm">
                                    <span class="font-label text-label-sm text-light-secondary">Berita Fakultas</span>
                                    <span class="text-light-outline-variant lg:hidden" aria-hidden="true">•</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ \App\Support\FormatDate::short($item->published_at) }}</span>
                                </div>
                                <h3 class="font-title text-title-md lg:text-title-lg text-navy-gelap text-balance">{{ $item->title }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ \App\Support\RichText::excerpt($item->excerpt ?: $item->body, 120) }}</p>
                            </div>
                            <a href="{{ route('berita.show', $item->slug) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md lg:text-label-lg text-light-secondary hover:underline pt-1 lg:pt-2 lg:border-t lg:border-light-outline-variant">
                                <span>Baca Selengkapnya</span>
                                <x-public.icon name="arrow-forward" class="w-[16px] h-[16px] lg:w-[18px] lg:h-[18px]" />
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="lg:col-span-3 bg-light-surface-container-lowest border border-dashed border-light-outline-variant rounded-md p-8 text-center font-body text-body-md text-light-on-surface-variant">
                        Belum ada berita yang diterbitkan.
                    </div>
                @endforelse
            </div>

            <div id="pengumuman" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-gutter-md mb-section-sm lg:mb-0">
                <div class="flex items-center justify-between gap-gutter-md pb-3 lg:pb-4 border-b border-light-outline-variant">
                    <div class="flex items-center gap-gutter-sm">
                        <x-public.icon name="megaphone" class="w-5 h-5 lg:w-[22px] lg:h-[22px] text-light-secondary" />
                        <h2 class="font-title text-title-lg lg:font-headline lg:text-headline-sm text-navy-gelap">
                            <span class="lg:hidden">Pengumuman</span>
                            <span class="hidden lg:inline">Pengumuman Terbaru</span>
                        </h2>
                        <span role="status" class="inline-flex items-center justify-center min-w-[24px] h-6 px-2 rounded-full bg-kuning text-on-kuning font-label text-label-sm tabular-nums">{{ $announcements->count() }}</span>
                    </div>
                    <a href="{{ route('pengumuman.index') }}" class="hidden lg:inline font-label text-label-lg text-light-secondary hover:underline">Semua Pengumuman</a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-sm lg:gap-gutter-lg">
                    @forelse ($announcements as $item)
                        <a href="{{ route('pengumuman.show', $item->slug) }}" class="p-3 lg:p-4 rounded bg-light-surface-container-low hover:bg-light-surface-container transition-colors duration-120 flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-secondary tabular-nums">{{ \App\Support\FormatDate::short($item->published_at) }} • Pengumuman</span>
                            <h3 class="font-title text-title-sm lg:text-title-md text-navy-gelap">{{ $item->title }}</h3>
                            <span class="hidden lg:block font-body text-body-sm text-light-on-surface-variant">{{ \App\Support\RichText::excerpt($item->body, 100) }}</span>
                        </a>
                    @empty
                        <p class="lg:col-span-3 font-body text-body-md text-light-on-surface-variant p-2">Belum ada pengumuman yang diterbitkan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Visi & Misi --}}
    <section class="px-gutter-md lg:px-page-margin py-section-sm lg:py-section bg-light-surface-container-lowest border-y border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-stretch">
            <div class="bg-navy-gelap text-putih-kebiruan rounded-md lg:rounded-lg p-5 lg:p-8 flex flex-col justify-between gap-gutter-md lg:gap-gutter-lg lg:col-span-5">
                <div class="flex flex-col gap-gutter-sm lg:gap-gutter-md">
                    <span class="font-label text-label-sm lg:text-label-md text-cyan-terang uppercase">Visi Fakultas</span>
                    <h2 class="font-title text-title-lg lg:font-headline lg:text-headline-md text-putih-kebiruan text-balance">{{ $profile?->vision ?? 'Menjadi Fakultas Teknik yang unggul dalam pendidikan, riset terapan, dan inovasi teknologi berkelanjutan.' }}</h2>
                </div>
                <p class="hidden lg:block font-body text-body-md text-putih-kebiruan opacity-95">Berlandaskan integritas ilmiah, tata kelola modern, dan kemitraan strategis dengan industri serta masyarakat.</p>
            </div>

            <div class="bg-latar border border-light-outline-variant rounded-md lg:rounded-lg p-5 lg:p-8 flex flex-col gap-gutter-sm lg:gap-gutter-md lg:col-span-7">
                <span class="font-label text-label-sm lg:text-label-md text-light-secondary uppercase">Misi Fakultas</span>
                <ul class="flex flex-col gap-gutter-sm lg:gap-gutter-md">
                    @forelse ($profile?->missionLines() ?? [] as $mission)
                        <li class="flex items-start gap-gutter-sm lg:gap-gutter-md">
                            <x-public.icon name="check-circle" class="w-[18px] h-[18px] lg:w-[22px] lg:h-[22px] text-light-secondary mt-0.5" />
                            <p class="font-body text-body-md lg:text-body-lg text-navy-gelap">{{ $mission }}</p>
                        </li>
                    @empty
                        <li class="font-body text-body-md text-light-on-surface-variant">Data misi fakultas belum tersedia.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </section>

    {{-- 6. Program Studi --}}
    <section id="program-studi" class="px-gutter-md lg:px-page-margin py-section-sm lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto flex flex-col gap-gutter-md lg:gap-gutter-xl">
            <div class="flex items-end justify-between gap-gutter-sm lg:gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="hidden lg:block font-label text-label-md text-light-secondary uppercase">Akademik</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-navy-gelap">Program Studi</h2>
                </div>
                <a href="{{ route('program-studi.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md lg:text-label-lg text-light-secondary lg:text-navy-gelap hover:text-light-secondary transition-colors duration-120">
                    <span class="lg:hidden">Semua Prodi</span>
                    <span class="hidden lg:inline">Detail Semua Program Studi</span>
                    <x-public.icon name="arrow-forward" class="w-[16px] h-[16px] lg:w-[18px] lg:h-[18px]" />
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-sm lg:gap-gutter-lg items-stretch">
                @forelse ($studyPrograms as $program)
                    <a href="{{ route('program-studi.show', $program->slug) }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col lg:justify-between gap-gutter-sm lg:gap-gutter-md hover:border-navy-gelap transition-colors duration-120 h-full">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Jenjang {{ $program->degree }}</span>
                                <x-public.icon name="arrow-northeast" class="w-5 h-5 text-light-secondary" />
                            </div>
                            <h3 class="font-title text-title-md lg:text-title-lg text-navy-gelap">{{ $program->name }}</h3>
                            <p class="hidden lg:block font-body text-body-md text-light-on-surface-variant">{{ \App\Support\RichText::excerpt($program->description, 120) }}</p>
                        </div>
                        <span class="font-body text-body-sm lg:font-label lg:text-label-md text-navy-gelap tabular-nums">{{ $program->laboratories_count }} Laboratorium • {{ $program->degree }}</span>
                    </a>
                @empty
                    <p class="lg:col-span-3 font-body text-body-md text-light-on-surface-variant">Belum ada data program studi.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 7. Fasilitas --}}
    <section id="fasilitas" class="px-gutter-md lg:px-page-margin py-section-sm lg:py-section bg-light-surface-container-lowest border-y border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto flex flex-col gap-gutter-md lg:gap-gutter-xl">
            <div class="flex items-end justify-between gap-gutter-sm lg:gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="hidden lg:block font-label text-label-md text-light-secondary uppercase">Sarana &amp; Prasarana</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-navy-gelap">Fasilitas Fakultas</h2>
                </div>
                <a href="{{ route('fasilitas.index') }}" class="hidden lg:inline-flex items-center gap-gutter-xs font-label text-label-lg text-navy-gelap hover:text-light-secondary transition-colors duration-120">
                    <span>Lihat Semua Fasilitas</span>
                    <x-public.icon name="arrow-forward" class="w-[18px] h-[18px]" />
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-sm lg:gap-gutter-lg items-stretch">
                @forelse ($facilities as $facility)
                    <div class="p-3.5 lg:p-5 rounded-md bg-latar border border-light-outline-variant flex flex-col gap-gutter-xs lg:gap-gutter-sm">
                        @if ($facility->image)
                            <img src="{{ \App\Support\MediaUrl::url($facility->image) }}" alt="{{ $facility->name }}" class="w-full h-24 lg:h-28 object-cover rounded mb-1.5">
                        @else
                            <x-public.icon name="school" class="w-6 h-6 lg:w-7 lg:h-7 text-light-secondary" />
                        @endif
                        <h3 class="font-title text-title-sm lg:text-title-md text-navy-gelap">{{ $facility->name }}</h3>
                        <p class="hidden lg:block font-body text-body-md text-light-on-surface-variant">{{ \App\Support\RichText::excerpt($facility->description, 110) }}</p>
                    </div>
                @empty
                    <p class="col-span-2 lg:col-span-4 font-body text-body-md text-light-on-surface-variant">Belum ada data fasilitas.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 8. Sorotan Laboratorium --}}
    <section id="laboratorium" class="px-gutter-md lg:px-page-margin py-section-sm lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto flex flex-col gap-gutter-md lg:gap-gutter-xl">
            <div class="flex items-end justify-between gap-gutter-sm lg:gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="hidden lg:block font-label text-label-md text-light-secondary uppercase">Fasilitas Riset &amp; Praktikum</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-navy-gelap">Sorotan Laboratorium</h2>
                </div>
                <div class="flex items-center gap-gutter-md">
                    <a href="{{ route('laboratorium.index') }}" class="lg:hidden font-label text-label-md text-light-secondary">Direktori</a>
                    <a href="{{ route('laboratorium.index') }}" class="hidden lg:inline-flex items-center justify-center px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-navy-gelap hover:bg-light-surface-container-low transition-colors duration-120">
                        <span class="font-label text-label-lg">Direktori Laboratorium</span>
                    </a>
                    <a href="{{ route('jadwal-lab.index') }}" class="hidden lg:inline-flex items-center justify-center px-4 py-2 rounded bg-navy-gelap text-putih-kebiruan hover:bg-light-primary-container transition-colors duration-120">
                        <span class="font-label text-label-lg">Cek Jadwal Lab</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @forelse ($featuredLabs as $lab)
                    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full {{ $loop->last ? 'hidden lg:flex' : '' }}">
                        <img src="{{ \App\Support\MediaUrl::url($lab->image, 'images/lab_highlight_'.(($lab->id % 3) + 1).'.jpg') }}" alt="{{ $lab->name }}" class="w-full h-40 lg:h-48 object-cover">
                        <div class="p-4 lg:p-5 flex-1 flex flex-col justify-between gap-gutter-sm lg:gap-gutter-md">
                            <div class="flex flex-col gap-gutter-sm">
                                <span class="font-label text-label-sm text-light-secondary">{{ $lab->studyProgram?->name ?? 'Laboratorium' }}</span>
                                <h3 class="font-title text-title-md lg:text-title-lg text-navy-gelap">{{ $lab->name }}</h3>
                                <div class="flex flex-col gap-gutter-xs text-light-on-surface-variant">
                                    <div class="flex items-center gap-gutter-sm">
                                        <x-public.icon name="location" class="w-4 h-4 shrink-0" />
                                        <span class="font-body text-body-sm">{{ $lab->location }}</span>
                                    </div>
                                    <div class="flex items-center gap-gutter-sm">
                                        <x-public.icon name="user" class="w-4 h-4 shrink-0" />
                                        <span class="font-body text-body-sm">{{ $lab->head_name }}</span>
                                    </div>
                                    <div class="flex items-center gap-gutter-sm">
                                        <x-public.icon name="users" class="w-4 h-4 shrink-0" />
                                        <span class="font-body text-body-sm tabular-nums">Kapasitas: {{ $lab->capacity }} Mahasiswa</span>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('laboratorium.show', $lab->slug) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md lg:text-label-lg text-light-secondary hover:underline pt-1 lg:pt-2 lg:border-t lg:border-light-outline-variant">
                                <span>Lihat Detail &amp; Jadwal</span>
                                <x-public.icon name="arrow-forward" class="w-[16px] h-[16px] lg:w-[18px] lg:h-[18px]" />
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="lg:col-span-3 font-body text-body-md text-light-on-surface-variant">Belum ada data laboratorium.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
