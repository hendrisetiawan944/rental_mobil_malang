<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Support\BookingDocumentUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $tab = (string) $request->query('tab', 'all');
        $search = trim((string) $request->query('q', ''));
        $method = (string) $request->query('method', '');
        $status = (string) $request->query('status', '');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');
        $sort = (string) $request->query('sort', 'latest');

        $query = $this->buildFilteredQuery($tab, $search, $method, $status, $dateFrom, $dateTo, $sort);
        $transactions = $query->paginate(12)->withQueryString();

        // Hitung KPI Keuangan & Tab Counts
        $allMeta = Booking::query()
            ->select(['id', 'status', 'total_amount', 'dp_amount', 'remaining_amount', 'settlement_amount', 'deposit_amount', 'deposit_status', 'customer_name', 'booking_code'])
            ->get();

        $verifiedCollection = $allMeta->filter(fn (Booking $b) => $b->status?->isVerifiedOperational() ?? false);
        $pendingCollection = $allMeta->filter(fn (Booking $b) => $b->status === BookingStatus::PENDING_VERIFICATION);

        $totalRevenue = $verifiedCollection->sum(fn (Booking $b) => $b->paid_amount);
        $totalReceivable = $verifiedCollection->sum(fn (Booking $b) => $b->unpaid_amount);
        $activeDepositCollection = $allMeta->filter(fn (Booking $b) => ($b->status?->isVerifiedOperational() ?? false) && ($b->deposit_status ?: 'held') === 'held' && (int) $b->deposit_amount > 0);
        $totalDeposit = $activeDepositCollection->sum('deposit_amount');

        $stats = [
            'total_revenue' => (int) $totalRevenue,
            'total_transactions' => $allMeta->count(),
            'pending_count' => $pendingCollection->count(),
            'pending_preview' => $pendingCollection->take(2)->map(fn (Booking $b) => $b->customer_name . ' #' . $b->booking_code)->implode(', '),
            'verified_count' => $verifiedCollection->count(),
            'total_receivable' => (int) $totalReceivable,
            'total_deposit' => (int) $totalDeposit,
            'active_deposit_count' => $activeDepositCollection->count(),
        ];

        $tabCounts = [
            'all' => $allMeta->count(),
            'pending' => $pendingCollection->count(),
            'dp' => $allMeta->filter(fn (Booking $b) => in_array($b->status, [BookingStatus::WAITING_DP, BookingStatus::PENDING_VERIFICATION, BookingStatus::CONFIRMED], true))->count(),
            'settlement' => $verifiedCollection->filter(fn (Booking $b) => (int) ($b->settlement_amount ?? 0) > 0 || $b->status === BookingStatus::COMPLETED)->count(),
            'deposit' => $activeDepositCollection->count(),
            'refund' => $allMeta->filter(fn (Booking $b) => in_array($b->status, [BookingStatus::REJECTED, BookingStatus::CANCELLED], true) || ($b->deposit_status ?? '') === 'refunded')->count(),
        ];

        $recordableBookings = Booking::query()
            ->select(['id', 'booking_code', 'invoice_number', 'customer_name', 'total_amount', 'dp_amount', 'remaining_amount', 'settlement_amount', 'status'])
            ->whereIn('status', [BookingStatus::CONFIRMED->value, BookingStatus::ONGOING->value, BookingStatus::LATE->value])
            ->orderByDesc('created_at')
            ->take(30)
            ->get();

        return view('admin.transactions.index', [
            'transactions' => $transactions,
            'stats' => $stats,
            'tabCounts' => $tabCounts,
            'recordableBookings' => $recordableBookings,
            'activeTab' => $tab,
            'search' => $search,
            'activeMethod' => $method,
            'activeStatus' => $status,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'activeSort' => $sort,
            'statuses' => BookingStatus::cases(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = $this->buildFilteredQuery(
            (string) $request->query('tab', 'all'),
            trim((string) $request->query('q', '')),
            (string) $request->query('method', ''),
            (string) $request->query('status', ''),
            (string) $request->query('date_from', ''),
            (string) $request->query('date_to', ''),
            (string) $request->query('sort', 'latest'),
        )->get();

        $filename = 'transaksi-invoice-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['No Invoice', 'No Booking', 'Pelanggan', 'WhatsApp', 'Unit Armada', 'Metode/Bank', 'Total Tagihan', 'Jumlah Dibayar', 'Sisa Tagihan', 'Deposit', 'Status']);
            foreach ($rows as $b) {
                fputcsv($out, [
                    '#' . $b->display_invoice_number,
                    '#' . $b->booking_code,
                    $b->customer_name,
                    $b->customer_whatsapp,
                    $b->carCaseStudy?->name ?? '-',
                    $b->payment_bank ?: ($b->settlement_method ?: 'Transfer Bank'),
                    $b->total_amount,
                    $b->paid_amount,
                    $b->unpaid_amount,
                    $b->deposit_amount,
                    $b->status?->shortLabel() ?? '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function verify(int $booking): View
    {
        $record = Booking::findBackofficeById($booking);

        return view('admin.transactions.verify', [
            'booking' => $record,
            'car' => $record->carCaseStudy,
        ]);
    }

    public function approve(Request $request, int $booking): RedirectResponse
    {
        $record = Booking::findBackofficeById($booking);

        $validated = $request->validate([
            'plate_number' => ['nullable', 'string', 'max:32'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $adminName = auth()->user()?->name ?: 'Admin Rental Mobil Malang';
        $logs = $record->appendOperationalLog(
            'DP 50% (Rp ' . number_format((int) $record->dp_amount, 0, ',', '.') . ') diverifikasi & E-Tiket diterbitkan',
            $adminName
        );

        $record->update([
            'invoice_number' => $record->invoice_number ?: $record->display_invoice_number,
            'status' => BookingStatus::CONFIRMED,
            'verification_checks' => [
                'bank_mutation' => true,
                'ktp_match' => true,
                'sim_valid' => true,
                'fleet_ready' => true,
            ],
            'plate_number' => filled($validated['plate_number'] ?? null)
                ? strtoupper(trim((string) $validated['plate_number']))
                : ($record->plate_number ?: $record->display_plate_number),
            'admin_notes' => filled($validated['admin_notes'] ?? null) ? trim((string) $validated['admin_notes']) : $record->admin_notes,
            'rejection_reason' => null,
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'operational_logs' => $logs,
        ]);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Transaksi #' . $record->display_invoice_number . ' disetujui! E-Tiket aktif dan pesanan #' . $record->booking_code . ' telah masuk ke Daftar Pemesanan (Operasional).');
    }

    public function reject(Request $request, int $booking): RedirectResponse
    {
        $record = Booking::findBackofficeById($booking);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan / permintaan unggah ulang wajib diisi.',
        ]);

        $adminName = auth()->user()?->name ?: 'Admin Rental Mobil Malang';
        $logs = $record->appendOperationalLog(
            'Bukti transfer DP ditolak: ' . trim($validated['rejection_reason']),
            $adminName
        );

        $record->update([
            'status' => BookingStatus::REJECTED,
            'rejection_reason' => trim($validated['rejection_reason']),
            'verified_at' => null,
            'verified_by' => null,
            'operational_logs' => $logs,
        ]);

        return redirect()
            ->route('admin.transactions.index')
            ->with('success', 'Transaksi #' . $record->display_invoice_number . ' ditolak dan dikembalikan ke pelanggan untuk unggah ulang bukti transfer.');
    }

    public function show(int $booking): View
    {
        $record = Booking::findBackofficeById($booking);

        return view('admin.transactions.show', [
            'booking' => $record,
            'car' => $record->carCaseStudy,
        ]);
    }

    public function recordPayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'settlement_amount' => ['required', 'integer', 'min:1000'],
            'settlement_method' => ['required', 'string', 'max:60'],
            'settlement_reference' => ['nullable', 'string', 'max:80'],
            'settlement_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'deposit_status' => ['nullable', 'in:held,refunded'],
        ]);

        $record = Booking::findBackofficeById((int) $validated['booking_id']);
        $updates = [
            'invoice_number' => $record->invoice_number ?: $record->display_invoice_number,
            'settlement_amount' => (int) ($record->settlement_amount ?? 0) + (int) $validated['settlement_amount'],
            'settlement_method' => trim($validated['settlement_method']),
            'settlement_reference' => filled($validated['settlement_reference'] ?? null)
                ? strtoupper(trim((string) $validated['settlement_reference']))
                : ('PAY-' . now()->format('His')),
            'settlement_paid_at' => now(),
        ];

        if (! empty($validated['deposit_status'])) {
            $updates['deposit_status'] = $validated['deposit_status'];
        }

        if ($request->hasFile('settlement_proof')) {
            $file = $request->file('settlement_proof');
            $updates['settlement_proof_path'] = BookingDocumentUploader::store($file, 'settlement-proofs');
            $updates['settlement_proof_name'] = $file->getClientOriginalName();
        }

        $amtFormatted = 'Rp ' . number_format((int) $validated['settlement_amount'], 0, ',', '.');
        $updates['operational_logs'] = $record->appendOperationalLog(
            "Pelunasan {$amtFormatted} dicatat via {$updates['settlement_method']} (Ref: {$updates['settlement_reference']})",
            auth()->user()?->name ?: 'Admin'
        );

        $record->update($updates);

        return redirect()
            ->route('admin.transactions.show', $record->id)
            ->with('success', "Pembayaran pelunasan {$amtFormatted} untuk #{$record->display_invoice_number} berhasil dicatat.");
    }

    public function receipt(int $booking): View
    {
        $record = Booking::findBackofficeById($booking);

        return view('admin.transactions.receipt', [
            'booking' => $record,
            'car' => $record->carCaseStudy,
        ]);
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $invoiceNumber = $booking->display_invoice_number;
        $bookingCode = $booking->booking_code;
        $booking->delete();

        return redirect()
            ->route('admin.transactions.index')
            ->with('success', "Data transaksi #{$invoiceNumber} (Booking #{$bookingCode}) berhasil dihapus.");
    }

    protected function buildFilteredQuery(
        string $tab,
        string $search,
        string $method,
        string $status,
        string $dateFrom,
        string $dateTo,
        string $sort,
    ) {
        $query = Booking::query()
            ->select(Booking::backofficeLightweightColumns())
            ->with(['carCaseStudy' => fn ($q) => $q->select(Booking::carLightweightColumns())]);

        if ($tab === 'pending') {
            $query->where('status', BookingStatus::PENDING_VERIFICATION->value);
        } elseif ($tab === 'dp') {
            $query->whereIn('status', [
                BookingStatus::WAITING_DP->value,
                BookingStatus::PENDING_VERIFICATION->value,
                BookingStatus::CONFIRMED->value,
            ]);
        } elseif ($tab === 'settlement') {
            $query->where(function ($q) {
                $q->where('settlement_amount', '>', 0)
                    ->orWhere('status', BookingStatus::COMPLETED->value);
            });
        } elseif ($tab === 'deposit') {
            $query->whereIn('status', BookingStatus::verifiedValues())
                ->where('deposit_amount', '>', 0);
        } elseif ($tab === 'refund') {
            $query->where(function ($q) {
                $q->whereIn('status', [BookingStatus::REJECTED->value, BookingStatus::CANCELLED->value])
                    ->orWhere('deposit_status', 'refunded');
            });
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('invoice_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_whatsapp', 'like', "%{$search}%")
                    ->orWhere('plate_number', 'like', "%{$search}%");
            });
        }

        if ($method !== '') {
            $query->where(function ($q) use ($method) {
                $q->where('payment_bank', 'like', "%{$method}%")
                    ->orWhere('settlement_method', 'like', "%{$method}%");
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($dateFrom !== '') {
            try {
                $query->whereDate('created_at', '>=', Carbon::parse($dateFrom)->toDateString());
            } catch (\Throwable) {
            }
        }

        if ($dateTo !== '') {
            try {
                $query->whereDate('created_at', '<=', Carbon::parse($dateTo)->toDateString());
            } catch (\Throwable) {
            }
        }

        return match ($sort) {
            'oldest' => $query->orderBy('created_at'),
            'highest' => $query->orderByDesc('total_amount'),
            default => $query
                ->orderByRaw("CASE WHEN status = 'pending_verification' THEN 0 ELSE 1 END")
                ->orderByDesc('created_at'),
        };
    }
}
