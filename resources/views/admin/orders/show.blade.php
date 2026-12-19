@extends('layouts.admin')
@section('title', 'Detail Pesanan')
@section('heading', 'Detail Pesanan #'.$order->order_number)

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="admin-table p-3 mb-3">
            <h2 class="h6 fw-bold text-dark mb-3">Rincian Produk</h2>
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
                        <tr><td colspan="3" class="text-end fw-bold">Total</td><td class="text-end fw-bold">{{ \App\Support\Format::rupiah($order->total) }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="admin-table p-3">
            <h2 class="h6 fw-bold text-dark mb-2">Data Pengiriman</h2>
            <div class="small">
                <div><span class="text-muted">Penerima:</span> {{ $order->shipping_name }} ({{ $order->shipping_phone }})</div>
                <div><span class="text-muted">Alamat:</span> {{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}</div>
                @if ($order->shipping_note)<div><span class="text-muted">Catatan:</span> {{ $order->shipping_note }}</div>@endif
                <div><span class="text-muted">Metode Pengiriman:</span> {{ \App\Http\Controllers\CheckoutController::SHIPPING[$order->shipping_method]['label'] ?? $order->shipping_method }}</div>
                <div><span class="text-muted">Akun Pelanggan:</span> {{ $order->user?->email ?? '-' }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-table p-3 mb-3">
            <h2 class="h6 fw-bold text-dark mb-3">Perbarui Status Pesanan</h2>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                @csrf @method('PATCH')
                <select name="status" aria-label="Filter status" class="form-select form-select-sm mb-2">
                    @foreach (\App\Models\Order::STATUSES as $key => $label)
                        <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="btn btn-cv btn-sm w-100">Simpan Status</button>
            </form>
            <p class="small text-muted mt-2 mb-0">Status saat ini: <strong>{{ $order->statusLabel() }}</strong></p>
        </div>

        <div class="admin-table p-3">
            <h2 class="h6 fw-bold text-dark mb-3">Pembayaran</h2>
            <div class="small mb-2">
                <div><span class="text-muted">Metode:</span> {{ \App\Http\Controllers\CheckoutController::PAYMENT_METHODS[$order->payment?->method] ?? '-' }}</div>
                <div><span class="text-muted">Status:</span> {{ $order->payment?->statusLabel() ?? '-' }}</div>
                <div><span class="text-muted">Jumlah:</span> {{ \App\Support\Format::rupiah($order->total) }}</div>
            </div>
            @if ($order->payment?->proof_path)
                <a href="{{ asset('storage/'.$order->payment->proof_path) }}" target="_blank" class="btn btn-sm btn-outline-cv w-100">Lihat Bukti Pembayaran</a>
            @else
                <p class="small text-muted mb-0">Belum ada bukti pembayaran diunggah.</p>
            @endif
        </div>
    </div>
</div>
<p class="mt-3 mb-0"><a href="{{ route('admin.orders.index') }}" class="small">&larr; Kembali ke daftar pesanan</a></p>
@endsection
