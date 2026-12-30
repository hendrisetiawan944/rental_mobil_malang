<?php

namespace App\Support;

class TicketCodeSvg
{
    /**
     * Hasilkan SVG QR Code standar ISO/IEC 18004 (Version 2-L, 25x25 modul, Byte mode <= 32 byte)
     * sehingga dapat langsung dipindai kamera ponsel tanpa ketergantungan API eksternal.
     */
    public static function qrSvg(string $data, int $size = 152): string
    {
        $payload = substr(trim($data), 0, 32);
        $matrix = self::buildQrVersion2L($payload);
        $n = count($matrix);
        $quiet = 2;
        $total = $n + ($quiet * 2);

        $rects = '';
        for ($y = 0; $y < $n; $y++) {
            for ($x = 0; $x < $n; $x++) {
                if ($matrix[$y][$x] === 1) {
                    $rx = $x + $quiet;
                    $ry = $y + $quiet;
                    $rects .= "<rect x=\"{$rx}\" y=\"{$ry}\" width=\"1\" height=\"1\"/>";
                }
            }
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $total . ' ' . $total . '" width="' . $size . '" height="' . $size . '" shape-rendering="crispEdges" role="img" aria-label="QR Code ' . e($payload) . '">'
            . '<rect width="' . $total . '" height="' . $total . '" fill="#FFFFFF"/>'
            . '<g fill="#0F172A">' . $rects . '</g>'
            . '</svg>';
    }

    /**
     * Hasilkan SVG Barcode Code-39 untuk nomor booking (tanpa karakter khusus).
     */
    public static function barcodeSvg(string $code, int $height = 44): string
    {
        $clean = strtoupper(preg_replace('/[^A-Z0-9]/', '', $code) ?: 'RMM0000');
        $encoded = '*' . $clean . '*';

        $map = [
            '0' => 'nnnwwnwnn', '1' => 'wnnwnnnnw', '2' => 'nnwwnnnnw', '3' => 'wnwwnnnnn',
            '4' => 'nnnwwnnnw', '5' => 'wnnwwnnnn', '6' => 'nnwwwnnnn', '7' => 'nnnwnnwnw',
            '8' => 'wnnwnnwnn', '9' => 'nnwwnnwnn', 'A' => 'wnnnnwnnw', 'B' => 'nnwnnwnnw',
            'C' => 'wnwnnwnnn', 'D' => 'nnnnwwnnw', 'E' => 'wnnnwwnnn', 'F' => 'nnwnwwnnn',
            'G' => 'nnnnnwwnw', 'H' => 'wnnnnwwnn', 'I' => 'nnwnnwwnn', 'J' => 'nnnnwwwnn',
            'K' => 'wnnnnnnww', 'L' => 'nnwnnnnww', 'M' => 'wnwnnnnwn', 'N' => 'nnnnwnnww',
            'O' => 'wnnnwnnwn', 'P' => 'nnwnwnnwn', 'Q' => 'nnnnnnwww', 'R' => 'wnnnnnwwn',
            'S' => 'nnwnnnwwn', 'T' => 'nnnnwnwwn', 'U' => 'wwnnnnnnw', 'V' => 'nwwnnnnnw',
            'W' => 'wwwnnnnnn', 'X' => 'nwnnwnnnw', 'Y' => 'wwnnwnnnn', 'Z' => 'nwwnwnnnn',
            '*' => 'nwnnwnwnn',
        ];

        $x = 0;
        $narrow = 1.6;
        $wide = 3.8;
        $bars = '';

        $len = strlen($encoded);
        for ($i = 0; $i < $len; $i++) {
            $pattern = $map[$encoded[$i]] ?? $map['0'];
            for ($j = 0; $j < 9; $j++) {
                $w = $pattern[$j] === 'w' ? $wide : $narrow;
                if ($j % 2 === 0) {
                    $bars .= '<rect x="' . number_format($x, 1, '.', '') . '" y="0" width="' . number_format($w, 1, '.', '') . '" height="' . $height . '"/>';
                }
                $x += $w;
            }
            $x += $narrow; // inter-character gap
        }

        $totalWidth = number_format($x, 1, '.', '');

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $totalWidth . ' ' . $height . '" class="w-full h-11" preserveAspectRatio="none" role="img" aria-label="Barcode ' . e($clean) . '">'
            . '<g fill="#0F172A">' . $bars . '</g>'
            . '</svg>';
    }

    /**
     * Encoder QR Code Version 2, Error Correction L (25x25, 34 data codewords + 10 EC codewords).
     *
     * @return array<int, array<int, int>>
     */
    protected static function buildQrVersion2L(string $data): array
    {
        $size = 25;
        $dataCodewordsCount = 34;
        $ecCodewordsCount = 10;

        // 1. Encode byte-mode bitstream
        $bits = '0100'; // Byte mode indicator
        $bytes = array_values(unpack('C*', $data) ?: []);
        $bits .= str_pad(decbin(count($bytes)), 8, '0', STR_PAD_LEFT);
        foreach ($bytes as $b) {
            $bits .= str_pad(decbin($b), 8, '0', STR_PAD_LEFT);
        }

        $maxBits = $dataCodewordsCount * 8;
        $terminatorLen = min(4, $maxBits - strlen($bits));
        $bits .= str_repeat('0', max(0, $terminatorLen));
        while (strlen($bits) % 8 !== 0) {
            $bits .= '0';
        }

        $codewords = [];
        for ($i = 0; $i < strlen($bits); $i += 8) {
            $codewords[] = bindec(substr($bits, $i, 8));
        }

        $padBytes = [0xEC, 0x11];
        $padIdx = 0;
        while (count($codewords) < $dataCodewordsCount) {
            $codewords[] = $padBytes[$padIdx % 2];
            $padIdx++;
        }

        // 2. Reed-Solomon Error Correction (GF(256), poly 0x11D)
        $ec = self::reedSolomon($codewords, $ecCodewordsCount);
        $allCodewords = array_merge($codewords, $ec);

        $allBits = '';
        foreach ($allCodewords as $cw) {
            $allBits .= str_pad(decbin($cw), 8, '0', STR_PAD_LEFT);
        }
        $allBits .= str_repeat('0', 7); // Remainder bits for Version 2

        // 3. Initialize 25x25 matrix (-1 = empty, 0 = white, 1 = black)
        $matrix = array_fill(0, $size, array_fill(0, $size, -1));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        $set = function (int $x, int $y, int $val, bool $isReserved = true) use (&$matrix, &$reserved, $size): void {
            if ($x >= 0 && $y >= 0 && $x < $size && $y < $size) {
                $matrix[$y][$x] = $val;
                if ($isReserved) {
                    $reserved[$y][$x] = true;
                }
            }
        };

        // Finder patterns + separators
        foreach ([[0, 0], [$size - 7, 0], [0, $size - 7]] as [$fx, $fy]) {
            for ($dy = -1; $dy <= 7; $dy++) {
                for ($dx = -1; $dx <= 7; $dx++) {
                    $inOuter = ($dx >= 0 && $dx <= 6 && $dy >= 0 && $dy <= 6);
                    if (! $inOuter) {
                        $set($fx + $dx, $fy + $dy, 0);
                    } else {
                        $isBorder = ($dx === 0 || $dx === 6 || $dy === 0 || $dy === 6);
                        $isCenter = ($dx >= 2 && $dx <= 4 && $dy >= 2 && $dy <= 4);
                        $set($fx + $dx, $fy + $dy, ($isBorder || $isCenter) ? 1 : 0);
                    }
                }
            }
        }

        // Alignment pattern at (18, 18) for Version 2
        for ($dy = -2; $dy <= 2; $dy++) {
            for ($dx = -2; $dx <= 2; $dx++) {
                $dist = max(abs($dx), abs($dy));
                $set(18 + $dx, 18 + $dy, ($dist === 2 || $dist === 0) ? 1 : 0);
            }
        }

        // Timing patterns
        for ($i = 8; $i < $size - 8; $i++) {
            $val = ($i % 2 === 0) ? 1 : 0;
            $set($i, 6, $val);
            $set(6, $i, $val);
        }

        // Dark module
        $set(8, $size - 8, 1);

        // Reserve format information cells
        for ($i = 0; $i <= 8; $i++) {
            if ($i !== 6) {
                $reserved[8][$i] = true;
                $reserved[$i][8] = true;
            }
        }
        for ($i = $size - 8; $i < $size; $i++) {
            $reserved[8][$i] = true;
            $reserved[$i][8] = true;
        }

        // 4. Place data bits in zigzag + apply Mask 0: (y + x) % 2 === 0
        $bitIdx = 0;
        $bitLen = strlen($allBits);
        $upward = true;

        for ($col = $size - 1; $col >= 1; $col -= 2) {
            if ($col === 6) {
                $col = 5;
            }
            for ($i = 0; $i < $size; $i++) {
                $row = $upward ? ($size - 1 - $i) : $i;
                for ($c = 0; $c < 2; $c++) {
                    $x = $col - $c;
                    if (! $reserved[$row][$x]) {
                        $bit = $bitIdx < $bitLen ? (int) $allBits[$bitIdx++] : 0;
                        // Mask 0: invert if (row + x) % 2 === 0
                        if ((($row + $x) % 2) === 0) {
                            $bit ^= 1;
                        }
                        $matrix[$row][$x] = $bit;
                    }
                }
            }
            $upward = ! $upward;
        }

        // 5. Write Format Info for EC Level L (01) + Mask 0 (000) => precomputed 15-bit sequence: 111011111000100
        $formatBits = '111011111000100';
        $coords1 = [
            [0, 8], [1, 8], [2, 8], [3, 8], [4, 8], [5, 8], [7, 8], [8, 8],
            [8, 7], [8, 5], [8, 4], [8, 3], [8, 2], [8, 1], [8, 0],
        ];
        $coords2 = [
            [8, $size - 1], [8, $size - 2], [8, $size - 3], [8, $size - 4], [8, $size - 5], [8, $size - 6], [8, $size - 7],
            [$size - 8, 8], [$size - 7, 8], [$size - 6, 8], [$size - 5, 8], [$size - 4, 8], [$size - 3, 8], [$size - 2, 8], [$size - 1, 8],
        ];

        for ($i = 0; $i < 15; $i++) {
            $b = (int) $formatBits[$i];
            $matrix[$coords1[$i][1]][$coords1[$i][0]] = $b;
            $matrix[$coords2[$i][1]][$coords2[$i][0]] = $b;
        }

        return $matrix;
    }

    /**
     * @param  array<int, int>  $data
     * @return array<int, int>
     */
    protected static function reedSolomon(array $data, int $ecCount): array
    {
        $exp = array_fill(0, 512, 0);
        $log = array_fill(0, 256, 0);
        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            $exp[$i] = $x;
            $log[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            $exp[$i] = $exp[$i - 255];
        }

        $gfMul = fn (int $a, int $b): int => ($a === 0 || $b === 0) ? 0 : $exp[$log[$a] + $log[$b]];

        // Generator polynomial
        $gen = [1];
        for ($i = 0; $i < $ecCount; $i++) {
            $next = array_fill(0, count($gen) + 1, 0);
            for ($j = 0; $j < count($gen); $j++) {
                $next[$j] ^= $gen[$j];
                $next[$j + 1] ^= $gfMul($gen[$j], $exp[$i]);
            }
            $gen = $next;
        }

        $remainder = array_fill(0, $ecCount, 0);
        foreach ($data as $byte) {
            $factor = $byte ^ array_shift($remainder);
            $remainder[] = 0;
            for ($i = 0; $i < $ecCount; $i++) {
                $remainder[$i] ^= $gfMul($gen[$i + 1], $factor);
            }
        }

        return $remainder;
    }
}
