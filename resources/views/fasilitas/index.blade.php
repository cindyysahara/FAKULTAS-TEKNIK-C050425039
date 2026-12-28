@extends('layouts.public')

@section('title', 'Fasilitas Kampus — Portal Fakultas Teknik')

@section('content')
    <x-public.page-header
        title="Fasilitas Kampus & Sarana Penunjang"
        mobileTitle="Fasilitas Kampus"
        description="Sarana akademik dan prasarana penunjang untuk mendukung perkuliahan, riset, serta aktivitas sivitas akademika Fakultas Teknik."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => url('/')],
            ['label' => 'Fasilitas'],
        ]"
    />

    <section class="py-5 lg:py-6 bg-light-surface-container-lowest border-b border-light-outline-variant">
        <form method="GET" action="{{ route('fasilitas.index') }}" role="search" class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
            <label for="q" class="font-label text-label-md text-navy-gelap">Cari Fasilitas</label>
            <div class="flex items-center gap-gutter-xs w-full sm:w-96">
                <div class="relative flex items-center flex-1 min-w-0">
                    <x-public.icon name="search" class="w-5 h-5 text-light-on-surface-variant absolute left-3 pointer-events-none" />
                    <input type="search" id="q" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama atau deskripsi fasilitas..." class="w-full pl-10 pr-3.5 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-navy-gelap placeholder:text-light-outline focus:border-navy-gelap focus:ring-2 focus:ring-cyan-terang focus:outline-none">
                </div>
                @if ($filters['q'] !== '')
                    <a href="{{ route('fasilitas.index') }}" class="px-3 py-2 rounded border border-light-outline-variant text-navy-gelap font-label text-label-sm hover:bg-light-surface-container-low whitespace-nowrap">Atur Ulang</a>
                @endif
                <button type="submit" class="px-4 py-2 rounded bg-navy-gelap text-putih-kebiruan hover:bg-light-primary-container font-label text-label-md transition-colors duration-120 whitespace-nowrap">
                    Cari
                </button>
            </div>
        </form>
    </section>

    <section class="py-10 lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-md lg:gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-sm">
                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant tabular-nums">
                    Menampilkan {{ $paginator->count() }} dari {{ $paginator->total() }} fasilitas
                </p>
                <span class="font-label text-label-sm lg:text-label-md text-navy-gelap tabular-nums">
                    <span class="lg:hidden">Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
                    <span class="hidden lg:inline">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
                </span>
            </div>

            @if ($paginator->isEmpty())
                <div class="bg-light-surface-container-lowest border border-dashed border-light-outline-variant rounded-md p-10 text-center flex flex-col items-center gap-gutter-sm">
                    <x-public.icon name="school" class="w-10 h-10 text-light-on-surface-variant" />
                    <h2 class="font-title text-title-lg text-navy-gelap">{{ $filters['q'] !== '' ? 'Fasilitas tidak ditemukan' : 'Belum ada data fasilitas' }}</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        {{ $filters['q'] !== '' ? 'Coba gunakan kata kunci lain untuk menemukan fasilitas yang Anda cari.' : 'Informasi fasilitas fakultas akan tampil di halaman ini.' }}
                    </p>
                    @if ($filters['q'] !== '')
                        <a href="{{ route('fasilitas.index') }}" class="mt-2 inline-flex items-center px-4 py-2.5 rounded bg-navy-gelap text-putih-kebiruan font-label text-label-lg hover:bg-light-primary-container transition-colors duration-120">
                            Atur Ulang Pencarian
                        </a>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($paginator as $facility)
                        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                            <img src="{{ \App\Support\MediaUrl::url($facility->image, 'images/hero_kampus_teknik.jpg') }}" alt="{{ $facility->name }}" class="w-full h-40 lg:h-48 object-cover">
                            <div class="p-4 lg:p-5 flex-1 flex flex-col gap-gutter-xs lg:gap-gutter-sm">
                                <span class="font-label text-label-sm text-light-secondary">Fasilitas Fakultas</span>
                                <h2 class="font-title text-title-md lg:text-title-lg text-navy-gelap">{{ $facility->name }}</h2>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <x-public.pagination :paginator="$paginator" label="fasilitas" />
        </div>
    </section>
@endsection
