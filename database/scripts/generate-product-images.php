<?php
/**
 * Generator gambar produk dummy untuk CV. Selamat.
 * Menghasilkan 800x600 JPEG dengan latar gradient + ikon perangkat + label produk.
 * Jalankan: php database/scripts/generate-product-images.php
 */

$outDir = __DIR__.'/../../public/assets/produk';
if (! is_dir($outDir)) {
    mkdir($outDir, 0775, true);
}

$W = 800;
$H = 600;

/** Palet latar per kategori: [warna atas, warna bawah, warna ikon] */
$palettes = [
    'Laptop' => [[232, 240, 254], [205, 222, 250], [37, 58, 100]],
    'PC & Desktop' => [[236, 238, 242], [206, 213, 224], [45, 55, 72]],
    'Monitor' => [[231, 245, 250], [200, 228, 240], [22, 78, 99]],
    'Komponen PC' => [[237, 233, 254], [214, 205, 250], [76, 29, 149]],
    'Aksesoris' => [[254, 243, 232], [250, 222, 200], [120, 53, 15]],
    'Printer' => [[232, 250, 238], [200, 235, 212], [20, 83, 45]],
    'Networking' => [[254, 235, 240], [250, 205, 220], [131, 24, 67]],
];

/**
 * Daftar produk: [nama tampil, kategori, jenis ikon]
 */
$products = [
    ['ASUS Zenbook 14 OLED', 'Laptop', 'laptop'],
    ['Lenovo ThinkPad X1 Carbon', 'Laptop', 'laptop'],
    ['Acer Aspire 5 Core i5', 'Laptop', 'laptop'],
    ['ASUS Vivobook 15', 'Laptop', 'laptop'],
    ['PC Desktop Pro Creator i7', 'PC & Desktop', 'desktop'],
    ['PC Workstation Pro i9', 'PC & Desktop', 'desktop'],
    ['PC Rakitan Office i3', 'PC & Desktop', 'desktop'],
    ['LG UltraWide 34 QHD', 'Monitor', 'monitor'],
    ['Dell UltraSharp 27 4K', 'Monitor', 'monitor'],
    ['Samsung Odyssey G5 27', 'Monitor', 'monitor'],
    ['ASUS RTX 4070 Super 12GB', 'Komponen PC', 'gpu'],
    ['Samsung 990 PRO 2TB', 'Komponen PC', 'ssd'],
    ['Corsair Vengeance DDR5 32GB', 'Komponen PC', 'ram'],
    ['AMD Ryzen 7 7800X3D', 'Komponen PC', 'cpu'],
    ['Keychron Q1 Pro 75', 'Aksesoris', 'keyboard'],
    ['Logitech MX Combo', 'Aksesoris', 'keyboard'],
    ['Rexus Headset Gaming F22', 'Aksesoris', 'headset'],
    ['Epson EcoTank L3250 Wi-Fi', 'Printer', 'printer'],
    ['Brother HL-L2375DW Laser', 'Printer', 'printer'],
    ['TP-Link Deco XE75 Mesh', 'Networking', 'router'],
    ['Mikrotik hEX RB750Gr3', 'Networking', 'router'],
];

$fontFile = null;
foreach ([
    'C:/Windows/Fonts/segoeuib.ttf',
    'C:/Windows/Fonts/arialbd.ttf',
    'C:/Windows/Fonts/calibrib.ttf',
] as $candidate) {
    if (is_file($candidate)) {
        $fontFile = $candidate;
        break;
    }
}

/** Konversi hex/rgb ke alokasi warna */
function col($img, array $rgb)
{
    return imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]);
}

/**
 * Gambar ikon perangkat dengan bentuk geometris sederhana.
 */
function drawIcon($img, string $type, int $cx, int $cy, int $ink, int $accent): void
{
    $lw = 4; // line width (dipakai sebagai ketebalan via filled shapes)
    switch ($type) {
        case 'laptop':
            // layar
            imagefilledrectangle($img, $cx - 150, $cy - 105, $cx + 150, $cy + 45, $ink);
            imagefilledrectangle($img, $cx - 138, $cy - 93, $cx + 138, $cy + 33, $accent);
            // keyboard base
            imagefilledrectangle($img, $cx - 185, $cy + 55, $cx + 185, $cy + 85, $ink);
            imagefilledrectangle($img, $cx - 30, $cy + 55, $cx + 30, $cy + 85, $accent);
            break;

        case 'desktop':
            // tower
            imagefilledrectangle($img, $cx - 70, $cy - 120, $cx + 70, $cy + 120, $ink);
            imagefilledrectangle($img, $cx - 54, $cy - 100, $cx + 54, $cy - 40, $accent);
            imagefilledellipse($img, $cx, $cy + 20, 46, 46, $accent);
            imagefilledrectangle($img, $cx - 44, $cy + 60, $cx + 44, $cy + 74, $accent);
            imagefilledrectangle($img, $cx - 44, $cy + 88, $cx + 44, $cy + 102, $accent);
            break;

        case 'monitor':
            imagefilledrectangle($img, $cx - 190, $cy - 125, $cx + 190, $cy + 65, $ink);
            imagefilledrectangle($img, $cx - 175, $cy - 110, $cx + 175, $cy + 50, $accent);
            imagefilledrectangle($img, $cx - 22, $cy + 65, $cx + 22, $cy + 125, $ink);
            imagefilledrectangle($img, $cx - 90, $cy + 125, $cx + 90, $cy + 145, $ink);
            break;

        case 'gpu':
            imagefilledrectangle($img, $cx - 200, $cy - 80, $cx + 200, $cy + 60, $ink);
            imagefilledellipse($img, $cx - 90, $cy - 10, 120, 120, $accent);
            imagefilledellipse($img, $cx + 60, $cy - 10, 120, 120, $accent);
            for ($i = 0; $i < 6; $i++) {
                $x = $cx - 190 + ($i * 18);
                imagefilledrectangle($img, $x, $cy + 60, $x + 10, $cy + 100, $ink);
            }
            break;

        case 'ssd':
            imagefilledrectangle($img, $cx - 170, $cy - 60, $cx + 170, $cy + 60, $ink);
            imagefilledrectangle($img, $cx - 150, $cy - 42, $cx + 60, $cy + 42, $accent);
            for ($i = 0; $i < 5; $i++) {
                imagefilledrectangle($img, $cx + 85, $cy - 40 + ($i * 18), $cx + 150, $cy - 26 + ($i * 18), $accent);
            }
            break;

        case 'ram':
            imagefilledrectangle($img, $cx - 200, $cy - 45, $cx + 200, $cy + 45, $ink);
            for ($i = 0; $i < 4; $i++) {
                $w = 60;
                $x = $cx - 175 + ($i * 95);
                imagefilledrectangle($img, $x, $cy - 32, $x + $w, $cy + 32, $accent);
            }
            imagefilledrectangle($img, $cx - 200, $cy + 55, $cx + 200, $cy + 72, $ink);
            break;

        case 'cpu':
            imagefilledrectangle($img, $cx - 130, $cy - 130, $cx + 130, $cy + 130, $ink);
            imagefilledrectangle($img, $cx - 95, $cy - 95, $cx + 95, $cy + 95, $accent);
            for ($i = -3; $i <= 3; $i++) {
                $p = $i * 26;
                imagefilledrectangle($img, $cx + $p - 8, $cy - 168, $cx + $p + 8, $cy - 130, $ink);
                imagefilledrectangle($img, $cx + $p - 8, $cy + 130, $cx + $p + 8, $cy + 168, $ink);
                imagefilledrectangle($img, $cx - 168, $cy + $p - 8, $cx - 130, $cy + $p + 8, $ink);
                imagefilledrectangle($img, $cx + 130, $cy + $p - 8, $cx + 168, $cy + $p + 8, $ink);
            }
            break;

        case 'keyboard':
            imagefilledrectangle($img, $cx - 210, $cy - 80, $cx + 210, $cy + 80, $ink);
            for ($row = 0; $row < 4; $row++) {
                for ($c = 0; $c < 12; $c++) {
                    $x = $cx - 192 + ($c * 33);
                    $y = $cy - 62 + ($row * 34);
                    imagefilledrectangle($img, $x, $y, $x + 25, $y + 24, $accent);
                }
            }
            break;

        case 'headset':
            // busur headset
            for ($a = 0; $a <= 180; $a += 2) {
                $rad = deg2rad($a);
                $x = (int) ($cx + 130 * cos($rad));
                $y = (int) ($cy - 20 - 110 * sin($rad));
                imagefilledellipse($img, $x, $y, 16, 16, $ink);
            }
            // earcup kiri & kanan
            imagefilledellipse($img, $cx - 130, $cy + 20, 90, 130, $ink);
            imagefilledellipse($img, $cx - 130, $cy + 20, 56, 90, $accent);
            imagefilledellipse($img, $cx + 130, $cy + 20, 90, 130, $ink);
            imagefilledellipse($img, $cx + 130, $cy + 20, 56, 90, $accent);
            break;

        case 'printer':
            imagefilledrectangle($img, $cx - 140, $cy - 130, $cx + 140, $cy - 20, $ink); // kertas
            imagefilledrectangle($img, $cx - 175, $cy - 20, $cx + 175, $cy + 90, $ink); // body
            imagefilledrectangle($img, $cx - 150, $cy + 90, $cx + 150, $cy + 130, $accent); // output
            imagefilledrectangle($img, $cx - 100, $cy + 10, $cx + 100, $cy + 40, $accent); // panel
            imagefilledellipse($img, $cx + 130, $cy + 25, 18, 18, $accent);
            break;

        case 'router':
            imagefilledrectangle($img, $cx - 180, $cy + 10, $cx + 180, $cy + 95, $ink);
            imagefilledellipse($img, $cx - 120, $cy + 52, 26, 26, $accent);
            imagefilledellipse($img, $cx - 70, $cy + 52, 26, 26, $accent);
            imagefilledellipse($img, $cx - 20, $cy + 52, 26, 26, $accent);
            imagefilledellipse($img, $cx + 30, $cy + 52, 26, 26, $accent);
            // antena
            imagefilledrectangle($img, $cx - 130, $cy - 120, $cx - 120, $cy + 10, $ink);
            imagefilledrectangle($img, $cx + 110, $cy - 120, $cx + 120, $cy + 10, $ink);
            // sinyal: busur wifi di atas router (bukan lingkaran penuh)
            for ($r = 1; $r <= 3; $r++) {
                $radius = $r * 30;
                $prevX = null;
                $prevY = null;
                for ($a = 40; $a <= 140; $a += 3) {
                    $rad = deg2rad($a);
                    $x = (int) ($cx + $radius * cos($rad));
                    $y = (int) ($cy - 30 - $radius * sin($rad));
                    if ($prevX !== null) {
                        imagesetthickness($img, 7);
                        imageline($img, $prevX, $prevY, $x, $y, $accent);
                    }
                    $prevX = $x;
                    $prevY = $y;
                }
            }
            imagesetthickness($img, 4);
            break;
    }
}

/** Potong teks agar muat dalam lebar tertentu */
function fitText(string $text, float $size, $font, int $maxWidth): string
{
    if (! $font) {
        return $text;
    }
    if (mb_strlen($text) < 4) {
        return $text;
    }
    // Coba turunkan ukuran huruf dulu
    $current = $size;
    while ($current > 16) {
        $box = imagettfbbox($current, 0, $font, $text);
        if (($box[2] - $box[0]) <= $maxWidth) {
            return $text;
        }
        $current -= 2;
    }
    // Masih panjang: potong dengan elipsis
    $trim = $text;
    while (mb_strlen($trim) > 4) {
        $trim = mb_substr($trim, 0, mb_strlen($trim) - 1);
        $candidate = $trim.'...';
        $box = imagettfbbox($current, 0, $font, $candidate);
        if (($box[2] - $box[0]) <= $maxWidth) {
            return $candidate;
        }
    }

    return $text;
}

$count = 0;
foreach ($products as $index => [$name, $category, $icon]) {
    [$top, $bottom, $inkRgb] = $palettes[$category];

    $img = imagecreatetruecolor($W, $H);
    imagesetthickness($img, 4);

    // Latar gradient vertikal
    for ($y = 0; $y < $H; $y++) {
        $t = $y / ($H - 1);
        $r = (int) round($top[0] + ($bottom[0] - $top[0]) * $t);
        $g = (int) round($top[1] + ($bottom[1] - $top[1]) * $t);
        $b = (int) round($top[2] + ($bottom[2] - $top[2]) * $t);
        $line = imagecolorallocate($img, $r, $g, $b);
        imageline($img, 0, $y, $W, $y, $line);
    }

    $ink = col($img, $inkRgb);
    $accent = col($img, [255, 255, 255]);
    $muted = col($img, [110, 120, 140]);

    // Lingkaran dekoratif halus
    $soft = imagecolorallocatealpha($img, 255, 255, 255, 105);
    imagefilledellipse($img, 650, 120, 320, 320, $soft);
    imagefilledellipse($img, 130, 500, 260, 260, $soft);

    // Ikon perangkat
    drawIcon($img, $icon, 400, 250, $ink, $accent);

    // Label kategori (badge) di kiri atas
    $badge = strtoupper($category);
    if ($fontFile) {
        $bbox = imagettfbbox(20, 0, $fontFile, $badge);
        $bw = ($bbox[2] - $bbox[0]) + 32;
        imagefilledrectangle($img, 36, 36, 36 + $bw, 36 + 40, $ink);
        imagettftext($img, 20, 0, 52, 63, $accent, $fontFile, $badge);

        // Nama produk di bawah
        $label = fitText($name, 34, $fontFile, $W - 120);
        $box = imagettfbbox(34, 0, $fontFile, $label);
        $tw = $box[2] - $box[0];
        imagettftext($img, 34, 0, (int) (($W - $tw) / 2), 490, $ink, $fontFile, $label);

        // Teks kecil "Gambar ilustrasi produk"
        $note = 'Gambar ilustrasi produk';
        $nb = imagettfbbox(18, 0, $fontFile, $note);
        imagettftext($img, 18, 0, (int) (($W - ($nb[2] - $nb[0])) / 2), 540, $muted, $fontFile, $note);
    }

    $file = sprintf('%s/produk-%02d.jpg', $outDir, $index + 1);
    imagejpeg($img, $file, 88);
    imagedestroy($img);
    $count++;
}

echo "Selesai: {$count} gambar dibuat di {$outDir}\n";
if (! $fontFile) {
    echo "PERINGATAN: font TTF tidak ditemukan, label teks tidak digambar.\n";
} else {
    echo "Font: {$fontFile}\n";
}
