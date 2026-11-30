<?php

namespace App\Services;

use App\Models\Booking;
use RuntimeException;

class WhatsAppLinkBuilder
{
    public function build(
        Booking $booking,
        string $serviceName
    ): string {
        $number = preg_replace(
            '/\D+/',
            '',
            (string) config('booking.wa_number')
        );

        if (empty($number)) {
            throw new RuntimeException(
                'Nomor WhatsApp admin belum dikonfigurasi.'
            );
        }

        $date = $booking->event_date?->format('d-m-Y') ?? '-';

        $time = $booking->event_time
            ? substr((string) $booking->event_time, 0, 5)
            : '-';

        $message = implode("\n", [
            'Halo Admin MUA Hawza, saya ingin melakukan konfirmasi booking.',
            '',
            'Nama: ' . $booking->name,
            'Tanggal acara: ' . $date,
            'Jam acara: ' . $time,
            'Lokasi: ' . $booking->location,
            'Jenis makeup: ' . $serviceName,
            'Catatan: ' . ($booking->notes ?: '-'),
            '',
            'Mohon informasi lebih lanjut. Terima kasih.'
        ]);

        return "https://wa.me/{$number}?text="
            . rawurlencode($message);
    }
}