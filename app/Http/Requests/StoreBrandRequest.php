<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Pemilik: P3 — dipakai untuk store DAN update
class StoreBrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dijaga middleware role:admin di routes
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'logo'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama brand wajib diisi.',
            'name.max'      => 'Nama brand maksimal 100 karakter.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
            'logo.image'    => 'Logo harus berupa gambar.',
            'logo.mimes'    => 'Logo harus berformat JPG, PNG, atau WEBP.',
            'logo.max'      => 'Ukuran logo maksimal 2 MB.',
        ];
    }
}
