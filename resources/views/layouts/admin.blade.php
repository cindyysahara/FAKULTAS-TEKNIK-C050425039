@extends('layouts.public')

@section('title', ($title ?? 'Admin') . ' — Portal Fakultas Teknik')

@section('admin_layout')
    @php
        $isAdmin = auth()->user()?->isAdmin() ?? false;
        $navItems = [
            ['label' => 'Dasbor', 'url' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'show' => true],
            ['label' => 'Berita', 'url' => route('admin.posts.index'), 'active' => request()->routeIs('admin.posts.*'), 'show' => true],
            ['label' => 'Pengumuman', 'url' => route('admin.announcements.index'), 'active' => request()->routeIs('admin.announcements.*'), 'show' => true],
            ['label' => 'Laboratorium', 'url' => route('admin.laboratories.index'), 'active' => request()->routeIs('admin.laboratories.*'), 'show' => $isAdmin],
            ['label' => 'Jadwal Lab', 'url' => route('admin.lab-schedules.index'), 'active' => request()->routeIs('admin.lab-schedules.*'), 'show' => $isAdmin],
            ['label' => 'Program Studi', 'url' => route('admin.study-programs.index'), 'active' => request()->routeIs('admin.study-programs.*'), 'show' => $isAdmin],
            ['label' => 'Fasilitas', 'url' => route('admin.facilities.index'), 'active' => request()->routeIs('admin.facilities.*'), 'show' => $isAdmin],
            ['label' => 'Profil Fakultas', 'url' => route('admin.site-profile.edit'), 'active' => request()->routeIs('admin.site-profile.*'), 'show' => $isAdmin],
            ['label' => 'Pengguna', 'url' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*'), 'show' => $isAdmin],
        ];
    @endphp

    <section id="konten-utama" tabindex="-1" class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col gap-4 border-b border-light-outline-variant pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="font-label text-label-sm uppercase tracking-[0.12em] text-navy-gelap">Panel Admin</p>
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
            @foreach ($navItems as $item)
                @if ($item['show'])
                    <a href="{{ $item['url'] }}" class="inline-flex min-h-11 items-center rounded-md px-4 py-2 font-label text-label-md {{ $item['active'] ? 'bg-navy-gelap text-putih-kebiruan' : 'border border-light-outline text-navy-gelap hover:bg-latar' }}">{{ $item['label'] }}</a>
                @endif
            @endforeach
        </nav>

        @if (session('status'))
            <div class="mb-6 rounded-md border border-success bg-success-container px-4 py-3 text-body-sm text-on-success-container" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-md border border-light-error bg-light-error-container px-4 py-3 text-body-sm text-light-on-error-container" role="alert">
                {{ session('error') }}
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
