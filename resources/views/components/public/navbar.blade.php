@php($publicNavigation = \App\Support\PublicNavigation::items())

<header
    x-data="{ menuOpen: false }"
    @keydown.escape.window="menuOpen = false"
    @resize.window="if (window.innerWidth >= 1024) menuOpen = false"
    class="bg-navy-gelap text-putih-kebiruan border-b border-primary-container sticky top-0 z-30"
>
    {{-- Desktop --}}
    <div class="hidden lg:flex max-w-[1280px] mx-auto px-page-margin h-16 items-center justify-between gap-gutter-lg">
        <x-public.brand withSubtitle />

        <nav aria-label="Navigasi utama" class="flex items-center gap-5">
            @foreach ($publicNavigation as $item)
                @php($isActive = request()->is($item['pattern']))
                <a
                    href="{{ url($item['path']) }}"
                    @if ($isActive) aria-current="page" @endif
                    class="font-label text-label-lg py-1 border-b-2 transition-colors duration-120 {{ $isActive ? 'text-cyan-terang border-cyan-terang' : 'text-putih-kebiruan border-transparent hover:text-cyan-terang' }}"
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>
    </div>

    {{-- Mobile --}}
    <div class="lg:hidden px-gutter-md h-14 flex items-center justify-between gap-gutter-sm">
        <x-public.brand compact />

        <button
            type="button"
            @click="menuOpen = !menuOpen"
            :aria-expanded="menuOpen.toString()"
            aria-controls="mobile-nav"
            :aria-label="menuOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
            class="inline-flex items-center justify-center w-11 h-11 rounded border border-primary-container bg-primary-container text-putih-kebiruan hover:text-cyan-terang transition-colors duration-120"
        >
            <svg x-show="!menuOpen" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" />
            </svg>
            <svg x-show="menuOpen" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M6 6l12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <nav
        id="mobile-nav"
        x-show="menuOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        aria-label="Navigasi mobile"
        class="lg:hidden bg-navy-gelap border-t border-primary-container px-gutter-md py-3 flex flex-col gap-gutter-xs"
    >
        @foreach ($publicNavigation as $item)
            @php($isActive = request()->is($item['pattern']))
            <a
                href="{{ url($item['path']) }}"
                @click="menuOpen = false"
                @if ($isActive) aria-current="page" @endif
                class="font-label text-label-lg min-h-[44px] flex items-center transition-colors duration-120 {{ $isActive ? 'text-cyan-terang' : 'text-putih-kebiruan hover:text-cyan-terang' }}"
            >{{ $item['label'] }}</a>
        @endforeach
    </nav>
</header>
