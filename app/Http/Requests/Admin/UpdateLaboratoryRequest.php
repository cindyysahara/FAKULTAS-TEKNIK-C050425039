<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateLaboratoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug((string) $this->input('name')),
        ]);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $laboratory = $this->route('laboratory');
        $laboratoryId = is_object($laboratory) ? $laboratory->getKey() : $laboratory;

        return [
            'study_program_id' => ['required', 'integer', 'exists:study_programs,id'],
            'name' => ['required', 'string', 'max:150'],
            'slug' => [
                'required',
                'string',
                'max:160',
                Rule::unique('laboratories', 'slug')->ignore($laboratoryId),
            ],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'head_name' => ['required', 'string', 'max:150'],
            'capacity' => ['required', 'integer', 'min:1'],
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
            'study_program_id.required' => 'Program studi wajib dipilih.',
            'study_program_id.exists' => 'Program studi tidak valid.',
            'name.required' => 'Nama laboratorium wajib diisi.',
            'name.max' => 'Nama laboratorium maksimal 150 karakter.',
            'slug.unique' => 'Nama laboratorium sudah digunakan. Gunakan nama lain.',
            'description.required' => 'Deskripsi wajib diisi.',
            'location.required' => 'Lokasi wajib diisi.',
            'head_name.required' => 'Nama kepala laboratorium wajib diisi.',
            'head_name.max' => 'Nama kepala laboratorium maksimal 150 karakter.',
            'capacity.required' => 'Kapasitas wajib diisi.',
            'capacity.integer' => 'Kapasitas harus berupa angka bulat.',
            'capacity.min' => 'Kapasitas minimal 1.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
