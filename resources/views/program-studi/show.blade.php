@extends('layouts.public')

@section('title', 'Program Studi '.$program['programKey'].' — Portal Fakultas Teknik')

@section('content')
    <x-public.page-header
        title="Program Studi {{ $program['programKey'] }}"
        mobileTitle="{{ $program['programKey'] }} ({{ $program['degree'] }})"
        description="{{ $program['description'] }}"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => url('/')],
            ['label' => 'Program Studi', 'url' => route('program-studi.index')],
            ['label' => $program['programKey']],
        ]"
    >
        <div class="flex flex-wrap items-center gap-gutter-xs lg:gap-gutter-sm">
            <span class="px-3 py-1 rounded-full bg-cyan-terang text-on-cyan-terang font-label text-label-sm">Sarjana ({{ $program['degree'] }})</span>
            <span class="px-3 py-1 rounded-full bg-kuning text-on-kuning font-label text-label-sm">Akreditasi {{ $program['accreditationShort'] }}</span>
        </div>
    </x-public.page-header>

    <section class="py-10 lg:py-section bg-latar">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-start">
            <div class="lg:col-span-8 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                {{-- Profil & Konsentrasi --}}
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                    <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                        <h2 class="font-title text-title-md lg:text-title-lg text-navy-gelap">Profil &amp; Capaian Lulusan</h2>
                        <span class="font-label text-label-sm text-light-secondary tabular-nums">{{ $program['credits'] }} SKS • {{ $program['semesters'] }} Semester</span>
                    </div>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $program['profile'] }}</p>
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-sm pt-2">
                        @foreach ($program['concentrations'] as $concentration)
                            <div class="bg-light-surface-container-low rounded p-3 lg:p-4 flex flex-col gap-gutter-xs">
                                <span class="font-title text-title-sm text-navy-gelap">{{ $concentration['title'] }}</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $concentration['description'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Struktur Mata Kuliah Inti --}}
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden">
                    <div class="p-4 lg:p-6 border-b border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                        <h2 class="font-title text-title-md lg:text-title-lg text-navy-gelap">Struktur Mata Kuliah Inti</h2>
                        <span class="font-label text-label-sm text-light-secondary tabular-nums">Kurikulum 2025</span>
                    </div>
                    <div class="hidden lg:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                                <tr>
                                    <th scope="col" class="px-6 py-3 font-label text-label-sm text-navy-gelap">Kode</th>
                                    <th scope="col" class="px-6 py-3 font-label text-label-sm text-navy-gelap">Mata Kuliah</th>
                                    <th scope="col" class="px-6 py-3 font-label text-label-sm text-navy-gelap">Semester</th>
                                    <th scope="col" class="px-6 py-3 font-label text-label-sm text-navy-gelap text-right">SKS</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-light-outline-variant">
                                @foreach ($program['courses'] as $course)
                                    <tr>
                                        <td class="px-6 py-3.5 font-body text-body-md text-navy-gelap tabular-nums">{{ $course['code'] }}</td>
                                        <td class="px-6 py-3.5 font-title text-title-sm text-navy-gelap">{{ $course['name'] }}</td>
                                        <td class="px-6 py-3.5 font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $course['semester'] }}</td>
                                        <td class="px-6 py-3.5 font-body text-body-md text-navy-gelap text-right tabular-nums">{{ $course['sks'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="flex lg:hidden flex-col gap-gutter-sm p-4">
                        @foreach ($program['courses'] as $course)
                            <div class="p-3 bg-light-surface-container-low rounded flex items-center justify-between gap-gutter-sm">
                                <div class="flex flex-col gap-gutter-xs min-w-0">
                                    <span class="font-title text-title-sm text-navy-gelap">{{ $course['name'] }}</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $course['code'] }} • {{ $course['semester'] }}</span>
                                </div>
                                <span class="font-label text-label-sm text-light-secondary tabular-nums shrink-0">{{ $course['sks'] }} SKS</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-4 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                    <h3 class="font-title text-title-md text-navy-gelap">Informasi Program Studi</h3>
                    <dl class="flex flex-col">
                        @php
                            $info = [
                                ['Gelar Lulusan', $program['degreeFull']],
                                ['Beban Studi', $program['credits'].' SKS ('.$program['semesters'].' Semester)'],
                                ['Ketua Program Studi', $program['head']],
                                ['Masa Berlaku Akreditasi', $program['accreditationPeriod']],
                            ];
                        @endphp
                        @foreach ($info as [$label, $value])
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-gutter-xs py-2 border-b border-light-outline-variant last:border-b-0">
                                <dt class="font-body text-body-sm text-light-on-surface-variant">{{ $label }}</dt>
                                <dd class="font-title text-title-sm text-navy-gelap tabular-nums sm:text-right">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                    <div class="flex items-center justify-between gap-gutter-sm">
                        <h3 class="font-title text-title-md text-navy-gelap">Laboratorium Pendukung</h3>
                        <span class="font-label text-label-sm text-light-secondary tabular-nums">{{ $program['labCount'] }} Lab</span>
                    </div>
                    <ul class="flex flex-col gap-gutter-xs">
                        @foreach ($program['laboratories'] as $lab)
                            <li class="flex items-center justify-between gap-gutter-sm text-body-md text-navy-gelap py-1.5 border-b border-light-outline-variant last:border-b-0">
                                <a href="{{ route('laboratorium.show', $lab['slug']) }}" class="hover:text-light-secondary hover:underline">{{ $lab['name'] }}</a>
                                <a href="{{ route('laboratorium.show', $lab['slug']) }}" class="font-label text-label-sm text-light-secondary hover:underline shrink-0">Lihat Lab</a>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('laboratorium.index', ['prodi' => $program['programKey']]) }}" class="inline-flex items-center gap-gutter-xs pt-1 font-label text-label-md text-light-secondary hover:underline">
                        <span>Lihat Direktori Laboratorium</span>
                        <x-public.icon name="arrow-forward" class="w-4 h-4" />
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
