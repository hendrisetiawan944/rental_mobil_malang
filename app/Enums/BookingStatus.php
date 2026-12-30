<?php

namespace App\Enums;

enum BookingStatus: string
{
    case WAITING_DP = 'waiting_dp';
    case PENDING_VERIFICATION = 'pending_verification';
    case CONFIRMED = 'confirmed';
    case COMPLETED = 'completed';
    case REJECTED = 'rejected';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::WAITING_DP => 'Menunggu Pembayaran DP (50%)',
            self::PENDING_VERIFICATION => 'Sedang Diverifikasi / Pending Review',
            self::CONFIRMED => 'Booking Aktif & Terkonfirmasi',
            self::COMPLETED => 'Sewa Selesai',
            self::REJECTED => 'Bukti Ditolak — Unggah Ulang',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::WAITING_DP => 'Menunggu DP 50%',
            self::PENDING_VERIFICATION => 'Verifikasi Admin',
            self::CONFIRMED => 'Terkonfirmasi',
            self::COMPLETED => 'Selesai',
            self::REJECTED => 'Perlu Unggah Ulang',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function stepNumber(): int
    {
        return match ($this) {
            self::WAITING_DP, self::REJECTED => 2,
            self::PENDING_VERIFICATION => 3,
            self::CONFIRMED, self::COMPLETED => 4,
            self::CANCELLED => 2,
        };
    }

    public function routeName(): string
    {
        return match ($this) {
            self::WAITING_DP, self::REJECTED, self::CANCELLED => 'bookings.payment',
            self::PENDING_VERIFICATION => 'bookings.verification',
            self::CONFIRMED, self::COMPLETED => 'bookings.ticket',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::WAITING_DP => 'bg-amber-50 text-amber-800 border-amber-200/90',
            self::PENDING_VERIFICATION => 'bg-amber-50 text-amber-800 border-amber-200/90',
            self::CONFIRMED => 'bg-emerald-50 text-emerald-700 border-emerald-200/90',
            self::COMPLETED => 'bg-blue-50 text-blue-700 border-blue-200/90',
            self::REJECTED => 'bg-red-50 text-red-700 border-red-200/90',
            self::CANCELLED => 'bg-slate-100 text-slate-600 border-slate-200',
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
        return in_array($this, [self::CONFIRMED, self::COMPLETED], true);
    }
}
