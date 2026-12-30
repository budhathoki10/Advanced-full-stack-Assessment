<?php

namespace App\View;

/**
 * Fallback package cover: a survey-map style plate of contour lines, used until an agency uploads a
 * photo (destinations.image_path is null). The shape is seeded from the destination, so the same place
 * always gets the same plate. Every 5th line is drawn heavier, like an index contour on a real map.
 */
final class ContourArt
{
    /** Illustration palettes: [background, line, ink]. */
    private const PALETTES = [
        ['#07393a', '#6fb8ad', '#cfe9e4'],
        ['#04272a', '#3f9a8e', '#a4d3cb'],
        ['#dcebe7', '#3f9a8e', '#064f4b'],
        ['#eee5d5', '#b08a5b', '#5e4628'],
        ['#1e2a22', '#7e9c80', '#d4e0d2'],
    ];

    /** @return array{background: string, ink: string, paths: list<array{d: string, index: bool}>, line: string} */
    public static function make(string $seed, int $width = 720, int $height = 432, ?int $palette = null): array
    {
        $state = (crc32($seed) % 2147483646) + 1;
        $random = function () use (&$state): float {
            $state = ($state * 16807) % 2147483647;

            return ($state - 1) / 2147483646;
        };

        $pick = (int) floor($random() * count(self::PALETTES));
        [$background, $line, $ink] = self::PALETTES[$palette ?? $pick];
        $short = min($width, $height);
        $peaks = [
            ['x' => $width * (0.32 + $random() * 0.36), 'y' => $height * (0.36 + $random() * 0.28), 'rings' => 13, 'step' => $short * 0.062],
            ['x' => $width * ($random() < 0.5 ? 0.06 : 0.94), 'y' => $height * (0.15 + $random() * 0.7), 'rings' => 7, 'step' => $short * 0.07],
        ];

        $paths = [];
        foreach ($peaks as $peak) {
            $harmonics = array_map(fn ($k) => ['k' => $k, 'a' => (0.06 + $random() * 0.13) / ($k * 0.55), 'p' => $random() * M_PI * 2], [2, 3, 4, 6]);

            for ($ring = 1; $ring <= $peak['rings']; $ring++) {
                $d = '';
                for ($j = 0; $j <= 96; $j++) {
                    $t = $j / 96 * M_PI * 2;
                    $m = 1.0;
                    foreach ($harmonics as $h) {
                        $m += $h['a'] * sin($h['k'] * $t + $h['p'] + $ring * 0.22);
                    }
                    $r = $ring * $peak['step'] * $m;
                    $d .= ($j ? 'L' : 'M').round($peak['x'] + $r * cos($t) * 1.4, 1).' '.round($peak['y'] + $r * sin($t), 1);
                }
                $paths[] = ['d' => $d.'Z', 'index' => $ring % 5 === 0];
            }
        }

        return compact('background', 'line', 'ink', 'paths');
    }
}
