@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
@php
    $fmt = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    $labels = $monthly->keys()->map(fn ($m) => \Illuminate\Support\Carbon::createFromFormat('Y-m', $m)->translatedFormat('M'))->values();
    $values = $monthly->values();
    $maxVal = max(1, (float) ($values->max() ?? 0));
@endphp

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="metric primary">
            <div class="label">Total Pendapatan</div>
            <div class="value">{{ $fmt($totalRevenue) }}</div>
            <div class="small text-muted">Dari pesanan selesai &amp; diproses</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="metric">
            <div class="label">Total Pesanan</div>
            <div class="value">{{ number_format($totalOrders, 0, ',', '.') }}</div>
            <div class="small text-muted">{{ (int) ($ordersByStatus['menunggu_pembayaran'] ?? 0) }} menunggu pembayaran</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="metric">
            <div class="label">Total Produk</div>
            <div class="value">{{ number_format($totalProducts, 0, ',', '.') }}</div>
            <div class="small text-muted">Produk terdaftar</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="metric">
            <div class="label">Total Pelanggan</div>
            <div class="value">{{ number_format($totalCustomers, 0, ',', '.') }}</div>
            <div class="small text-muted">Akun terdaftar</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="admin-table p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold text-dark mb-0">Performa Penjualan</h2>
                <span class="small text-muted">6 bulan terakhir</span>
            </div>
            @if ($values->isEmpty())
                <p class="text-muted small mb-0">Belum ada data penjualan pada periode ini.</p>
            @else
                <div class="dash-chart-skala small text-muted">Skala: 0 &ndash; {{ number_format($maxVal / 1000000, 0, ',', '.') }} juta</div>
                <div class="d-flex align-items-end gap-3 dash-chart" style="height:200px">
                    @foreach ($values as $i => $v)
                        @php $h = max(6, round(((float) $v / $maxVal) * 140)); @endphp
                        <div class="flex-fill d-flex flex-column justify-content-end text-center" style="height:100%">
                            <div class="small text-muted mb-1">{{ number_format($v / 1000000, 0, ',', '.') }} jt</div>
                            <div title="{{ $fmt($v) }}" style="height:{{ $h }}px;background:{{ $i === $values->count()-1 ? '#2563eb' : '#bfd3f7' }};border-radius:.3rem .3rem 0 0"></div>
                            <div class="small text-muted mt-1">{{ $labels[$i] ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-table p-3 h-100">
            <h2 class="h6 fw-bold text-dark mb-3">Status Pesanan</h2>
            @php $totalStatus = max(1, $ordersByStatus->sum()); @endphp
            @foreach (\App\Models\Order::STATUSES as $key => $label)
                @php $count = (int) ($ordersByStatus[$key] ?? 0); $pct = (int) round($count / $totalStatus * 100); @endphp
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">{{ $label }}</span>
                    <span class="fw-semibold">{{ $count }}</span>
                </div>
                <div class="progress mb-2 dash-status-bar" style="height:6px">
                    @if ($count > 0)
                        <div class="progress-bar" style="width:{{ $pct }}%;background:#2563eb"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="admin-table">
            <div class="d-flex justify-content-between align-items-center p-3 pb-2">
                <h2 class="h6 fw-bold text-dark mb-0">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="small">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>No. Pesanan</th><th>Pelanggan</th><th class="text-end">Total</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $o)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $o) }}">#{{ $o->order_number }}</a></td>
                                <td>{{ $o->shipping_name }}</td>
                                <td class="text-end">{{ $fmt($o->total) }}</td>
                                <td><span class="badge {{ \App\Support\StatusBadge::order($o->status) }}">{{ $o->statusLabel() }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted small py-3">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="admin-table p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold text-dark mb-0">Produk Terlaris</h2>
                <a href="{{ route('admin.reports.index') }}" class="small">Lihat laporan</a>
            </div>
            @php $maxTerjual = max(1, (int) ($topProducts->max('terjual') ?? 0)); @endphp
            @forelse ($topProducts as $p)
                <div class="dash-terlaris">
                    <div class="dash-terlaris-baris">
                        <span class="dash-terlaris-nama">{{ $p->product_name }}</span>
                        <span class="dash-terlaris-unit">{{ $p->terjual }} unit</span>
                    </div>
                    <div class="dash-terlaris-track">
                        <div class="dash-terlaris-isi"
                             style="width:{{ max(4, round((int) $p->terjual / $maxTerjual * 100)) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada penjualan produk.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
