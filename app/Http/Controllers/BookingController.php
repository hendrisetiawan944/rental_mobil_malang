<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\CarCaseStudy;
use App\Support\BookingDocumentUploader;
use App\Support\TicketCodeSvg;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class BookingController extends Controller
{
    /**
     * Langkah 1 -> Langkah 2:
     * Validasi form Sewa & Booking, hitung biaya & DP 50% di server, simpan ke DB, lalu redirect ke Langkah 2.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'car_case_study_id' => ['required', 'integer', 'exists:car_case_studies,id'],
            'package_type' => ['required', 'in:self_drive,driver_bbm,weekly'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:30'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'pickup_time' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'return_time' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'pickup_location' => ['nullable', 'string', 'max:180'],
            'addon_baby_seat' => ['nullable', 'boolean'],
            'addon_out_of_zone' => ['nullable', 'boolean'],
            'payment_method' => ['required', 'in:bank_transfer,whatsapp'],
            'customer_name' => ['required', 'string', 'min:3', 'max:120'],
            'customer_whatsapp' => ['required', 'string', 'min:9', 'max:35'],
            'customer_nik' => ['required', 'digits:16'],
            'identity_document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'car_case_study_id.required' => 'Unit mobil wajib dipilih.',
            'start_date.required' => 'Tanggal mulai sewa wajib diisi.',
            'start_date.after_or_equal' => 'Tanggal mulai sewa minimal hari ini.',
            'customer_name.required' => 'Nama lengkap sesuai KTP wajib diisi.',
            'customer_whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'customer_nik.required' => 'Nomor KTP / NIK wajib diisi.',
            'customer_nik.digits' => 'Nomor KTP / NIK harus terdiri dari 16 digit angka.',
            'identity_document.mimes' => 'Dokumen KTP & SIM A harus berformat JPG, PNG, WEBP, atau PDF.',
            'identity_document.max' => 'Ukuran file dokumen KTP & SIM A maksimal 5 MB.',
        ]);

        $car = CarCaseStudy::query()
            ->select([
                'id', 'name', 'slug', 'segment', 'price_self_drive', 'price_driver_bbm', 'price_weekly_day',
                'tech_fuel', 'tech_chassis', 'pros', 'cons', 'rating', 'views_count',
            ])
            ->published()
            ->findOrFail($validated['car_case_study_id']);

        $startDate = Carbon::parse($validated['start_date'])->startOfDay();
        $durationDays = (int) $validated['duration_days'];
        $endDate = ! empty($validated['end_date'])
            ? Carbon::parse($validated['end_date'])->startOfDay()
            : $startDate->copy()->addDays($durationDays);

        // Pastikan tanggal kembali konsisten minimal sesuai durasi atau selisih hari
        $diffDays = (int) $startDate->diffInDays($endDate);
        if ($diffDays > 0 && $diffDays <= 30) {
            $durationDays = $diffDays;
        } else {
            $endDate = $startDate->copy()->addDays($durationDays);
        }

        $addonBabySeat = $request->boolean('addon_baby_seat');
        $addonOutOfZone = $request->boolean('addon_out_of_zone');

        $pricing = Booking::calculatePricing(
            car: $car,
            packageType: $validated['package_type'],
            durationDays: $durationDays,
            addonBabySeat: $addonBabySeat,
            addonOutOfZone: $addonOutOfZone,
            deliveryFee: 0,
        );

        $identityPath = null;
        $identityName = null;
        if ($request->hasFile('identity_document')) {
            $file = $request->file('identity_document');
            $identityPath = BookingDocumentUploader::store($file, 'identity');
            $identityName = $file->getClientOriginalName();
        }

        $booking = Booking::create([
            'booking_code' => Booking::generateUniqueCode(),
            'car_case_study_id' => $car->id,
            'user_id' => auth()->id(),
            'status' => BookingStatus::WAITING_DP,
            'package_type' => $validated['package_type'],
            'duration_days' => $durationDays,
            'start_date' => $startDate->toDateString(),
            'pickup_time' => $validated['pickup_time'],
            'end_date' => $endDate->toDateString(),
            'return_time' => $validated['return_time'],
            'pickup_location' => filled($validated['pickup_location'] ?? null)
                ? trim((string) $validated['pickup_location'])
                : Booking::OFFICE_ADDRESS,
            'addon_baby_seat' => $addonBabySeat,
            'addon_out_of_zone' => $addonOutOfZone,
            'payment_method' => $validated['payment_method'],
            'customer_name' => trim($validated['customer_name']),
            'customer_whatsapp' => trim($validated['customer_whatsapp']),
            'customer_nik' => trim($validated['customer_nik']),
            'identity_document_path' => $identityPath,
            'identity_document_name' => $identityName,
            'daily_rate' => $pricing['daily_rate'],
            'base_rental_amount' => $pricing['base_rental_amount'],
            'delivery_fee' => $pricing['delivery_fee'],
            'addons_amount' => $pricing['addons_amount'],
            'deposit_amount' => $pricing['deposit_amount'],
            'total_amount' => $pricing['total_amount'],
            'dp_amount' => $pricing['dp_amount'],
            'remaining_amount' => $pricing['remaining_amount'],
            'payment_deadline_at' => now()->addHours(2),
            'verification_checks' => Booking::defaultVerificationChecks(),
        ]);

        return redirect()
            ->route('bookings.payment', $booking->booking_code)
            ->with('booking_created', true);
    }

    /**
     * Langkah 2: Halaman Pembayaran DP 50%.
     * Guard: hanya boleh diakses saat status waiting_dp atau rejected.
     */
    public function payment(string $booking): View|RedirectResponse|Response
    {
        try {
            $record = Booking::findLightweightByCode($booking);
            $status = $record->status ?? BookingStatus::WAITING_DP;

            if (! $status->canAccessPayment()) {
                return $this->redirectToCurrentStep(
                    $record,
                    'Status pesanan Anda sudah berada di tahap berikutnya.'
                );
            }

            $html = view('frontend.bookings.payment', [
                'booking' => $record,
                'car' => $record->carCaseStudy,
                'bankAccounts' => Booking::BANK_ACCOUNTS,
            ])->render();

            return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
        } catch (ModelNotFoundException|HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            if (config('app.debug')) {
                $file = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $e->getFile());

                return response(
                    sprintf('%s @ %s:%d', $e->getMessage(), $file, $e->getLine()),
                    500,
                    ['Content-Type' => 'text/plain; charset=UTF-8']
                );
            }

            throw $e;
        }
    }

    /**
     * Langkah 2 -> Langkah 3:
     * Simpan bukti transfer DP 50% ke storage/Cloudinary, ubah status menjadi pending_verification, redirect ke Langkah 3.
     */
    public function submitPayment(Request $request, string $booking): RedirectResponse
    {
        $booking = Booking::query()
            ->select(['id', 'booking_code', 'status'])
            ->where('booking_code', $booking)
            ->firstOrFail();

        if (! $booking->status->canAccessPayment()) {
            return $this->redirectToCurrentStep(
                $booking,
                'Bukti pembayaran untuk pesanan ini sudah diproses.'
            );
        }

        $validated = $request->validate([
            'payment_bank' => ['nullable', 'in:BCA,Mandiri'],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'payment_proof.required' => 'Silakan pilih file bukti transfer DP 50% terlebih dahulu.',
            'payment_proof.mimes' => 'Bukti transfer harus berformat JPG, PNG, WEBP, atau PDF.',
            'payment_proof.max' => 'Ukuran file bukti transfer maksimal 5 MB.',
        ]);

        $file = $request->file('payment_proof');
        $proofPath = BookingDocumentUploader::store($file, 'payment-proofs');

        $booking->update([
            'payment_bank' => $validated['payment_bank'] ?? 'BCA',
            'payment_proof_path' => $proofPath,
            'payment_proof_name' => $file->getClientOriginalName(),
            'payment_submitted_at' => now(),
            'status' => BookingStatus::PENDING_VERIFICATION,
            'rejection_reason' => null,
            'verification_checks' => Booking::defaultVerificationChecks(),
        ]);

        return redirect()
            ->route('bookings.verification', $booking->booking_code)
            ->with('success', 'Bukti transfer DP 50% berhasil dikirim! Tim admin sedang memverifikasi pesanan Anda.');
    }

    /**
     * Langkah 3: Halaman Verifikasi Admin (Real-Time + Tombol Refresh Status).
     * Guard: hanya boleh diakses saat status pending_verification (cegah lompat dari Langkah 2 atau mundur dari Langkah 4).
     */
    public function verification(string $booking): View|RedirectResponse
    {
        $booking = Booking::findLightweightByCode($booking);

        if (! $booking->status->canAccessVerification()) {
            $msg = $booking->status->canAccessPayment()
                ? 'Silakan selesaikan pembayaran DP 50% dan unggah bukti transfer terlebih dahulu.'
                : 'Pesanan Anda telah diverifikasi! Berikut E-Tiket resmi serah terima armada.';

            return $this->redirectToCurrentStep($booking, $msg);
        }

        return view('frontend.bookings.verification', [
            'booking' => $booking,
            'car' => $booking->carCaseStudy,
        ]);
    }

    /**
     * Endpoint JSON untuk tombol "Refresh Status" & polling otomatis di Langkah 3.
     */
    public function status(string $booking): JsonResponse
    {
        $booking = Booking::findLightweightByCode($booking);
        $status = $booking->status;

        return response()->json([
            'booking_code' => $booking->booking_code,
            'status' => $status->value,
            'status_label' => $status->label(),
            'step' => $status->stepNumber(),
            'is_confirmed' => $status->canAccessTicket(),
            'is_rejected' => $status === BookingStatus::REJECTED,
            'rejection_reason' => $booking->rejection_reason,
            'checklist' => $booking->verification_checklist,
            'redirect_url' => route($status->routeName(), $booking->booking_code),
            'checked_at' => now()->format('H:i:s'),
        ]);
    }

    /**
     * Langkah 4: Halaman Serah Terima Armada / E-Tiket Resmi.
     * Guard: hanya boleh diakses setelah admin menyetujui (confirmed / completed).
     */
    public function ticket(string $booking): View|RedirectResponse
    {
        $booking = Booking::findLightweightByCode($booking);

        if (! $booking->status->canAccessTicket()) {
            $msg = $booking->status->canAccessVerification()
                ? 'E-Tiket belum tersedia karena pembayaran Anda masih dalam proses verifikasi admin.'
                : 'E-Tiket belum tersedia. Silakan selesaikan pembayaran DP 50% terlebih dahulu.';

            return $this->redirectToCurrentStep($booking, $msg);
        }

        $qrPayload = $booking->booking_code . '|' . $booking->display_plate_number;

        return view('frontend.bookings.ticket', [
            'booking' => $booking,
            'car' => $booking->carCaseStudy,
            'qrSvg' => TicketCodeSvg::qrSvg($qrPayload, 148),
            'barcodeSvg' => TicketCodeSvg::barcodeSvg($booking->booking_code, 42),
            'barcodeText' => strtoupper(preg_replace('/[^A-Z0-9]/', '', $booking->booking_code) ?: $booking->booking_code),
        ]);
    }

    /**
     * Tampilan Invoice siap cetak / Unduh PDF (tersedia sejak Langkah 2).
     */
    public function invoice(string $booking): View
    {
        $booking = Booking::findLightweightByCode($booking);

        return view('frontend.bookings.invoice', [
            'booking' => $booking,
            'car' => $booking->carCaseStudy,
            'bankAccounts' => Booking::BANK_ACCOUNTS,
        ]);
    }

    /**
     * Tampilan E-Tiket Resmi siap cetak / Unduh PDF (Guard: hanya jika terkonfirmasi).
     */
    public function ticketPrint(string $booking): View|RedirectResponse
    {
        $booking = Booking::findLightweightByCode($booking);

        if (! $booking->status->canAccessTicket()) {
            return $this->redirectToCurrentStep(
                $booking,
                'E-Tiket PDF hanya dapat diunduh setelah verifikasi admin selesai.'
            );
        }

        $qrPayload = $booking->booking_code . '|' . $booking->display_plate_number;

        return view('frontend.bookings.ticket-print', [
            'booking' => $booking,
            'car' => $booking->carCaseStudy,
            'qrSvg' => TicketCodeSvg::qrSvg($qrPayload, 156),
            'barcodeSvg' => TicketCodeSvg::barcodeSvg($booking->booking_code, 44),
            'barcodeText' => strtoupper(preg_replace('/[^A-Z0-9]/', '', $booking->booking_code) ?: $booking->booking_code),
        ]);
    }

    protected function redirectToCurrentStep(Booking $booking, string $message): RedirectResponse
    {
        $status = $booking->status ?? BookingStatus::WAITING_DP;
        $flashKey = $status->canAccessTicket() ? 'success' : 'error';

        return redirect()
            ->route($status->routeName(), $booking->booking_code)
            ->with($flashKey, $message);
    }
}
