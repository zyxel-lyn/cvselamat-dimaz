@extends('layouts.app')
@section('title', 'Syarat & Ketentuan')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Syarat &amp; Ketentuan</li>
        </ol>
    </nav>

    <article class="dk-wadah">
        <h1 class="dk-judul">Syarat &amp; Ketentuan</h1>
        <p class="dk-tanggal">Berlaku sejak 7 Desember 2026</p>

        <p class="dk-teks">
            Ketentuan ini mengatur penggunaan website {{ $storeSettings->store_name }}.
            Dengan membuat akun atau melakukan pemesanan, Anda dianggap telah membaca
            dan menyetujui ketentuan di bawah ini.
        </p>

        <h2 class="dk-sub">1. Akun pengguna</h2>
        <p class="dk-teks">
            Pemesanan memerlukan akun. Anda bertanggung jawab menjaga kerahasiaan kata sandi
            dan seluruh aktivitas yang terjadi melalui akun Anda. Bila Anda menduga akun
            dipakai tanpa izin, segera hubungi kami.
        </p>

        <h2 class="dk-sub">2. Informasi produk</h2>
        <p class="dk-teks">
            Spesifikasi, gambar, dan ketersediaan produk ditulis seakurat mungkin.
            Gambar produk merupakan ilustrasi dan dapat berbeda dari unit yang dikirim.
            Bila terdapat kekeliruan harga atau spesifikasi, kami akan menghubungi Anda
            sebelum pesanan diproses dan Anda berhak membatalkan pesanan.
        </p>

        <h2 class="dk-sub">3. Pemesanan dan pembayaran</h2>
        <p class="dk-teks">
            Pesanan diproses setelah pembayaran dikonfirmasi oleh admin. Total yang harus
            dibayar mencakup harga barang dan biaya pengiriman (bila ada). Pesanan yang
            belum dibayar dalam batas waktu yang kami tentukan dapat dibatalkan.
        </p>

        <h2 class="dk-sub">4. Pembatalan dan pengembalian</h2>
        <p class="dk-teks">
            Pesanan dapat dibatalkan selama statusnya belum diproses. Pengembalian barang
            hanya berlaku untuk produk yang rusak saat diterima atau tidak sesuai pesanan,
            dengan syarat kemasan dan kelengkapan masih utuh serta dilaporkan dalam
            2 x 24 jam sejak barang diterima.
        </p>

        <h2 class="dk-sub">5. Garansi</h2>
        <p class="dk-teks">
            Masa garansi mengikuti ketentuan produsen atau distributor resmi yang tertera
            pada produk. Garansi tidak berlaku untuk kerusakan akibat pemakaian yang tidak
            sesuai, perubahan oleh pihak lain, atau bencana.
        </p>

        <h2 class="dk-sub">6. Perubahan ketentuan</h2>
        <p class="dk-teks">
            Kami dapat memperbarui ketentuan ini sewaktu-waktu. Versi terbaru selalu
            tersedia di halaman ini beserta tanggal berlakunya.
        </p>

        <p class="dk-teks dk-tutup">
            Pertanyaan mengenai ketentuan ini dapat disampaikan melalui halaman
            <a href="{{ route('contact') }}">Kontak</a>.
        </p>
    </article>
</div>
@endsection
