@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item active">Kontak</li>
        </ol>
    </nav>

    <h1 class="section-title h3 mb-1">Hubungi {{ $store->store_name }}</h1>
    <p class="text-muted">Silakan hubungi kami untuk konsultasi produk, penawaran, atau pertanyaan seputar pesanan Anda.</p>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="side-card p-3 mb-3">
                <h6 class="fw-bold text-dark mb-3">Informasi Kontak</h6>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2"><span class="text-muted d-block">Alamat Toko</span>{{ $store->address }}, {{ $store->city }} {{ $store->postal_code }}</li>
                    <li class="mb-2"><span class="text-muted d-block">Telepon</span>{{ $store->phone }}</li>
                    <li class="mb-2"><span class="text-muted d-block">WhatsApp</span>{{ $store->whatsapp }}</li>
                    <li class="mb-2"><span class="text-muted d-block">Email</span>{{ $store->email }}</li>
                    <li><span class="text-muted d-block">Jam Operasional</span>Senin &ndash; Sabtu, {{ $store->open_time }} &ndash; {{ $store->close_time }} WIB</li>
                </ul>
            </div>
            <div class="side-card p-3">
                <h6 class="fw-bold text-dark mb-2">Lokasi Gerai</h6>
                <div class="d-flex align-items-center justify-content-center bg-light rounded" style="height:180px">
                    <span class="small text-muted text-center px-3">{{ $store->address }}, {{ $store->city }} {{ $store->postal_code }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="side-card p-3">
                <h6 class="fw-bold text-dark mb-3">Kirim Pesan kepada Kami</h6>
                <form action="{{ route('contact.send') }}" method="POST" novalidate>
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="Masukkan nama Anda" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Alamat Email</label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="nama@domain.com" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="subject">Subjek Pesan</label>
                            <input type="text" id="subject" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}" placeholder="Contoh: Konsultasi pembelian laptop" required>
                            @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="message">Pesan Anda</label>
                            <textarea id="message" name="message" rows="5" class="form-control @error('message') is-invalid @enderror" placeholder="Tuliskan pertanyaan atau kebutuhan Anda..." required>{{ old('message') }}</textarea>
                            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-cv mt-3">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
