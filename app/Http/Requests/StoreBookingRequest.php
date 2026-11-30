<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'event_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'event_time' => [
                'required',
                'date_format:H:i',
            ],
            'location' => ['required', 'string', 'max:255'],
            'service_id' => [
                'required',
                'exists:services,id',
            ],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'event_date.required' => 'Tanggal acara wajib dipilih.',
            'event_date.after_or_equal' => 'Tanggal acara tidak boleh di masa lalu.',
            'event_time.required' => 'Jam acara wajib diisi.',
            'location.required' => 'Lokasi acara wajib diisi.',
            'service_id.required' => 'Silakan pilih layanan makeup.',
            'service_id.exists' => 'Layanan makeup tidak ditemukan.',
        ];
    }
}