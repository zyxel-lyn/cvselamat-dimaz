@extends('layouts.admin')
@section('title', 'Manajemen Transaksi')
@section('heading', 'Manajemen Transaksi')

@section('content')
<p class="text-muted small">Pantau pembayaran masuk, verifikasi transfer, dan tinjau riwayat transaksi.</p>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="metric"><div class="label">Total Transaksi</div><div class="value">{{ $counts['all'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="metric"><div class="label">Pembayaran Berhasil</div><div class="value">{{ $counts['berhasil'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="metric"><div class="label">Menunggu Konfirmasi</div><div class="value">{{ $counts['menunggu_konfirmasi'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="metric"><div class="label">Pembayaran Gagal</div><div class="value">{{ $counts['gagal'] }}</div></div></div>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-3">
        <select name="status" aria-label="Filter status" class="form-select form-select-sm">
            <option value="">Semua Status</option>
            @foreach (\App\Models\Payment::STATUSES as $key => $label)
                <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="metode" aria-label="Filter metode pembayaran" class="form-select form-select-sm">
            <option value="">Semua Metode</option>
            @foreach (\App\Http\Controllers\CheckoutController::PAYMENT_METHODS as $key => $label)
                <option value="{{ $key }}" {{ request('metode') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-cv btn-sm w-100">Filter</button></div>
</form>

<div class="admin-table">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>ID</th><th>No. Pesanan</th><th>Pelanggan</th><th>Tanggal</th><th>Metode</th><th class="text-end">Jumlah</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($payments as $p)
                    <tr>
                        <td>TRX-{{ str_pad((string) $p->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td><a href="{{ route('admin.orders.show', $p->order) }}">#{{ $p->order?->order_number }}</a></td>
                        <td>{{ $p->order?->shipping_name }}</td>
                        <td class="small text-muted">{{ $p->created_at->translatedFormat('d M Y') }}</td>
                        <td class="small">{{ \App\Http\Controllers\CheckoutController::PAYMENT_METHODS[$p->method] ?? $p->method }}</td>
                        <td class="text-end">{{ \App\Support\Format::rupiah($p->amount) }}</td>
                        <td>
                            
                            <span class="badge {{ \App\Support\StatusBadge::payment($p->status) }}">{{ $p->statusLabel() }}</span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.orders.show', $p->order) }}" class="btn btn-sm btn-outline-cv">Detail</a>
                            @if ($p->proof_path)
                                <a href="{{ asset('storage/'.$p->proof_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Bukti</a>
                            @endif
                            @if ($p->status === 'menunggu_konfirmasi')
                                <form action="{{ route('admin.transactions.verify', $p) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-cv">Verifikasi</button>
                                </form>
                                <form action="{{ route('admin.transactions.reject', $p) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-danger">Tolak</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted small py-4">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-3">{{ $payments->links('pagination::bootstrap-5') }}</div>
@endsection
