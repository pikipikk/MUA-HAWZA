<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Nomor WhatsApp Admin
    |--------------------------------------------------------------------------
    |
    | Format nomor WhatsApp harus diawali kode negara "62" tanpa angka "0"
    | di depan maupun tanda "+" (contoh: 6281234567890).
    |
    */
    'wa_number' => env('BOOKING_WA_NUMBER', '+62 895-0539-0953'),
];
