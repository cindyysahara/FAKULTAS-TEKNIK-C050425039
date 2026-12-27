@props(['name'])

@php
    // Ikon inline mengikuti Material Symbols Outlined yang dipakai di design/.
    $iconPaths = [
        'arrow-forward' => '<path d="M5 12h14m-6-6 6 6-6 6" />',
        'arrow-northeast' => '<path d="M7 17 17 7M8 7h9v9" />',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" />',
        'megaphone' => '<path d="m3 11 18-5v12L3 14v-3Z" /><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6" />',
        'check-circle' => '<circle cx="12" cy="12" r="9" /><path d="m8.5 12 2.5 2.5 4.5-5" />',
        'book' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" /><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />',
        'manufacturing' => '<path d="M4 20V10l5-3 5 3v10" /><path d="M14 14l6-3v9h-6" /><path d="M4 20h16" /><path d="M7 13h4M7 16h4" />',
        'computer' => '<rect x="2" y="3" width="20" height="14" rx="2" /><path d="M8 21h8M12 17v4" />',
        'auditorium' => '<path d="M3 20h18M5 20V8l7-4 7 4v12" /><path d="M9 20v-6h6v6" />',
        'location' => '<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" /><circle cx="12" cy="10" r="2.5" />',
        'user' => '<circle cx="12" cy="8" r="4" /><path d="M4 21a8 8 0 0 1 16 0" />',
        'users' => '<circle cx="9" cy="8" r="3" /><path d="M3 20a6 6 0 0 1 12 0" /><path d="M16 5.5a3 3 0 0 1 0 5" /><path d="M18 14a5 5 0 0 1 3 5" />',
    ];
@endphp

<svg {{ $attributes->merge(['class' => 'w-5 h-5 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    {!! $iconPaths[$name] ?? '' !!}
</svg>
