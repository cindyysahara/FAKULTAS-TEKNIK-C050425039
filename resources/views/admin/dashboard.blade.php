@extends('layouts.public')

@section('title', 'Dasbor Admin — Portal Fakultas Teknik')

@section('content')
    <section id="konten-utama" tabindex="-1" class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col gap-4 border-b border-light-outline-variant pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="font-label text-label-sm uppercase tracking-[0.12em] text-biru">Panel Admin</p>
                <h1 class="mt-2 font-title text-headline-lg-mobile text-navy-gelap sm:text-headline-lg">Dasbor</h1>
                <p class="mt-2 text-body-md text-light-on-surface-variant">Ringkasan pengelolaan konten portal Fakultas Teknik.</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="inline-flex min-h-11 items-center rounded-md border border-light-outline px-4 py-2 font-label text-label-md text-navy-gelap transition hover:bg-latar focus:outline-none focus:ring-2 focus:ring-cyan-terang">
                    Keluar
                </button>
            </form>
        </div>

        <nav aria-label="Menu admin" class="mb-6 flex flex-wrap gap-2">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-11 items-center rounded-md bg-biru px-4 py-2 font-label text-label-md text-putih">Dasbor</a>
            @if (auth()->user()?->isAdmin())
                <a href="{{ route('admin.laboratories.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-light-outline px-4 py-2 font-label text-label-md text-navy-gelap hover:bg-latar">Laboratorium</a>
                <a href="{{ route('admin.lab-schedules.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-light-outline px-4 py-2 font-label text-label-md text-navy-gelap hover:bg-latar">Jadwal Lab</a>
            @endif
        </nav>

        <div class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
            <p class="text-body-md text-light-on-surface-variant">
                Anda masuk sebagai <span class="font-semibold text-navy-gelap">{{ auth()->user()->name }}</span>
                ({{ auth()->user()->role }}).
            </p>

            @if (auth()->user()?->isAdmin())
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <a href="{{ route('admin.laboratories.index') }}" class="rounded-md border border-light-outline-variant bg-latar p-5 transition hover:border-biru">
                        <p class="font-title text-title-lg text-navy-gelap">Laboratorium</p>
                        <p class="mt-2 text-body-sm text-light-on-surface-variant">Kelola data laboratorium dan unggah foto.</p>
                    </a>
                    <a href="{{ route('admin.lab-schedules.index') }}" class="rounded-md border border-light-outline-variant bg-latar p-5 transition hover:border-biru">
                        <p class="font-title text-title-lg text-navy-gelap">Jadwal Lab</p>
                        <p class="mt-2 text-body-sm text-light-on-surface-variant">Kelola jadwal pemakaian laboratorium.</p>
                    </a>
                </div>
            @else
                <p class="mt-4 text-body-sm text-light-on-surface-variant">Menu pengelolaan laboratorium dan jadwal hanya tersedia untuk admin.</p>
            @endif
        </div>
    </section>
@endsection
