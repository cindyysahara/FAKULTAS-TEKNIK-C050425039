@extends('layouts.public')

@section('title', 'Pengumuman Akademik — Portal Fakultas Teknik')

@section('content')
    <x-public.page-header
        title="Pengumuman Akademik"
        description="Informasi resmi terkait jadwal yudisium, pemeliharaan laboratorium, beasiswa, dan administrasi akademik Fakultas Teknik."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => url('/')],
            ['label' => 'Pengumuman'],
        ]"
    />

    <section class="py-10 lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-sm">
                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant tabular-nums">
                    Menampilkan {{ $paginator->count() }} dari {{ $paginator->total() }} pengumuman
                </p>
                <span class="font-label text-label-sm lg:text-label-md text-navy-gelap tabular-nums">
                    <span class="lg:hidden">Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
                    <span class="hidden lg:inline">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
                </span>
            </div>

            @if ($paginator->isEmpty())
                <div class="bg-light-surface-container-lowest border border-dashed border-light-outline-variant rounded-md p-10 text-center flex flex-col items-center gap-gutter-sm">
                    <x-public.icon name="megaphone" class="w-10 h-10 text-light-on-surface-variant" />
                    <h2 class="font-title text-title-lg text-navy-gelap">Belum ada pengumuman</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Pengumuman resmi fakultas akan tampil di halaman ini setelah diterbitkan.</p>
                </div>
            @else
                <div class="flex flex-col gap-gutter-md">
                    @foreach ($paginator as $item)
                        <a href="{{ route('pengumuman.show', $item['slug']) }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-6 flex items-start justify-between gap-gutter-md hover:border-navy-gelap transition-colors duration-120 group">
                            <div class="flex flex-col gap-gutter-xs lg:gap-gutter-sm min-w-0">
                                <div class="flex flex-wrap items-center gap-gutter-xs lg:gap-gutter-sm">
                                    <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $item['badgeClass'] }}">{{ $item['badgeLabel'] }}</span>
                                    <span class="font-label text-label-sm text-light-secondary tabular-nums">{{ $item['dateLabel'] }} • {{ $item['category'] }}</span>
                                </div>
                                <h2 class="font-title text-title-md lg:text-title-lg text-navy-gelap group-hover:text-light-secondary">{{ $item['title'] }}</h2>
                                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant">{{ $item['excerpt'] }}</p>
                            </div>
                            <x-public.icon name="arrow-forward" class="w-5 h-5 lg:w-[22px] lg:h-[22px] text-light-secondary mt-0.5" />
                        </a>
                    @endforeach
                </div>
            @endif

            <x-public.pagination :paginator="$paginator" label="pengumuman" />
        </div>
    </section>
@endsection
