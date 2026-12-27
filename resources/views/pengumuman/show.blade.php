@extends('layouts.public')

@section('title', $announcement['title'].' — Portal Fakultas Teknik')

@section('content')
    <section class="py-6 lg:py-10 bg-latar">
        <div class="max-w-[900px] mx-auto px-gutter-md lg:px-page-margin">
            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-8 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                    <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-sm lg:text-label-md text-light-secondary hover:underline">
                        <x-public.icon name="arrow-back" class="w-4 h-4 lg:w-[18px] lg:h-[18px]" />
                        <span>Kembali ke Daftar Pengumuman</span>
                    </a>
                    <span class="px-2.5 lg:px-3 py-0.5 lg:py-1 rounded-full font-label text-label-sm {{ $announcement['badgeClass'] }}">{{ $announcement['badgeLabel'] }}</span>
                </div>

                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-navy-gelap text-balance">{{ $announcement['title'] }}</h1>

                <div class="flex flex-wrap items-center gap-gutter-sm lg:gap-gutter-lg text-light-on-surface-variant pb-3 lg:pb-4 border-b border-light-outline-variant">
                    <span class="font-body text-body-sm tabular-nums">Diterbitkan: {{ $announcement['fullDateLabel'] }}</span>
                    <span class="font-body text-body-sm">{{ $announcement['author'] }}</span>
                </div>

                <div class="flex flex-col gap-gutter-sm lg:gap-gutter-md max-w-prose">
                    @foreach ($announcement['body'] as $paragraph)
                        <p class="font-body text-body-md lg:text-body-lg {{ $loop->first ? 'text-navy-gelap' : 'text-light-on-surface-variant' }} text-pretty">{{ $paragraph }}</p>
                    @endforeach

                    @if (count($announcement['checklist']) > 0)
                        <h2 class="font-title text-title-sm lg:text-title-md text-navy-gelap pt-2">Persyaratan Berkas:</h2>
                        <ul class="list-disc pl-5 flex flex-col gap-gutter-xs font-body text-body-sm lg:text-body-md text-light-on-surface-variant">
                            @foreach ($announcement['checklist'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </article>
        </div>
    </section>
@endsection
