@props(['name'])

@php
    // Ikon inline mengikuti Material Symbols Outlined yang dipakai di design/.
    $iconPaths = [
        'arrow-forward' => '<path d="M5 12h14m-6-6 6 6-6 6" />',
        'arrow-back' => '<path d="M19 12H5m6 6-6-6 6-6" />',
        'arrow-northeast' => '<path d="M7 17 17 7M8 7h9v9" />',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" />',
        'chevron-left' => '<path d="m14 6-6 6 6 6" />',
        'chevron-right' => '<path d="m10 6 6 6-6 6" />',
        'search' => '<circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" />',
        'restart-alt' => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8" /><path d="M3 3v5h5" />',
        'science' => '<path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 1.7 3h10.6A2 2 0 0 0 19 18l-5-9V3" /><path d="M7 15h10" />',
        'science-off' => '<path d="M3 3l18 18" /><path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 1.7 3h10.6a2 2 0 0 0 1.7-3l-2-3.6" /><path d="M7 15h10" />',
        'event-busy' => '<rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18M9 14l6 6m0-6-6 6" />',
        'megaphone' => '<path d="m3 11 18-5v12L3 14v-3Z" /><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6" />',
        'check-circle' => '<circle cx="12" cy="12" r="9" /><path d="m8.5 12 2.5 2.5 4.5-5" />',
        'book' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" /><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />',
        'manufacturing' => '<path d="M4 20V10l5-3 5 3v10" /><path d="M14 14l6-3v9h-6" /><path d="M4 20h16" /><path d="M7 13h4M7 16h4" />',
        'computer' => '<rect x="2" y="3" width="20" height="14" rx="2" /><path d="M8 21h8M12 17v4" />',
        'auditorium' => '<path d="M3 20h18M5 20V8l7-4 7 4v12" /><path d="M9 20v-6h6v6" />',
        'location' => '<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" /><circle cx="12" cy="10" r="2.5" />',
        'user' => '<circle cx="12" cy="8" r="4" /><path d="M4 21a8 8 0 0 1 16 0" />',
        'users' => '<circle cx="9" cy="8" r="3" /><path d="M3 20a6 6 0 0 1 12 0" /><path d="M16 5.5a3 3 0 0 1 0 5" /><path d="M18 14a5 5 0 0 1 3 5" />',
        'school' => '<path d="m2 9 10-5 10 5-10 5-10-5Z" /><path d="M6 11v5c0 2 3 3 6 3s6-1 6-3v-5" /><path d="M22 9v6" />',
        'badge' => '<rect x="4" y="3" width="16" height="18" rx="2" /><circle cx="12" cy="10" r="3" /><path d="M8 17c.8-1.8 2.2-2.5 4-2.5s3.2.7 4 2.5" />',
        'schedule' => '<circle cx="12" cy="12" r="9" /><path d="M12 7v5l3.5 2" />',
        'precision-manufacturing' => '<path d="M4 20V10l5-3 5 3v10" /><path d="M14 14l6-3v9h-6" /><path d="M4 20h16M7 13h4M7 16h4" />',
        'memory' => '<rect x="5" y="5" width="14" height="14" rx="2" /><path d="M9 9h6v6H9zM9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3" />',
        'monitor-heart' => '<rect x="2" y="3" width="20" height="14" rx="2" /><path d="M8 21h8M12 17v4M7 10h2l1.5-2 2 4 1.5-2h3" />',
        'wifi' => '<path d="M2 8.5a15 15 0 0 1 20 0M5 12a10 10 0 0 1 14 0M8.5 15.5a5 5 0 0 1 7 0" /><circle cx="12" cy="19" r="1" />',
        'terminal' => '<rect x="3" y="4" width="18" height="16" rx="2" /><path d="m7 9 3 3-3 3m5 0h5" />',
        'bolt' => '<path d="M13 2 4 14h7l-1 8 10-12h-7l0-8Z" />',
        'foundation' => '<path d="M3 20h18M4 20V9l8-5 8 5v11" /><path d="M9 20v-6h6v6" />',
        'factory' => '<path d="M3 20V10l5 3V10l5 3V7l8 4v9H3Z" /><path d="M7 17h2m4 0h2" />',
        'person' => '<circle cx="12" cy="8" r="3.5" /><path d="M5 20a7 7 0 0 1 14 0" />',
    ];
@endphp

<svg class="{{ $attributes->get('class') ?: 'w-5 h-5 shrink-0' }}" {{ $attributes->except('class') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    {!! $iconPaths[$name] ?? '' !!}
</svg>
