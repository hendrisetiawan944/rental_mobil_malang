<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $query = Booking::query()
            ->select(Booking::lightweightColumns())
            ->with(['carCaseStudy' => fn ($q) => $q->select(Booking::carLightweightColumns())]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_whatsapp', 'like', "%{$search}%")
                    ->orWhere('customer_nik', 'like', "%{$search}%");
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $bookings = $query
            ->orderByRaw("CASE WHEN status = 'pending_verification' THEN 0 WHEN status = 'waiting_dp' THEN 1 ELSE 2 END")
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'pending_verification' => Booking::where('status', BookingStatus::PENDING_VERIFICATION->value)->count(),
            'waiting_dp' => Booking::where('status', BookingStatus::WAITING_DP->value)->count(),
            'confirmed' => Booking::whereIn('status', [BookingStatus::CONFIRMED->value, BookingStatus::COMPLETED->value])->count(),
            'total_dp_confirmed' => (int) Booking::whereIn('status', [BookingStatus::CONFIRMED->value, BookingStatus::COMPLETED->value])->sum('dp_amount'),
        ];

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'stats' => $stats,
            'search' => $search,
            'activeStatus' => $status,
            'statuses' => BookingStatus::cases(),
        ]);
    }

    public function show(int $booking): View
    {
        $record = Booking::query()
            ->select(Booking::lightweightColumns())
            ->with([
                'carCaseStudy' => fn ($q) => $q->select(Booking::carLightweightColumns()),
                'verifier:id,name',
            ])
            ->findOrFail($booking);

        return view('admin.bookings.show', [
            'booking' => $record,
            'car' => $record->carCaseStudy,
        ]);
    }

    public function updateChecks(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'plate_number' => ['nullable', 'string', 'max:32'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $checks = [
            'bank_mutation' => $request->boolean('check_bank_mutation'),
            'ktp_match' => $request->boolean('check_ktp_match'),
            'sim_valid' => $request->boolean('check_sim_valid'),
            'fleet_ready' => $request->boolean('check_fleet_ready'),
        ];

        $booking->update([
            'verification_checks' => $checks,
            'plate_number' => filled($validated['plate_number'] ?? null) ? strtoupper(trim($validated['plate_number'])) : $booking->plate_number,
            'admin_notes' => $validated['admin_notes'] ?? $booking->admin_notes,
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Progres ceklis verifikasi untuk #' . $booking->booking_code . ' berhasil disimpan dan tersinkron ke halaman penyewa.');
    }

    public function approve(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'plate_number' => ['nullable', 'string', 'max:32'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking->update([
            'status' => BookingStatus::CONFIRMED,
            'verification_checks' => [
                'bank_mutation' => true,
                'ktp_match' => true,
                'sim_valid' => true,
                'fleet_ready' => true,
            ],
            'plate_number' => filled($validated['plate_number'] ?? null)
                ? strtoupper(trim($validated['plate_number']))
                : ($booking->plate_number ?: $booking->display_plate_number),
            'admin_notes' => $validated['admin_notes'] ?? $booking->admin_notes,
            'rejection_reason' => null,
            'verified_at' => now(),
            'verified_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Booking #' . $booking->booking_code . ' telah disetujui! E-Tiket Resmi kini aktif untuk penyewa.');
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan / permintaan unggah ulang wajib diisi.',
        ]);

        $booking->update([
            'status' => BookingStatus::REJECTED,
            'rejection_reason' => trim($validated['rejection_reason']),
            'verified_at' => null,
            'verified_by' => null,
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Status booking #' . $booking->booking_code . ' dikembalikan ke Langkah 2 agar penyewa dapat mengunggah ulang bukti transfer.');
    }

    public function complete(Booking $booking): RedirectResponse
    {
        if (! $booking->status->canAccessTicket()) {
            return redirect()
                ->route('admin.bookings.show', $booking)
                ->with('error', 'Hanya booking terkonfirmasi yang dapat ditandai selesai.');
        }

        $booking->update([
            'status' => BookingStatus::COMPLETED,
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Booking #' . $booking->booking_code . ' telah ditandai selesai.');
    }
}
