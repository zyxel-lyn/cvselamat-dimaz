<?php

/**
 * Generator halaman preview foto produk untuk dikirim ke klien.
 * Membuat satu file HTML mandiri (foto di-embed base64) supaya bisa dibuka
 * di HP/laptop tanpa server.
 *
 * Jalankan: php database/scripts/buat-preview-foto.php
 */

require __DIR__.'/../../vendor/autoload.php';

$app = require_once __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Product;
use App\Support\Format;

$out = __DIR__.'/../../public/preview-foto-produk.html';

$produk = Product::with('category')->orderBy('category_id')->orderBy('id')->get();
$sumber = json_decode(@file_get_contents(
    'C:/Users/user/AppData/Local/hermes/cache/scratch/dimas-peka/foto_sources.json'
), true) ?: [];

$perKategori = $produk->groupBy(fn ($p) => $p->category->name);
$totalKb = 0;
$kartu = [];

foreach ($produk as $p) {
    $path = public_path($p->image);
    $gambar = '';
    if (is_file($path)) {
        $kb = filesize($path) / 1024;
        $totalKb += $kb;
        $gambar = 'data:image/jpeg;base64,'.base64_encode(file_get_contents($path));
    }
    $meta = $sumber[basename((string) $p->image)] ?? [];
    $kartu[$p->category->name][] = [
        'nama' => $p->name,
        'harga' => Format::rupiah($p->price),
        'stok' => $p->stock,
        'gambar' => $gambar,
        'idsumber' => $meta['id'] ?? '-',
        'sumber' => $meta['sumber'] ?? '-',
    ];
}

$html = '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">'
    .'<meta name="viewport" content="width=device-width,initial-scale=1">'
    .'<title>Preview Foto Produk - CV. Selamat</title><style>'
    .'*{box-sizing:border-box}'
    .'body{margin:0;padding:24px 16px 60px;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;'
    .'background:#f7f9fc;color:#1f2937}'
    .'header{max-width:1100px;margin:0 auto 24px}'
    .'h1{font-size:1.35rem;margin:0 0 6px;color:#16305c}'
    .'p.lead{margin:0;color:#5b6472;font-size:.9rem;line-height:1.5}'
    .'.note{background:#fff;border:1px solid #e5e7eb;border-left:3px solid #2563eb;'
    .'padding:12px 14px;border-radius:.5rem;margin:16px 0;font-size:.85rem;line-height:1.55}'
    .'.note b{color:#16305c}'
    .'h2{font-size:1rem;margin:28px auto 10px;max-width:1100px;color:#16305c;'
    .'border-bottom:1px solid #dfe6f1;padding-bottom:6px}'
    .'h2 span{float:right;font-weight:400;font-size:.8rem;color:#5b6472}'
    .'.grid{max-width:1100px;margin:0 auto;display:grid;'
    .'grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:14px}'
    .'.card{background:#fff;border:1px solid #e5e7eb;border-radius:.65rem;overflow:hidden;'
    .'box-shadow:0 1px 2px rgba(15,35,71,.04)}'
    .'.card img{width:100%;aspect-ratio:4/3;object-fit:cover;display:block;background:#f5f7fb}'
    .'.card .body{padding:10px 12px}'
    .'.card .nm{font-size:.82rem;font-weight:600;line-height:1.3;margin:0 0 4px;color:#1f2937}'
    .'.card .hr{font-size:.86rem;font-weight:700;color:#2563eb;margin:0 0 6px}'
    .'.card .st{font-size:.7rem;padding:2px 7px;border-radius:1rem;'
    .'background:#dcfce7;color:#15803d;font-variant-numeric:tabular-nums}'
    .'.card .st.habis{background:#fee2e2;color:#b91c1c}'
    .'.card .src{font-size:.62rem;color:#8592a6;margin-top:6px;font-variant-numeric:tabular-nums}'
    .'footer{max-width:1100px;margin:36px auto 0;padding-top:16px;border-top:1px solid #dfe6f1;'
    .'color:#5b6472;font-size:.78rem;line-height:1.6}'
    .'@media(max-width:520px){.grid{grid-template-columns:repeat(2,1fr);gap:10px}'
    .'body{padding:16px 12px 40px}}'
    .'</style></head><body>';

$html .= '<header>'
    .'<h1>Preview Foto Produk - CV. Selamat</h1>'
    .'<p class="lead">Halaman ini untuk memudahkan pengecekan: semua foto produk yang saat ini '
    .'tampil di website dalam satu layar. Bisa dibuka di HP atau laptop tanpa internet.</p>'
    .'<div class="note">'
    .'<b>Status foto:</b> foto contoh (dummy) dari penyedia stok gratis (Pexels) dengan lisensi '
    .'bebas pakai komersial. Ini <b>bukan</b> foto resmi tiap merek dan bukan potongan screenshot, '
    .'jadi aman untuk demo dan sidang. Jika nanti toko punya foto asli, cukup kirim nama produknya, '
    .'nanti diganti satu per satu tanpa mengubah kode.<br><br>'
    .'<b>Cara cek:</b> scroll per kategori. Kalau ada foto yang menurut Anda kurang pas '
    .'(misal produk A tapi gambarnya B), sebutkan nama produknya, nanti saya carikan pengganti.'
    .'</div></header>';

foreach ($kartu as $kategori => $items) {
    $html .= '<h2>'.htmlspecialchars($kategori).' <span>'.count($items).' produk</span></h2><div class="grid">';
    foreach ($items as $it) {
        $stokKelas = $it['stok'] > 0 ? 'st' : 'st habis';
        $stokTeks = $it['stok'] > 0 ? 'Stok '.$it['stok'] : 'Stok habis';
        $html .= '<div class="card">';
        $html .= $it['gambar'] !== ''
            ? '<img src="'.$it['gambar'].'" alt="'.htmlspecialchars($it['nama']).'" loading="lazy">'
            : '<div style="aspect-ratio:4/3;display:flex;align-items:center;justify-content:center;'
              .'color:#8592a6;font-size:.75rem">tanpa foto</div>';
        $html .= '<div class="body">'
            .'<p class="nm">'.htmlspecialchars($it['nama']).'</p>'
            .'<p class="hr">'.$it['harga'].'</p>'
            .'<span class="'.$stokKelas.'">'.$stokTeks.'</span>'
            .'<div class="src">sumber: '.htmlspecialchars($it['sumber']).' #'.htmlspecialchars($it['idsumber']).'</div>'
            .'</div></div>';
    }
    $html .= '</div>';
}

$html .= '<footer>'
    .'Total '.$produk->count().' produk &middot; ukuran halaman '.number_format($totalKb / 1024, 2).' MB '
    .'(semua foto tertanam, jadi bisa dikirim lewat WhatsApp/email sebagai satu file).<br>'
    .'Dibuat untuk pengecekan internal, bukan halaman publik website.'
    .'</footer></body></html>';

file_put_contents($out, $html);
printf("Preview dibuat: %s\n", $out);
printf("Produk: %d | ukuran: %.2f MB\n", $produk->count(), filesize($out) / 1048576);
