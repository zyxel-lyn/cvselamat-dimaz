@extends('layouts.app')
@section('title', 'Kebijakan Privasi')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Kebijakan Privasi</li>
        </ol>
    </nav>

    <article class="dk-wadah">
        <h1 class="dk-judul">Kebijakan Privasi</h1>
        <p class="dk-tanggal">Berlaku sejak 7 Desember 2026</p>

        <p class="dk-teks">
            Halaman ini menjelaskan data apa yang kami simpan saat Anda memakai website
            {{ $storeSettings->store_name }}, untuk apa data itu dipakai, dan apa hak Anda.
        </p>

        <h2 class="dk-sub">1. Data yang kami simpan</h2>
        <ul class="dk-daftar">
            <li>Identitas akun: nama, alamat email, nomor telepon.</li>
            <li>Alamat pengiriman yang Anda isi saat memesan.</li>
            <li>Riwayat pesanan: produk, jumlah, total, dan status pesanan.</li>
            <li>Bukti pembayaran yang Anda unggah untuk verifikasi transfer.</li>
        </ul>

        <h2 class="dk-sub">2. Penggunaan data</h2>
        <p class="dk-teks">
            Data dipakai untuk memproses pesanan, memverifikasi pembayaran, mengirim barang
            ke alamat yang Anda berikan, serta menampilkan status pesanan di akun Anda.
            Kami tidak menjual atau membagikan data Anda ke pihak lain untuk keperluan
            pemasaran.
        </p>

        <h2 class="dk-sub">3. Kata sandi</h2>
        <p class="dk-teks">
            Kata sandi disimpan dalam bentuk terenkripsi (hash) dan tidak dapat dibaca
            oleh admin sekalipun. Bila Anda lupa, kata sandi perlu diatur ulang,
            bukan diambil kembali.
        </p>

        <h2 class="dk-sub">4. Penyimpanan</h2>
        <p class="dk-teks">
            Data tersimpan selama akun Anda masih aktif dan selama diperlukan untuk
            memenuhi kewajiban pencatatan transaksi.
        </p>

        <h2 class="dk-sub">5. Hak Anda</h2>
        <p class="dk-teks">
            Anda dapat meminta pembaruan atau penghapusan data akun dengan menghubungi kami
            melalui halaman <a href="{{ route('contact') }}">Kontak</a>. Permintaan
            penghapusan akun akan diproses sepanjang tidak bertentangan dengan kewajiban
            penyimpanan catatan transaksi.
        </p>

        <h2 class="dk-sub">6. Cookies</h2>
        <p class="dk-teks">
            Website ini memakai cookie sesi yang diperlukan agar Anda tetap masuk setelah
            berpindah halaman. Cookie ini tidak dipakai untuk melacak Anda di situs lain.
        </p>
    </article>
</div>
@endsection
