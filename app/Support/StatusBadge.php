<?php

namespace App\Support;

use App\Models\Order;
use App\Models\Payment;

/**
 * Kelas badge status dengan kontras terukur (semua >= 4.5:1 di WCAG AA).
 * Warna dibedakan per status supaya status bisa dipindai tanpa membaca teks.
 */
class StatusBadge
{
    public const ORDER = [
        'menunggu_pembayaran' => 'status-menunggu',
        'diproses' => 'status-diproses',
        'dikirim' => 'status-dikirim',
        'selesai' => 'status-selesai',
        'dibatalkan' => 'status-batal',
    ];

    public const PAYMENT = [
        'menunggu_konfirmasi' => 'status-menunggu',
        'berhasil' => 'status-selesai',
        'gagal' => 'status-batal',
    ];

    public static function order(string $status): string
    {
        return self::ORDER[$status] ?? 'status-netral';
    }

    public static function payment(string $status): string
    {
        return self::PAYMENT[$status] ?? 'status-netral';
    }
}
