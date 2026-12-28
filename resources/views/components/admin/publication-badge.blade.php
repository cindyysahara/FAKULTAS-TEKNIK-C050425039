@props(['publishedAt' => null])

@php
    if ($publishedAt === null) {
        $label = 'Draf';
        $classes = 'bg-light-surface-container text-light-on-surface-variant border-light-outline-variant';
    } elseif ($publishedAt->isFuture()) {
        $label = 'Terjadwal';
        $classes = 'bg-warning-container text-on-warning-container border-warning';
    } else {
        $label = 'Terbit';
        $classes = 'bg-success-container text-on-success-container border-success';
    }
@endphp

<span class="inline-flex rounded-full border px-3 py-1 font-label text-label-sm {{ $classes }}">{{ $label }}</span>
