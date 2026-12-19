@extends('layouts.admin')
@section('title', 'Manajemen Produk')
@section('heading', 'Manajemen Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
    <p class="text-muted small mb-0">Kelola data produk: nama, kategori, harga, stok, dan status.</p>
    <a href="{{ route('admin.products.create') }}" class="btn btn-cv btn-sm">+ Tambah Produk</a>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4">
        <input type="search" aria-label="Cari data" name="cari" value="{{ request('cari') }}" class="form-control form-control-sm" placeholder="Cari nama produk...">
    </div>
    <div class="col-md-3">
        <select name="kategori" aria-label="Filter kategori" class="form-select form-select-sm">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" {{ request('kategori') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="status" aria-label="Filter status" class="form-select form-select-sm">
            <option value="">Semua Status</option>
            <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>
    <div class="col-md-2 d-flex gap-2">
        <button class="btn btn-outline-cv btn-sm w-100">Filter</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
    </div>
</form>

<div class="admin-table">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Produk</th><th>Kategori</th><th class="text-end">Harga</th>
                    <th class="text-center">Stok</th><th>Status</th><th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $p)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($p->image)
                                    <img src="{{ asset($p->image) }}" alt="Foto {{ $p->name }}" width="44" height="33"
                                     loading="lazy" decoding="async" style="object-fit:cover;border-radius:.35rem">
                                @endif
                                <span class="text-dark">{{ $p->name }}</span>
                            </div>
                        </td>
                        <td class="small text-muted">{{ $p->category->name }}</td>
                        <td class="text-end">{{ \App\Support\Format::rupiah($p->price) }}</td>
                        <td class="text-center">
                            @if ($p->stock === 0)
                                <span class="badge bg-danger-subtle text-danger">0</span>
                            @elseif ($p->stock <= 5)
                                <span class="badge bg-warning-subtle text-warning-emphasis" title="Stok menipis">{{ $p->stock }} &middot; menipis</span>
                            @else
                                {{ $p->stock }}
                            @endif
                        </td>
                        <td>
                            @if ($p->is_active)
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline-cv">Ubah</a>
                            <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted small py-4">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-3">{{ $products->links('pagination::bootstrap-5') }}</div>
@endsection
