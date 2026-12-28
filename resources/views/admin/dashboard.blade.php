@extends('layouts.public')

@section('title', 'Dasbor Admin — Portal Fakultas Teknik')

@section('content')
    <section id="konten-utama" tabindex="-1" class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
            <p class="font-label text-label-sm uppercase tracking-[0.12em] text-biru">Panel Admin</p>
            <h1 class="mt-3 font-title text-headline-lg-mobile text-navy-gelap sm:text-headline-lg">Dasbor</h1>
            <p class="mt-3 text-body-md text-light-on-surface-variant">
                Anda masuk sebagai <span class="font-semibold text-navy-gelap">{{ auth()->user()->name }}</span>
                ({{ auth()->user()->role }}).
            </p>

            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button
                    type="submit"
                    class="inline-flex min-h-11 items-center justify-center rounded-md border border-light-outline px-5 py-2.5 font-label text-label-lg text-navy-gelap transition hover:bg-latar focus:outline-none focus:ring-2 focus:ring-cyan-terang"
                >
                    Keluar
                </button>
            </form>
        </div>
    </section>
@endsection
