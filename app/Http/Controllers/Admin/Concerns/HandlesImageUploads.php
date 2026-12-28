<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

trait HandlesImageUploads
{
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
            $newPath = $file->store($directory);

            if (! is_string($newPath) || $newPath === '') {
                throw ValidationException::withMessages([
                    $field => 'Gagal mengunggah gambar. Periksa konfigurasi penyimpanan lalu coba lagi.',
                ]);
            }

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
     * Hanya menghapus berkas yang benar-benar tersimpan di disk default (bukan aset bawaan public/images).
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

        if (Storage::exists($path)) {
            Storage::delete($path);
        }
    }
}
