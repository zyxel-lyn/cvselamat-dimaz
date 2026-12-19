<?php
/**
 * Generator halaman preview 3 gaya navbar.
 * Jalankan: php database/scripts/buat-preview-navbar.php
 *
 * Menghasilkan satu file HTML mandiri di public/preview-navbar.html
 * supaya bisa dibuka tanpa server, dikirim ke klien, dan dibandingkan.
 */
$out = __DIR__.'/../../public/preview-navbar.html';

$tgl = date('Y');

/* ------------------------------------------------------------------
 * Data menu (sama untuk ketiga gaya agar perbandingan adil).
 * ------------------------------------------------------------------ */
$menu = [
    ['label' => 'Beranda',  'aktif' => false],
    ['label' => 'Produk',   'aktif' => true],
    ['label' => 'Kategori', 'aktif' => false, 'panah' => true],
    ['label' => 'Tentang Kami', 'aktif' => false],
    ['label' => 'Kontak',   'aktif' => false],
];
$kategori = ['Laptop', 'PC & Desktop', 'Monitor', 'Komponen PC', 'Aksesoris', 'Printer', 'Networking'];

/* Item menu untuk satu gaya */
function itemMenu(array $menu, string $gaya): string
{
    $h = '';
    foreach ($menu as $m) {
        $kelas = [];
        if (! empty($m['aktif'])) {
            $kelas[] = 'on';
        }
        $panah = ! empty($m['panah'])
            ? '<svg class="panah" width="10" height="10" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>'
            : '';

        $h .= '<a href="#" class="item '.implode(' ', $kelas).'">'
            .'<span class="item-teks">'.$m['label'].'</span>'.$panah
            .'<span class="item-garis" aria-hidden="true"></span>'
            .'</a>';
    }

    return $h;
}

/* Satu "panggung" preview per gaya */
function panggung(string $id, string $nomor, string $nama, string $deskripsi, string $htmlNav, string $catatanKode): string
{
    return <<<HTML
<section class="panggung" id="{$id}">
  <div class="panggung-kepala">
    <span class="panggung-nomor">Gaya {$nomor}</span>
    <h2>{$nama}</h2>
    <p>{$deskripsi}</p>
  </div>
  <div class="panggung-panggung">
    {$htmlNav}
    <div class="panggung-isi">
      <div class="isi-baris"><span>Konten halaman di bawah navbar</span><span class="isi-petunjuk">gulir di dalam kotak ini untuk melihat state saat digulir</span></div>
      <div class="isi-kartu"></div><div class="isi-kartu"></div><div class="isi-kartu"></div>
      <div class="isi-kartu"></div><div class="isi-kartu"></div><div class="isi-kartu"></div>
    </div>
  </div>
  <p class="panggung-kode">{$catatanKode}</p>
</section>
HTML;
}

/* ==================================================================
 * GAYA 1 — "Rapi Terang" (clean retail)
 * Navbar putih, menu tengah, garis bawah tipis, tombol pil.
 * ================================================================== */
$nav1 = <<<HTML
<div class="nv nv-1" data-gaya="1">
  <div class="nv-topbar">
    <div class="nv-wrap">
      <span>Produk komputer resmi bergaransi</span>
      <span class="nv-topbar-kanan">Banda Aceh &bull; Buka 09:00&ndash;18:00 WIB</span>
    </div>
  </div>
  <div class="nv-bilah">
    <div class="nv-wrap nv-isi">
      <a href="#" class="nv-brand">
        <img src="assets/logo.png" alt="" width="36" height="36">
        <span class="nv-brand-teks"><strong>CV. Selamat</strong><small>Komputer &amp; Teknologi</small></span>
      </a>
      <nav class="nv-menu" aria-label="Navigasi utama">
        {{ITEM}}
      </nav>
      <div class="nv-aksi">
        <button class="nv-cari" type="button" aria-label="Cari produk">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5" stroke-linecap="round"/></svg>
          <span>Cari</span>
        </button>
        <a href="#" class="nv-tombol-garis">Masuk</a>
        <a href="#" class="nv-tombol-isi" aria-label="Keranjang, 2 barang">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 7H6" stroke-linecap="round"/></svg>
          <span class="nv-teks-keranjang">Keranjang</span><span class="nv-badge">2</span>
        </a>
      </div>
      <button class="nv-hamburger" type="button" aria-label="Buka menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</div>
HTML;
$nav1 = str_replace('{{ITEM}}', itemMenu($menu, '1'), $nav1);

/* ==================================================================
 * GAYA 2 — "Dua Nada" (navy + menu putih bersih, aksen bergerak)
 * Bilah gelap, menu putih, indikator aktif berbentuk pil penuh.
 * ================================================================== */
$nav2 = <<<HTML
<div class="nv nv-2" data-gaya="2">
  <div class="nv-bilah nv-bilah-gelap">
    <div class="nv-wrap nv-isi">
      <a href="#" class="nv-brand">
        <img src="assets/logo.png" alt="" width="34" height="34">
        <span class="nv-brand-teks"><strong>CV. Selamat</strong><small>Komputer &amp; Teknologi</small></span>
      </a>
      <div class="nv-cari-lebar">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5" stroke-linecap="round"/></svg>
        <span class="nv-cari-teks">Cari laptop, komponen, printer...</span>
        <kbd>/</kbd>
      </div>
      <div class="nv-aksi nv-aksi-gelap">
        <a href="#" class="nv-ikon" aria-label="Akun saya">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6" stroke-linecap="round"/></svg>
          <span>Masuk</span>
        </a>
        <a href="#" class="nv-ikon nv-ikon-keranjang" aria-label="Keranjang, 2 barang">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 7H6" stroke-linecap="round"/></svg>
          <span class="nv-badge nv-badge-terang">2</span>
        </a>
      </div>
      <button class="nv-hamburger nv-hamburger-terang" type="button" aria-label="Buka menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
  <div class="nv-bilah nv-bilah-putih">
    <div class="nv-wrap nv-isi">
      <nav class="nv-menu nv-menu-pil" aria-label="Navigasi utama">
        {{ITEM}}
      </nav>
      <span class="nv-promo">Gratis ongkir area Banda Aceh</span>
    </div>
  </div>
</div>
HTML;
$nav2 = str_replace('{{ITEM}}', itemMenu($menu, '2'), $nav2);

/* ==================================================================
 * GAYA 3 — "Ringkas Melayang" (floating pill, satu baris)
 * Navbar melayang dengan sudut penuh, menu dengan indikator sorot bergeser.
 * ================================================================== */
$nav3 = <<<HTML
<div class="nv nv-3" data-gaya="3">
  <div class="nv-wrap">
    <div class="nv-bilah-melayang">
      <a href="#" class="nv-brand">
        <img src="assets/logo.png" alt="" width="32" height="32">
        <span class="nv-brand-teks"><strong>CV. Selamat</strong><small>Komputer &amp; Teknologi</small></span>
      </a>
      <nav class="nv-menu nv-menu-sorot" aria-label="Navigasi utama" data-sorot>
        <span class="nv-sorot" aria-hidden="true"></span>
        {{ITEM}}
      </nav>
      <div class="nv-aksi">
        <button class="nv-ikon-bulat" type="button" aria-label="Cari produk">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5" stroke-linecap="round"/></svg>
        </button>
        <a href="#" class="nv-ikon-bulat" aria-label="Akun saya">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6" stroke-linecap="round"/></svg>
        </a>
        <a href="#" class="nv-ikon-bulat nv-ikon-isi" aria-label="Keranjang, 2 barang">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 7H6" stroke-linecap="round"/></svg>
          <span class="nv-badge">2</span>
        </a>
        <button class="nv-hamburger" type="button" aria-label="Buka menu" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </div>
</div>
HTML;
$nav3 = str_replace('{{ITEM}}', itemMenu($menu, '3'), $nav3);

/* ------------------------------------------------------------------ */
$panggung1 = panggung('gaya-1', '1', 'Rapi Terang',
    'Navbar putih bersih, menu di tengah, tombol berbentuk pil. Paling aman dan paling dikenal pembeli. Cocok bila ingin terkesan rapi seperti toko retail besar.',
    $nav1,
    'Saat tidak aktif: teks abu gelap, tanpa latar. Hover: teks membiru dan garis bawah tipis tumbuh dari tengah. Aktif: garis bawah penuh menetap. Saat digulir: bilah menipis dan bayangan menguat.');

$panggung2 = panggung('gaya-2', '2', 'Dua Nada',
    'Dua lapis: bilah atas gelap berisi logo dan pencarian lebar, bilah bawah putih berisi menu. Memberi kesan toko besar karena pencarian jadi pusat perhatian.',
    $nav2,
    'Saat tidak aktif: menu abu, tanpa latar. Hover: latar pil abu muda muncul lembut. Aktif: pil biru penuh dengan teks putih. Pencarian punya pintasan tombol "/" dan menyala saat difokuskan.');

$panggung3 = panggung('gaya-3', '3', 'Ringkas Melayang',
    'Satu baris ramping yang melayang di atas konten dengan sudut penuh. Paling modern dan paling hemat ruang, cocok bila konten produk ingin lebih menonjol.',
    $nav3,
    'Saat tidak aktif: menu polos. Hover: sorotan abu bergeser mengikuti kursor (bukan per item). Aktif: sorotan putih menetap. Saat digulir: bilah memadat dan bayangan melebar.');

$html = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Preview 3 Gaya Navbar &mdash; CV. Selamat</title>
<style>
*{box-sizing:border-box}
html,body{margin:0;padding:0}
body{background:#eef1f6;color:#1f2937;font-family:"Segoe UI",system-ui,-apple-system,sans-serif;line-height:1.5}

/* --- kerangka halaman preview --- */
.kepala-utama{background:#fff;border-bottom:1px solid #dde3ee;padding:2rem 1.25rem 1.75rem}
.kepala-dalam{max-width:1100px;margin:0 auto}
.kepala-utama h1{font-size:1.4rem;margin:0 0 .4rem;color:#16305c;letter-spacing:-.01em}
.kepala-utama p{margin:0;color:#4b5563;font-size:.9rem;max-width:62ch}
.kepala-utama .cara{margin-top:1rem;padding:.75rem .9rem;background:#f5f7fb;border-left:3px solid #2563eb;
  border-radius:.4rem;font-size:.82rem;color:#374151;line-height:1.6}
.kepala-utama .cara b{color:#16305c}

.panggung{max-width:1100px;margin:2rem auto;padding:0 1.25rem}
.panggung-kepala{margin-bottom:.75rem}
.panggung-nomor{display:inline-block;background:#16305c;color:#fff;font-size:.7rem;font-weight:700;
  letter-spacing:.04em;padding:.2rem .55rem;border-radius:.3rem;margin-bottom:.45rem}
.panggung-kepala h2{font-size:1.15rem;margin:0 0 .3rem;color:#16305c}
.panggung-kepala p{margin:0;color:#4b5563;font-size:.85rem;max-width:70ch}
.panggung-panggung{border:1px solid #d5dce8;border-radius:.75rem;overflow:hidden;background:#fff;
  box-shadow:0 2px 10px rgba(15,35,71,.05)}
.panggung-isi{height:300px;overflow-y:auto;background:#f7f9fc;padding:1rem;position:relative}
.isi-baris{display:flex;justify-content:space-between;gap:1rem;font-size:.78rem;color:#5b6472;margin-bottom:.75rem;flex-wrap:wrap}
.isi-petunjuk{color:#8592a6}
.isi-kartu{height:80px;background:#fff;border:1px solid #e5e7eb;border-radius:.5rem;margin-bottom:.75rem}
.panggung-kode{margin:.75rem 0 0;font-size:.8rem;color:#4b5563;background:#fff;border:1px solid #e5e7eb;
  border-left:3px solid #2563eb;border-radius:.4rem;padding:.7rem .85rem;line-height:1.6}

/* ==================================================================
   GAYA 1 — Rapi Terang
   ================================================================== */
.nv{position:relative;z-index:5;font-size:.9rem}
.nv-wrap{max-width:1040px;margin:0 auto;padding:0 1rem;display:flex;align-items:center;gap:1rem}
.nv-1{background:#fff}

/* topbar */
.nv-topbar{background:#0f2347;color:#cbd5e1;font-size:.72rem}
.nv-topbar .nv-wrap{padding:.3rem 1rem;justify-content:space-between;gap:.5rem;flex-wrap:wrap}
.nv-topbar-kanan{color:#94a3b8}

/* bilah utama */
.nv-bilah{background:#fff;border-bottom:1px solid #e5e7eb;transition:box-shadow .2s ease}
.nv-isi{min-height:62px;transition:min-height .2s ease}

/* brand */
.nv-brand{display:flex;align-items:center;gap:.55rem;text-decoration:none;flex:0 0 auto}
.nv-brand img{border-radius:.35rem;transition:transform .2s ease;transform-origin:left center}
.nv-brand-teks{display:flex;flex-direction:column;line-height:1.15}
.nv-brand-teks strong{color:#16305c;font-size:.92rem;font-weight:700}
.nv-brand-teks small{color:#5b6472;font-size:.66rem;letter-spacing:.02em}

/* menu gaya 1 */
.nv-menu{display:flex;align-items:center;gap:.15rem;margin:0 auto}
.nv-1 .item{position:relative;display:flex;align-items:center;gap:.3rem;padding:.6rem .7rem;
  color:#374151;text-decoration:none;font-weight:500;border-radius:.4rem;
  transition:color .18s ease,background-color .18s ease}
.nv-1 .item:hover{color:#2563eb;background:#f1f5fb}
.nv-1 .item:focus-visible{outline:2px solid #2563eb;outline-offset:-2px}
.nv-1 .item .item-garis{position:absolute;left:50%;bottom:.28rem;height:2px;width:0;background:#2563eb;
  border-radius:2px;transform:translateX(-50%);transition:width .22s ease}
.nv-1 .item:hover .item-garis{width:calc(100% - 1.4rem)}
.nv-1 .item.on{color:#16305c;font-weight:600}
.nv-1 .item.on .item-garis{width:calc(100% - 1.4rem)}
.nv-1 .item.on:hover{background:transparent}

/* aksi gaya 1 */
.nv-aksi{display:flex;align-items:center;gap:.45rem;flex:0 0 auto}
.nv-cari{display:inline-flex;align-items:center;gap:.35rem;background:#f1f5fb;border:1px solid #e2e8f0;
  color:#374151;border-radius:2rem;padding:.45rem .8rem;font-size:.82rem;cursor:pointer;
  transition:border-color .18s ease,background-color .18s ease,color .18s ease}
.nv-cari:hover{border-color:#93b4f5;background:#e8f0fe;color:#1e40af}
.nv-cari:focus-visible{outline:2px solid #2563eb;outline-offset:2px}
.nv-tombol-garis{display:inline-flex;align-items:center;min-height:38px;padding:0 .85rem;
  border:1px solid #cbd5e1;border-radius:2rem;color:#16305c;text-decoration:none;font-weight:600;font-size:.82rem;
  transition:border-color .18s ease,color .18s ease,transform .12s ease}
.nv-tombol-garis:hover{border-color:#16305c;color:#0f2347}
.nv-tombol-garis:active{transform:scale(.97)}
.nv-tombol-isi{position:relative;display:inline-flex;align-items:center;min-height:38px;padding:0 .95rem;
  background:#2563eb;border:1px solid #2563eb;border-radius:2rem;color:#fff;text-decoration:none;
  font-weight:600;font-size:.82rem;transition:background-color .18s ease,transform .12s ease,box-shadow .18s ease}
.nv-tombol-isi:hover{background:#1d4ed8;box-shadow:0 4px 12px rgba(37,99,235,.28)}
.nv-tombol-isi:active{transform:scale(.97)}
.nv-badge{position:absolute;top:-.35rem;right:-.35rem;min-width:1.1rem;height:1.1rem;padding:0 .25rem;
  background:#b91c1c;color:#fff;font-size:.62rem;font-weight:700;line-height:1.1rem;text-align:center;
  border-radius:1rem;border:2px solid #fff}

/* hamburger */
.nv-hamburger{display:none;flex-direction:column;justify-content:center;gap:4px;width:44px;height:44px;
  padding:0 10px;background:#fff;border:1px solid #cbd5e1;border-radius:.45rem;cursor:pointer}
.nv-hamburger span{display:block;height:2px;background:#16305c;border-radius:2px;transition:transform .2s ease,opacity .2s ease}
.nv-hamburger[aria-expanded="true"] span:nth-child(1){transform:translateY(6px) rotate(45deg)}
.nv-hamburger[aria-expanded="true"] span:nth-child(2){opacity:0}
.nv-hamburger[aria-expanded="true"] span:nth-child(3){transform:translateY(-6px) rotate(-45deg)}

/* state saat digulir (gaya 1) */
.nv-1.is-scrolled .nv-bilah{box-shadow:0 2px 12px rgba(15,35,71,.13)}
.nv-1.is-scrolled .nv-isi{min-height:54px}
.nv-1.is-scrolled .nv-brand img{transform:scale(.86)}

/* ==================================================================
   GAYA 2 — Dua Nada
   ================================================================== */
.nv-2{background:#fff}
.nv-bilah-gelap{background:#0f2347;border-bottom:0}
.nv-bilah-gelap .nv-brand-teks strong{color:#fff}
.nv-bilah-gelap .nv-brand-teks small{color:#9fb2cc}
.nv-bilah-putih{border-bottom:1px solid #e5e7eb;background:#fff}

.nv-cari-lebar{flex:1 1 auto;display:flex;align-items:center;gap:.5rem;max-width:520px;
  background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.22);border-radius:2rem;
  padding:.42rem .8rem;color:#c7d3e6;font-size:.82rem;cursor:text;
  transition:background-color .18s ease,border-color .18s ease}
.nv-cari-lebar:hover{background:rgba(255,255,255,.16);border-color:rgba(255,255,255,.34)}
.nv-cari-teks{flex:1 1 auto}
.nv-cari-lebar kbd{background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);
  border-radius:.25rem;padding:0 .3rem;font-size:.66rem;font-family:inherit;color:#dbe4f1}

.nv-aksi-gelap{gap:.6rem}
.nv-ikon{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:.35rem;
  color:#dbe4f1;text-decoration:none;font-size:.8rem;min-width:44px;min-height:44px;
  padding:.35rem .4rem;border-radius:.4rem;
  transition:color .18s ease,background-color .18s ease}
.nv-ikon:hover{color:#fff;background:rgba(255,255,255,.1)}
.nv-ikon-keranjang{padding-right:.2rem}
.nv-badge-terang{background:#2563eb;border-color:#0f2347;right:-.1rem;top:-.15rem}

.nv-menu-pil{margin:0;gap:.2rem}
.nv-2 .item{position:relative;display:flex;align-items:center;gap:.3rem;padding:.45rem .85rem;
  color:#374151;text-decoration:none;font-weight:500;border-radius:2rem;
  transition:color .18s ease,background-color .18s ease,transform .12s ease}
.nv-2 .item .item-garis{display:none}
.nv-2 .item:hover{color:#16305c;background:#eef3fb}
.nv-2 .item:active{transform:scale(.97)}
.nv-2 .item:focus-visible{outline:2px solid #2563eb;outline-offset:2px}
.nv-2 .item.on{background:#2563eb;color:#fff;font-weight:600;
  box-shadow:0 3px 10px rgba(37,99,235,.26)}
.nv-2 .item.on:hover{background:#1d4ed8;color:#fff}
.nv-promo{flex:0 0 auto;font-size:.72rem;color:#4b5563;display:inline-flex;align-items:center;gap:.35rem}
.nv-promo::before{content:"";width:.4rem;height:.4rem;border-radius:50%;background:#15803d}

.nv-2.is-scrolled .nv-bilah-putih{box-shadow:0 2px 12px rgba(15,35,71,.12)}
.nv-hamburger-terang{background:transparent;border-color:rgba(255,255,255,.4)}
.nv-hamburger-terang span{background:#fff}

/* ==================================================================
   GAYA 3 — Ringkas Melayang
   ================================================================== */
.nv-3{background:#eef1f6;padding:.6rem 0;transition:padding .2s ease}
.nv-bilah-melayang{display:flex;align-items:center;gap:.75rem;background:#fff;border-radius:2rem;
  padding:.4rem .5rem .4rem .8rem;border:1px solid #e0e6f0;
  box-shadow:0 3px 14px rgba(15,35,71,.08);
  transition:box-shadow .2s ease,border-color .2s ease,transform .2s ease}
.nv-3 .nv-brand img{width:32px;height:32px}
.nv-3 .nv-brand-teks strong{font-size:.86rem}
.nv-3 .nv-brand-teks small{font-size:.62rem}

.nv-menu-sorot{position:relative;display:flex;align-items:center;gap:.1rem;margin:0 auto}
.nv-sorot{position:absolute;top:0;bottom:0;left:0;width:0;background:#f1f5fb;border-radius:2rem;
  opacity:0;transition:width .22s ease,transform .22s ease,opacity .18s ease;pointer-events:none}
.nv-3 .item{position:relative;z-index:1;display:flex;align-items:center;gap:.3rem;padding:.45rem .8rem;
  color:#374151;text-decoration:none;font-weight:500;border-radius:2rem;
  transition:color .18s ease}
.nv-3 .item .item-garis{display:none}
.nv-3 .item:hover{color:#16305c}
.nv-3 .item:focus-visible{outline:2px solid #2563eb;outline-offset:2px}
.nv-3 .item.on{color:#16305c;font-weight:700}
/* sorotan menetap untuk item aktif */
.nv-3 .item.on::before{content:"";position:absolute;inset:0;background:#e0e9ff;border:1px solid #b9cdf5;
  border-radius:2rem;box-shadow:0 1px 4px rgba(15,35,71,.08);z-index:-1}
.nv-3 .item.on{color:#12305a}

.nv-ikon-bulat{position:relative;display:inline-flex;align-items:center;justify-content:center;
  width:36px;height:36px;border-radius:50%;border:1px solid #e2e8f0;background:#fff;color:#374151;
  text-decoration:none;cursor:pointer;transition:background-color .18s ease,color .18s ease,
  border-color .18s ease,transform .12s ease}
.nv-ikon-bulat:hover{background:#f1f5fb;color:#16305c;border-color:#cbd5e1}
.nv-ikon-bulat:active{transform:scale(.94)}
.nv-ikon-bulat:focus-visible{outline:2px solid #2563eb;outline-offset:2px}
.nv-ikon-isi{background:#2563eb;border-color:#2563eb;color:#fff}
.nv-ikon-isi:hover{background:#1d4ed8;color:#fff;border-color:#1d4ed8}
.nv-3 .nv-badge{top:-.28rem;right:-.28rem;border-color:#fff;
  box-shadow:0 0 0 1.5px #eef1f6}

.nv-3.is-scrolled .nv-bilah-melayang{box-shadow:0 8px 26px rgba(15,35,71,.16);
  border-color:#cfd8e6;transform:translateY(-1px)}
.nv-3.is-scrolled{padding:.35rem 0}

/* ==================================================================
   Responsif (semua gaya)
   ================================================================== */
@media (max-width:900px){
  .nv-menu,.nv-cari span,.nv-cari-lebar,.nv-promo,.nv-ikon span{display:none}
  .nv-hamburger{display:flex;flex:0 0 44px}
  .nv-isi{justify-content:space-between;gap:.5rem}
  .nv-aksi{margin-left:auto;flex:0 0 auto}
  .nv-menu{margin:0}
  /* Cegah elemen menyusut di bawah ukuran sentuh nyaman. */
  .nv-brand{min-width:0}
  .nv-brand-teks{min-width:0;overflow:hidden}
  .nv-brand-teks strong,.nv-brand-teks small{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .nv-ikon-bulat,.nv-hamburger,.nv-tombol-garis,.nv-tombol-isi{flex:0 0 auto}
  .nv-ikon-bulat{width:44px;height:44px}
  .nv-ikon{min-height:44px;min-width:44px;justify-content:center;padding:.5rem}
  .nv-tombol-garis,.nv-tombol-isi{min-height:44px;min-width:44px;justify-content:center}
  .nv-cari{min-height:44px;min-width:44px;justify-content:center}
}
@media (max-width:560px){
  .nv-tombol-garis{display:none}
  .nv-brand-teks small{display:none}
  .nv-1 .nv-topbar{font-size:.68rem}
  /* Di layar sempit: brand hanya logo+nama, ikon aksi tetap 44px. */
  .nv-brand-teks strong{font-size:.85rem}
  .nv-3 .nv-bilah-melayang{padding-left:.6rem;gap:.4rem}
  .nv-3 .nv-menu-sorot{display:none}
  /* Keranjang tetap tampil sebagai ikon saja agar tidak memakan lebar. */
  .nv-tombol-isi{padding:0 .7rem}
  .nv-tombol-isi .nv-teks-keranjang{display:none}
}

/* ==================================================================
   Bilah pembanding & catatan
   ================================================================== */
.penutup{max-width:1100px;margin:2.5rem auto 4rem;padding:0 1.25rem}
.penutup-kartu{background:#fff;border:1px solid #d5dce8;border-radius:.75rem;padding:1.25rem}
.penutup-kartu h2{font-size:1rem;margin:0 0 .75rem;color:#16305c}
.penutup-kartu table{width:100%;border-collapse:collapse;font-size:.82rem}
.penutup-kartu th,.penutup-kartu td{text-align:left;padding:.5rem .6rem;border-bottom:1px solid #f1f5f9;vertical-align:top}
.penutup-kartu th{color:#5b6472;font-weight:600;font-size:.75rem;text-transform:uppercase;letter-spacing:.03em}
.penutup-kartu td:first-child{font-weight:600;color:#16305c;white-space:nowrap}
</style>
</head>
<body>

<header class="kepala-utama">
  <div class="kepala-dalam">
    <h1>Preview 3 Gaya Navbar &mdash; CV. Selamat</h1>
    <p>Ketiga gaya memakai isi yang sama (logo, menu, pencarian, akun, keranjang) supaya adil dibandingkan. Yang berbeda hanya susunan dan gerakannya.</p>
    <div class="cara">
      <b>Cara mencoba:</b> arahkan kursor ke menu untuk melihat hover, klik salah satu menu untuk melihat keadaan aktif,
      gulir di dalam kotak untuk melihat navbar saat halaman digulir, dan kecilkan jendela browser untuk melihat versi HP.
      Semua gerak otomatis berhenti bila perangkat mengaktifkan &ldquo;kurangi gerak&rdquo;.
    </div>
  </div>
</header>

{$panggung1}
{$panggung2}
{$panggung3}

<section class="penutup">
  <div class="penutup-kartu">
    <h2>Perbandingan singkat</h2>
    <table>
      <thead>
        <tr><th>Gaya</th><th>Kesan</th><th>Kelebihan</th><th>Perlu diperhatikan</th></tr>
      </thead>
      <tbody>
        <tr>
          <td>1. Rapi Terang</td>
          <td>Aman, rapi, familiar</td>
          <td>Paling mudah dipahami pembeli baru, ringan, tidak berisik</td>
          <td>Terasa umum; pencarian hanya tombol, bukan kolom</td>
        </tr>
        <tr>
          <td>2. Dua Nada</td>
          <td>Toko besar, tegas</td>
          <td>Pencarian jadi pusat perhatian, identitas navy kuat, muat banyak menu</td>
          <td>Dua baris makan tinggi layar; di HP baris kedua hilang</td>
        </tr>
        <tr>
          <td>3. Ringkas Melayang</td>
          <td>Modern, ringan</td>
          <td>Hemat ruang, konten produk lebih menonjol, sorotan mengikuti kursor</td>
          <td>Gaya lebih &ldquo;startup&rdquo;; kurang cocok bila ingin kesan toko konvensional</td>
        </tr>
      </tbody>
    </table>
  </div>
</section>

<script>
/*
 * Perilaku nyata ketiga gaya:
 * 1. State "digulir" memakai requestAnimationFrame dan listener passive.
 * 2. Tombol menu HP membuka/menutup (aria-expanded ikut diperbarui).
 * 3. Gaya 3: sorotan mengikuti kursor (hover) lalu kembali ke item aktif.
 * 4. Klik menu memindahkan keadaan aktif seketika.
 */
(function () {
  'use strict';

  /* --- state digulir per panggung --- */
  document.querySelectorAll('.panggung-isi').forEach(function (isi) {
    var nav = isi.parentElement.querySelector('.nv');
    if (!nav) return;
    var ticking = false;
    isi.addEventListener('scroll', function () {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(function () {
        nav.classList.toggle('is-scrolled', isi.scrollTop > 24);
        ticking = false;
      });
    }, { passive: true });
  });

  /* --- hamburger --- */
  document.querySelectorAll('.nv-hamburger').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var buka = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!buka));
    });
  });

  /* --- klik menu: pindahkan aktif --- */
  document.querySelectorAll('.nv-menu').forEach(function (menu) {
    menu.addEventListener('click', function (e) {
      var item = e.target.closest('.item');
      if (!item) return;
      e.preventDefault();
      menu.querySelectorAll('.item').forEach(function (i) {
        i.classList.remove('on');
        i.removeAttribute('aria-current');
      });
      item.classList.add('on');
      item.setAttribute('aria-current', 'page');
      if (menu.hasAttribute('data-sorot')) sorot(menu, item);
    });
  });

  /* --- Gaya 3: sorotan mengikuti kursor --- */
  function sorot(menu, item) {
    var s = menu.querySelector('.nv-sorot');
    if (!s) return;
    var mr = menu.getBoundingClientRect();
    var ir = item.getBoundingClientRect();
    s.style.width = ir.width + 'px';
    s.style.transform = 'translateX(' + (ir.left - mr.left) + 'px)';
    s.style.opacity = '1';
  }

  document.querySelectorAll('[data-sorot]').forEach(function (menu) {
    var s = menu.querySelector('.nv-sorot');
    var aktif = menu.querySelector('.item.on');
    if (aktif) sorot(menu, aktif);

    menu.addEventListener('mouseover', function (e) {
      var item = e.target.closest('.item');
      if (item) sorot(menu, item);
    });
    menu.addEventListener('mouseleave', function () {
      if (aktif) { sorot(menu, aktif); } else if (s) { s.style.opacity = '0'; }
    });
  });
})();
</script>
</body>
</html>
HTML;

file_put_contents($out, $html);
printf("Preview dibuat: %s\nUkuran: %.1f KB\n", $out, filesize($out) / 1024);
