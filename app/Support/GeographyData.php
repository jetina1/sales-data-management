<?php

namespace App\Support;

class GeographyData
{
    /** @return array<string, array<string, list<string>>> */
    public static function regions(): array
    {
        $oromia = collect(config('geography.Oromia', []))
            ->mapWithKeys(fn (array $zone) => [$zone['zone_name'] => $zone['districts']])
            ->all();

        return [
            'Oromia' => $oromia,
            'Amhara' => ['North Gondar' => ['Gondar', 'Debark'], 'South Wollo' => ['Dessie', 'Kombolcha']],
            'SNNPR' => ['Hadiya' => ['Hosaena', 'Shone'], 'Gurage' => ['Wolkite', 'Butajira']],
            'Tigray' => ['Central' => ['Mekelle', 'Abi Adi']],
            'Sidama' => ['Sidama' => ['Hawassa', 'Yirgalem']],
        ];
    }

    public static function regionCode(string $regionName): string
    {
        return strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $regionName) ?: 'REG', 0, 3));
    }

    public static function scopedCode(string $prefix, int $sequence): string
    {
        return sprintf('%s%02d', strtoupper($prefix), $sequence);
    }
}
