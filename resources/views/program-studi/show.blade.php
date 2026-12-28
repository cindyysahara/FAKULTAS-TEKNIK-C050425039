@extends('layouts.public')

@section('title', $program->name.' — Portal Fakultas Teknik')

@section('content')
    <x-public.page-header
        title="{{ $program->name }}"
        description="{{ \App\Support\RichText::excerpt($program->description, 180) }}"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => url('/')],
            ['label' => 'Program Studi', 'url' => route('program-studi.index')],
            ['label' => $program->name],
        ]"
    >
        <span class="px-3 py-1 rounded-full bg-cyan-terang text-on-cyan-terang font-label text-label-sm">Jenjang {{ $program->degree }}</span>
    </x-public.page-header>

    <section class="py-10 lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-start">
            <div class="lg:col-span-8 flex flex-col gap-gutter-md lg:gap-gutter-lg min-w-0">
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                    <h2 class="font-title text-title-md lg:text-title-lg text-navy-gelap">Tentang Program Studi</h2>
                    <div class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty whitespace-pre-line">{{ $program->description }}</div>
                </div>

                @if ($program->image)
                    <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                        <img src="{{ \App\Support\MediaUrl::url($program->image) }}" alt="{{ $program->name }}" class="w-full h-48 lg:h-80 object-cover">
                    </div>
                @endif

                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                    <div class="flex items-center justify-between gap-gutter-sm">
                        <h2 class="font-title text-title-md lg:text-title-lg text-navy-gelap">Laboratorium Program Studi</h2>
                        <span class="font-label text-label-sm text-light-secondary tabular-nums">{{ $program->laboratories->count() }} Lab</span>
                    </div>
                    @if ($program->laboratories->isEmpty())
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada laboratorium yang terhubung dengan program studi ini.</p>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
                            @foreach ($program->laboratories as $lab)
                                <a href="{{ route('laboratorium.show', $lab->slug) }}" class="bg-light-surface-container-low rounded p-3 lg:p-4 flex flex-col gap-gutter-xs hover:bg-light-surface-container transition-colors duration-120">
                                    <span class="font-title text-title-sm text-navy-gelap">{{ $lab->name }}</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ $lab->location }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <aside class="lg:col-span-4 flex flex-col gap-gutter-md lg:gap-gutter-lg min-w-0">
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                    <h3 class="font-title text-title-md text-navy-gelap">Informasi Program Studi</h3>
                    <dl class="flex flex-col">
                        <div class="flex items-center justify-between gap-gutter-xs py-2 border-b border-light-outline-variant">
                            <dt class="font-body text-body-sm text-light-on-surface-variant">Jenjang</dt>
                            <dd class="font-title text-title-sm text-navy-gelap">{{ $program->degree }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-xs py-2 border-b border-light-outline-variant">
                            <dt class="font-body text-body-sm text-light-on-surface-variant">Jumlah Laboratorium</dt>
                            <dd class="font-title text-title-sm text-navy-gelap tabular-nums">{{ $program->laboratories->count() }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('laboratorium.index', ['prodi' => $program->slug]) }}" class="inline-flex items-center gap-gutter-xs pt-1 font-label text-label-md text-light-secondary hover:underline">
                        <span>Lihat Direktori Laboratorium</span>
                        <x-public.icon name="arrow-forward" class="w-4 h-4" />
                    </a>
                </div>

                <a href="{{ route('program-studi.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:underline">
                    <x-public.icon name="arrow-back" class="w-4 h-4" />
                    <span>Kembali ke Daftar Program Studi</span>
                </a>
            </aside>
        </div>
    </section>
@endsection
