# DECISIONS

## DEC-001 — Mulai build greenfield Laravel di Laragon (LOCKED)
Keputusan: project baru di C:\laragon\www\cvselamat, Laravel + MySQL + Bootstrap 5.
Alasan: stack tercantum di laporan yang di-acc dosen; environment laptop sudah cocok.
Dampak: semua artefak berikutnya mengikuti stack ini.
Approved: user, 29 Nov 2026 ("Approve" pada Approval Package - Start Build).

## DEC-002 — Brand: nama "CV. Selamat", alamat Banda Aceh (LOCKED, provisional)
Keputusan: nama & alamat mengikuti laporan (Jl. Pocut Baren No. 92C, Banda Aceh).
Alasan: footer "Mangga Dua Jakarta" di screenshot acc adalah data dummy dari desainer.
Catatan: hanya tersimpan di tabel settings — satu titik ubah kalau terbukti sebaliknya.

## DEC-003 — Pembayaran manual transfer + verifikasi admin dulu (LOCKED)
Keputusan: tanpa Midtrans di fase ini; payment_proof + tombol Verifikasi admin.
Alasan: cocok dengan screenshot acc & ERD (payment_proof); bisa demo offline; Midtrans
butuh akun/SDC yang belum ada. Midtrans = fase lanjut bila dosen menuntut.

## DEC-004 — Customer wajib akun (LOCKED)
Keputusan: registrasi + login diwajibkan (bukan guest checkout seperti teks laporan lama).
Alasan: screenshot acc menunjukkan registrasi/login/profil/riwayat; ERD punya password di User.
Konsekuensi: teks 3.4.4 laporan harus direvisi nanti (teks siap tempel sudah disiapkan).

## DEC-005 — Bootstrap lokal statis, tanpa Vite/npm (LOCKED)
Keputusan: css/js Bootstrap disalin ke public/assets; layout Blade rujuk file statis.
Alasan: handover mudah, build cepat, demo offline tanpa node_modules.

## DEC-006 — Gap ERD ditambal di implementasi (LOCKED)
Keputusan: tambah tabel categories, settings, carts; guard admin terpisah.
Alasan: aplikasi membutuhkannya (menu Kategori & Pengaturan Toko ada di screenshot acc);
gambar ERD laporan direvisi terpisah setelah build stabil.

## DEC-007 — Proposal & ERD = satu-satunya acuan fitur (LOCKED 29 Nov 2026)
Keputusan user: "ikuti proposalnya; kalau di proposal/ERD ada tabelnya, tambahkan".
Hasil audit teks PDF (LAPORAN DIMAS SEMPRO (KEMAL)-2.pdf, 55.476 karakter) + ERD.jpg:

TIDAK ADA di proposal maupun ERD -> TIDAK dibangun:
- reviews / rating / ulasan / testimoni (0 kemunculan di teks, tidak ada di ERD)
- discount_price / diskon / harga coret / promo (0 kemunculan)
- merek / brand (0 kemunculan)
- SKU / kode produk (0 kemunculan)

ADA di proposal -> dibangun:
- Kategori (12 kemunculan; Halaman Manajemen Kategori; filter kategori di daftar produk)
- Keranjang belanja (Halaman Keranjang Belanja)
- Spesifikasi produk (disebut pada Halaman Detail Produk: "gambar, nama, harga, deskripsi, spesifikasi, ketersediaan stok")
- Pengiriman + biaya pengiriman (checkout: alamat, metode pengiriman, biaya pengiriman)
- Registrasi + Login pelanggan (Halaman Registrasi, Halaman Login)
- Pengaturan Toko, Laporan Penjualan, Manajemen Pelanggan

Konsekuensi:
- Screenshot acuan memuat elemen yang TIDAK akan dibangun (rating bintang, ulasan, badge diskon,
  harga coret, filter merek, SKU, filter rating). Ini disengaja: dokumen resmi menang atas mockup.
  Saat menyusun Bab IV, screenshot dimabil dari aplikasi ASLI sehingga otomatis konsisten dengan proposal.
- Atribut `specification` (text) ditambahkan ke tabel products agar Halaman Detail Produk sesuai teks.
