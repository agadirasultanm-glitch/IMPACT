<?php

namespace App\Services;

use App\Models\PengaturanMasjid;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PrayerTimeService
{
    /**
     * Ambil waktu salat dari Aladhan API berdasarkan koordinat pengaturan masjid.
     *
     * @return array<string, mixed>
     */
    public function getPrayerTimes(PengaturanMasjid $pengaturan, ?string $date = null, bool $forceRefresh = false): array
    {
        $targetDate = $date ?? now($pengaturan->zona_waktu ?? 'Asia/Jakarta')->format('d-m-Y');
        $cacheKey = sprintf(
            'prayer_times:%s:%s:%s',
            $pengaturan->latitude,
            $pengaturan->longitude,
            $targetDate
        );

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        return Cache::remember($cacheKey, now()->addHours(12), function () use ($pengaturan, $targetDate) {
            return $this->fetchFromAladhan(
                (float) $pengaturan->latitude,
                (float) $pengaturan->longitude,
                $pengaturan->zona_waktu ?? 'Asia/Jakarta',
                $targetDate
            );
        });
    }

    /**
     * Request langsung ke Aladhan API (Method 20 = Kemenag RI).
     *
     * @return array<string, mixed>
     */
    public function fetchFromAladhan(
        float $latitude,
        float $longitude,
        string $timezone = 'Asia/Jakarta',
        ?string $date = null
    ): array {
        $targetDate = $date ?? now($timezone)->format('d-m-Y');
        $baseUrl = rtrim((string) config('services.aladhan.base_url', 'https://api.aladhan.com/v1'), '/');

        $response = Http::timeout(10)->get("{$baseUrl}/timings/{$targetDate}", [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'method' => (int) config('services.aladhan.method', 20),
            'timezonestring' => $timezone,
        ]);

        if (! $response->successful()) {
            throw new RuntimeException('Gagal mengambil data waktu salat dari Aladhan API.');
        }

        $data = $response->json('data');
        if (! is_array($data) || empty($data['timings'])) {
            throw new RuntimeException('Format respons dari Aladhan API tidak valid.');
        }

        $timings = $data['timings'];

        return [
            'tanggal' => $data['date']['readable'] ?? $targetDate,
            'hijriah' => $data['date']['hijri']['date'] ?? null,
            'zona_waktu' => $timezone,
            'koordinat' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
            'jadwal' => [
                'imsak' => $timings['Imsak'] ?? null,
                'subuh' => $timings['Fajr'] ?? null,
                'terbit' => $timings['Sunrise'] ?? null,
                'zuhur' => $timings['Dhuhr'] ?? null,
                'asar' => $timings['Asr'] ?? null,
                'maghrib' => $timings['Maghrib'] ?? null,
                'isya' => $timings['Isha'] ?? null,
            ],
        ];
    }
}
