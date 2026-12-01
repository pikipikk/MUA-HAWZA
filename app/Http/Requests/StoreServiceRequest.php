<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dibatasi middleware role:admin di routes
    }

    public function rules(): array
    {
        return [
            // ... aturan name, category, price, description yang sudah ada biarkan tetap ...
            'image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'images'          => ['nullable', 'array'],
            'images.*'        => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_images'   => ['nullable', 'array'],
            'remove_images.*' => ['string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama layanan',
            'category' => 'kategori',
            'description' => 'deskripsi',
            'price' => 'harga',
            'image' => 'gambar',
        ];
    }
}
