@extends('layouts.public')

@section('title', 'Profil Fakultas Teknik — Portal Fakultas Teknik')

@section('content')
    <x-public.page-header
        title="Profil Fakultas Teknik"
        description="Sejarah perjalanan, visi strategis, sambutan pimpinan, dan jajaran yang mengawal mutu pendidikan rekayasa sejak 1968."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => url('/')],
            ['label' => 'Profil'],
        ]"
    />

    {{-- Sambutan Dekan --}}
    <section class="py-10 lg:py-section bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <img src="{{ $profile['dean']['image'] }}" alt="{{ $profile['dean']['name'] }}" class="w-full h-52 lg:h-72 object-cover rounded-md border border-light-outline-variant">
            </div>
            <div class="lg:col-span-8 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                <span class="font-label text-label-sm text-light-secondary">SAMBUTAN DEKAN</span>
                <h2 class="font-title text-title-lg lg:font-headline lg:text-headline-md text-navy-gelap">{{ $profile['dean']['title'] }}</h2>
                <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty">{{ $profile['dean']['greeting'] }}</p>
                <div class="pt-2 lg:pt-3 border-t border-light-outline-variant flex flex-col gap-gutter-xs">
                    <span class="font-title text-title-md text-navy-gelap">{{ $profile['dean']['name'] }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ $profile['dean']['period'] }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Sejarah & Statistik --}}
    <section class="py-10 lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-center">
            <div class="order-2 lg:order-1 lg:col-span-7 flex flex-col gap-gutter-md">
                <span class="font-label text-label-sm text-light-secondary">SEJARAH &amp; IDENTITAS</span>
                <h2 class="font-headline text-headline-sm lg:text-headline-md text-navy-gelap">{{ $profile['historyTitle'] }}</h2>
                @foreach ($profile['history'] as $paragraph)
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $paragraph }}</p>
                @endforeach
                <div class="grid grid-cols-3 gap-gutter-sm lg:gap-gutter-md pt-2">
                    @foreach ($profile['stats'] as $stat)
                        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-2.5 lg:p-4 flex flex-col gap-gutter-xs">
                            <span class="font-headline text-title-md lg:text-headline-md text-navy-gelap tabular-nums">{{ $stat['value'] }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="order-1 lg:order-2 lg:col-span-5">
                <img src="{{ $profile['heroImage'] }}" alt="Gedung utama Fakultas Teknik Kampus Terpadu" class="w-full h-44 lg:h-80 object-cover rounded-md border border-light-outline-variant">
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="py-10 lg:py-section bg-light-surface-container-lowest border-y border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl">
            <div class="lg:col-span-5 bg-navy-gelap text-putih-kebiruan rounded-md p-5 lg:p-8 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                <span class="font-label text-label-sm text-kuning">VISI 2035</span>
                <h2 class="font-title text-title-md lg:text-title-lg text-putih-kebiruan">{{ $profile['vision']['statement'] }}</h2>
                <p class="font-body text-body-sm lg:text-body-md text-putih-kebiruan opacity-90">{{ $profile['vision']['footnote'] }}</p>
            </div>
            <div class="lg:col-span-7 flex flex-col gap-gutter-sm lg:gap-gutter-md justify-center">
                <span class="font-label text-label-sm text-light-secondary">MISI STRATEGIS</span>
                <ul class="flex flex-col gap-gutter-sm">
                    @foreach ($profile['missions'] as $mission)
                        <li class="flex items-start gap-gutter-sm">
                            <x-public.icon name="check-circle" class="w-5 h-5 text-light-secondary mt-0.5" />
                            <span class="font-body text-body-md text-navy-gelap">{{ $mission }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Pimpinan Fakultas --}}
    <section class="py-10 lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-md lg:gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-light-secondary">TATA KELOLA</span>
                <h2 class="font-headline text-headline-sm lg:text-headline-md text-navy-gelap">Pimpinan Fakultas Teknik</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-gutter-md lg:gap-gutter-lg">
                @foreach ($profile['leadership'] as $leader)
                    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col lg:justify-between gap-gutter-md">
                        @if ($leader['photo'])
                            <img src="{{ $leader['photo'] }}" alt="{{ $leader['name'] }}" class="hidden lg:block w-full h-56 object-cover">
                        @endif
                        @unless ($leader['photo'])
                            <div class="hidden lg:flex w-12 h-12 rounded-full bg-light-secondary-container text-light-on-secondary-container items-center justify-center ml-5 mt-5">
                                <x-public.icon name="person" class="w-6 h-6" />
                            </div>
                        @endunless
                        <div class="p-4 lg:p-5 flex flex-col gap-gutter-xs">
                            <div class="flex items-center gap-gutter-sm">
                                @if ($leader['photo'])
                                    <img src="{{ $leader['photo'] }}" alt="{{ $leader['name'] }}" class="lg:hidden w-14 h-14 rounded object-cover shrink-0">
                                @else
                                    <div class="lg:hidden w-10 h-10 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                                        <x-public.icon name="person" class="w-5 h-5" />
                                    </div>
                                @endif
                                <span class="font-label text-label-sm text-light-secondary">{{ $leader['role'] }}</span>
                            </div>
                            <h3 class="font-title text-title-md text-navy-gelap">{{ $leader['name'] }}</h3>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $leader['detail'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
