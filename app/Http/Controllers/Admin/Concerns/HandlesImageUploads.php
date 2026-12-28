<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait HandlesImageUploads
{
    private function mediaDisk(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }

    /**
     * Mengembalikan pasangan kolom => path baru jika gambar diunggah atau dihapus.
     *
     * @return array<string, string|null>
     */
    private function handleImageField(
        Request $request,
        string $field,
        string $removeField,
        ?string $currentPath,
        string $directory,
    ): array {
        $file = $request->file($field);

        if ($file !== null) {
            $newPath = $file->store($directory, $this->mediaDisk());

            if (is_string($currentPath) && $currentPath !== '' && $currentPath !== $newPath) {
                $this->deleteStoredImage($currentPath);
            }

            return [$field => $newPath];
        }

        if ($request->boolean($removeField) && is_string($currentPath) && $currentPath !== '') {
            $this->deleteStoredImage($currentPath);

            return [$field => null];
        }

        return [];
    }

    /**
     * Hanya menghapus berkas yang benar-benar tersimpan di disk media (bukan aset bawaan public/images).
     */
    private function deleteStoredImage(?string $path): void
    {
        if (
            ! is_string($path)
            || $path === ''
            || str_starts_with($path, 'images/')
            || str_starts_with($path, '/')
            || str_contains($path, '://')
        ) {
            return;
        }

        $disk = Storage::disk($this->mediaDisk());

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
