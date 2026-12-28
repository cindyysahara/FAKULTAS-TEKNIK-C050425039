@extends('layouts.public')

@section('title', ($title ?? 'Admin') . ' — Portal Fakultas Teknik')

@section('content')
    <section id="konten-utama" tabindex="-1" class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col gap-4 border-b border-light-outline-variant pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="font-label text-label-sm uppercase tracking-[0.12em] text-biru">Panel Admin</p>
                <h1 class="mt-2 font-title text-headline-lg-mobile text-navy-gelap sm:text-headline-lg">{{ $heading ?? 'Admin' }}</h1>
                @isset($subheading)
                    <p class="mt-2 text-body-md text-light-on-surface-variant">{{ $subheading }}</p>
                @endisset
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @yield('actions')
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-md border border-light-outline px-4 py-2 font-label text-label-md text-navy-gelap transition hover:bg-latar focus:outline-none focus:ring-2 focus:ring-cyan-terang">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <nav aria-label="Menu admin" class="mb-6 flex flex-wrap gap-2">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-11 items-center rounded-md px-4 py-2 font-label text-label-md {{ request()->routeIs('admin.dashboard') ? 'bg-biru text-putih' : 'border border-light-outline text-navy-gelap hover:bg-latar' }}">Dasbor</a>
            <a href="{{ route('admin.laboratories.index') }}" class="inline-flex min-h-11 items-center rounded-md px-4 py-2 font-label text-label-md {{ request()->routeIs('admin.laboratories.*') ? 'bg-biru text-putih' : 'border border-light-outline text-navy-gelap hover:bg-latar' }}">Laboratorium</a>
            <a href="{{ route('admin.lab-schedules.index') }}" class="inline-flex min-h-11 items-center rounded-md px-4 py-2 font-label text-label-md {{ request()->routeIs('admin.lab-schedules.*') ? 'bg-biru text-putih' : 'border border-light-outline text-navy-gelap hover:bg-latar' }}">Jadwal Lab</a>
        </nav>

        @if (session('status'))
            <div class="mb-6 rounded-md border border-success bg-success-container px-4 py-3 text-body-sm text-on-success-container" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-md border border-light-error bg-light-error-container px-4 py-3 text-body-sm text-light-on-error-container" role="alert">
                <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </section>
@endsection
