<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransportFeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dibatasi middleware role:admin di routes
    }

    public function rules(): array
    {
        return [
            'area' => ['required', 'string', 'max:255'],
            'fee' => ['required', 'integer', 'min:0', 'max:10000000'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'area' => 'area',
            'fee' => 'biaya',
            'notes' => 'keterangan',
        ];
    }
}
