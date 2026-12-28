@extends('layouts.admin', [
    'title' => 'Dasbor',
    'heading' => 'Dasbor',
    'subheading' => 'Ringkasan pengelolaan konten portal Fakultas Teknik.',
])

@section('content')
    <div class="mb-6 rounded-md border border-light-outline-variant bg-putih-kebiruan px-5 py-4 text-body-md text-light-on-surface-variant">
        Anda masuk sebagai <span class="font-semibold text-navy-gelap">{{ auth()->user()->name }}</span>
        ({{ auth()->user()->role }}).
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-5 shadow-sm">
            <p class="font-label text-label-md text-light-on-surface-variant">Berita</p>
            <p class="mt-2 font-title text-headline-lg text-navy-gelap">{{ $stats['posts'] }}</p>
        </div>
        <div class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-5 shadow-sm">
            <p class="font-label text-label-md text-light-on-surface-variant">Pengumuman</p>
            <p class="mt-2 font-title text-headline-lg text-navy-gelap">{{ $stats['announcements'] }}</p>
        </div>
        <div class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-5 shadow-sm">
            <p class="font-label text-label-md text-light-on-surface-variant">Laboratorium</p>
            <p class="mt-2 font-title text-headline-lg text-navy-gelap">{{ $stats['laboratories'] }}</p>
        </div>
        <div class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-5 shadow-sm">
            <p class="font-label text-label-md text-light-on-surface-variant">Jadwal Mendatang</p>
            <p class="mt-2 font-title text-headline-lg text-navy-gelap">{{ $stats['upcomingSchedules'] }}</p>
        </div>
    </div>

    <h2 class="mt-8 font-title text-title-lg text-navy-gelap">Pintasan Pengelolaan</h2>
    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('admin.posts.index') }}" class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-5 transition hover:border-navy-gelap">
            <p class="font-title text-title-md text-navy-gelap">Kelola Berita</p>
            <p class="mt-2 text-body-sm text-light-on-surface-variant">Tulis, ubah, dan jadwalkan terbit berita fakultas.</p>
        </a>
        <a href="{{ route('admin.announcements.index') }}" class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-5 transition hover:border-navy-gelap">
            <p class="font-title text-title-md text-navy-gelap">Kelola Pengumuman</p>
            <p class="mt-2 text-body-sm text-light-on-surface-variant">Kelola pengumuman resmi untuk warga fakultas.</p>
        </a>

        @if (auth()->user()?->isAdmin())
            <a href="{{ route('admin.laboratories.index') }}" class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-5 transition hover:border-navy-gelap">
                <p class="font-title text-title-md text-navy-gelap">Kelola Laboratorium</p>
                <p class="mt-2 text-body-sm text-light-on-surface-variant">Kelola data laboratorium dan unggah foto.</p>
            </a>
            <a href="{{ route('admin.lab-schedules.index') }}" class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-5 transition hover:border-navy-gelap">
                <p class="font-title text-title-md text-navy-gelap">Kelola Jadwal Lab</p>
                <p class="mt-2 text-body-sm text-light-on-surface-variant">Kelola jadwal pemakaian laboratorium.</p>
            </a>
            <a href="{{ route('admin.study-programs.index') }}" class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-5 transition hover:border-navy-gelap">
                <p class="font-title text-title-md text-navy-gelap">Kelola Program Studi</p>
                <p class="mt-2 text-body-sm text-light-on-surface-variant">Perbarui daftar program studi dan jenjangnya.</p>
            </a>
            <a href="{{ route('admin.facilities.index') }}" class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-5 transition hover:border-navy-gelap">
                <p class="font-title text-title-md text-navy-gelap">Kelola Fasilitas</p>
                <p class="mt-2 text-body-sm text-light-on-surface-variant">Kelola informasi fasilitas fakultas.</p>
            </a>
            <a href="{{ route('admin.site-profile.edit') }}" class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-5 transition hover:border-navy-gelap">
                <p class="font-title text-title-md text-navy-gelap">Ubah Profil Fakultas</p>
                <p class="mt-2 text-body-sm text-light-on-surface-variant">Perbarui sambutan dekan, visi, dan misi.</p>
            </a>
            <a href="{{ route('admin.users.index') }}" class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-5 transition hover:border-navy-gelap">
                <p class="font-title text-title-md text-navy-gelap">Kelola Pengguna</p>
                <p class="mt-2 text-body-sm text-light-on-surface-variant">Kelola akun admin dan editor portal.</p>
            </a>
        @endif
    </div>
@endsection
