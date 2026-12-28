<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SiteProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'dean_name' => ['required', 'string', 'max:150'],
            'greeting' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'dean_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_dean_photo' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'dean_name.required' => 'Nama dekan wajib diisi.',
            'dean_name.max' => 'Nama dekan maksimal 150 karakter.',
            'greeting.required' => 'Sambutan dekan wajib diisi.',
            'vision.required' => 'Visi fakultas wajib diisi.',
            'mission.required' => 'Misi fakultas wajib diisi.',
            'dean_photo.image' => 'Berkas harus berupa gambar.',
            'dean_photo.mimes' => 'Foto dekan harus berformat jpg, jpeg, png, atau webp.',
            'dean_photo.max' => 'Ukuran foto dekan maksimal 2 MB.',
        ];
    }
}
