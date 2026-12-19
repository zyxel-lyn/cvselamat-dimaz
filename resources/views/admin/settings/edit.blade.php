@extends('layouts.admin')
@section('title', 'Pengaturan Toko')
@section('heading', 'Pengaturan Toko')

@section('content')
<div class="admin-table p-3" style="max-width:900px">
    <form action="{{ route('admin.settings.update') }}" method="POST" novalidate>
        @csrf @method('PUT')

        <h2 class="h6 fw-bold text-dark mb-2">Informasi Toko</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label" for="store_name">Nama Toko <span class="text-danger">*</span></label>
                <input type="text" id="store_name" name="store_name" class="form-control @error('store_name') is-invalid @enderror" value="{{ old('store_name', $setting->store_name) }}" required>
                @error('store_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="tagline">Slogan</label>
                <input type="text" id="tagline" name="tagline" class="form-control" value="{{ old('tagline', $setting->tagline) }}">
            </div>
            <div class="col-12">
                <label class="form-label" for="description">Deskripsi Toko</label>
                <textarea id="description" name="description" rows="2" class="form-control">{{ old('description', $setting->description) }}</textarea>
            </div>
        </div>

        <h2 class="h6 fw-bold text-dark mb-2">Kontak</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $setting->email) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="phone">Telepon</label>
                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $setting->phone) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="whatsapp">WhatsApp</label>
                <input type="text" id="whatsapp" name="whatsapp" class="form-control" value="{{ old('whatsapp', $setting->whatsapp) }}">
            </div>
        </div>

        <h2 class="h6 fw-bold text-dark mb-2">Alamat Toko</h2>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <label class="form-label" for="address">Alamat Lengkap</label>
                <input type="text" id="address" name="address" class="form-control" value="{{ old('address', $setting->address) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="city">Kota</label>
                <input type="text" id="city" name="city" class="form-control" value="{{ old('city', $setting->city) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="province">Provinsi</label>
                <input type="text" id="province" name="province" class="form-control" value="{{ old('province', $setting->province) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="postal_code">Kode Pos</label>
                <input type="text" id="postal_code" name="postal_code" class="form-control" value="{{ old('postal_code', $setting->postal_code) }}">
            </div>
        </div>

        <h2 class="h6 fw-bold text-dark mb-2">Jam Operasional</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label" for="open_time">Jam Buka</label>
                <input type="text" id="open_time" name="open_time" class="form-control" value="{{ old('open_time', $setting->open_time) }}" placeholder="09:00">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="close_time">Jam Tutup</label>
                <input type="text" id="close_time" name="close_time" class="form-control" value="{{ old('close_time', $setting->close_time) }}" placeholder="18:00">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_open" name="is_open" value="1" {{ old('is_open', $setting->is_open) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_open">Toko menerima pesanan</label>
                </div>
            </div>
        </div>

        <button class="btn btn-cv">Simpan Perubahan</button>
    </form>
</div>
@endsection
