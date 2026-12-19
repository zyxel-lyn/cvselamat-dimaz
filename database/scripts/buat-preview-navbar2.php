<?php
/**
 * Preview penerapan referensi Dribbble #1 "Header variants for ecommerce" (Varian 4)
 * pada navbar CV. Selamat.
 *
 * Jalankan: php database/scripts/buat-preview-navbar2.php
 * Hasil   : public/preview-navbar2.html
 *
 * Isi: 2 opsi penempatan ikon berlabel —
 *   A) ikon berlabel di baris atas, menu kategori di baris bawah (mengikuti referensi)
 *   B) ikon berlabel di baris bawah, menu utama di atas (lebih ringan secara visual)
 */
$out = __DIR__.'/../../public/preview-navbar2.html';

$menuUtama = ['Beranda', 'Produk', 'Kategori', 'Tentang Kami', 'Kontak'];

/* Ikon garis 24x24 (stroke), dipakai berulang */
function ikon(string $nama, int $ukuran = 20): string
{
    $p = [
        'cari'   => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
        'pesanan'=> '<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 21V11"/>',
        'hati'   => '<path d="M12 20s-7-4.3-7-9a4 4 0 0 1 7-2.6A4 4 0 0 1 19 11c0 4.7-7 9-7 9z"/>',
        'keranjang' => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/>'
            .'<path d="M2 3h3l2.6 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 7H6"/>',
        'akun'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
        'lokasi' => '<path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'grid'   => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/>'
            .'<rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
    ];

    return '<svg width="'.$ukuran.'" height="'.$ukuran.'" viewBox="0 0 24 24" fill="none" stroke="currentColor"'
        .' stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        .($p[$nama] ?? '').'</svg>';
}

/* Satu kelompok ikon berlabel (ikon di atas, label di bawah) */
function ikonLabel(string $ikon, string $label, ?string $lencana = null, bool $aktif = false): string
{
    $badge = $lencana ? '<span class="ib-lencana">'.$lencana.'</span>' : '';

    return '<a href="#" class="ib'.($aktif ? ' aktif' : '').'">'
        .'<span class="ib-gambar">'.ikon($ikon, 19).$badge.'</span>'
        .'<span class="ib-label">'.$label.'</span>'
        .'</a>';
}

/* Opsi A — mengikuti referensi: ikon berlabel di baris ATAS */
$opsiA = <<<HTML
<div class="nv2 nv2-a" data-nv>
  <div class="nv2-topbar">
    <div class="nv2-wrap">
      <span class="nv2-lokasi">__IKONLOKASI__ <span>Banda Aceh</span></span>
      <span class="nv2-topkanan">Buka 09:00&ndash;18:00 WIB &bull; Konsultasi gratis</span>
    </div>
  </div>
  <div class="nv2-baris-atas">
    <div class="nv2-wrap">
      <a href="#" class="nv2-brand">
        <img src="assets/logo.png" alt="" width="38" height="38">
        <span class="nv2-brand-teks"><strong>CV. Selamat</strong><small>Komputer &amp; Teknologi</small></span>
      </a>

      <button type="button" class="nv2-tombol-kategori">
        __IKONGRID__<span>Kategori</span>
      </button>

      <div class="nv2-cari">
        <input type="search" placeholder="Cari laptop, komponen, printer..." aria-label="Cari produk">
        <button type="button" class="nv2-cari-tombol">__IKONCARI__</button>
      </div>

      <div class="nv2-ikon">
        __IKONGRUP__
      </div>

      <button type="button" class="nv2-hamburger" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
  <div class="nv2-baris-bawah">
    <div class="nv2-wrap">
      <a href="#" class="nv2-menu aktif">Beranda</a>
      <a href="#" class="nv2-menu">Produk</a>
      <a href="#" class="nv2-menu">Tentang Kami</a>
      <a href="#" class="nv2-menu">Kontak</a>
      <span class="nv2-garis"></span>
      <a href="#" class="nv2-menu nv2-menu-redup">Promo</a>
      <a href="#" class="nv2-menu nv2-menu-redup">Cara Pesan</a>
    </div>
  </div>
</div>
HTML;

/* Opsi B — ikon berlabel di baris BAWAH, menu utama di atas */
$opsiB = <<<HTML
<div class="nv2 nv2-b" data-nv>
  <div class="nv2-baris-atas">
    <div class="nv2-wrap">
      <a href="#" class="nv2-brand">
        <img src="assets/logo.png" alt="" width="38" height="38">
        <span class="nv2-brand-teks"><strong>CV. Selamat</strong><small>Komputer &amp; Teknologi</small></span>
      </a>

      <nav class="nv2-menu-atas">
        <a href="#" class="nv2-menu aktif">Beranda</a>
        <a href="#" class="nv2-menu">Produk</a>
        <a href="#" class="nv2-menu">Tentang Kami</a>
        <a href="#" class="nv2-menu">Kontak</a>
      </nav>

      <div class="nv2-cari nv2-cari-pendek">
        <input type="search" placeholder="Cari produk..." aria-label="Cari produk">
        <button type="button" class="nv2-cari-tombol">__IKONCARI__</button>
      </div>

      <button type="button" class="nv2-hamburger" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
  <div class="nv2-baris-bawah nv2-baris-ikon">
    <div class="nv2-wrap">
      <button type="button" class="nv2-tombol-kategori nv2-tombol-kecil">
        __IKONGRID__<span>Semua Kategori</span>
      </button>
      <span class="nv2-garis"></span>
      <div class="nv2-ikon nv2-ikon-bawah">
        __IKONGRUP__
      </div>
    </div>
  </div>
</div>
HTML;

/* Ganti penanda ikon */
$grupIkon = ikonLabel('pesanan', 'Pesanan')
    .ikonLabel('hati', 'Disimpan')
    .ikonLabel('keranjang', 'Keranjang', '2')
    .ikonLabel('akun', 'Masuk');

$label = [
    '__IKONLOKASI__' => ikon('lokasi', 15),
    '__IKONGRID__'   => ikon('grid', 18),
    '__IKONCARI__'   => ikon('cari', 18),
    '__IKONGRUP__'   => $grupIkon,
];
$opsiA = strtr($opsiA, $label);
$opsiB = strtr($opsiB, $label);

$html = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Preview Navbar &mdash; Referensi Dribbble Varian 4</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#eef1f6;color:#1f2937;
  font-family:"Segoe UI",system-ui,-apple-system,sans-serif;line-height:1.5}
.kepala{background:#fff;border-bottom:1px solid #dde3ee;padding:1.75rem 1.25rem}
.kepala-dalam{max-width:1180px;margin:0 auto}
.kepala h1{font-size:1.3rem;margin:0 0 .35rem;color:#16305c}
.kepala p{margin:0;color:#4b5563;font-size:.88rem;max-width:70ch}
.kepala .cara{margin-top:.9rem;padding:.7rem .85rem;background:#f5f7fb;border-left:3px solid #2563eb;
  border-radius:.4rem;font-size:.82rem;color:#374151;line-height:1.6}
.blok{max-width:1180px;margin:1.75rem auto;padding:0 1.25rem}
.blok-kepala{display:flex;align-items:center;gap:.6rem;margin-bottom:.6rem}
.blok-nomor{background:#16305c;color:#fff;font-size:.7rem;font-weight:700;padding:.2rem .5rem;border-radius:.3rem}
.blok-kepala h2{font-size:1.05rem;margin:0;color:#16305c}
.blok-kepala .tag{margin-left:auto;font-size:.72rem;color:#5b6472;background:#fff;border:1px solid #e0e6f0;
  padding:.15rem .5rem;border-radius:1rem}
.blok p.ket{margin:0 0 .75rem;font-size:.83rem;color:#4b5563}
.panggung{border:1px solid #d5dce8;border-radius:.7rem;overflow:hidden;background:#fff;
  box-shadow:0 2px 10px rgba(15,35,71,.05)}
.isi{height:230px;overflow-y:auto;background:#f7f9fc;padding:1rem}
.isi-kartu{height:72px;background:#fff;border:1px solid #e5e7eb;border-radius:.5rem;margin-bottom:.7rem}
.catatan{font-size:.8rem;color:#4b5563;background:#fff;border:1px solid #e5e7eb;
  border-left:3px solid #2563eb;border-radius:.4rem;padding:.7rem .85rem;margin:.7rem 0 0;line-height:1.6}

/* ================= dasar bersama ================= */
.nv2{background:#fff;font-size:.88rem;position:relative;z-index:5}
.nv2-wrap{max-width:1100px;margin:0 auto;padding:0 1rem;display:flex;align-items:center;gap:.85rem}

/* top bar */
.nv2-topbar{background:#0f2347;color:#cbd5e1;font-size:.7rem}
.nv2-topbar .nv2-wrap{padding:.28rem 1rem;justify-content:space-between;gap:.5rem;flex-wrap:wrap}
.nv2-lokasi{display:inline-flex;align-items:center;gap:.3rem;color:#e2e8f0}
.nv2-topkanan{color:#94a3b8}

/* brand */
.nv2-brand{display:flex;align-items:center;gap:.5rem;text-decoration:none;min-height:44px;flex:0 0 auto}
.nv2-brand img{border-radius:.35rem}
.nv2-brand-teks{display:flex;flex-direction:column;line-height:1.12}
.nv2-brand-teks strong{color:#16305c;font-size:.9rem;font-weight:700;white-space:nowrap}
.nv2-brand-teks small{color:#475569;font-size:.62rem;white-space:nowrap}

/* tombol kategori */
.nv2-tombol-kategori{display:inline-flex;align-items:center;gap:.4rem;min-height:44px;padding:0 .8rem;
  background:#e8f0fe;border:1px solid #c7dafc;border-radius:.5rem;color:#1e40af;font-size:.82rem;
  font-weight:600;cursor:pointer;flex:0 0 auto;transition:background-color .16s ease,border-color .16s ease}
.nv2-tombol-kategori:hover{background:#dbe7fd;border-color:#93b4f5}

/* kolom cari */
.nv2-cari{display:flex;flex:1 1 auto;min-width:0;border:1px solid #cbd5e1;border-radius:.5rem;
  overflow:hidden;background:#fff;transition:border-color .16s ease,box-shadow .16s ease}
.nv2-cari:focus-within{border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.14)}
.nv2-cari input{flex:1 1 auto;min-width:0;min-height:44px;padding:0 .8rem;font-size:.83rem;
  border:0;outline:none;color:#1f2937;background:transparent}
.nv2-cari input::placeholder{color:#475569}
.nv2-cari-tombol{display:inline-flex;align-items:center;justify-content:center;width:44px;min-height:44px;flex:0 0 44px;
  border:0;background:#f1f5f9;color:#1e40af;cursor:pointer;transition:background-color .16s ease}
.nv2-cari-tombol:hover{background:#e2e8f0}

/* ikon berlabel */
.nv2-ikon{display:flex;align-items:center;gap:.15rem;flex:0 0 auto}
.ib{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;
  min-width:56px;min-height:44px;padding:.2rem .35rem;border-radius:.45rem;
  color:#374151;text-decoration:none;transition:background-color .16s ease,color .16s ease}
.ib:hover{background:#f1f5fb;color:#16305c}
.ib:focus-visible{outline:2px solid #2563eb;outline-offset:1px}
.ib-gambar{position:relative;display:inline-flex;line-height:0}
.ib-label{font-size:.64rem;line-height:1.2;color:inherit}
.ib.aktif{color:#12305a;font-weight:700}
.ib.aktif .ib-gambar{color:#2563eb}
.ib-lencana{position:absolute;top:-.34rem;right:-.42rem;min-width:1rem;height:1rem;padding:0 .2rem;
  background:#b91c1c;color:#fff;font-size:.6rem;font-weight:700;line-height:1rem;text-align:center;
  border-radius:1rem;border:2px solid #fff}

/* menu baris bawah */
.nv2-baris-atas{border-bottom:1px solid #e5e7eb}
.nv2-baris-atas .nv2-wrap{min-height:62px}
.nv2-baris-bawah{border-bottom:1px solid #e5e7eb}
.nv2-baris-bawah .nv2-wrap{min-height:44px;gap:.1rem}
.nv2-menu{position:relative;display:inline-flex;align-items:center;min-height:44px;padding:0 .7rem;
  color:#374151;text-decoration:none;font-size:.85rem;font-weight:500;border-radius:.4rem;
  transition:color .16s ease,background-color .16s ease}
.nv2-menu:hover{color:#1e40af;background:#f1f5fb}
.nv2-menu.aktif{color:#12305a;font-weight:700}
.nv2-menu.aktif::after{content:"";position:absolute;left:.7rem;right:.7rem;bottom:.3rem;height:2px;
  background:#2563eb;border-radius:2px}
.nv2-menu-redup{color:#5b6472;font-size:.82rem}
.nv2-garis{width:1px;height:18px;background:#e2e8f0;margin:0 .35rem;flex:0 0 auto}

.nv2-hamburger{display:none;flex-direction:column;justify-content:center;gap:4px;width:44px;height:44px;
  padding:0 10px;background:#fff;border:1px solid #cbd5e1;border-radius:.45rem;cursor:pointer}
.nv2-hamburger span{display:block;height:2px;background:#16305c;border-radius:2px;
  transition:transform .2s ease,opacity .2s ease}

/* ---------- opsi B ---------- */
.nv2-b .nv2-menu-atas{display:flex;align-items:center;gap:.1rem;margin:0 auto}
.nv2-cari-pendek{flex:0 1 230px}
.nv2-baris-ikon .nv2-wrap{min-height:58px;gap:.5rem}
.nv2-tombol-kecil{min-height:44px;font-size:.8rem}
.nv2-ikon-bawah{margin-left:auto;gap:.3rem}
.nv2-ikon-bawah .ib{min-width:64px}

/* ================= responsif ================= */
@media (max-width:1080px){
  .nv2-ikon .ib-label{display:none}
  .ib{min-width:44px}
  .nv2-cari-pendek{flex:1 1 auto}
}
@media (max-width:900px){
  .nv2-menu,.nv2-menu-atas,.nv2-tombol-kategori{display:none!important}
  .nv2-hamburger{display:flex}
  .nv2-baris-bawah{display:none}
  .nv2-ikon .ib-label{display:none}
  .ib{min-width:44px}
  .nv2-baris-atas .nv2-wrap,.nv2-wrap{justify-content:space-between;gap:.4rem}
  .nv2-cari{order:5;flex:1 1 100%;margin-top:.5rem}
  .nv2-b .nv2-cari-pendek{order:0;flex:0 1 auto;display:none}
}
@media (max-width:560px){
  .nv2-brand-teks small{display:none}
  .nv2-topkanan{display:none}
  .nv2-cari input{min-height:44px}
}

@media (prefers-reduced-motion:reduce){
  *{transition-duration:.01ms!important;animation-duration:.01ms!important}
}
</style>
</head>
<body>

<header class="kepala">
  <div class="kepala-dalam">
    <h1>Navbar &mdash; Referensi Dribbble &ldquo;Header variants for ecommerce&rdquo; (Varian 4)</h1>
    <p>Pola yang diambil: <b>header dengan ikon berlabel</b> (ikon garis di atas, label teks kecil di bawahnya) &mdash;
       Orders, Saved, My cart, Sign in. Saya buat dua opsi penempatan supaya Anda bisa memilih.</p>
    <div class="cara">
      <b>Cara mencoba:</b> arahkan kursor ke ikon/menu untuk melihat hover, klik menu untuk melihat keadaan aktif,
      klik di dalam kolom cari untuk melihat cincin fokus biru, dan kecilkan jendela browser untuk melihat versi HP.
    </div>
  </div>
</header>

<section class="blok">
  <div class="blok-kepala">
    <span class="blok-nomor">Opsi A</span>
    <h2>Ikon berlabel di baris atas</h2>
    <span class="tag">paling mirip referensi</span>
  </div>
  <p class="ket">Semua aksi utama (cari, pesanan, disimpan, keranjang, akun) berbagi satu baris dengan logo.
     Menu kategori turun ke baris kedua. Pencarian paling lebar, jadi langsung terlihat.</p>
  <div class="panggung">
    {$opsiA}
    <div class="isi"><div class="isi-kartu"></div><div class="isi-kartu"></div><div class="isi-kartu"></div></div>
  </div>
  <p class="catatan">
    <b>Kelebihan:</b> ikon berlabel terbaca jelas, mengurangi tebakan pada pengguna baru; kolom pencarian menonjol
    (penting karena pembeli komputer mencari tipe spesifik).<br>
    <b>Kekurangan:</b> baris atas jadi padat &mdash; 5 ikon berlabel + pencarian + tombol kategori. Di layar 1280px
    masih muat, tetapi label harus disembunyikan di bawah 1080px.
  </p>
</section>

<section class="blok">
  <div class="blok-kepala">
    <span class="blok-nomor">Opsi B</span>
    <h2>Ikon berlabel di baris bawah</h2>
    <span class="tag">paling lega</span>
  </div>
  <p class="ket">Baris atas berisi logo, menu utama, dan pencarian. Ikon berlabel dipindah ke baris bawah
     bersama tombol &ldquo;Semua Kategori&rdquo;. Beban visual tiap baris lebih ringan.</p>
  <div class="panggung">
    {$opsiB}
    <div class="isi"><div class="isi-kartu"></div><div class="isi-kartu"></div><div class="isi-kartu"></div></div>
  </div>
  <p class="catatan">
    <b>Kelebihan:</b> tiap baris tidak sesak, label ikon bisa lebih besar; menu utama tetap di posisi yang
    paling dicari mata.<br>
    <b>Kekurangan:</b> tombol keranjang &amp; akun turun satu baris &mdash; pengguna harus menjangkau lebih jauh;
    dua baris tetap memakan tinggi layar yang sama.
  </p>
</section>

<script>
/* Hamburger: buka/tutup ikon saja (preview tidak punya panel menu) */
document.querySelectorAll('.nv2-hamburger').forEach(function (b) {
  b.addEventListener('click', function () {
    var buka = b.getAttribute('aria-expanded') === 'true';
    b.setAttribute('aria-expanded', String(!buka));
  });
});
/* Klik menu: pindahkan keadaan aktif */
document.querySelectorAll('.nv2-menu').forEach(function (m) {
  m.addEventListener('click', function (e) {
    e.preventDefault();
    var baris = m.parentElement;
    baris.querySelectorAll('.nv2-menu').forEach(function (x) { x.classList.remove('aktif'); });
    m.classList.add('aktif');
  });
});
</script>
</body>
</html>
HTML;

file_put_contents($out, $html);
printf("Preview dibuat: %s\nUkuran: %.1f KB\n", $out, filesize($out) / 1024);
