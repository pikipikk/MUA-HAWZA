<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Service;
use App\Services\WhatsAppLinkBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Menampilkan form booking pelanggan.
     */
    public function create(): View
    {
        $services = Service::orderBy('name')->get();

        return view('booking.create', compact('services'));
    }

    /**
     * Menyimpan booking pelanggan.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'name' => $data['name'],
            'event_date' => $data['event_date'],
            'event_time' => $data['event_time'],
            'location' => $data['location'],
            'service_id' => $data['service_id'],
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.success', $booking);
    }

    /**
     * Menampilkan riwayat booking pelanggan.
     */
    public function index(): View
    {
        $bookings = Booking::with('service')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('booking.history', compact('bookings'));
    }

    /**
     * Menampilkan halaman sukses dan link WhatsApp.
     */
    public function success(
        Booking $booking,
        WhatsAppLinkBuilder $whatsAppLinkBuilder
    ): View {
        abort_unless(
            (int) $booking->user_id === (int) auth()->id(),
            403
        );

        $booking->load('service');

        $whatsappUrl = $whatsAppLinkBuilder->build(
            $booking,
            $booking->service->name
        );

        return view('booking.success', compact(
            'booking',
            'whatsappUrl'
        ));
    }
}
