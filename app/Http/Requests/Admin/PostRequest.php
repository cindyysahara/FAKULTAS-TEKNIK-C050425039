<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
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
        $post = $this->route('post');
        $postId = is_object($post) ? $post->getKey() : $post;

        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:160', Rule::unique('posts', 'slug')->ignore($postId)],
            'excerpt' => ['required', 'string'],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date_format:Y-m-d H:i'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'title.max' => 'Judul berita maksimal 150 karakter.',
            'slug.required' => 'Slug berita tidak boleh kosong.',
            'slug.unique' => 'Judul berita menghasilkan slug yang sudah digunakan. Gunakan judul lain.',
            'excerpt.required' => 'Ringkasan berita wajib diisi.',
            'body.required' => 'Isi berita wajib diisi.',
            'published_at.date_format' => 'Format tanggal terbit tidak valid.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
