@props(['paginator', 'label' => 'data'])

@php
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();
    $previousUrl = $paginator->previousPageUrl();
    $nextUrl = $paginator->nextPageUrl();
@endphp

<nav aria-label="Paginasi {{ $label }}" class="pt-4 flex items-center justify-between border-t border-light-outline-variant gap-gutter-sm">
    <span class="hidden lg:block font-body text-body-sm text-light-on-surface-variant tabular-nums">
        @if ($paginator->total() > 0)
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $label }}
        @else
            Menampilkan 0 {{ $label }}
        @endif
    </span>

    <div class="hidden lg:flex items-center gap-gutter-xs">
        @if ($previousUrl)
            <a href="{{ $previousUrl }}" aria-label="Halaman sebelumnya" class="inline-flex items-center justify-center w-9 h-9 rounded border border-light-outline-variant bg-light-surface-container-lowest text-navy-gelap hover:bg-light-surface-container-low transition-colors duration-120">
                <x-public.icon name="chevron-left" class="w-[18px] h-[18px]" />
            </a>
        @else
            <span aria-disabled="true" aria-label="Halaman sebelumnya" class="inline-flex items-center justify-center w-9 h-9 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant cursor-not-allowed">
                <x-public.icon name="chevron-left" class="w-[18px] h-[18px]" />
            </span>
        @endif

        @foreach (range(1, $last) as $page)
            @if ($page === $current)
                <span aria-current="page" class="inline-flex items-center justify-center w-9 h-9 rounded bg-navy-gelap text-putih-kebiruan font-label text-label-md tabular-nums">{{ $page }}</span>
            @else
                <a href="{{ $paginator->url($page) }}" class="inline-flex items-center justify-center w-9 h-9 rounded border border-light-outline-variant bg-light-surface-container-lowest text-navy-gelap hover:bg-light-surface-container-low font-label text-label-md tabular-nums transition-colors duration-120">{{ $page }}</a>
            @endif
        @endforeach

        @if ($nextUrl)
            <a href="{{ $nextUrl }}" aria-label="Halaman berikutnya" class="inline-flex items-center justify-center w-9 h-9 rounded border border-light-outline-variant bg-light-surface-container-lowest text-navy-gelap hover:bg-light-surface-container-low transition-colors duration-120">
                <x-public.icon name="chevron-right" class="w-[18px] h-[18px]" />
            </a>
        @else
            <span aria-disabled="true" aria-label="Halaman berikutnya" class="inline-flex items-center justify-center w-9 h-9 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant cursor-not-allowed">
                <x-public.icon name="chevron-right" class="w-[18px] h-[18px]" />
            </span>
        @endif
    </div>

    <div class="flex lg:hidden items-center justify-between w-full gap-gutter-xs">
        @if ($previousUrl)
            <a href="{{ $previousUrl }}" class="inline-flex items-center gap-1 px-4 min-h-[44px] rounded border border-light-outline-variant bg-light-surface-container-lowest text-navy-gelap font-label text-label-sm">
                <x-public.icon name="chevron-left" class="w-4 h-4" />
                <span>Sebelumnya</span>
            </a>
        @else
            <span aria-disabled="true" class="inline-flex items-center gap-1 px-4 min-h-[44px] rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm cursor-not-allowed">
                <x-public.icon name="chevron-left" class="w-4 h-4" />
                <span>Sebelumnya</span>
            </span>
        @endif

        <span class="font-label text-label-sm text-navy-gelap tabular-nums">{{ $current }} / {{ $last }}</span>

        @if ($nextUrl)
            <a href="{{ $nextUrl }}" class="inline-flex items-center gap-1 px-4 min-h-[44px] rounded border border-light-outline-variant bg-light-surface-container-lowest text-navy-gelap font-label text-label-sm">
                <span>Berikutnya</span>
                <x-public.icon name="chevron-right" class="w-4 h-4" />
            </a>
        @else
            <span aria-disabled="true" class="inline-flex items-center gap-1 px-4 min-h-[44px] rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm cursor-not-allowed">
                <span>Berikutnya</span>
                <x-public.icon name="chevron-right" class="w-4 h-4" />
            </span>
        @endif
    </div>
</nav>
