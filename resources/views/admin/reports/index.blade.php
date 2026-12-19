@extends('layouts.admin')
@section('title', 'Laporan Penjualan')
@section('heading', 'Laporan Penjualan')

@section('content')
@php $fmt = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.'); @endphp

<form class="row g-2 align-items-end mb-3" method="GET">
    <div class="col-md-3">
        <label class="form-label small mb-1">Periode</label>
        <select name="periode" aria-label="Filter periode laporan" class="form-select form-select-sm">
            @foreach (['hari' => 'Hari Ini', 'minggu' => 'Minggu Ini', 'bulan' => 'Bulan Ini', 'tahun' => 'Tahun Ini'] as $k => $v)
                <option value="{{ $k }}" {{ request('periode', 'bulan') === $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label small mb-1">Dari</label>
        <input type="date" id="dari" name="dari" aria-label="Tanggal mulai" value="{{ request('dari') }}" class="form-control form-control-sm">
    </div>
    <div class="col-md-3">
        <label class="form-label small mb-1">Sampai</label>
        <input type="date" id="sampai" name="sampai" aria-label="Tanggal akhir" value="{{ request('sampai') }}" class="form-control form-control-sm">
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-outline-cv btn-sm w-100">Terapkan</button>
        <a href="{{ route('admin.reports.export', request()->query()) }}" class="btn btn-cv btn-sm w-100">Ekspor CSV</a>
    </div>
</form>

<p class="small text-muted">Periode laporan: <strong>{{ $start->translatedFormat('d M Y') }}</strong> &ndash; <strong>{{ $end->translatedFormat('d M Y') }}</strong></p>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="metric primary"><div class="label">Total Pendapatan</div><div class="value">{{ $fmt($totalRevenue) }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="metric"><div class="label">Jumlah Transaksi</div><div class="value">{{ $totalTransactions }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="metric"><div class="label">Produk Terjual</div><div class="value">{{ $totalItems }} unit</div></div></div>
    <div class="col-6 col-lg-3"><div class="metric"><div class="label">Rata-rata Pesanan</div><div class="value">{{ $fmt($averageOrder) }}</div></div></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="admin-table p-3 h-100">
            <h2 class="h6 fw-bold text-dark mb-3">Penjualan Harian</h2>
            @if ($daily->isEmpty())
                <p class="small text-muted mb-0">Belum ada penjualan pada periode ini.</p>
            @else
                @php $maxDaily = max(1, (float) $daily->max('omzet')); @endphp
                <div class="d-flex align-items-end gap-1" style="height:140px">
                    @foreach ($daily as $d)
                        @php $h = max(4, round(((float) $d->omzet / $maxDaily) * 120)); @endphp
                        <div class="flex-fill text-center" title="{{ $d->tanggal }}: {{ $fmt($d->omzet) }}">
                            <div style="height:{{ $h }}px;background:#2563eb;border-radius:.2rem .2rem 0 0"></div>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-between small text-muted mt-1">
                    <span>{{ \Illuminate\Support\Carbon::parse($daily->first()->tanggal)->format('d M') }}</span>
                    <span>{{ \Illuminate\Support\Carbon::parse($daily->last()->tanggal)->format('d M') }}</span>
                </div>
            @endif
        </div>
    </div>
    <div class="col-lg-5">
        <div class="admin-table p-3 h-100">
            <h2 class="h6 fw-bold text-dark mb-3">Per Metode Pembayaran</h2>
            @forelse ($byPayment as $row)
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">{{ \App\Http\Controllers\CheckoutController::PAYMENT_METHODS[$row->method] ?? $row->method }}</span>
                    <span class="fw-semibold">{{ $fmt($row->nilai) }}</span>
                </div>
            @empty
                <p class="small text-muted mb-0">Belum ada data.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="admin-table mb-3">
    <div class="p-3 pb-2"><h2 class="h6 fw-bold text-dark mb-0">Produk Terlaris</h2></div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light"><tr><th>Produk</th><th class="text-center">Terjual</th><th class="text-end">Nilai</th></tr></thead>
            <tbody>
                @forelse ($topProducts as $p)
                    <tr><td>{{ $p->product_name }}</td><td class="text-center">{{ $p->terjual }}</td><td class="text-end">{{ $fmt($p->nilai) }}</td></tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted small py-3">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="admin-table">
    <div class="p-3 pb-2"><h2 class="h6 fw-bold text-dark mb-0">Rincian Transaksi</h2></div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light"><tr><th>No. Pesanan</th><th>Pelanggan</th><th>Tanggal</th><th class="text-end">Total</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($recent as $o)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $o) }}">#{{ $o->order_number }}</a></td>
                        <td>{{ $o->shipping_name }}</td>
                        <td class="small text-muted">{{ $o->created_at->translatedFormat('d M Y') }}</td>
                        <td class="text-end">{{ $fmt($o->total) }}</td>
                        <td><span class="badge {{ \App\Support\StatusBadge::order($o->status) }}">{{ $o->statusLabel() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted small py-3">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-3">{{ $recent->links('pagination::bootstrap-5') }}</div>
@endsection
