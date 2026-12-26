<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Perkiraan lokasi dari alamat IP via ipwho.is (gratis, tanpa API key, 1.000 permintaan/hari).
 */
class IpLocationService
{
    private const URL = 'https://ipwho.is/';

    /** Lokasi sebuah IP, mis. "Bandung, Indonesia". Null bila tidak diketahui. */
    public function locate(string $ip): ?string
    {
        // IP lokal / jaringan privat tidak punya lokasi.
        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return null;
        }

        // Cukup ditanyakan sekali per 30 hari untuk IP yang sama. Hasil null tidak ikut
        // tersimpan, jadi pencarian yang gagal dicoba lagi pada kunjungan berikutnya.
        return Cache::remember("ip-location:{$ip}", now()->addDays(30), function () use ($ip) {
            $data = rescue(
                fn () => Http::timeout(3)->get(self::URL . $ip, ['fields' => 'success,city,country'])->json(),
                report: false,
            );

            // array_unique: "Singapore", bukan "Singapore, Singapore".
            return implode(', ', array_unique(array_filter([$data['city'] ?? null, $data['country'] ?? null]))) ?: null;
        });
    }
}
