@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<div class="container">
    <div class="hero p-4 p-md-5 mb-5">
        <div class="row align-items-center g-4">
            <div class="col-md-7">
                                <h1 class="fw-bold">Temukan Teknologi Terbaik untuk Kebutuhan Anda</h1>
                <p class="mb-4">Laptop, PC desktop, monitor, komponen, printer, dan perangkat jaringan
                bergaransi resmi untuk kebutuhan kerja, belajar, dan bisnis Anda.</p>
                <a href="{{ route('products.index') }}" class="btn btn-light me-2">Belanja Sekarang</a>
                <a href="{{ route('products.index') }}" class="btn btn-outline-light">Lihat Kategori</a>
            </div>
            <div class="col-md-5 text-center">
                {{-- Ilustrasi monitor bergaris: terbaca sebagai perangkat, bukan blok kosong. --}}
                <svg width="280" height="230" viewBox="0 0 280 230" role="img"
                     aria-label="Ilustrasi monitor komputer" xmlns="http://www.w3.org/2000/svg"
                     style="max-width:100%;height:auto">
                    <rect x="14" y="10" width="252" height="162" rx="14" ry="14"
                          fill="rgba(255,255,255,.14)" stroke="rgba(255,255,255,.9)" stroke-width="4"/>
                    <rect x="30" y="26" width="220" height="130" rx="6" ry="6"
                          fill="rgba(13,32,64,.35)" stroke="rgba(255,255,255,.55)" stroke-width="2"/>
                    <rect x="48" y="46" width="90" height="10" rx="5" fill="rgba(255,255,255,.9)"/>
                    <rect x="48" y="66" width="150" height="8" rx="4" fill="rgba(255,255,255,.6)"/>
                    <rect x="48" y="82" width="120" height="8" rx="4" fill="rgba(255,255,255,.6)"/>
                    <rect x="48" y="108" width="58" height="26" rx="6" fill="rgba(255,255,255,.95)"/>
                    <rect x="126" y="182" width="28" height="26" fill="rgba(255,255,255,.5)"/>
                    <rect x="88" y="206" width="104" height="10" rx="5" fill="rgba(255,255,255,.75)"/>
                    
                </svg>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title h4 mb-0">Kategori Produk</h2>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-cv">Lihat Semua</a>
    </div>
    <div class="row g-3 mb-5">
        @foreach ($navCategories as $cat)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('products.index', ['kategori' => $cat->slug]) }}" class="text-decoration-none">
                    <div class="product-card p-3 h-100">
                        <h6 class="text-dark mb-1">{{ $cat->name }}</h6>
                        <p class="small text-muted mb-0">{{ $cat->description }}</p>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title h4 mb-0">Produk Unggulan</h2>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-cv">Lihat Semua Produk</a>
    </div>
    <div class="row mb-5">
        @foreach ($featured as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>

    <div class="row g-3 mb-5">
        <div class="col-md-4"><div class="product-card p-3 h-100"><h6 class="text-dark">Garansi Resmi</h6><p class="small text-muted mb-0">Produk bergaransi distributor resmi.</p></div></div>
        <div class="col-md-4"><div class="product-card p-3 h-100"><h6 class="text-dark">Pengiriman Aman</h6><p class="small text-muted mb-0">Pengiriman untuk {{ $storeSettings->city }} dan sekitarnya.</p></div></div>
        <div class="col-md-4"><div class="product-card p-3 h-100"><h6 class="text-dark">Konsultasi & Rakit PC</h6><p class="small text-muted mb-0">Bantu pilih spesifikasi sesuai anggaran Anda.</p></div></div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title h4 mb-0">Produk Terbaru</h2>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-cv">Lihat Katalog</a>
    </div>
    <div class="row">
        @foreach ($latest as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
</div>
@endsection
