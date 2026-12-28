@extends('layouts.public')

@section('title', 'Berita Fakultas Teknik — Portal Fakultas Teknik')

@section('content')
    <x-public.page-header
        title="Berita Fakultas Teknik"
        mobileTitle="Berita Fakultas"
        description="Liputan kegiatan akademik, prestasi mahasiswa, capaian riset dosen, dan kerja sama industri di lingkungan Fakultas Teknik."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => url('/')],
            ['label' => 'Berita'],
        ]"
    />

    {{-- Filter & Pencarian --}}
    <section class="py-5 lg:py-6 bg-light-surface-container-lowest border-b border-light-outline-variant">
        <form method="GET" action="{{ route('berita.index') }}" role="search" class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col lg:flex-row lg:items-center lg:justify-between gap-gutter-md lg:gap-gutter-lg">
            @if ($filters['tahun'] !== '')
                <input type="hidden" name="tahun" value="{{ $filters['tahun'] }}">
            @endif

            <div class="flex flex-wrap items-center gap-gutter-xs lg:gap-gutter-sm" role="group" aria-label="Filter tahun terbit berita">
                <a href="{{ route('berita.index', array_filter(['q' => $filters['q'] !== '' ? $filters['q'] : null])) }}"
                    class="px-3.5 py-1.5 rounded-full border font-label text-label-sm transition-colors duration-120 {{ $filters['tahun'] === '' ? 'bg-navy-gelap text-putih-kebiruan border-navy-gelap' : 'bg-light-surface-container-low text-navy-gelap border-light-outline-variant hover:border-navy-gelap' }}">
                    Semua
                </a>
                @foreach ($years as $year)
                    <a href="{{ route('berita.index', array_filter(['tahun' => $year, 'q' => $filters['q'] !== '' ? $filters['q'] : null])) }}"
                        class="px-3.5 py-1.5 rounded-full border font-label text-label-sm transition-colors duration-120 tabular-nums {{ $filters['tahun'] === $year ? 'bg-navy-gelap text-putih-kebiruan border-navy-gelap' : 'bg-light-surface-container-low text-navy-gelap border-light-outline-variant hover:border-navy-gelap' }}">
                        {{ $year }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-gutter-xs w-full lg:w-80">
                <div class="relative flex items-center flex-1 min-w-0">
                    <x-public.icon name="search" class="w-5 h-5 text-light-on-surface-variant absolute left-3 pointer-events-none" />
                    <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari berita..." class="w-full pl-10 pr-3.5 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-navy-gelap placeholder:text-light-outline focus:border-navy-gelap focus:ring-2 focus:ring-cyan-terang focus:outline-none">
                </div>
                <button type="submit" class="px-4 py-2 rounded bg-navy-gelap text-putih-kebiruan hover:bg-light-primary-container font-label text-label-md transition-colors duration-120 whitespace-nowrap">
                    Cari
                </button>
            </div>
        </form>
    </section>

    {{-- Daftar Berita --}}
    <section class="py-10 lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-sm">
                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant tabular-nums">
                    Menampilkan {{ $paginator->count() }} dari {{ $paginator->total() }} berita
                </p>
                <span class="font-label text-label-sm lg:text-label-md text-navy-gelap tabular-nums">
                    <span class="lg:hidden">Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
                    <span class="hidden lg:inline">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
                </span>
            </div>

            @if ($paginator->isEmpty())
                <div class="bg-light-surface-container-lowest border border-dashed border-light-outline-variant rounded-md p-10 text-center flex flex-col items-center gap-gutter-sm">
                    <x-public.icon name="search" class="w-10 h-10 text-light-on-surface-variant" />
                    <h2 class="font-title text-title-lg text-navy-gelap">Berita tidak ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Ubah kata kunci atau pilih tahun terbit lain untuk melihat daftar berita.</p>
                    <a href="{{ route('berita.index') }}" class="mt-2 inline-flex items-center px-4 py-2.5 rounded bg-navy-gelap text-putih-kebiruan font-label text-label-lg hover:bg-light-primary-container transition-colors duration-120">
                        Atur Ulang Filter
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($paginator as $item)
                        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                            <img src="{{ \App\Support\MediaUrl::url($item->image, 'images/berita_'.(($item->id % 3) + 1).'.jpg') }}" alt="{{ $item->title }}" class="w-full h-40 lg:h-48 object-cover">
                            <div class="p-4 lg:p-5 flex-1 flex flex-col justify-between gap-gutter-md">
                                <div class="flex flex-col gap-gutter-xs lg:gap-gutter-sm">
                                    <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                        <span class="font-label text-label-sm text-light-secondary">Berita Fakultas</span>
                                        <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ \App\Support\FormatDate::short($item->published_at) }}</span>
                                    </div>
                                    <h2 class="font-title text-title-md lg:text-title-lg text-navy-gelap">{{ $item->title }}</h2>
                                    <p class="font-body text-body-md text-light-on-surface-variant">{{ \App\Support\RichText::excerpt($item->excerpt ?: $item->body, 150) }}</p>
                                </div>
                                <a href="{{ route('berita.show', $item->slug) }}" class="inline-flex items-center justify-between font-label text-label-md lg:text-label-lg text-light-secondary hover:underline pt-2 lg:pt-3 border-t border-light-outline-variant">
                                    <span>Baca Selengkapnya</span>
                                    <x-public.icon name="arrow-forward" class="w-[18px] h-[18px]" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <x-public.pagination :paginator="$paginator" label="berita" />
        </div>
    </section>
@endsection
