@props([
    'compact' => false,
    'withSubtitle' => false,
    'href' => url('/'),
])

<a href="{{ $href }}" class="flex items-center gap-gutter-sm shrink-0 min-h-[44px]">
    <span class="{{ $compact ? 'w-8 h-8' : 'w-9 h-9' }} rounded bg-cyan-terang text-on-cyan-terang flex items-center justify-center shrink-0">
        <svg class="{{ $compact ? 'w-[18px] h-[18px]' : 'w-5 h-5' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M10.3 2.6a1.7 1.7 0 0 1 3.4 0l.3 1.6c.5.2 1 .4 1.4.7l1.5-.7a1.7 1.7 0 0 1 2.4 2.4l-.7 1.5c.3.4.5.9.7 1.4l1.6.3a1.7 1.7 0 0 1 0 3.4l-1.6.3c-.2.5-.4 1-.7 1.4l.7 1.5a1.7 1.7 0 0 1-2.4 2.4l-1.5-.7c-.4.3-.9.5-1.4.7l-.3 1.6a1.7 1.7 0 0 1-3.4 0l-.3-1.6c-.5-.2-1-.4-1.4-.7l-1.5.7a1.7 1.7 0 0 1-2.4-2.4l.7-1.5c-.3-.4-.5-.9-.7-1.4L2.6 13.7a1.7 1.7 0 0 1 0-3.4l1.6-.3c.2-.5.4-1 .7-1.4l-.7-1.5a1.7 1.7 0 0 1 2.4-2.4l1.5.7c.4-.3.9-.5 1.4-.7l.3-1.6Z" />
            <circle cx="12" cy="12" r="3" />
        </svg>
    </span>
    <span class="flex flex-col">
        <span class="font-title {{ $compact ? 'text-title-sm' : 'text-title-lg' }} text-putih-kebiruan leading-tight">Fakultas Teknik</span>
        @if ($withSubtitle)
            <span class="font-body text-body-sm text-cyan-terang leading-tight">Portal Akademik</span>
        @endif
    </span>
</a>
