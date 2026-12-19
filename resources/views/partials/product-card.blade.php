@props(['product', 'sembunyikanMobile' => false])
<div @class(['col-6 col-md-4 col-lg-3 mb-4', 'd-none d-md-block' => $sembunyikanMobile])>
    <div class="product-card">
        <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
            <div class="product-thumb">
                @if ($product->image)
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="product-img"
                         width="400" height="300" loading="lazy" decoding="async">
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16"><path d="M0 4s0-2 2-2h12s2 0 2 2v6s0 2-2 2h-4c0 .666-.666 1-1 1h-2c-.666 0-1-.334-1-1H2s-2 0-2-2V4z"/></svg>
                @endif
            </div>
            <div class="p-3">
                <span class="cat-chip">{{ $product->category->name }}</span>
                <h6 class="mt-2 mb-1 text-dark">{{ $product->name }}</h6>
                <p class="price mb-2">{{ \App\Support\Format::rupiah($product->price) }}</p>
                @if ($product->stock > 0)
                    <span class="in-stock">Stok {{ $product->stock }}</span>
                @else
                    <span class="out-of-stock">Stok Habis</span>
                @endif
            </div>
        </a>
    </div>
</div>
