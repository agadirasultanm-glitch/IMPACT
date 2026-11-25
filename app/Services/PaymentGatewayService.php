<?php

namespace App\Services;

use App\Models\Infaq;

class PaymentGatewayService
{
    /**
     * Membuat instruksi pembayaran ke Payment Gateway (Placeholder).
     * Nantinya dapat diganti dengan integrasi Midtrans / Xendit / Tripay.
     *
     * @return array<string, mixed>
     */
    public function createPaymentInstruction(Infaq $infaq): array
    {
        $expiredAt = $infaq->tanggal_infaq->copy()->addHours(24);

        return [
            'gateway' => config('services.payment_gateway.driver', 'placeholder'),
            'kode_pembayaran' => $infaq->kode_pembayaran,
            'metode_pembayaran' => $infaq->metode_pembayaran,
            'jumlah' => (float) $infaq->jumlah,
            'instruksi' => match (strtolower($infaq->metode_pembayaran)) {
                'qris' => [
                    'tipe' => 'QRIS',
                    'qr_string' => 'PLACEHOLDER-QRIS-' . $infaq->kode_pembayaran,
                    'pesan' => 'Scan QR Code menggunakan aplikasi e-wallet atau mobile banking Anda.',
                ],
                'ewallet' => [
                    'tipe' => 'EWALLET',
                    'redirect_url' => url('/payment/placeholder/' . $infaq->kode_pembayaran),
                    'pesan' => 'Klik tautan pembayaran untuk menyelesaikan transaksi melalui e-wallet.',
                ],
                default => [
                    'tipe' => 'VIRTUAL_ACCOUNT',
                    'nomor_va' => '8800' . str_pad((string) $infaq->id, 12, '0', STR_PAD_LEFT),
                    'pesan' => 'Transfer sesuai nominal ke nomor Virtual Account sebelum kedaluwarsa.',
                ],
            },
            'kedaluwarsa_pada' => $expiredAt->toIso8601String(),
        ];
    }

    /**
     * Memverifikasi keaslian callback dari Payment Gateway (Placeholder HMAC-SHA256).
     *
     * @param  array<string, mixed>  $payload
     */
    public function verifyCallback(array $payload, ?string $signature): bool
    {
        $secret = config('services.payment_gateway.webhook_secret', 'impact-masjid-secret');

        if (empty($signature) || empty($payload['kode_pembayaran']) || empty($payload['status'])) {
            return false;
        }

        $expected = hash_hmac('sha256', $payload['kode_pembayaran'] . '|' . $payload['status'], $secret);

        return hash_equals($expected, $signature);
    }

    /**
     * Helper untuk menghasilkan signature callback (berguna saat testing/simulasi).
     */
    public function generateSignature(string $kodePembayaran, string $status): string
    {
        $secret = config('services.payment_gateway.webhook_secret', 'impact-masjid-secret');

        return hash_hmac('sha256', $kodePembayaran . '|' . $status, $secret);
    }
}
