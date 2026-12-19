@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item active">Profil Saya</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-3">
            <div class="side-card p-3">
                <div class="text-center mb-3">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold"
                         style="width:64px;height:64px">
                        {{ strtoupper(mb_substr($user->name, 0, 2)) }}
                    </div>
                    <div class="fw-semibold text-dark mt-2">{{ $user->name }}</div>
                    <div class="small text-muted">{{ $user->email }}</div>
                </div>
                <div class="list-group list-group-flush small">
                    <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action active">Profil Saya</a>
                    <a href="{{ route('orders.index') }}" class="list-group-item list-group-item-action">Pesanan Saya</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="list-group-item list-group-item-action text-danger w-100 text-start border-0 bg-transparent">Keluar</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="side-card p-3 mb-3">
                <h6 class="fw-bold text-dark mb-3">Informasi Pribadi</h6>
                <form action="{{ route('profile.update') }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Alamat Email</label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">Nomor Telepon / WhatsApp</label>
                            <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="address">Alamat Pengiriman Utama</label>
                            <textarea id="address" name="address" rows="2" class="form-control">{{ old('address', $user->address) }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-cv mt-3">Simpan Perubahan</button>
                </form>
            </div>

            <div class="side-card p-3">
                <h6 class="fw-bold text-dark mb-3">Keamanan & Ubah Password</h6>
                <form action="{{ route('profile.password') }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="current_password">Password Saat Ini</label>
                            <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="Masukkan password saat ini" required>
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password">Password Baru</label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" required>
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">Gunakan kombinasi huruf dan angka untuk keamanan optimal.</small>
                    <button type="submit" class="btn btn-outline-cv mt-3">Ubah Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
