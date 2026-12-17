<?php

namespace App\Services;

class CoffeeAgroService
{
    public const SHIPPING_RATES = [
        'Jawa' => 15000,
        'Sumatera' => 25000,
        'Kalimantan' => 30000,
        'Sulawesi' => 35000,
        'Papua' => 50000,
    ];

    public const STATUS_FLOW = [
        'Baru' => 'Dibayar',
        'Dibayar' => 'Dikemas',
        'Dikemas' => 'Dikirim',
        'Dikirim' => 'Selesai',
    ];

    /**
     * Hitung total skor cupping berbasis skala 100 dari 6 atribut SCAA (0-10).
     */
    public static function cuppingScore(array $attributes): float
    {
        if (empty($attributes)) {
            return 0.0;
        }

        $avg = array_sum($attributes) / count($attributes);

        return round($avg * 10, 2);
    }

    /**
     * Tentukan grade mutu otomatis dari skor cupping.
     * >= 85 : Specialty | >= 80 : Premium | < 80 : Komersial
     */
    public static function gradeFromScore(float $score): string
    {
        if ($score >= 85) {
            return 'Specialty';
        }
        if ($score >= 80) {
            return 'Premium';
        }

        return 'Komersial';
    }

    /**
     * Hitung berat roasted bean (kg) setelah susut roasting (%).
     */
    public static function roastedWeight(float $greenKg, float $roastLossPct): float
    {
        return round($greenKg * (1 - ($roastLossPct / 100)), 2);
    }

    /**
     * Hitung ongkos kirim berdasarkan berat total (gram) dan zona pengiriman.
     */
    public static function calculateShipping(int $weightGram, string $zone): int
    {
        if ($weightGram <= 0) {
            return 0;
        }

        $base = self::SHIPPING_RATES[$zone] ?? 20000;
        $extraKg = (int) max(0, ceil(($weightGram - 1000) / 1000));

        return $base + ($extraKg * 10000);
    }

    /**
     * Dapatkan status berikutnya pada alur transaksi pesanan.
     */
    public static function nextStatus(string $currentStatus): ?string
    {
        return self::STATUS_FLOW[$currentStatus] ?? null;
    }

    /**
     * Format angka menjadi mata uang Rupiah.
     */
    public static function formatRupiah(float|int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
