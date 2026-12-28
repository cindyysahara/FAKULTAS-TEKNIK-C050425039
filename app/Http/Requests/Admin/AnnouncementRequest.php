<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->isAdmin() || $user->isEditor());
    }

    protected function prepareForValidation(): void
    {
        $publishedAt = $this->input('published_at');

        $this->merge([
            'slug' => Str::slug((string) $this->input('title')),
            'published_at' => is_string($publishedAt) && trim($publishedAt) !== ''
                ? str_replace('T', ' ', trim($publishedAt))
                : null,
        ]);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $announcement = $this->route('announcement');
        $announcementId = is_object($announcement) ? $announcement->getKey() : $announcement;

        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:160', Rule::unique('announcements', 'slug')->ignore($announcementId)],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date_format:Y-m-d H:i'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'title.max' => 'Judul pengumuman maksimal 150 karakter.',
            'slug.required' => 'Slug pengumuman tidak boleh kosong.',
            'slug.unique' => 'Judul pengumuman menghasilkan slug yang sudah digunakan. Gunakan judul lain.',
            'body.required' => 'Isi pengumuman wajib diisi.',
            'published_at.date_format' => 'Format tanggal terbit tidak valid.',
        ];
    }
}
