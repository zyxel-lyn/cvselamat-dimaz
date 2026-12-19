@extends('layouts.admin')
@section('title', 'Manajemen Kategori')
@section('heading', 'Manajemen Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
    <p class="text-muted small mb-0">Kelola kategori untuk mengelompokkan produk berdasarkan jenisnya.</p>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-cv btn-sm">+ Tambah Kategori</a>
</div>

<div class="admin-table">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>Nama Kategori</th><th>Deskripsi</th><th class="text-center">Jumlah Produk</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($categories as $c)
                    <tr>
                        <td class="text-dark">{{ $c->name }}</td>
                        <td class="small text-muted">{{ $c->description }}</td>
                        <td class="text-center">{{ $c->products_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-outline-cv">Ubah</a>
                            <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted small py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
@endsection
