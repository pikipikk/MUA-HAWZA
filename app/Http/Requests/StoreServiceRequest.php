<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'name'            => ['required', 'string', 'max:255'],
            'category'        => ['required', 'string', 'max:255'],
            'price'           => ['required', 'numeric', 'min:0'],
            'description'     => ['nullable', 'string'],
            'image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'images'          => ['nullable', 'array'],
            'images.*'        => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_images'   => ['nullable', 'array'],
            'remove_images.*' => ['string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'        => 'nama layanan',
            'category'    => 'kategori',
            'description' => 'deskripsi',
            'price'       => 'harga',
            'image'       => 'gambar',
            'images.*'    => 'gambar',
        ];
    }
}