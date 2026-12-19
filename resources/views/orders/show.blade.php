@extends('layouts.app')
@section('title', 'Detail Pesanan #'.$order->order_number)

@section('content')
@php
    // Panduan status pesanan. Pengguna perlu tahu posisinya sekarang
    // dan apa yang ditunggu berikutnya.
    $tahap = [
        'menunggu_pembayaran' => 1,
        'diproses'            => 2,
        'dikirim'             => 3,
        'selesai'             => 4,
        'dibatalkan'          => 0,
    ];
    $posisi = $tahap[$order->status] ?? 1;
    $langkah = [
        1 => ['Pesanan dibuat', 'Menunggu pembayaran Anda'],
        2 => ['Pembayaran diperiksa', 'Admin memverifikasi'],
        3 => ['Barang dikirim', 'Dalam perjalanan'],
        4 => ['Pesanan selesai', 'Barang diterima'],
    ];
    $buktiUrl = $order->payment?->proof_path
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($order->payment->proof_path)
        : null;
    $buktiGambar = $buktiUrl && ! str_ends_with(strtolower($buktiUrl), '.pdf');
@endphp
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Pesanan Saya</a></li>
            <li class="breadcrumb-item active">#{{ $order->order_number }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-start mb-3 gap-2">
        <div>
            <h1 class="dp-judul">Pesanan #{{ $order->order_number }}</h1>
            <p class="dp-meta">Dibuat {{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB</p>
        </div>
        <span class="badge {{ \App\Support\StatusBadge::order($order->status) }} dp-badge">
            {{ $order->statusLabel() }}
        </span>
    </div>

    {{-- Panduan status: posisi pesanan saat ini --}}
    @if ($order->status !== 'dibatalkan')
        <ol class="dp-tahap">
            @foreach ($langkah as $no => $item)
                <li class="dp-tahap-item {{ $posisi >= $no ? 'selesai' : '' }} {{ $posisi === $no ? 'kini' : '' }}">
                    <span class="dp-tahap-titik" aria-hidden="true"></span>
                    <span class="dp-tahap-teks">
                        <strong>{{ $item[0] }}</strong>
                        <small>{{ $item[1] }}</small>
                    </span>
                </li>
            @endforeach
        </ol>
    @else
        <div class="alert alert-secondary small py-2">
            Pesanan ini dibatalkan. Bila Anda merasa keliru, silakan hubungi kami.
        </div>
    @endif

    <div class="row g-4 mt-1">
        <div class="col-lg-8">
            <div class="side-card p-3 mb-3">
                <h6 class="fw-bold text-dark mb-3">Rincian Produk</h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Produk</th><th class="text-center">Harga</th><th class="text-center">Jumlah</th><th class="text-end">Subtotal</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($order->details as $d)
                                <tr>
                                    <td>{{ $d->product_name }}</td>
                                    <td class="text-center">{{ \App\Support\Format::rupiah($d->price) }}</td>
                                    <td class="text-center">{{ $d->quantity }}</td>
                                    <td class="text-end">{{ \App\Support\Format::rupiah($d->subtotal) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr><td colspan="3" class="text-end text-muted">Subtotal</td><td class="text-end">{{ \App\Support\Format::rupiah($order->subtotal) }}</td></tr>
                            <tr><td colspan="3" class="text-end text-muted">Biaya Pengiriman</td><td class="text-end">{{ $order->shipping_cost > 0 ? \App\Support\Format::rupiah($order->shipping_cost) : 'Gratis' }}</td></tr>
                            <tr><td colspan="3" class="text-end fw-bold">Total</td><td class="text-end fw-bold price">{{ \App\Support\Format::rupiah($order->total) }}</td></tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="side-card p-3">
                <h6 class="fw-bold text-dark mb-2">Data Pengiriman</h6>
                <div class="small">
                    <div><span class="text-muted">Penerima:</span> {{ $order->shipping_name }} ({{ $order->shipping_phone }})</div>
                    <div><span class="text-muted">Alamat:</span> {{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}</div>
                    @if ($order->shipping_note)<div><span class="text-muted">Catatan:</span> {{ $order->shipping_note }}</div>@endif
                    <div><span class="text-muted">Metode:</span> {{ \App\Http\Controllers\CheckoutController::SHIPPING[$order->shipping_method]['label'] ?? $order->shipping_method }}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="side-card p-3">
                <h6 class="fw-bold text-dark mb-3">Pembayaran</h6>
                <div class="small mb-2">
                    <div><span class="text-muted">Metode:</span> {{ \App\Http\Controllers\CheckoutController::PAYMENT_METHODS[$order->payment?->method] ?? 'Transfer Bank' }}</div>
                    <div><span class="text-muted">Status:</span> {{ $order->payment?->statusLabel() ?? 'Menunggu Konfirmasi' }}</div>
                    <div><span class="text-muted">Jumlah:</span> {{ \App\Support\Format::rupiah($order->total) }}</div>
                </div>

                @if ($buktiUrl)
                    <div class="dp-bukti">
                        <p class="dp-bukti-label">Bukti yang Anda unggah</p>
                        @if ($buktiGambar)
                            <a href="{{ $buktiUrl }}" target="_blank" rel="noopener" class="dp-bukti-gambar">
                                <img src="{{ $buktiUrl }}" alt="Bukti pembayaran pesanan {{ $order->order_number }}"
                                     width="280" height="180" loading="lazy">
                            </a>
                        @endif
                        <a href="{{ $buktiUrl }}" target="_blank" rel="noopener" class="dp-bukti-tautan">
                            Lihat berkas
                        </a>
                    </div>
                    <p class="dp-catatan">
                        @if (in_array($order->payment->status, ['menunggu_konfirmasi', 'menunggu'], true))
                            Bukti sudah kami terima dan sedang diperiksa admin.
                            Status pesanan akan berubah setelah pembayaran diverifikasi.
                        @else
                            Pembayaran telah diverifikasi.
                        @endif
                    </p>
                @endif

                @if ($order->status === 'menunggu_pembayaran')
                    <form action="{{ route('orders.proof', $order) }}" method="POST"
                          enctype="multipart/form-data" class="dp-form">
                        @csrf
                        <label class="form-label small" for="proof">
                            {{ $buktiUrl ? 'Ganti bukti transfer' : 'Unggah bukti transfer' }}
                        </label>
                        <input type="file" id="proof" name="proof"
                               class="form-control form-control-sm @error('proof') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.pdf" required aria-describedby="proof-bantu">
                        <p id="proof-bantu" class="dp-bantu">JPG, PNG, atau PDF. Maksimal 2 MB.</p>
                        @error('proof')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <button type="submit" class="btn btn-cv w-100 mt-2">
                            {{ $buktiUrl ? 'Kirim Ulang Bukti' : 'Kirim Bukti Pembayaran' }}
                        </button>
                    </form>
                @endif

                <div class="dp-aksi">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-cv">Kembali ke daftar</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-cv">Tanya admin</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
