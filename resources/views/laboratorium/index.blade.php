@extends('layouts.public')

@section('title', 'Direktori Laboratorium — Portal Fakultas Teknik')

@section('content')
    {{-- Page Header --}}
    <section class="bg-navy-gelap text-putih-kebiruan border-b border-light-primary-container">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-8 lg:py-10 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-gutter-md lg:gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
                <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-body text-body-sm text-putih-kebiruan opacity-95">
                    <a href="{{ url('/') }}" class="hover:text-cyan-terang transition-colors duration-120">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-cyan-terang">Laboratorium</span>
                </nav>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-putih-kebiruan">Direktori Laboratorium</h1>
                <p class="font-body text-body-md lg:text-body-lg text-putih-kebiruan opacity-95 max-w-prose">
                    Telusuri fasilitas praktikum dan riset lintas program studi beserta lokasi gedung, kepala laboratorium, dan kapasitas ruang.
                </p>
            </div>
            <a href="{{ route('jadwal-lab.index') }}" class="hidden lg:inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded bg-kuning text-on-kuning hover:opacity-90 transition-opacity duration-120 shrink-0">
                <x-public.icon name="calendar" class="w-[18px] h-[18px]" />
                <span class="font-label text-label-lg">Lihat Jadwal Pinjam</span>
            </a>
        </div>
    </section>

    {{-- Search & Filter --}}
    <section class="py-5 lg:py-8 bg-light-surface-container-lowest border-b border-light-outline-variant" x-data>
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-md">
            <form method="GET" action="{{ route('laboratorium.index') }}" class="grid grid-cols-12 gap-gutter-md items-end" role="search">
                <label class="col-span-12 lg:col-span-6 flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-navy-gelap">Cari Laboratorium</span>
                    <div class="relative flex items-center">
                        <x-public.icon name="search" class="w-5 h-5 text-light-on-surface-variant absolute left-3 pointer-events-none" />
                        <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama lab, lokasi gedung, atau kepala lab..." class="w-full pl-10 pr-3.5 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-navy-gelap placeholder:text-light-outline focus:border-navy-gelap focus:ring-2 focus:ring-cyan-terang focus:outline-none">
                    </div>
                </label>

                <label class="col-span-12 lg:col-span-4 flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-navy-gelap">Filter Program Studi</span>
                    <select name="prodi" x-on:change="$el.form.submit()" class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-navy-gelap focus:border-navy-gelap focus:ring-2 focus:ring-cyan-terang focus:outline-none">
                        <option value="all" @selected($filters['prodi'] === 'all')>Semua Program Studi ({{ $totalLabs }} Lab)</option>
                        @foreach ($programs as $programSlug => $programLabel)
                            <option value="{{ $programSlug }}" @selected($filters['prodi'] === $programSlug)>{{ $programLabel }}</option>
                        @endforeach
                    </select>
                </label>

                <div class="col-span-12 lg:col-span-2 flex items-center justify-end gap-gutter-xs">
                    <a href="{{ route('laboratorium.index') }}" class="inline-flex items-center justify-center gap-gutter-xs px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-navy-gelap hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-120 whitespace-nowrap">
                        <x-public.icon name="restart-alt" class="w-[18px] h-[18px]" />
                        <span>Atur Ulang</span>
                    </a>
                    <button type="submit" class="px-4 py-2.5 rounded bg-navy-gelap text-putih-kebiruan hover:bg-light-primary-container font-label text-label-lg transition-colors duration-120 whitespace-nowrap">
                        Terapkan
                    </button>
                </div>

                <div class="col-span-12 hidden lg:flex flex-wrap items-center gap-gutter-sm pt-1" role="group" aria-label="Filter cepat program studi">
                    <a href="{{ route('laboratorium.index', array_filter(['q' => $filters['q'] !== '' ? $filters['q'] : null])) }}"
                        class="px-3.5 py-1.5 rounded-full border font-label text-label-sm transition-colors duration-120 {{ $filters['prodi'] === 'all' ? 'bg-navy-gelap text-putih-kebiruan border-navy-gelap' : 'bg-light-surface-container-low text-navy-gelap border-light-outline-variant hover:border-navy-gelap' }}">
                        Semua
                    </a>
                    @foreach ($programs as $programSlug => $programLabel)
                        <a href="{{ route('laboratorium.index', array_filter(['prodi' => $programSlug, 'q' => $filters['q'] !== '' ? $filters['q'] : null])) }}"
                            class="px-3.5 py-1.5 rounded-full border font-label text-label-sm transition-colors duration-120 {{ $filters['prodi'] === $programSlug ? 'bg-navy-gelap text-putih-kebiruan border-navy-gelap' : 'bg-light-surface-container-low text-navy-gelap border-light-outline-variant hover:border-navy-gelap' }}">
                            {{ $programLabel }}
                        </a>
                    @endforeach
                </div>
            </form>
        </div>
    </section>

    {{-- Directory Grid --}}
    <section class="py-10 lg:py-section-sm bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-sm">
                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant tabular-nums">
                    <span class="lg:hidden">Menampilkan {{ $paginator->count() }} dari {{ $paginator->total() }} lab</span>
                    <span class="hidden lg:inline">Menampilkan {{ $paginator->count() }} dari {{ $paginator->total() }} laboratorium</span>
                </p>
                <span class="font-label text-label-sm lg:text-label-md text-navy-gelap tabular-nums">
                    <span class="lg:hidden">Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
                    <span class="hidden lg:inline">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
                </span>
            </div>

            @if ($paginator->isEmpty())
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-10 text-center flex flex-col items-center gap-gutter-sm">
                    <x-public.icon name="science-off" class="w-10 h-10 text-light-on-surface-variant" />
                    <h2 class="font-title text-title-lg text-navy-gelap">Laboratorium tidak ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Ubah kata kunci pencarian atau pilih program studi lain untuk melihat daftar laboratorium.
                    </p>
                    <a href="{{ route('laboratorium.index') }}" class="mt-2 inline-flex items-center justify-center px-4 py-2.5 rounded bg-navy-gelap text-putih-kebiruan font-label text-label-lg hover:bg-light-primary-container transition-colors duration-120">
                        Atur Ulang Filter
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($paginator as $lab)
                        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                            <img src="{{ \App\Support\MediaUrl::url($lab->image, 'images/lab_highlight_'.(($lab->id % 3) + 1).'.jpg') }}" alt="{{ $lab->name }}" class="w-full h-40 lg:h-48 object-cover">
                            <div class="p-4 lg:p-5 flex-1 flex flex-col justify-between gap-gutter-md">
                                <div class="flex flex-col gap-gutter-sm">
                                    <span class="font-label text-label-sm text-light-secondary">{{ $lab->studyProgram?->name ?? 'Laboratorium' }}</span>
                                    <h2 class="font-title text-title-md lg:text-title-lg text-navy-gelap">{{ $lab->name }}</h2>
                                    <div class="flex flex-col gap-gutter-xs text-light-on-surface-variant pt-1">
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
                                <a href="{{ route('laboratorium.show', $lab->slug) }}" class="inline-flex items-center justify-between font-label text-label-md lg:text-label-lg text-light-secondary hover:underline pt-2 lg:pt-3 border-t border-light-outline-variant">
                                    <span>Detail &amp; Jadwal Lab</span>
                                    <x-public.icon name="arrow-forward" class="w-[18px] h-[18px]" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <x-public.pagination :paginator="$paginator" label="laboratorium" />
        </div>
    </section>
@endsection
