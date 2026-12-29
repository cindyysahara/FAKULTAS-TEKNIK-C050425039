<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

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
            $diskName = (string) config('filesystems.default');
            $context = [
                'disk' => $diskName,
                'bucket' => config("filesystems.disks.{$diskName}.bucket"),
                'region' => config("filesystems.disks.{$diskName}.region"),
                'endpoint' => config("filesystems.disks.{$diskName}.endpoint"),
                'has_credentials' => ! empty(config("filesystems.disks.{$diskName}.key"))
                    && ! empty(config("filesystems.disks.{$diskName}.secret")),
                'directory' => $directory,
                'extension' => $file->getClientOriginalExtension(),
                'mime' => $file->getMimeType(),
                'size' => $file->getSize(),
            ];

            try {
                $newPath = $file->store($directory);
            } catch (Throwable $exception) {
                Log::error('Gagal mengunggah gambar karena pengecualian penyimpanan.', $context + [
                    'exception' => $exception::class,
                    'message' => $exception->getMessage(),
                ]);

                throw ValidationException::withMessages([
                    $field => 'Gagal mengunggah gambar. Periksa konfigurasi penyimpanan lalu coba lagi.',
                ]);
            }

            if (! is_string($newPath) || $newPath === '') {
                Log::error('Gagal mengunggah gambar: penyimpanan mengembalikan path kosong.', $context);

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
