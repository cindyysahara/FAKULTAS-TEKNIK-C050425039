@extends('layouts.public')

@section('title', $news['title'].' — Portal Fakultas Teknik')

@section('content')
    <section class="py-6 lg:py-10 bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-start">
            <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-8 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-sm lg:text-label-md text-light-secondary hover:underline">
                        <x-public.icon name="arrow-back" class="w-4 h-4 lg:w-[18px] lg:h-[18px]" />
                        <span>Kembali ke Daftar Berita</span>
                    </a>
                    <span class="px-2.5 lg:px-3 py-0.5 lg:py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">{{ $news['category'] }}</span>
                </div>

                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-navy-gelap text-balance">{{ $news['title'] }}</h1>

                <div class="flex flex-wrap items-center gap-gutter-sm lg:gap-gutter-lg text-light-on-surface-variant pb-3 lg:pb-4 border-b border-light-outline-variant">
                    <span class="font-body text-body-sm tabular-nums">{{ $news['fullDateLabel'] }}</span>
                    <span class="font-body text-body-sm">Oleh: {{ $news['author'] }}</span>
                </div>

                <img src="{{ $news['image'] }}" alt="{{ $news['imageAlt'] }}" class="w-full h-48 lg:h-[380px] object-cover rounded-md">

                <div class="flex flex-col gap-gutter-sm lg:gap-gutter-md max-w-prose">
                    @foreach ($news['body'] as $paragraph)
                        <p class="font-body text-body-md lg:text-body-lg {{ $loop->first ? 'text-navy-gelap' : 'text-light-on-surface-variant' }} text-pretty">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </article>

            <aside class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                <h2 class="font-title text-title-md lg:text-title-lg text-navy-gelap pb-3 border-b border-light-outline-variant">Berita Terkait</h2>
                @foreach ($relatedNews as $related)
                    <a href="{{ route('berita.show', $related['slug']) }}" class="flex flex-col gap-gutter-xs p-3 rounded bg-light-surface-container-low hover:bg-light-surface-container transition-colors duration-120">
                        <span class="font-label text-label-sm text-light-secondary tabular-nums">{{ $related['dateLabel'] }} • {{ $related['category'] }}</span>
                        <h3 class="font-title text-title-sm lg:text-title-md text-navy-gelap">{{ $related['title'] }}</h3>
                    </a>
                @endforeach
                <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-xs pt-2 font-label text-label-md text-light-secondary hover:underline">
                    <span>Lihat Semua Berita</span>
                    <x-public.icon name="arrow-forward" class="w-4 h-4" />
                </a>
            </aside>
        </div>
    </section>
@endsection
