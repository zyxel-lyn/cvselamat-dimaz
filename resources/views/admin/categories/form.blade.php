@extends('layouts.admin')
@section('title', $category->exists ? 'Ubah Kategori' : 'Tambah Kategori')
@section('heading', $category->exists ? 'Ubah Kategori' : 'Tambah Kategori')

@section('content')
@php $editing = $category->exists; @endphp
<div class="admin-table p-3" style="max-width:620px">
    <form action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label" for="name">Nama Kategori <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="description">Deskripsi</label>
            <input type="text" id="description" name="description" class="form-control" value="{{ old('description', $category->description) }}">
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-cv">{{ $editing ? 'Simpan Perubahan' : 'Simpan Kategori' }}</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
