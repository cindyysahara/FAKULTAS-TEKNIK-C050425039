@extends('layouts.public')

@section('title', 'Masuk Admin — Portal Fakultas Teknik')

@section('content')
    <section id="konten-utama" tabindex="-1" class="mx-auto flex min-h-[calc(100vh-10rem)] max-w-7xl items-center px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-md rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm sm:p-8">
            <p class="font-label text-label-sm uppercase tracking-[0.12em] text-navy-gelap">Portal Admin</p>
            <h1 class="mt-3 font-title text-headline-lg-mobile text-navy-gelap sm:text-headline-lg">Masuk</h1>
            <p class="mt-3 text-body-md text-light-on-surface-variant">
                Gunakan akun admin atau editor untuk mengelola konten portal.
            </p>

            @if ($errors->any())
                <div class="mt-6 rounded-md border border-light-error bg-light-error-container px-4 py-3 text-body-sm text-light-on-error-container" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block font-label text-label-md text-navy-gelap">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
                        placeholder="nama@fakultas-teknik.ac.id"
                    >
                </div>

                <div>
                    <label for="password" class="block font-label text-label-md text-navy-gelap">Kata sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
                        placeholder="Masukkan kata sandi"
                    >
                </div>

                <label class="flex min-h-11 items-center gap-3 text-body-sm text-light-on-surface-variant">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        @checked(old('remember'))
                        class="h-4 w-4 rounded border-light-outline text-navy-gelap focus:ring-cyan-terang"
                    >
                    <span>Ingat saya</span>
                </label>

                <button
                    type="submit"
                    class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-navy-gelap px-5 py-2.5 font-label text-label-lg text-putih-kebiruan transition hover:bg-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang focus:ring-offset-2"
                >
                    Masuk
                </button>
            </form>

            <p class="mt-6 text-body-sm text-light-on-surface-variant">
                Akun dibuat oleh administrator. Tidak ada pendaftaran publik.
            </p>
        </div>
    </section>
@endsection
