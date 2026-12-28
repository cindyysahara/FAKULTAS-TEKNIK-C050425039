@extends('layouts.public')

@section('title', 'Program Studi Fakultas Teknik — Portal Fakultas Teknik')

@section('content')
    <x-public.page-header
        title="Program Studi Fakultas Teknik"
        description="Daftar program studi di lingkungan Fakultas Teknik beserta jenjang pendidikan, deskripsi, dan laboratorium pendukungnya."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => url('/')],
            ['label' => 'Program Studi'],
        ]"
    />

    {{-- Filter & Pencarian --}}
    <section class="py-5 lg:py-6 bg-light-surface-container-lowest border-b border-light-outline-variant">
        <form method="GET" action="{{ route('program-studi.index') }}" role="search" class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col lg:flex-row lg:items-center lg:justify-between gap-gutter-md lg:gap-gutter-lg">
            @if ($filters['filter'] !== 'semua')
                <input type="hidden" name="filter" value="{{ $filters['filter'] }}">
            @endif

            <div class="flex flex-wrap items-center gap-gutter-xs lg:gap-gutter-sm" role="group" aria-label="Filter jenjang program studi">
                <a href="{{ route('program-studi.index', array_filter(['q' => $filters['q'] !== '' ? $filters['q'] : null])) }}"
                    class="px-3.5 py-1.5 rounded-full border font-label text-label-sm transition-colors duration-120 {{ $filters['filter'] === 'semua' ? 'bg-navy-gelap text-putih-kebiruan border-navy-gelap' : 'bg-light-surface-container-low text-navy-gelap border-light-outline-variant hover:border-navy-gelap' }}">
                    Semua Jenjang ({{ $totalPrograms }})
                </a>
                @foreach ($degrees as $degree)
                    <a href="{{ route('program-studi.index', array_filter(['filter' => $degree, 'q' => $filters['q'] !== '' ? $filters['q'] : null])) }}"
                        class="px-3.5 py-1.5 rounded-full border font-label text-label-sm transition-colors duration-120 {{ $filters['filter'] === $degree ? 'bg-navy-gelap text-putih-kebiruan border-navy-gelap' : 'bg-light-surface-container-low text-navy-gelap border-light-outline-variant hover:border-navy-gelap' }}">
                        Jenjang {{ $degree }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-gutter-xs w-full lg:w-80">
                <div class="relative flex items-center flex-1 min-w-0">
                    <x-public.icon name="search" class="w-5 h-5 text-light-on-surface-variant absolute left-3 pointer-events-none" />
                    <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari program studi..." class="w-full pl-10 pr-3.5 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-navy-gelap placeholder:text-light-outline focus:border-navy-gelap focus:ring-2 focus:ring-cyan-terang focus:outline-none">
                </div>
                <button type="submit" class="px-4 py-2 rounded bg-navy-gelap text-putih-kebiruan hover:bg-light-primary-container font-label text-label-md transition-colors duration-120 whitespace-nowrap">
                    Cari
                </button>
            </div>
        </form>
    </section>

    {{-- Grid Program Studi --}}
    <section class="py-10 lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-md lg:gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-sm">
                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant tabular-nums">
                    Menampilkan {{ $paginator->count() }} dari {{ $paginator->total() }} program studi
                </p>
                <span class="font-label text-label-sm lg:text-label-md text-navy-gelap tabular-nums">
                    <span class="lg:hidden">Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
                    <span class="hidden lg:inline">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
                </span>
            </div>

            @if ($paginator->isEmpty())
                <div class="bg-light-surface-container-lowest border border-dashed border-light-outline-variant rounded-md p-10 text-center flex flex-col items-center gap-gutter-sm">
                    <x-public.icon name="school" class="w-10 h-10 text-light-on-surface-variant" />
                    <h2 class="font-title text-title-lg text-navy-gelap">Program studi tidak ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Ubah kata kunci pencarian atau pilih filter jenjang lain.</p>
                    <a href="{{ route('program-studi.index') }}" class="mt-2 inline-flex items-center px-4 py-2.5 rounded bg-navy-gelap text-putih-kebiruan font-label text-label-lg hover:bg-light-primary-container transition-colors duration-120">
                        Atur Ulang Filter
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($paginator as $program)
                        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                            @if ($program->image)
                                <img src="{{ \App\Support\MediaUrl::url($program->image) }}" alt="{{ $program->name }}" class="w-full h-40 object-cover">
                            @endif
                            <div class="p-4 lg:p-6 flex-1 flex flex-col justify-between gap-gutter-md">
                                <div class="flex flex-col gap-gutter-xs lg:gap-gutter-sm">
                                    <div class="flex items-center justify-between gap-gutter-xs">
                                        @unless ($program->image)
                                            <div class="w-10 h-10 lg:w-11 lg:h-11 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                                                <x-public.icon name="school" class="w-5 h-5 lg:w-6 lg:h-6" />
                                            </div>
                                        @endunless
                                        <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm bg-light-secondary-container text-light-on-secondary-container">Jenjang {{ $program->degree }}</span>
                                    </div>
                                    <h2 class="font-title text-title-md lg:text-title-lg text-navy-gelap pt-1">{{ $program->name }}</h2>
                                    <p class="font-body text-body-md text-light-on-surface-variant">{{ \App\Support\RichText::excerpt($program->description, 150) }}</p>
                                </div>
                                <div class="pt-3 lg:pt-4 border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                                    <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $program->laboratories_count }} Laboratorium</span>
                                    <a href="{{ route('program-studi.show', $program->slug) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md lg:text-label-lg text-light-secondary hover:underline whitespace-nowrap">
                                        <span>Detail Prodi</span>
                                        <x-public.icon name="arrow-forward" class="w-[18px] h-[18px]" />
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <x-public.pagination :paginator="$paginator" label="program studi" />
        </div>
    </section>
@endsection
