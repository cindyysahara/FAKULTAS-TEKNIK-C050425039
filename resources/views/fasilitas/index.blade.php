@extends('layouts.public')

@section('title', 'Fasilitas Kampus — Portal Fakultas Teknik')

@section('content')
    <x-public.page-header
        title="Fasilitas Kampus & Sarana Penunjang"
        mobileTitle="Fasilitas Kampus"
        description="Sarana akademik modern untuk mendukung perkuliahan interaktif, riset kolaboratif, serta aktivitas kemahasiswaan."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => url('/')],
            ['label' => 'Fasilitas'],
        ]"
    />

    <section class="py-10 lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-md">
            <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant tabular-nums">
                Menampilkan {{ count($facilities) }} fasilitas utama Fakultas Teknik
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($facilities as $facility)
                    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                        <img src="{{ $facility['image'] }}" alt="{{ $facility['imageAlt'] }}" class="w-full h-40 lg:h-48 object-cover">
                        <div class="p-4 lg:p-5 flex-1 flex flex-col gap-gutter-xs lg:gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-secondary">{{ $facility['location'] }}</span>
                            <h2 class="font-title text-title-md lg:text-title-lg text-navy-gelap">{{ $facility['name'] }}</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
