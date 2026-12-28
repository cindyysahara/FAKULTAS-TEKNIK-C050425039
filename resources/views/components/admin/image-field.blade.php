@props([
    'name' => 'image',
    'removeName' => 'remove_image',
    'label' => 'Gambar',
    'current' => null,
    'alt' => 'Gambar saat ini',
])

@php
    $previewUrl = null;
    if (is_string($current) && $current !== '') {
        if (str_starts_with($current, 'images/') || str_starts_with($current, '/')) {
            $previewUrl = asset(ltrim($current, '/'));
        } elseif (str_contains($current, '://')) {
            $previewUrl = $current;
        } else {
            $previewUrl = \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk', 'public'))->url($current);
        }
    }
@endphp

<div class="md:col-span-2">
    <label for="{{ $name }}" class="block font-label text-label-md text-navy-gelap">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
        class="mt-2 block w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-3 py-2 text-body-sm text-light-on-surface file:mr-4 file:rounded file:border-0 file:bg-latar file:px-3 file:py-2 file:font-label file:text-label-sm file:text-navy-gelap">
    <p class="mt-2 text-body-sm text-light-on-surface-variant">Format JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.</p>
    @error($name) <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror

    @if ($previewUrl)
        <div class="mt-4">
            <p class="mb-2 text-body-sm text-light-on-surface-variant">Gambar saat ini:</p>
            <img src="{{ $previewUrl }}" alt="{{ $alt }}" class="h-40 w-full max-w-sm rounded-md border border-light-outline-variant object-cover">
            <label class="mt-3 inline-flex min-h-11 items-center gap-2 text-body-sm text-light-on-surface-variant">
                <input type="checkbox" name="{{ $removeName }}" value="1" class="h-4 w-4 rounded border-light-outline text-navy-gelap focus:ring-cyan-terang">
                Hapus gambar ini saat disimpan
            </label>
        </div>
    @endif
</div>
