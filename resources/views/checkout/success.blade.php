@extends('layouts.app')
@section('title', 'Pesanan Berhasil')

@section('content')
<div class="container" style="max-width:820px">
    <div class="sk-kepala">
        <span class="sk-centang" aria-hidden="true">&#10003;</span>
        <h1 class="sk-judul">Pesanan berhasil dibuat</h1>
        <p class="sk-teks">
            @if ($order->status === 'menunggu_pembayaran')
                Pesanan Anda sudah kami catat. Langkah berikutnya: lakukan pembayaran
                dan unggah bukti transfer agar pesanan dapat kami proses.
            @else
                Pembayaran Anda sudah tercatat. Pesanan akan kami siapkan dan kirim
                sesuai alamat di bawah.
            @endif
        </p>
    </div>

    @if ($order->status === 'menunggu_pembayaran')
        <div class="sk-langkah">
            <p class="sk-langkah-judul">Yang perlu Anda lakukan sekarang</p>
            <ol class="sk-langkah-daftar">
                <li>Transfer sejumlah <strong>{{ \App\Support\Format::rupiah($order->total) }}</strong> ke rekening toko.</li>
                <li>Simpan bukti transfer (foto atau tangkapan layar).</li>
                <li>Buka detail pesanan, lalu unggah bukti tersebut.</li>
            </ol>
            <a href="{{ route('orders.show', $order) }}" class="btn btn-cv sk-tombol-utama">
                Unggah bukti pembayaran
            </a>
            <p class="sk-catatan">
                Nomor rekening toko dapat Anda minta melalui halaman
                <a href="{{ route('contact') }}">Kontak</a> bila belum tercantum.
            </p>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="sk-info h-100">
                <span class="sk-info-label">Nomor pesanan</span>
                <span class="sk-info-nilai">#{{ $order->order_number }}</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sk-info h-100">
                <span class="sk-info-label">Tanggal pesanan</span>
                <span class="sk-info-nilai">{{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sk-info h-100">
                <span class="sk-info-label">Status pembayaran</span>
                <span class="sk-info-nilai">{{ $order->payment?->statusLabel() ?? 'Belum ada bukti' }}</span>
            </div>
        </div>
    </div>

    <div class="side-card p-3 mb-3">
        <h6 class="fw-bold text-dark mb-3">Produk yang Dipesan</h6>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->details as $detail)
                        <tr>
                            <td>{{ $detail->product_name }}</td>
                            <td class="text-center">{{ $detail->quantity }}</td>
                            <td class="text-end">{{ \App\Support\Format::rupiah($detail->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="text-end text-muted">Subtotal Produk</td>
                        <td class="text-end">{{ \App\Support\Format::rupiah($order->subtotal) }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-end text-muted">Biaya Pengiriman</td>
                        <td class="text-end">{{ $order->shipping_cost > 0 ? \App\Support\Format::rupiah($order->shipping_cost) : 'Gratis' }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-end fw-bold">Total Pembayaran</td>
                        <td class="text-end fw-bold price">{{ \App\Support\Format::rupiah($order->total) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="side-card p-3 mb-4">
        <h6 class="fw-bold text-dark mb-2">Data Pengiriman</h6>
        <div class="small">
            <div><span class="text-muted">Penerima:</span> {{ $order->shipping_name }} ({{ $order->shipping_phone }})</div>
            <div><span class="text-muted">Alamat:</span> {{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}</div>
            <div><span class="text-muted">Metode Pengiriman:</span> {{ \App\Http\Controllers\CheckoutController::SHIPPING[$order->shipping_method]['label'] ?? $order->shipping_method }}</div>
            <div><span class="text-muted">Metode Pembayaran:</span> {{ \App\Http\Controllers\CheckoutController::PAYMENT_METHODS[$order->payment?->method] ?? 'Transfer Bank' }}</div>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('orders.show', $order) }}" class="btn btn-cv">Lihat Detail Pesanan</a>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-cv">Riwayat Pesanan</a>
        <a href="{{ route('home') }}" class="btn btn-link">Kembali ke Beranda</a>
    </div>
</div>
@endsection
