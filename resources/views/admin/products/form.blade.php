@extends('layouts.admin')
@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('heading', $product->exists ? 'Ubah Produk' : 'Tambah Produk')

@section('content')
@php $editing = $product->exists; @endphp
<div class="admin-table p-3" style="max-width:820px">
    <form action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label" for="name">Nama Produk <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="category_id">Kategori <span class="text-danger">*</span></label>
                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" {{ (string) old('category_id', $product->category_id) === (string) $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="price">Harga (Rp) <span class="text-danger">*</span></label>
                <input type="number" id="price" name="price" min="0" step="1000" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', (int) $product->price) }}" required>
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="stock">Stok <span class="text-danger">*</span></label>
                <input type="number" id="stock" name="stock" min="0" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}" required>
                @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="specification">Spesifikasi</label>
                <textarea id="specification" name="specification" rows="4" class="form-control" placeholder="Tulis satu baris per spesifikasi, contoh: Prosesor: Intel Core i7">{{ old('specification', $product->specification) }}</textarea>
                <small class="text-muted">Format: Label: Nilai, satu baris per spesifikasi.</small>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $product->exists ? $product->is_active : true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Produk aktif (tampil di katalog)</label>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-cv">{{ $editing ? 'Simpan Perubahan' : 'Simpan Produk' }}</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
