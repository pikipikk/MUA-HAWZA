<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Menampilkan daftar booking.
     */
    public function index(): View
    {
        $bookings = Booking::with(['user', 'service'])
            ->orderByDesc('event_date')
            ->orderByDesc('event_time')
            ->paginate(10);

        $counts = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'rejected' => Booking::where('status', 'rejected')->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'counts'));
    }

    /**
     * Menampilkan form tambah booking manual.
     */
    public function create(): View
    {
        $services = Service::orderBy('name')->get();

        return view('admin.bookings.create', compact('services'));
    }

    /**
     * Menyimpan booking manual dari admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'event_time' => ['required', 'date_format:H:i'],
            'location' => ['required', 'string', 'max:255'],
            'service_id' => ['required', 'exists:services,id'],
            'notes' => ['nullable', 'string'],
            'status' => [
                'sometimes',
                Rule::in(['pending', 'confirmed', 'rejected']),
            ],
        ]);

        // Booking manual tidak terhubung dengan akun pelanggan.
        $validated['user_id'] = null;
        $validated['status'] = $validated['status'] ?? 'pending';

        $booking = Booking::create($validated);

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Booking berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail booking.
     */
    public function show(Booking $booking): View
    {
        $booking->load(['user', 'service']);

        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Menampilkan form edit booking.
     */
    public function edit(Booking $booking): View
    {
        $services = Service::orderBy('name')->get();

        return view('admin.bookings.edit', compact('booking', 'services'));
    }

    /**
     * Memperbarui booking.
     */
    public function update(
        Request $request,
        Booking $booking
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'event_time' => ['required', 'date_format:H:i'],
            'location' => ['required', 'string', 'max:255'],
            'service_id' => ['required', 'exists:services,id'],
            'notes' => ['nullable', 'string'],
            'status' => [
                'sometimes',
                Rule::in(['pending', 'confirmed', 'rejected']),
            ],
        ]);

        $booking->update($validated);

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Booking berhasil diperbarui.');
    }

    /**
     * Menghapus booking.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking berhasil dihapus.');
    }

    /**
     * Mengubah status booking.
     */
    public function updateStatus(
        Request $request,
        Booking $booking
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['pending', 'confirmed', 'rejected']),
            ],
        ]);

        $booking->update($validated);

        return back()->with('success', 'Status booking berhasil diperbarui.');
    }

    /**
     * Menampilkan kalender admin.
     */
    public function calendar(): View
    {
        return view('admin.bookings.calendar');
    }

    /**
     * Mengambil data kalender admin dari database.
     * Hanya booking confirmed yang ditampilkan.
     */
    public function calendarEvents(): JsonResponse
    {
        $bookings = Booking::with('service')
            ->where('status', 'confirmed')
            ->get();

        $events = $bookings->map(function (Booking $booking) {
            $start = Carbon::parse(
                $booking->event_date->format('Y-m-d') . ' ' . $booking->event_time,
                'Asia/Jakarta'
            );

            return [
                'id' => $booking->id,
                'title' => $booking->name . ' - ' . $booking->service->name,
                'start' => $start->toIso8601String(),
                'allDay' => false,
                'extendedProps' => [
                    'customer' => $booking->name,
                    'service' => $booking->service->name,
                    'location' => $booking->location,
                    'status' => $booking->status,
                    'notes' => $booking->notes,
                ],
            ];
        });

        return response()->json($events);
    }
}
