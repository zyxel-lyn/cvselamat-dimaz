@extends('layouts.app')
@section('title', 'Tentang Kami')

@php
    // Data placeholder kontak ditandai agar jelas mana yang harus diganti pemilik.
    $kontakPlaceholder = str_contains((string) $store->email, '.test')
        || str_contains(str_replace(['-', ' '], '', (string) $store->phone), '00000');

    // Alasan memilih toko. Ditulis sebagai pernyataan yang bisa dipertanggungjawabkan,
    // bukan slogan. Nomor dipakai sebagai penanda urutan pembacaan.
    $alasan = [
        ['judul' => 'Barang baru dan bergaransi', 'teks' => 'Setiap perangkat baru dan membawa garansi resmi sesuai yang tertera pada spesifikasi produk.'],
        ['judul' => 'Spesifikasi terbuka', 'teks' => 'Prosesor, memori, penyimpanan, dan layar ditulis apa adanya di halaman produk, tanpa disamarkan.'],
        ['judul' => 'Konsultasi sebelum beli', 'teks' => 'Kami bantu mencocokkan konfigurasi dengan pekerjaan Anda, termasuk batas anggaran yang Anda tetapkan.'],
        ['judul' => 'Pengambilan di toko', 'teks' => 'Anda dapat memeriksa unit langsung di toko sebelum dibawa pulang, atau meminta dikirim.'],
        ['judul' => 'Status pesanan terlacak', 'teks' => 'Setelah memesan, status pesanan dapat Anda pantau dari akun sendiri tanpa perlu menghubungi admin.'],
    ];

    $layanan = [
        ['judul' => 'Penjualan perangkat', 'teks' => 'Laptop, PC desktop, monitor, komponen PC, aksesoris, printer, dan perangkat jaringan.'],
        ['judul' => 'Konsultasi & rakit PC', 'teks' => 'Pemilihan komponen yang saling cocok, dari kantor rumahan sampai workstation.'],
        ['judul' => 'Purnajual', 'teks' => 'Bantuan klaim garansi dan pengarahan ke service center resmi.'],
    ];
@endphp

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tentang Kami</li>
        </ol>
    </nav>

    {{-- Kepala halaman: dua kolom, judul di kiri dan ringkasan di kanan --}}
    <header class="tg-kepala">
        <div>
            <h1 class="tg-judul">Toko komputer di {{ $store->city }}</h1>
            <p class="tg-ringkas">
                {{ $store->store_name }} menjual laptop, PC desktop, komponen, dan perlengkapan
                pendukungnya untuk kebutuhan kerja, belajar, dan usaha.
            </p>
        </div>
        <div class="tg-kepala-sisi">
            <p class="tg-label">Berdiri melayani</p>
            <p class="tg-sisi-nilai">{{ $store->city }}, {{ $store->province }}</p>
            <p class="tg-label">Jam buka</p>
            <p class="tg-sisi-nilai">Senin&ndash;Sabtu, {{ $store->open_time }}&ndash;{{ $store->close_time }} WIB</p>
        </div>
    </header>

    {{-- Dua kolom: cerita di kiri, data toko di kanan (menempel saat digulir) --}}
    <div class="row g-4 mt-1">
        <div class="col-lg-7">
            <section class="tg-blok">
                <h2 class="tg-sub">Tentang {{ $store->store_name }}</h2>
                <p class="tg-teks">
                    {{ $store->description }}
                </p>
                <p class="tg-teks">
                    Kami menempatkan kejelasan di atas gaya: setiap produk ditulis lengkap
                    spesifikasinya, dan setiap pesanan punya status yang bisa Anda pantau.
                    Bila ada yang belum jelas, Anda bisa bertanya sebelum memutuskan membeli.
                </p>
            </section>

            <section class="tg-blok">
                <h2 class="tg-sub">Yang kami jaga</h2>
                <ol class="tg-daftar">
                    @foreach ($alasan as $i => $a)
                        <li class="tg-baris">
                            <span class="tg-nomor">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3 class="tg-baris-judul">{{ $a['judul'] }}</h3>
                                <p class="tg-baris-teks">{{ $a['teks'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>

            <section class="tg-blok">
                <h2 class="tg-sub">Layanan</h2>
                <div class="row g-3">
                    @foreach ($layanan as $l)
                        <div class="col-md-4">
                            <div class="tg-kartu">
                                <h3 class="tg-kartu-judul">{{ $l['judul'] }}</h3>
                                <p class="tg-kartu-teks">{{ $l['teks'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <aside class="tg-sisi tg-sisi-isi">
                <h2 class="tg-sub">Informasi toko</h2>
                <dl class="tg-data">
                    <div>
                        <dt>Alamat</dt>
                        <dd>{{ $store->address }}, {{ $store->city }} {{ $store->postal_code }}, {{ $store->province }}</dd>
                    </div>
                    <div>
                        <dt>Telepon</dt>
                        <dd>{{ $store->phone }}</dd>
                    </div>
                    <div>
                        <dt>Email</dt>
                        <dd>{{ $store->email }}</dd>
                    </div>
                    <div>
                        <dt>Jam operasional</dt>
                        <dd>Senin&ndash;Sabtu, {{ $store->open_time }}&ndash;{{ $store->close_time }} WIB</dd>
                    </div>
                </dl>

                @if ($kontakPlaceholder)
                    <p class="catatan-placeholder">
                        Data kontak di atas masih contoh dan perlu diganti pemilik toko.
                    </p>
                @endif

                <div class="tg-lokasi">
                    <p class="tg-label">Cara mendapatkan barang</p>
                    <p class="tg-lokasi-teks">
                        Ambil langsung di toko {{ $store->city }}, atau minta dikirim
                        ke alamat Anda. Biaya kirim dihitung saat pemesanan.
                    </p>
                </div>

                <div class="tg-aksi">
                    <a href="{{ route('products.index') }}" class="btn btn-cv">Lihat katalog</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-cv">Hubungi kami</a>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection
