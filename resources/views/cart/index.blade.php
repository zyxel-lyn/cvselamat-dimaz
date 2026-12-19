@extends('layouts.app')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Keranjang Belanja</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h1 class="section-title h3 mb-1">Keranjang Belanja</h1>
            <p class="text-muted mb-0">
                @if ($items->isEmpty())
                    Belum ada produk yang dipilih.
                @else
                    {{ $items->sum('quantity') }} unit dari {{ $items->count() }} produk.
                    Periksa kembali sebelum melanjutkan ke pemesanan.
                @endif
            </p>
        </div>
        @if ($items->isNotEmpty())
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-secondary">Kosongkan Keranjang</button>
            </form>
        @endif
    </div>

    @if ($items->isEmpty())
        {{-- Keadaan kosong: beri alasan, jalan keluar, dan pilihan produk --}}
        <div class="kr-kosong">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                 role="img" aria-label="Ilustrasi keranjang belanja" class="kr-kosong-ikon">
                <circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/>
                <path d="M2 3h3l2.6 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 7H6"/>
            </svg>
            <h2 class="kr-kosong-judul">Keranjang Anda masih kosong</h2>
            <p class="kr-kosong-teks">
                Pilih perangkat dari katalog, lalu tekan Tambah ke Keranjang.
                Anda bisa mengubah jumlah atau menghapus produk kapan saja sebelum membayar.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('products.index') }}" class="btn btn-cv">Mulai Belanja</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-cv">Tanya dulu</a>
            </div>
        </div>

        @if ($rekomendasi->isNotEmpty())
            <section class="mt-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">Banyak dicari</h2>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-cv">Lihat semua</a>
                </div>
                <div class="row">
                    @foreach ($rekomendasi as $i => $produk)
                        @include('partials.product-card', [
                            'product' => $produk,
                            'sembunyikanMobile' => false,
                        ])
                    @endforeach
                </div>
            </section>
        @endif
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="kr-daftar">
                    @foreach ($items as $item)
                        <div class="kr-baris">
                            <a href="{{ route('products.show', $item->product) }}" class="kr-gambar"
                               tabindex="-1" aria-hidden="true">
                                @if ($item->product->image)
                                    <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}"
                                         width="96" height="72" loading="lazy" decoding="async">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M0 4s0-2 2-2h12s2 0 2 2v6s0 2-2 2h-4c0 .666-.666 1-1 1h-2c-.666 0-1-.334-1-1H2s-2 0-2-2V4z"/></svg>
                                @endif
                            </a>

                            <div class="kr-info">
                                <a href="{{ route('products.show', $item->product) }}" class="kr-nama">{{ $item->product->name }}</a>
                                <p class="kr-harga-satuan">{{ \App\Support\Format::rupiah($item->product->price) }} / unit</p>

                                <form action="{{ route('cart.update', $item) }}" method="POST" class="kr-jumlah">
                                    @csrf
                                    @method('PATCH')
                                    <label for="qty{{ $item->id }}" class="visually-hidden">Jumlah {{ $item->product->name }}</label>
                                    <input type="number" id="qty{{ $item->id }}" name="quantity"
                                           value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                           class="form-control kr-jumlah-input" inputmode="numeric">
                                    <button class="btn btn-sm btn-outline-cv" type="submit">Perbarui</button>
                                    <span class="kr-stok">stok {{ $item->product->stock }}</span>
                                </form>
                            </div>

                            <div class="kr-aksi">
                                <p class="kr-subtotal">{{ \App\Support\Format::rupiah((float) $item->product->price * $item->quantity) }}</p>
                                <form action="{{ route('cart.remove', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-cv mt-3">&laquo; Lanjutkan Belanja</a>
            </div>

            <div class="col-lg-4">
                <div class="kr-ringkas">
                    <h2 class="kr-ringkas-judul">Ringkasan Pesanan</h2>
                    <div class="kr-ringkas-baris">
                        <span>Subtotal produk</span>
                        <span class="fw-semibold">{{ \App\Support\Format::rupiah($subtotal) }}</span>
                    </div>
                    <div class="kr-ringkas-baris">
                        <span>Biaya pengiriman</span>
                        <span class="text-muted">Dihitung saat pemesanan</span>
                    </div>
                    <hr>
                    <div class="kr-ringkas-total">
                        <span>Total sementara</span>
                        <span class="kr-total-angka">{{ \App\Support\Format::rupiah($subtotal) }}</span>
                    </div>
                    <a href="{{ route('checkout.create') }}" class="btn btn-cv w-100 kr-lanjut">Lanjut ke Pemesanan</a>
                    <ul class="kr-catatan">
                        <li>Pembayaran lewat transfer, diverifikasi admin</li>
                        <li>Bisa konsultasi dulu sebelum membayar</li>
                    </ul>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
