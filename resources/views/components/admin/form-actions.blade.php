@props([
    'cancelUrl',
    'submitLabel' => 'Simpan',
])

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md bg-navy-gelap px-5 py-2.5 font-label text-label-lg text-putih-kebiruan transition hover:bg-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
        {{ $submitLabel }}
    </button>
    <a href="{{ $cancelUrl }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-light-outline px-5 py-2.5 font-label text-label-lg text-navy-gelap transition hover:bg-latar">
        Batal
    </a>
</div>
