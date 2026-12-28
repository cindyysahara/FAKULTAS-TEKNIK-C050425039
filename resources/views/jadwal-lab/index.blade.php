@extends('layouts.public')

@section('title', 'Jadwal Pinjam Laboratorium — Portal Fakultas Teknik')

@section('content')
    {{-- Page Header --}}
    <section class="bg-navy-gelap text-putih-kebiruan border-b border-light-primary-container">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-8 lg:py-10 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-gutter-md lg:gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
                <nav aria-label="Breadcrumb" class="hidden lg:flex items-center gap-gutter-xs font-body text-body-sm text-putih-kebiruan opacity-95">
                    <a href="{{ url('/') }}" class="hover:text-cyan-terang transition-colors duration-120">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-cyan-terang">Jadwal Lab</span>
                </nav>
                <span class="lg:hidden font-label text-label-sm text-cyan-terang">Beranda / Jadwal Lab</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-putih-kebiruan">
                    <span class="lg:hidden">Jadwal Pinjam Lab</span>
                    <span class="hidden lg:inline">Jadwal Pinjam Laboratorium</span>
                </h1>
                <p class="font-body text-body-md lg:text-body-lg text-putih-kebiruan opacity-95 max-w-prose">
                    Informasi jadwal penggunaan seluruh laboratorium Fakultas Teknik. Data diperbarui oleh pengelola masing-masing laboratorium.
                </p>
            </div>
            <a href="{{ route('laboratorium.index') }}" class="hidden lg:inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded border border-cyan-terang text-cyan-terang hover:bg-light-primary-container transition-colors duration-120 shrink-0">
                <x-public.icon name="science" class="w-[18px] h-[18px]" />
                <span class="font-label text-label-lg">Direktori Laboratorium</span>
            </a>
        </div>
    </section>

    {{-- Filter Bar (Laboratorium & Tanggal) --}}
    <section class="py-5 lg:py-8 bg-light-surface-container-lowest border-b border-light-outline-variant" x-data>
        <form method="GET" action="{{ route('jadwal-lab.index') }}" class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-12 gap-gutter-md items-end" role="search">
            <label class="col-span-12 lg:col-span-5 flex flex-col gap-1.5">
                <span class="font-label text-label-md text-navy-gelap">Filter Laboratorium</span>
                <select name="lab" x-on:change="$el.form.submit()" class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-navy-gelap focus:border-navy-gelap focus:ring-2 focus:ring-cyan-terang focus:outline-none">
                    <option value="all" @selected($filters['lab'] === 'all')>Semua Laboratorium</option>
                    @foreach ($labs as $lab)
                        <option value="{{ $lab->slug }}" @selected($filters['lab'] === $lab->slug)>{{ $lab->name }}</option>
                    @endforeach
                </select>
            </label>

            <label class="col-span-12 lg:col-span-4 flex flex-col gap-1.5">
                <span class="font-label text-label-md text-navy-gelap">Filter Tanggal</span>
                <input type="date" name="date" value="{{ $filters['date'] }}" x-on:change="$el.form.submit()" class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-navy-gelap tabular-nums focus:border-navy-gelap focus:ring-2 focus:ring-cyan-terang focus:outline-none">
            </label>

            <div class="col-span-12 lg:col-span-3 flex items-center justify-end gap-gutter-xs">
                <a href="{{ route('jadwal-lab.index') }}" class="inline-flex items-center justify-center gap-gutter-xs px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-navy-gelap hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-120 whitespace-nowrap">
                    <x-public.icon name="restart-alt" class="w-[18px] h-[18px]" />
                    <span>Tampilkan Semua</span>
                </a>
                <button type="submit" class="px-4 py-2.5 rounded bg-navy-gelap text-putih-kebiruan hover:bg-light-primary-container font-label text-label-lg transition-colors duration-120 whitespace-nowrap">
                    Terapkan
                </button>
            </div>
        </form>
    </section>

    {{-- Schedule Table / Cards --}}
    <section class="py-10 lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-md">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-gutter-sm">
                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant tabular-nums">
                    Menampilkan {{ $paginator->count() }} dari {{ $paginator->total() }} jadwal pemakaian laboratorium
                </p>
                <div class="flex flex-wrap items-center justify-between lg:justify-end gap-gutter-md">
                    <span class="font-label text-label-sm lg:text-label-md text-navy-gelap tabular-nums">
                        <span class="lg:hidden">Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
                        <span class="hidden lg:inline">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
                    </span>
                    <div class="hidden lg:flex items-center gap-gutter-md">
                        <span class="inline-flex items-center gap-gutter-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-info" aria-hidden="true"></span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Terjadwal</span>
                        </span>
                        <span class="inline-flex items-center gap-gutter-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-success" aria-hidden="true"></span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Selesai</span>
                        </span>
                        <span class="inline-flex items-center gap-gutter-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-light-error" aria-hidden="true"></span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Batal</span>
                        </span>
                    </div>
                </div>
            </div>

            <x-public.schedule-list :schedules="$paginator" :showLab="true" />

            <x-public.pagination :paginator="$paginator" label="jadwal" />
        </div>
    </section>
@endsection
