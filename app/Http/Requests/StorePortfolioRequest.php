<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Pemilik: P3 — dipakai untuk store DAN update
class StorePortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Saat tambah baru gambar wajib; saat edit boleh dikosongkan (pakai gambar lama).
        $imageRule = $this->isMethod('POST') ? 'required' : 'nullable';

        return [
            'title'          => ['required', 'string', 'max:150'],
            'category'       => ['required', 'string', 'max:100'],
            'description'    => ['nullable', 'string', 'max:1000'],
            'focus_position' => ['nullable', 'string', 'max:50'],
            'is_featured'    => ['nullable', 'boolean'],
            'image'          => [$imageRule, 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'     => 'Judul portofolio wajib diisi.',
            'title.max'          => 'Judul maksimal 150 karakter.',
            'category.required'  => 'Kategori riasan/pelatihan wajib diisi.',
            'category.max'       => 'Kategori maksimal 100 karakter.',
            'description.max'    => 'Deskripsi maksimal 1000 karakter.',
            'focus_position.max' => 'Posisi fokus maksimal 50 karakter.',
            'image.required'     => 'Gambar portofolio wajib diunggah.',
            'image.image'        => 'File harus berupa gambar.',
            'image.mimes'        => 'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max'          => 'Ukuran gambar maksimal 4 MB.',
        ];
    }
}