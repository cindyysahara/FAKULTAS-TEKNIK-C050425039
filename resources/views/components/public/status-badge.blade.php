@props(['status'])

@php
    $badges = [
        'terjadwal' => ['label' => 'Terjadwal', 'class' => 'bg-info-container text-on-info-container border-info'],
        'selesai' => ['label' => 'Selesai', 'class' => 'bg-success-container text-on-success-container border-success'],
        'batal' => ['label' => 'Batal', 'class' => 'bg-light-error-container text-light-on-error-container border-light-error'],
    ];
    $badge = $badges[$status] ?? $badges['terjadwal'];
@endphp

<span role="status" class="inline-flex items-center px-2.5 py-0.5 lg:px-3 lg:py-1 rounded-full border font-label text-label-sm whitespace-nowrap {{ $badge['class'] }}">
    {{ $badge['label'] }}
</span>
