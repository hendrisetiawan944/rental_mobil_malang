<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\CarCaseStudy;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaController extends Controller
{
    public function caseStudy(Request $request, int $id): Response|RedirectResponse
    {
        $record = CarCaseStudy::select(['id', 'featured_image', 'updated_at'])->find($id);

        return $this->serveImage(
            $request,
            $record?->featured_image,
            '/images/fallback-car.svg',
            'cs:' . $id . ':' . ($record?->updated_at?->timestamp ?? 0)
        );
    }

    public function post(Request $request, int $id): Response|RedirectResponse
    {
        $record = Post::select(['id', 'featured_image', 'updated_at'])->find($id);

        return $this->serveImage(
            $request,
            $record?->featured_image,
            '/images/posts/malang-road.jpg',
            'post:' . $id . ':' . ($record?->updated_at?->timestamp ?? 0)
        );
    }

    public function bookingDocument(Request $request, string $booking, string $type): Response|RedirectResponse|BinaryFileResponse
    {
        $allowed = ['identity', 'payment', 'settlement', 'handover_1', 'handover_2', 'handover_3', 'handover_4'];
        abort_unless(in_array($type, $allowed, true), 404);

        if (str_starts_with($type, 'handover_')) {
            $slot = 'photo_' . substr($type, strlen('handover_'));
            $record = Booking::query()
                ->select(['id', 'booking_code', 'handover_photos'])
                ->where('booking_code', $booking)
                ->firstOrFail();

            $photos = is_array($record->handover_photos) ? $record->handover_photos : [];
            $raw = $photos[$slot] ?? null;
        } else {
            $column = match ($type) {
                'identity' => 'identity_document_path',
                'settlement' => 'settlement_proof_path',
                default => 'payment_proof_path',
            };
            $record = Booking::query()
                ->select(['id', 'booking_code', $column])
                ->where('booking_code', $booking)
                ->firstOrFail();

            $raw = $record->{$column};
        }

        if (! $raw) {
            abort(404);
        }

        $trimmed = trim($raw);

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return redirect()->away($trimmed);
        }

        if (str_starts_with($trimmed, 'data:')) {
            $commaPos = strpos($trimmed, ',');
            if ($commaPos !== false) {
                $header = substr($trimmed, 5, $commaPos - 5);
                $semiPos = strpos($header, ';');
                $mime = strtolower(trim($semiPos !== false ? substr($header, 0, $semiPos) : $header));
                $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif', 'application/pdf'];
                if (! in_array($mime, $allowedMimes, true)) {
                    $mime = 'application/octet-stream';
                } elseif ($mime === 'image/jpg') {
                    $mime = 'image/jpeg';
                }

                $binary = base64_decode(substr($trimmed, $commaPos + 1), true);
                if ($binary !== false && $binary !== '') {
                    return response($binary, 200, [
                        'Content-Type' => $mime,
                        'Cache-Control' => 'private, max-age=3600',
                    ]);
                }
            }

            abort(404);
        }

        if (str_starts_with($trimmed, 'private/')) {
            $fullPath = storage_path('app/' . ltrim($trimmed, '/'));
            if (is_file($fullPath)) {
                return response()->file($fullPath, [
                    'Cache-Control' => 'private, max-age=3600',
                ]);
            }
        }

        $publicFullPath = public_path(ltrim($trimmed, '/'));
        if (is_file($publicFullPath)) {
            return response()->file($publicFullPath, [
                'Cache-Control' => 'private, max-age=3600',
            ]);
        }

        abort(404);
    }

    protected function serveImage(Request $request, ?string $raw, string $fallback, string $etagSeed): Response|RedirectResponse
    {
        if (! $raw) {
            return redirect($fallback);
        }

        $trimmed = trim($raw);

        if (str_starts_with($trimmed, 'data:image/')) {
            $commaPos = strpos($trimmed, ',');
            if ($commaPos !== false) {
                $header = substr($trimmed, 5, $commaPos - 5); // e.g. "image/jpeg;base64"
                $semiPos = strpos($header, ';');
                $mime = $semiPos !== false ? substr($header, 0, $semiPos) : $header;
                $mime = strtolower(trim($mime));

                $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'];
                if (! in_array($mime, $allowedMimes, true)) {
                    $mime = 'image/jpeg';
                } elseif ($mime === 'image/jpg') {
                    $mime = 'image/jpeg';
                }

                $payload = substr($trimmed, $commaPos + 1);
                $binary = base64_decode($payload, true);

                if ($binary !== false && $binary !== '') {
                    $etag = '"' . md5($etagSeed . ':' . strlen($binary)) . '"';
                    $headers = [
                        'Content-Type' => $mime,
                        'Cache-Control' => 'public, max-age=86400, s-maxage=86400, stale-while-revalidate=604800',
                        'ETag' => $etag,
                    ];

                    if ($request->headers->get('If-None-Match') === $etag) {
                        return response('', 304, $headers);
                    }

                    return response($binary, 200, $headers);
                }
            }

            return redirect($fallback);
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return redirect()->away($trimmed);
        }

        $normalized = '/' . ltrim(str_replace('\\', '/', $trimmed), '/');

        return redirect($normalized);
    }
}
