<?php

namespace App\Enums;

enum BookingStatus: string
{
    case WAITING_DP = 'waiting_dp';
    case PENDING_VERIFICATION = 'pending_verification';
    case CONFIRMED = 'confirmed';
    case ONGOING = 'ongoing';
    case LATE = 'late';
    case COMPLETED = 'completed';
    case REJECTED = 'rejected';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::WAITING_DP => 'Menunggu Pembayaran DP (50%)',
            self::PENDING_VERIFICATION => 'Sedang Diverifikasi / Pending Review',
            self::CONFIRMED => 'Booking Aktif & Terkonfirmasi',
            self::ONGOING => 'Sedang Berjalan (Disewa)',
            self::LATE => 'Terlambat',
            self::COMPLETED => 'Sewa Selesai',
            self::REJECTED => 'Bukti Ditolak — Unggah Ulang',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::WAITING_DP => 'Menunggu DP 50%',
            self::PENDING_VERIFICATION => 'Menunggu Verifikasi DP 50%',
            self::CONFIRMED => 'Siap Ambil (Dikonfirmasi)',
            self::ONGOING => 'Sedang Berjalan',
            self::LATE => 'Terlambat',
            self::COMPLETED => 'Selesai',
            self::REJECTED => 'Perlu Unggah Ulang',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function stepNumber(): int
    {
        return match ($this) {
            self::WAITING_DP, self::REJECTED, self::CANCELLED => 2,
            self::PENDING_VERIFICATION => 3,
            self::CONFIRMED, self::ONGOING, self::LATE, self::COMPLETED => 4,
        };
    }

    public function routeName(): string
    {
        return match ($this) {
            self::WAITING_DP, self::REJECTED, self::CANCELLED => 'bookings.payment',
            self::PENDING_VERIFICATION => 'bookings.verification',
            self::CONFIRMED, self::ONGOING, self::LATE, self::COMPLETED => 'bookings.ticket',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::WAITING_DP => 'bg-rose-50 text-rose-700 border-rose-200/90',
            self::PENDING_VERIFICATION => 'bg-amber-50 text-amber-800 border-amber-200/90',
            self::CONFIRMED => 'bg-emerald-50 text-emerald-700 border-emerald-200/90',
            self::ONGOING => 'bg-blue-50 text-blue-700 border-blue-200/90',
            self::LATE => 'bg-orange-50 text-orange-700 border-orange-200/90',
            self::COMPLETED => 'bg-emerald-50 text-emerald-700 border-emerald-200/90',
            self::REJECTED => 'bg-red-50 text-red-700 border-red-200/90',
            self::CANCELLED => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    }

    public function calendarBarClasses(): string
    {
        return match ($this) {
            self::CONFIRMED => 'bg-blue-600 text-white border-blue-700',
            self::PENDING_VERIFICATION => 'bg-amber-500 text-white border-amber-600',
            self::WAITING_DP, self::REJECTED => 'bg-yellow-500 text-white border-yellow-600',
            self::ONGOING => 'bg-emerald-600 text-white border-emerald-700',
            self::LATE => 'bg-rose-600 text-white border-rose-700',
            self::COMPLETED => 'bg-slate-400 text-white border-slate-500',
            self::CANCELLED => 'bg-slate-300 text-slate-700 border-slate-400',
        };
    }

    public function canAccessPayment(): bool
    {
        return in_array($this, [self::WAITING_DP, self::REJECTED], true);
    }

    public function canAccessVerification(): bool
    {
        return $this === self::PENDING_VERIFICATION;
    }

    public function canAccessTicket(): bool
    {
        return in_array($this, [self::CONFIRMED, self::ONGOING, self::LATE, self::COMPLETED], true);
    }

    public function isVerifiedOperational(): bool
    {
        return in_array($this, [self::CONFIRMED, self::ONGOING, self::LATE, self::COMPLETED], true);
    }

    /**
     * @return array<int, string>
     */
    public static function operationalValues(): array
    {
        return [
            self::CONFIRMED->value,
            self::ONGOING->value,
            self::LATE->value,
            self::COMPLETED->value,
            self::CANCELLED->value,
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function verifiedValues(): array
    {
        return [
            self::CONFIRMED->value,
            self::ONGOING->value,
            self::LATE->value,
            self::COMPLETED->value,
        ];
    }
}
