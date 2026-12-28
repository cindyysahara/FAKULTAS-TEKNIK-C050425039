@extends('layouts.public')

@section('title', $announcement->title.' — Portal Fakultas Teknik')

@section('content')
    <section class="py-6 lg:py-10 bg-latar">
        <div class="max-w-[900px] mx-auto px-gutter-md lg:px-page-margin">
            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-8 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                    <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-sm lg:text-label-md text-light-secondary hover:underline">
                        <x-public.icon name="arrow-back" class="w-4 h-4 lg:w-[18px] lg:h-[18px]" />
                        <span>Kembali ke Daftar Pengumuman</span>
                    </a>
                    <span class="px-2.5 lg:px-3 py-0.5 lg:py-1 rounded-full font-label text-label-sm bg-light-secondary-container text-light-on-secondary-container">Pengumuman</span>
                </div>

                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-navy-gelap text-balance">{{ $announcement->title }}</h1>

                <div class="flex flex-wrap items-center gap-gutter-sm lg:gap-gutter-lg text-light-on-surface-variant pb-3 lg:pb-4 border-b border-light-outline-variant">
                    <span class="font-body text-body-sm tabular-nums">Diterbitkan: {{ \App\Support\FormatDate::long($announcement->published_at) }}</span>
                    <span class="font-body text-body-sm">Oleh: {{ $announcement->user?->name ?? 'Fakultas Teknik' }}</span>
                </div>

                <div class="prose-public">
                    {!! \App\Support\RichText::toHtml($announcement->body) !!}
                </div>
            </article>
        </div>
    </section>
@endsection
