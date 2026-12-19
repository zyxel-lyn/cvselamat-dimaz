@extends('layouts.app')
@section('title', $kategoriAktif ? $kategoriAktif->name : 'Katalog Produk')

@php
    $adaFilter = request()->filled('cari') || request()->filled('kategori');
    $jmlTotal = $products->total();
@endphp

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            @if ($kategoriAktif)
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $kategoriAktif->name }}</li>
            @else
                <li class="breadcrumb-item active" aria-current="page">Produk</li>
            @endif
        </ol>
    </nav>

    <div class="kat-kepala">
        <div>
            <h1 class="kat-judul">{{ $kategoriAktif ? $kategoriAktif->name : 'Semua Produk' }}</h1>
            <p class="kat-hitung">
                @if (request()->filled('cari'))
                    {{ $jmlTotal }} produk ditemukan untuk &ldquo;{{ request('cari') }}&rdquo;
                @else
                    {{ $jmlTotal }} produk tersedia
                @endif
            </p>
        </div>
        @if ($adaFilter)
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-cv">Hapus filter</a>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-lg-3">
            <aside class="kat-sisi">
                <form action="{{ route('products.index') }}" method="GET" class="kat-cari">
                    <label for="cariKatalog" class="form-label small fw-semibold mb-1">Cari produk</label>
                    <div class="d-flex gap-2">
                        <input class="form-control" type="search" id="cariKatalog" name="cari"
                               placeholder="Nama produk..." value="{{ request('cari') }}">
                        <button class="btn btn-cv" type="submit">Cari</button>
                    </div>
                    @if (request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                </form>

                <h2 class="kat-sub">Kategori</h2>
                <div class="list-group list-group-flush kat-daftar">
                    <a href="{{ route('products.index', array_filter(['cari' => request('cari')])) }}"
                       class="list-group-item list-group-item-action {{ request('kategori') ? '' : 'active' }}"
                       @if(!request('kategori')) aria-current="page" @endif>
                        Semua Kategori
                    </a>
                    @foreach ($navCategories as $cat)
                        <a href="{{ route('products.index', array_filter(['kategori' => $cat->slug, 'cari' => request('cari')])) }}"
                           class="list-group-item list-group-item-action {{ request('kategori') === $cat->slug ? 'active' : '' }}"
                           @if(request('kategori') === $cat->slug) aria-current="page" @endif>
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </aside>
        </div>

        <div class="col-lg-9">
            <div class="row">
                @forelse ($products as $product)
                    @include('partials.product-card', ['product' => $product, 'sembunyikanMobile' => false])
                @empty
                    <div class="col-12">
                        <div class="kat-kosong">
                            <h2 class="h5 mb-2">Produk tidak ditemukan</h2>
                            @if (request()->filled('cari'))
                                <p class="mb-3">Tidak ada produk yang cocok dengan &ldquo;{{ request('cari') }}&rdquo;.</p>
                            @else
                                <p class="mb-3">Belum ada produk pada kategori ini.</p>
                            @endif
                            <a href="{{ route('products.index') }}" class="btn btn-cv">Lihat semua produk</a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($products->hasPages())
                <div class="d-flex flex-column align-items-center gap-2 mt-4">
                    <p class="small text-muted mb-0">
                        Menampilkan {{ $products->firstItem() }}&ndash;{{ $products->lastItem() }}
                        dari {{ $jmlTotal }} produk
                    </p>
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
