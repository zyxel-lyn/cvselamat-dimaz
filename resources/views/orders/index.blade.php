@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item active">Pesanan Saya</li>
        </ol>
    </nav>

    <h1 class="section-title h3 mb-1">Pesanan Saya</h1>
    <p class="text-muted">Pantau status transaksi dan riwayat pembelian perangkat Anda.</p>

    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('orders.index') }}" class="btn btn-sm {{ request('status') ? 'btn-outline-cv' : 'btn-cv' }}">
            Semua ({{ $totalAll }})
        </a>
        @foreach (\App\Models\Order::STATUSES as $key => $label)
            <a href="{{ route('orders.index', ['status' => $key]) }}"
               class="btn btn-sm {{ request('status') === $key ? 'btn-cv' : 'btn-outline-cv' }}">
                {{ $label }} ({{ (int) ($counts[$key] ?? 0) }})
            </a>
        @endforeach
    </div>

    @forelse ($orders as $order)
        <div class="side-card p-3 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-2 mb-2 border-bottom">
                <div>
                    <span class="fw-bold text-dark">#{{ $order->order_number }}</span>
                    <span class="small text-muted">&middot; {{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                </div>
                
                <span class="badge {{ \App\Support\StatusBadge::order($order->status) }}">{{ $order->statusLabel() }}</span>
            </div>

            <div class="row g-2 align-items-center">
                <div class="col-md-8">
                    @foreach ($order->details as $detail)
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-dark">{{ $detail->product_name }} <span class="text-muted">&times;{{ $detail->quantity }}</span></span>
                            <span class="text-muted">{{ \App\Support\Format::rupiah($detail->subtotal) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="small text-muted">Total Pembayaran</div>
                    <div class="price fw-bold">{{ \App\Support\Format::rupiah($order->total) }}</div>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-cv mt-2">Lihat Detail</a>
                </div>
            </div>
        </div>
    @empty
        <div class="side-card p-5 text-center">
            <h5 class="text-dark">Belum ada pesanan</h5>
            <p class="text-muted">Anda belum pernah melakukan pemesanan.</p>
            <a href="{{ route('products.index') }}" class="btn btn-cv">Mulai Belanja</a>
        </div>
    @endforelse

    <div class="d-flex justify-content-center">{{ $orders->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
