<?php

/**
 * Pengganti foto produk massal.
 *
 * Cara pakai:
 *   1. Taruh foto asli di folder: database/foto-baru/
 *   2. Beri nama file = slug produk (contoh: asus-zenbook-14-oled.jpg)
 *      atau cukup nama produk apa adanya (contoh: ASUS Zenbook 14 OLED.jpg),
 *      skrip ini akan menormalkan sendiri.
 *   3. Jalankan: php database/scripts/ganti-foto.php
 *   4. Cek hasilnya: php database/scripts/ganti-foto.php --cek
 *
 * Format didukung: jpg, jpeg, png, webp. Gambar akan di-resize ke 800x600
 * (rasio 4:3, crop tengah) supaya kartu produk tetap rapi.
 *
 * Jalankan dengan --cek untuk mode pratinjau (tidak menulis apa pun).
 */

require __DIR__.'/../../vendor/autoload.php';

$app = require_once __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Product;

$cekSaja = in_array('--cek', $argv, true);
$sumber = __DIR__.'/../foto-baru';
$tujuan = __DIR__.'/../../public/assets/produk';

if (! is_dir($sumber)) {
    mkdir($sumber, 0775, true);
    echo "Folder dibuat: {$sumber}\n";
    echo "Taruh foto di folder itu, lalu jalankan ulang skrip ini.\n";
    exit(0);
}

/** Normalisasi nama jadi slug */
function slugkan(string $nama): string
{
    $s = mb_strtolower(trim($nama));
    $s = preg_replace('/\.[a-z0-9]+$/i', '', $s);          // buang ekstensi
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);

    return trim($s, '-');
}

$produk = Product::orderBy('id')->get();
$petaSlug = [];
foreach ($produk as $p) {
    $petaSlug[slugkan($p->name)] = $p;
}

$file = glob($sumber.'/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];

if (! $file) {
    echo "Tidak ada foto di {$sumber}\n";
    exit(0);
}

echo $cekSaja ? "=== MODE CEK (tidak menulis) ===\n\n" : "=== MENGGANTI FOTO ===\n\n";

$berhasil = 0;
$tidakCocok = [];
$gagal = [];

foreach ($file as $path) {
    $asli = basename($path);
    $slug = slugkan($asli);
    $p = $petaSlug[$slug] ?? null;

    if (! $p) {
        $tidakCocok[] = $asli;
        continue;
    }

    $info = @getimagesize($path);
    if (! $info) {
        $gagal[] = "{$asli} (bukan gambar)";
        continue;
    }

    // Baca gambar sesuai tipe
    $src = match ($info[2]) {
        IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
        IMAGETYPE_PNG => @imagecreatefrompng($path),
        IMAGETYPE_WEBP => @imagecreatefromwebp($path),
        default => null,
    };
    if (! $src) {
        $gagal[] = "{$asli} (gagal dibaca)";
        continue;
    }

    // Crop tengah ke rasio 4:3 lalu resize 800x600
    [$w, $h] = $info;
    $rasioTarget = 4 / 3;
    if ($w / $h > $rasioTarget) {
        $ch = $h;
        $cw = (int) round($h * $rasioTarget);
        $cx = (int) (($w - $cw) / 2);
        $cy = 0;
    } else {
        $cw = $w;
        $ch = (int) round($w / $rasioTarget);
        $cx = 0;
        $cy = (int) (($h - $ch) / 2);
    }

    $dst = imagecreatetruecolor(800, 600);
    imagefill($dst, 0, 0, imagecolorallocate($dst, 245, 247, 251));
    imagecopyresampled($dst, $src, 0, 0, $cx, $cy, 800, 600, $cw, $ch);

    $keluar = $tujuan.'/'.$slug.'.jpg';

    if (! $cekSaja) {
        imagejpeg($dst, $keluar, 82);
    }

    imagedestroy($dst);
    imagedestroy($src);

    $ket = $cekSaja
        ? "akan diganti ({$w}x{$h})"
        : "diganti (".round(filesize($keluar) / 1024)." KB)";
    echo "  OK   {$p->name}  ->  {$slug}.jpg  {$ket}\n";
    $berhasil++;
}

if ($tidakCocok) {
    echo "\nTidak cocok dengan produk mana pun (cek nama file):\n";
    foreach ($tidakCocok as $t) {
        echo "  - {$t}\n";
    }
}

if ($gagal) {
    echo "\nGagal diproses:\n";
    foreach ($gagal as $g) {
        echo "  - {$g}\n";
    }
}

echo "\nRingkasan: {$berhasil} foto diproses, ".count($tidakCocok)." tidak cocok, ".count($gagal)." gagal.\n";

if (! $cekSaja && $berhasil > 0) {
    echo "Jalankan 'php artisan view:clear' bila tampilan belum berubah.\n";
}

// Daftar nama produk yang benar untuk penamaan file
echo "\nNama file yang dikenali (pakai salah satu):\n";
foreach (array_slice($petaSlug, 0, 5) as $s => $p) {
    echo "  {$s}.jpg  ({$p->name})\n";
}
echo "  ... dan ".max(0, count($petaSlug) - 5)." lainnya. Lihat di panel admin > Produk.\n";
