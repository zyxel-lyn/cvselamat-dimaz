# WBS

## Project
E-Commerce CV. Selamat — Laravel + MySQL + Bootstrap 5 (build untuk proyek akhir)

| ID | Pekerjaan | Prioritas | Status | Acceptance Criteria |
|----|-----------|-----------|--------|---------------------|
| W1 | Fase 1: Scaffold Laravel, config .env, DB, guard admin, migrasi 9 tabel, model, seed | HIGH | DONE (verified) | migrate:fresh --seed sukses (13 tabel, data seed lengkap); rute publik 200; beranda & katalog tampil — bukti screenshot tersimpan |
| W2 | Fase 2: Katalog publik — beranda, daftar produk (filter kategori, cari), detail produk, Tentang Kami & Kontak | HIGH | DONE (verified) | Semua terpenuhi |
| W3 | Fase 3: Auth, profil, keranjang, checkout, pesanan berhasil, upload bukti, riwayat | HIGH | DONE (verified) | Alur beli end-to-end sukses; stok berkurang; order muncul di riwayat |
| W4 | Fase 4: Admin — dashboard, CRUD produk & kategori, pelanggan, pesanan, transaksi | HIGH | DONE (verified) | Verifikasi pembayaran mengubah status order; CRUD valid |
| W5 | Fase 5: Laporan penjualan (filter periode, ekspor CSV) + pengaturan toko + polish UI | MEDIUM | DONE (verified) | Laporan cocok dengan data seed; pengaturan tersimpan & tampil di footer |
| W6 | Fase 6: QA klik-through, mobile check, data demo final, screenshot Bab IV | MEDIUM | DONE (verified) | Semua link/tombol berfungsi; tanpa error console; daftar screenshot siap |

## Dependensi
W2-W6 bergantung W1. W4 bergantung W3 (data pesanan nyata untuk verifikasi). W6 paling akhir.

## Definition of Done per item
Kode jalan di Laragon + bukti (URL/screenshot) + dicek klik manual fitur yang disebut.
