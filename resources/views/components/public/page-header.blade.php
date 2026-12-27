@props([
    'title',
    'mobileTitle' => null,
    'description' => null,
    'breadcrumbs' => [],
])

@php
    $parents = array_slice($breadcrumbs, 0, -1);
    $current = count($breadcrumbs) > 0 ? $breadcrumbs[count($breadcrumbs) - 1] : ['label' => $title];
    $mobileTrail = implode(' / ', array_column($breadcrumbs, 'label'));
@endphp

<section class="bg-navy-gelap text-putih-kebiruan border-b border-light-primary-container">
    <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-page-margin py-8 lg:py-10 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-gutter-md lg:gap-gutter-lg">
        <div class="flex flex-col gap-gutter-sm">
            @if (count($breadcrumbs) > 0)
                <nav aria-label="Breadcrumb" class="hidden lg:flex items-center gap-gutter-xs font-body text-body-sm text-putih-kebiruan opacity-95">
                    @foreach ($parents as $crumb)
                        <a href="{{ $crumb['url'] }}" class="hover:text-cyan-terang transition-colors duration-120">{{ $crumb['label'] }}</a>
                        <span aria-hidden="true">/</span>
                    @endforeach
                    <span class="text-cyan-terang">{{ $current['label'] }}</span>
                </nav>
                <span class="lg:hidden font-label text-label-sm text-cyan-terang">{{ $mobileTrail }}</span>
            @endif

            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-putih-kebiruan">
                @if ($mobileTitle && $mobileTitle !== $title)
                    <span class="lg:hidden">{{ $mobileTitle }}</span>
                    <span class="hidden lg:inline">{{ $title }}</span>
                @else
                    {{ $title }}
                @endif
            </h1>

            @if ($description)
                <p class="font-body text-body-md lg:text-body-lg text-putih-kebiruan opacity-95 max-w-prose">
                    {{ $description }}
                </p>
            @endif
        </div>

        @if (isset($slot) && trim((string) $slot) !== '')
            <div class="flex flex-wrap items-center gap-gutter-xs lg:justify-end lg:shrink-0">
                {{ $slot }}
            </div>
        @endif
    </div>
</section>
