@extends('layouts.app')
@section('title', $product->name)

@php
    // Spesifikasi disimpan sebagai "Label: nilai|Label: nilai"
    $specs = collect(explode('|', (string) $product->specification))
        ->filter()
        ->map(function ($line) {
            $parts = explode(':', $line, 2);
            return count($parts) === 2
                ? ['label' => trim($parts[0]), 'value' => trim($parts[1])]
                : ['label' => '', 'value' => trim($line)];
        });

    // Urutkan: spesifikasi inti lebih dulu, info tambahan (berat, garansi) belakang.
    // Supaya pembaca yang memindai cepat mendapat hal terpenting lebih awal.
    $urutanInti = ['prosesor', 'processor', 'cpu', 'memori', 'ram', 'penyimpanan',
        'storage', 'ssd', 'layar', 'display', 'gpu', 'vga', 'kartu grafis'];
    $specs = $specs->sortBy(function ($row) use ($urutanInti) {
        $label = mb_strtolower($row['label']);
        $pos = array_search($label, $urutanInti, true);
        return $pos === false ? 100 : $pos;
    })->values();

    // Foto galeri: gambar utama + foto sejenis dari kategori yang sama.
    // Ini bukan foto produk yang sama dari sudut lain, jadi diberi keterangan
    // jujur di bawah galeri agar tidak menyesatkan.
    $galeri = collect();
    if ($product->image) {
        $galeri->push(['src' => $product->image, 'alt' => $product->name, 'utama' => true]);
    }
    $serupa = \App\Models\Product::where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->whereNotNull('image')
        ->orderBy('id')
        ->limit(4)
        ->get();
    foreach ($serupa as $s) {
        $galeri->push(['src' => $s->image, 'alt' => $s->name, 'utama' => false]);
    }

    // Produk terkait: hanya dari kategori yang sama. Relevansi lebih penting
    // daripada mengisi grid penuh; 2-3 kartu yang tepat lebih baik dari 4 yang campur.
    $terkait = \App\Models\Product::where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->orderByDesc('stock')
        ->limit(4)
        ->get();
@endphp

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Produk</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($product->name, 40) }}</li>
        </ol>
    </nav>

    <div class="row g-4 align-items-start">
        {{-- Kolom kiri: galeri --}}
        <div class="col-lg-6">
            <div class="pdp-galeri">
                <div class="pdp-galeri-utama" id="galeriUtama">
                    @if ($product->image)
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                             id="gambarUtama" width="800" height="600"
                             fetchpriority="high" decoding="async">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M0 4s0-2 2-2h12s2 0 2 2v6s0 2-2 2h-4c0 .666-.666 1-1 1h-2c-.666 0-1-.334-1-1H2s-2 0-2-2V4z"/></svg>
                    @endif
                    @if ($product->stock <= 0)
                        <span class="pdp-stempel-habis">Stok habis</span>
                    @endif
                </div>

                @if ($galeri->count() > 1)
                    <div class="pdp-thumb" role="group" aria-label="Pilihan foto">
                        @foreach ($galeri as $i => $g)
                            <button type="button"
                                    class="pdp-thumb-item {{ $i === 0 ? 'aktif' : '' }}"
                                    data-src="{{ asset($g['src']) }}"
                                    data-alt="{{ $g['alt'] }}"
                                    aria-label="Tampilkan foto {{ $i + 1 }}: {{ $g['alt'] }}"
                                    aria-pressed="{{ $i === 0 ? 'true' : 'false' }}">
                                <img src="{{ asset($g['src']) }}" alt="" width="120" height="90" loading="lazy" decoding="async">
                            </button>
                        @endforeach
                    </div>
                    <p class="pdp-catatan-galeri">
                        Foto utama adalah gambar produk. Foto lain berasal dari produk sejenis
                        di kategori {{ $product->category->name }}, bukan sudut lain dari barang ini.
                    </p>
                @endif
            </div>

        </div>

        {{-- Kolom kanan: buy box --}}
        <div class="col-lg-6">
            <div class="pdp-buy">
                <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}"
                   class="cat-chip text-decoration-none">{{ $product->category->name }}</a>

                <h1 class="pdp-judul">{{ $product->name }}</h1>

                <div class="pdp-harga-baris">
                    <span class="pdp-harga">{{ \App\Support\Format::rupiah($product->price) }}</span>
                    @if ($product->stock > 0)
                        <span class="in-stock">Stok {{ $product->stock }}</span>
                    @else
                        <span class="out-of-stock">Stok habis</span>
                    @endif
                </div>

                @if ($product->description)
                    <p class="pdp-ringkas">{{ $product->description }}</p>
                @endif

                <ul class="pdp-poin">
                    <li>Barang baru. Lama garansi tertera pada tabel spesifikasi</li>
                    <li>Bisa konsultasi dan cek stok lewat WhatsApp sebelum membeli</li>
                    <li>Pengambilan di toko {{ $storeSettings->city }} atau dikirim ke seluruh Indonesia</li>
                </ul>

                @if ($product->stock > 0)
                    <form action="{{ url('/keranjang/tambah/'.$product->id) }}" method="GET" class="pdp-form">
                        <label for="qty" class="form-label small fw-semibold mb-1">Jumlah</label>
                        <div class="pdp-beli-baris">
                            <div class="pdp-qty-kontrol">
                                <button type="button" class="pdp-qty-tombol" data-aksi="kurang" aria-label="Kurangi jumlah">&minus;</button>
                                <input type="number" id="qty" name="quantity" class="form-control text-center"
                                       value="1" min="1" max="{{ $product->stock }}"
                                       inputmode="numeric" aria-describedby="qtyBatas">
                                <button type="button" class="pdp-qty-tombol" data-aksi="tambah" aria-label="Tambah jumlah">&plus;</button>
                            </div>
                            <button type="submit" class="btn btn-cv pdp-tombol-beli">Tambah ke Keranjang</button>
                        </div>
                        <div class="d-grid mt-2">
                            <button type="submit" name="beli_sekarang" value="1" class="btn btn-outline-cv">Beli Sekarang</button>
                        </div>
                        <span id="qtyBatas" class="visually-hidden">Maksimal {{ $product->stock }} unit sesuai stok tersedia.</span>
                    </form>

                    <p class="pdp-sisa-stok">Tersisa {{ $product->stock }} unit. Sisa stok berkurang setelah pesanan masuk.</p>
                @else
                    <div class="pdp-habis">
                        <p class="mb-2 fw-semibold">Produk ini sedang kosong.</p>
                        <p class="small mb-3">Hubungi kami untuk menanyakan perkiraan ketersediaan berikutnya.</p>
                        <a href="{{ route('contact') }}" class="btn btn-outline-cv">Tanya ketersediaan</a>
                    </div>
                @endif

                {{-- Blok kepercayaan, diletakkan dekat tombol beli, bukan di footer --}}
                <div class="pdp-percaya">
                    <div class="pdp-percaya-item">
                        <strong>Garansi resmi</strong>
                        <span>Sesuai yang tertera</span>
                    </div>
                    <div class="pdp-percaya-item">
                        <strong>Pengiriman aman</strong>
                        <span>Dikemas kayu untuk PC</span>
                    </div>
                    <div class="pdp-percaya-item">
                        <strong>Bayar transfer</strong>
                        <span>Diverifikasi admin</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Spesifikasi selebar penuh: dua kolom di layar besar, satu kolom di HP.
         Diletakkan di luar grid agar tidak menyisakan kolom kanan kosong. --}}
    @if ($specs->isNotEmpty())
        <section class="mt-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h6 fw-bold mb-3">Spesifikasi</h2>
                    {{-- Dibungkus agar spesifikasi panjang bisa digeser, bukan merusak tata letak --}}
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0 pdp-spek pdp-spek-dua">
                            <tbody>
                                @foreach ($specs as $row)
                                    <tr>
                                        <th scope="row">{{ $row['label'] ?: 'Keterangan' }}</th>
                                        <td>{{ $row['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Deskripsi panjang: hanya muncul bila teksnya lebih panjang dari ringkasan --}}
    @if ($product->description && mb_strlen($product->description) > 160)
        <section class="mt-5">
            <h2 class="h5 fw-bold mb-3">Deskripsi Produk</h2>
            <p class="text-muted">{{ $product->description }}</p>
        </section>
    @endif

    {{-- Produk terkait --}}
    @if ($terkait->isNotEmpty())
        <section class="mt-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">{{ $product->category->name }} lainnya</h2>
                <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}"
                   class="btn btn-sm btn-outline-cv">Lihat semua</a>
            </div>
            <div class="row">
                @foreach ($terkait as $i => $produkTerkait)
                    @include('partials.product-card', [
                        'product' => $produkTerkait,
                        // Di HP grid 2 kolom: kartu ke-3 ganjil disembunyikan agar tidak ada slot kosong.
                        'sembunyikanMobile' => $i === 2 && $terkait->count() === 3,
                    ])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
/*
 * Galeri: klik thumbnail menukar gambar utama.
 * Tombol jumlah: memakai <button type="button"> agar tidak ikut mengirim form.
 */
(function () {
    var utama = document.getElementById('gambarUtama');
    document.querySelectorAll('.pdp-thumb-item').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!utama) return;
            utama.src = btn.dataset.src;
            utama.alt = btn.dataset.alt;
            document.querySelectorAll('.pdp-thumb-item').forEach(function (b) {
                b.classList.remove('aktif');
                b.setAttribute('aria-pressed', 'false');
            });
            btn.classList.add('aktif');
            btn.setAttribute('aria-pressed', 'true');
        });
    });

    var qty = document.getElementById('qty');
    document.querySelectorAll('.pdp-qty-tombol').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!qty) return;
            var min = parseInt(qty.min, 10) || 1;
            var max = parseInt(qty.max, 10) || 999;
            var nilai = parseInt(qty.value, 10) || min;
            nilai = btn.dataset.aksi === 'tambah' ? nilai + 1 : nilai - 1;
            qty.value = Math.min(max, Math.max(min, nilai));
        });
    });
})();
</script>
@endpush
