@php
    $publicNavigation = \App\Support\PublicNavigation::items();
    $footerGroups = [
        'portal' => 'Navigasi Portal',
        'layanan' => 'Layanan & Informasi',
    ];
@endphp

<footer class="bg-navy-gelap text-putih-kebiruan border-t border-primary-container">
    <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-8 lg:py-12 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <div class="lg:col-span-5 flex flex-col gap-gutter-md">
            <x-public.brand />

            <p class="font-body text-body-sm lg:text-body-md text-putih-kebiruan opacity-95 max-w-prose">
                Jl. Teknik Raya No. 1, Kampus Terpadu<span class="hidden lg:inline">, Indonesia 55281. Pusat unggulan pendidikan, penelitian, dan pengabdian masyarakat di bidang rekayasa.</span>
            </p>

            <div class="flex flex-col gap-gutter-xs text-putih-kebiruan opacity-90">
                <a href="tel:+627245550192" class="inline-flex items-center gap-gutter-sm min-h-[36px] hover:text-cyan-terang transition-colors duration-120">
                    <svg class="w-[18px] h-[18px] text-cyan-terang shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92Z" />
                    </svg>
                    <span class="font-body text-body-sm tabular-nums">(0274) 555-0192</span>
                </a>
                <a href="mailto:sekretariat@ft.univ.ac.id" class="inline-flex items-center gap-gutter-sm min-h-[36px] hover:text-cyan-terang transition-colors duration-120">
                    <svg class="w-[18px] h-[18px] text-cyan-terang shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="4" width="20" height="16" rx="2" />
                        <path d="m22 7-10 6L2 7" />
                    </svg>
                    <span class="font-body text-body-sm">sekretariat@ft.univ.ac.id</span>
                </a>
            </div>
        </div>

        @foreach ($footerGroups as $group => $heading)
            <div class="hidden lg:flex {{ $group === 'portal' ? 'lg:col-span-3' : 'lg:col-span-4' }} flex-col gap-gutter-sm">
                <span class="font-title text-title-sm text-kuning">{{ $heading }}</span>
                <ul class="flex flex-col gap-gutter-xs">
                    @foreach ($publicNavigation as $item)
                        @if ($item['group'] === $group)
                            <li>
                                <a href="{{ url($item['path']) }}" class="font-body text-body-md text-putih-kebiruan hover:text-cyan-terang transition-colors duration-120">{{ $item['footerLabel'] }}</a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

    <div class="border-t border-primary-container py-4">
        <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-sm">
            <span class="font-body text-body-sm text-putih-kebiruan opacity-95">© {{ date('Y') }} Fakultas Teknik. Seluruh hak cipta dilindungi.</span>
            <a href="{{ url('/login') }}" class="inline-flex items-center min-h-[44px] font-label text-label-sm text-cyan-terang hover:underline">Portal Admin</a>
        </div>
    </div>
</footer>
