# CV. Selamat - Sistem Informasi E-Commerce

Website toko komputer **CV. Selamat** (Komputer & Teknologi), Banda Aceh.

Proyek Akhir **M. Dimaz Qasthary** (NPM 2308001010011)
D3 Manajemen Informatika, FMIPA, Universitas Syiah Kuala

---

## Teknologi

| Bagian | Dipakai |
|---|---|
| Framework | Laravel (PHP 8.3) |
| Database | MySQL 8.0.30 |
| Tampilan | Blade + Bootstrap 5.3.3 (aset lokal, tanpa CDN) |
| Login | Dua guard terpisah: pelanggan dan admin |

## Cara Menjalankan

```bash
# 1. Nyalakan MySQL (Laragon > Start All)

# 2. Di folder proyek
composer install
php artisan key:generate      # bila .env belum punya APP_KEY
php artisan migrate --seed     # buat tabel + data contoh
php artisan storage:link       # WAJIB, agar bukti transfer bisa tampil
php artisan serve --port=8001
```

Buka **http://127.0.0.1:8001**

> Port 8001 dipakai karena port 8000 sudah terpakai aplikasi lain di komputer pengembangan.
> Ganti sesuai kebutuhan di `php artisan serve --port=...` dan `APP_URL` pada `.env`.

## Akun Contoh

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | admin@cvselamat.test | password |
| Pelanggan | budi@example.test | password |
| Pelanggan | sinta@example.test | password |

Panel admin: **http://127.0.0.1:8001/admin**

## Fitur

**Pelanggan**
- Beranda, katalog produk dengan pencarian dan filter kategori
- Detail produk: galeri, spesifikasi, stok, tombol keranjang
- Daftar dan masuk akun
- Keranjang belanja (ubah jumlah, hapus, kosongkan)
- Pemesanan: alamat kirim, metode pengiriman, metode pembayaran
- Riwayat pesanan dan detail pesanan
- Unggah bukti transfer
- Profil dan ganti kata sandi
- Tentang Kami, Kontak, Syarat & Ketentuan, Kebijakan Privasi

**Admin**
- Dashboard: ringkasan penjualan, grafik, produk terlaris
- Kelola produk dan kategori (tambah, ubah, hapus)
- Kelola pesanan (ubah status)
- Kelola pelanggan (aktif / nonaktif)
- Verifikasi pembayaran (bukti transfer)
- Laporan penjualan: filter periode dan ekspor CSV
- Pengaturan toko

## Struktur Penting

```
app/Http/Controllers/         logika (customer + Admin/)
app/Models/                   9 model aplikasi
resources/views/              tampilan (Blade)
routes/web.php                seluruh rute
database/migrations/          13 migrasi
database/seeders/             data contoh
public/assets/                CSS, JS, gambar (lokal)
```

## Catatan

- Foto produk berupa ilustrasi dari sumber stok gratis, bukan foto barang asli.
  Daftar sumber: `public/assets/produk/SUMBER-FOTO.md`
- Data kontak toko (telepon, email) masih contoh. Ganti di menu
  **Pengaturan** pada panel admin sebelum dipakai publik.
- Pembayaran masih manual: transfer bank lalu diverifikasi admin.

## Lisensi

Laravel berlisensi [MIT](https://opensource.org/licenses/MIT).
Kode aplikasi ini dibuat untuk keperluan tugas akademik CV. Selamat.
