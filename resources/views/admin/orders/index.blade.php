@extends('layouts.admin')
@section('title', 'Manajemen Pesanan')
@section('heading', 'Manajemen Pesanan')

@section('content')
<p class="text-muted small">Kelola pesanan pelanggan, periksa detail pengiriman, dan perbarui status pesanan.</p>

<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm {{ request('status') ? 'btn-outline-cv' : 'btn-cv' }}">Semua ({{ $totalAll }})</a>
    @foreach (\App\Models\Order::STATUSES as $key => $label)
        <a href="{{ route('admin.orders.index', ['status' => $key]) }}" class="btn btn-sm {{ request('status') === $key ? 'btn-cv' : 'btn-outline-cv' }}">{{ $label }} ({{ (int) ($counts[$key] ?? 0) }})</a>
    @endforeach
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5">
        <input type="search" aria-label="Cari data" name="cari" value="{{ request('cari') }}" class="form-control form-control-sm" placeholder="Cari nomor pesanan atau nama pelanggan...">
    </div>
    <div class="col-md-3">
        <select name="status" aria-label="Filter status" class="form-select form-select-sm">
            <option value="">Semua Status Pesanan</option>
            @foreach (\App\Models\Order::STATUSES as $key => $label)
                <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-cv btn-sm w-100">Filter</button></div>
</form>

<div class="admin-table">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>No. Pesanan</th><th>Pelanggan</th><th>Tanggal</th><th class="text-end">Total</th><th>Pembayaran</th><th>Status Pesanan</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($orders as $o)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $o) }}">#{{ $o->order_number }}</a></td>
                        <td>{{ $o->shipping_name }}</td>
                        <td class="small text-muted">{{ $o->created_at->translatedFormat('d M Y') }}</td>
                        <td class="text-end">{{ \App\Support\Format::rupiah($o->total) }}</td>
                        <td>
                            @php $paid = $o->payment?->status === 'berhasil'; @endphp
                            <span class="badge {{ $paid ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">{{ $paid ? 'Lunas' : 'Belum Dibayar' }}</span>
                        </td>
                        <td><span class="badge {{ \App\Support\StatusBadge::order($o->status) }}">{{ $o->statusLabel() }}</span></td>
                        <td class="text-end"><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-outline-cv">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted small py-4">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection
