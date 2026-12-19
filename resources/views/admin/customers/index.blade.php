@extends('layouts.admin')
@section('title', 'Manajemen Pelanggan')
@section('heading', 'Manajemen Pelanggan')

@section('content')
<p class="text-muted small">Lihat dan kelola data pelanggan yang terdaftar pada website.</p>

<div class="row g-3 mb-3">
    <div class="col-4"><div class="metric"><div class="label">Total Pelanggan</div><div class="value">{{ $stats['total'] }}</div></div></div>
    <div class="col-4"><div class="metric"><div class="label">Pelanggan Aktif</div><div class="value">{{ $stats['aktif'] }}</div></div></div>
    <div class="col-4"><div class="metric"><div class="label">Pelanggan Nonaktif</div><div class="value">{{ $stats['nonaktif'] }}</div></div></div>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input type="search" aria-label="Cari data" name="cari" value="{{ request('cari') }}" class="form-control form-control-sm" placeholder="Cari nama, email, atau telepon..."></div>
    <div class="col-md-2"><button class="btn btn-outline-cv btn-sm w-100">Cari</button></div>
</form>

<div class="admin-table">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>Pelanggan</th><th>Telepon</th><th>Tgl Daftar</th><th class="text-center">Total Pesanan</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($customers as $c)
                    <tr>
                        <td>
                            <div class="text-dark">{{ $c->name }}</div>
                            <div class="small text-muted">{{ $c->email }}</div>
                        </td>
                        <td class="small">{{ $c->phone ?? '-' }}</td>
                        <td class="small text-muted">{{ $c->created_at->translatedFormat('d M Y') }}</td>
                        <td class="text-center">{{ $c->orders_count }}</td>
                        <td>
                            @if ($c->is_active)
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <form action="{{ route('admin.customers.toggle', $c) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm {{ $c->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                    {{ $c->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted small py-4">Belum ada pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-3">{{ $customers->links('pagination::bootstrap-5') }}</div>
@endsection
