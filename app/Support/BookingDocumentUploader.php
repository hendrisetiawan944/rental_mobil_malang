<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class BookingDocumentUploader
{
    /**
     * Simpan dokumen booking (KTP/SIM atau bukti transfer — JPG/PNG/WEBP/PDF).
     * Urutan prioritas:
     * 1. Cloudinary API (jika CLOUDINARY_URL atau CLOUDINARY_CLOUD_NAME/KEY/SECRET dikonfigurasi)
     * 2. Filesystem lokal (storage/app/private/bookings/{subDir}) bila writable
     * 3. Data URI base64 tersimpan di TiDB/MySQL (fallback aman untuk Vercel / serverless read-only)
     */
    public static function store(UploadedFile $file, string $subDir): string
    {
        $cloudinaryUrl = self::tryCloudinaryUpload($file, $subDir);
        if ($cloudinaryUrl !== null) {
            return $cloudinaryUrl;
        }

        if (ImageUploadHelper::isReadOnlyEnvironment()) {
            return self::toDataUri($file);
        }

        try {
            $dir = storage_path('app/private/bookings/' . trim($subDir, '/'));
            File::ensureDirectoryExists($dir);
            $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
            $filename = Str::uuid()->toString() . '.' . $ext;
            $file->move($dir, $filename);

            return 'private/bookings/' . trim($subDir, '/') . '/' . $filename;
        } catch (\Throwable) {
            return self::toDataUri($file);
        }
    }

    public static function toDataUri(UploadedFile $file): string
    {
        $mime = strtolower((string) ($file->getMimeType() ?: 'application/octet-stream'));

        if (str_starts_with($mime, 'image/')) {
            $encoded = ImageUploadHelper::toDataUri($file);
            $commaPos = strpos($encoded, ',');
            if ($commaPos !== false && strlen($encoded) > $commaPos + 1) {
                return $encoded;
            }
        }

        $binary = '';
        try {
            $binary = (string) $file->getContent();
        } catch (\Throwable) {
            $realPath = $file->getRealPath();
            if ($realPath && is_file($realPath)) {
                $binary = (string) @file_get_contents($realPath);
            }
        }

        return 'data:' . $mime . ';base64,' . base64_encode($binary);
    }

    protected static function tryCloudinaryUpload(UploadedFile $file, string $subDir): ?string
    {
        $creds = self::resolveCloudinaryCredentials();
        if ($creds === null) {
            return null;
        }

        try {
            $timestamp = time();
            $folder = 'rental-mobil-malang/bookings/' . trim($subDir, '/');
            $paramsToSign = "folder={$folder}&timestamp={$timestamp}";
            $signature = sha1($paramsToSign . $creds['api_secret']);

            $content = (string) $file->getContent();
            if ($content === '') {
                return null;
            }

            $response = Http::timeout(20)
                ->attach('file', $content, $file->getClientOriginalName())
                ->post("https://api.cloudinary.com/v1_1/{$creds['cloud_name']}/auto/upload", [
                    'api_key' => $creds['api_key'],
                    'timestamp' => $timestamp,
                    'folder' => $folder,
                    'signature' => $signature,
                ]);

            if ($response->successful()) {
                $secureUrl = $response->json('secure_url');
                if (is_string($secureUrl) && str_starts_with($secureUrl, 'https://')) {
                    return $secureUrl;
                }
            }
        } catch (\Throwable) {
            // Fallback ke penyimpanan lokal / data URI
        }

        return null;
    }

    /**
     * @return array{cloud_name: string, api_key: string, api_secret: string}|null
     */
    protected static function resolveCloudinaryCredentials(): ?array
    {
        $cloudName = trim((string) (env('CLOUDINARY_CLOUD_NAME') ?: ''));
        $apiKey = trim((string) (env('CLOUDINARY_API_KEY') ?: ''));
        $apiSecret = trim((string) (env('CLOUDINARY_API_SECRET') ?: ''));

        if ($cloudName !== '' && $apiKey !== '' && $apiSecret !== '') {
            return [
                'cloud_name' => $cloudName,
                'api_key' => $apiKey,
                'api_secret' => $apiSecret,
            ];
        }

        $url = trim((string) (env('CLOUDINARY_URL') ?: ''));
        if ($url !== '' && str_starts_with($url, 'cloudinary://')) {
            $parsed = parse_url($url);
            if (! empty($parsed['host']) && ! empty($parsed['user']) && ! empty($parsed['pass'])) {
                return [
                    'cloud_name' => $parsed['host'],
                    'api_key' => $parsed['user'],
                    'api_secret' => $parsed['pass'],
                ];
            }
        }

        return null;
    }
}
