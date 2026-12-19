@extends('layouts.app')
@section('title', 'Pemesanan')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Keranjang</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pemesanan</li>
        </ol>
    </nav>

    {{-- Indikator langkah: memberi tahu posisi pengguna dalam alur pembelian. --}}
    <ol class="co-langkah" aria-label="Tahapan pemesanan">
        <li class="co-langkah-item selesai"><span class="co-langkah-angka">1</span> Keranjang</li>
        <li class="co-langkah-item aktif" aria-current="step"><span class="co-langkah-angka">2</span> Data &amp; Pembayaran</li>
        <li class="co-langkah-item"><span class="co-langkah-angka">3</span> Selesai</li>
    </ol>

    <h1 class="section-title h3 mb-1">Pemesanan</h1>
    <p class="text-muted">Lengkapi informasi penerima, alamat pengiriman, serta metode pengiriman dan pembayaran.</p>

    <form action="{{ route('checkout.store') }}" method="POST" novalidate>
        @csrf
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="side-card p-3 mb-3">
                    <h6 class="fw-bold text-dark mb-3">Informasi Penerima</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="shipping_name">Nama Lengkap Penerima <span class="text-danger">*</span></label>
                            <input type="text" id="shipping_name" name="shipping_name" class="form-control @error('shipping_name') is-invalid @enderror"
                                   value="{{ old('shipping_name', $user->name) }}" required>
                            @error('shipping_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="shipping_phone">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" id="shipping_phone" name="shipping_phone" class="form-control @error('shipping_phone') is-invalid @enderror"
                                   value="{{ old('shipping_phone', $user->phone) }}" required>
                            @error('shipping_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="shipping_address">Alamat Pengiriman <span class="text-danger">*</span></label>
                            <textarea id="shipping_address" name="shipping_address" rows="2" class="form-control @error('shipping_address') is-invalid @enderror" required>{{ old('shipping_address', $user->address) }}</textarea>
                            @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="shipping_city">Kota / Kabupaten <span class="text-danger">*</span></label>
                            <input type="text" id="shipping_city" name="shipping_city" class="form-control @error('shipping_city') is-invalid @enderror"
                                   value="{{ old('shipping_city', $storeSettings->city) }}" required>
                            @error('shipping_city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="shipping_postal_code">Kode Pos <span class="text-danger">*</span></label>
                            <input type="text" id="shipping_postal_code" name="shipping_postal_code" class="form-control @error('shipping_postal_code') is-invalid @enderror"
                                   value="{{ old('shipping_postal_code', $storeSettings->postal_code) }}" required>
                            @error('shipping_postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="shipping_note">Catatan Pengiriman (Opsional)</label>
                            <input type="text" id="shipping_note" name="shipping_note" class="form-control" value="{{ old('shipping_note') }}"
                                   placeholder="Contoh: titipkan ke resepsionis">
                        </div>
                    </div>
                </div>

                <div class="side-card p-3 mb-3">
                    <h6 class="fw-bold text-dark mb-3">Metode Pengiriman <span class="text-danger">*</span></h6>
                    <div class="co-pilihan">
                        @foreach ($shipping as $key => $opt)
                            <div class="co-opsi">
                                <input class="co-opsi-input" type="radio" name="shipping_method" id="ship_{{ $key }}" value="{{ $key }}"
                                       data-cost="{{ $opt['cost'] }}" {{ old('shipping_method', 'reguler') === $key ? 'checked' : '' }}>
                                <label class="co-opsi-label" for="ship_{{ $key }}">
                                    <span class="co-opsi-nama">{{ $opt['label'] }}</span>
                                    <span class="co-opsi-biaya">{{ $opt['cost'] > 0 ? \App\Support\Format::rupiah($opt['cost']) : 'Gratis' }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('shipping_method')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="side-card p-3">
                    <h6 class="fw-bold text-dark mb-3">Metode Pembayaran <span class="text-danger">*</span></h6>
                    <div class="co-pilihan">
                        @foreach ($paymentMethods as $key => $label)
                            <div class="co-opsi">
                                <input class="co-opsi-input" type="radio" name="payment_method" id="pay_{{ $key }}" value="{{ $key }}"
                                       {{ old('payment_method', 'transfer_bank') === $key ? 'checked' : '' }}>
                                <label class="co-opsi-label" for="pay_{{ $key }}">
                                    <span class="co-opsi-nama">{{ $label }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('payment_method')<div class="text-danger small">{{ $message }}</div>@enderror
                    <p class="small text-muted mb-0 mt-2">Untuk transfer bank, bukti pembayaran dapat diunggah setelah pesanan dibuat.</p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="side-card p-3">
                    <h6 class="fw-bold text-dark mb-3">Ringkasan Pesanan</h6>
                    @foreach ($items as $item)
                        <div class="co-ringkas-nama">
                            <span>{{ $item->product->name }} <span class="text-dark">&times;{{ $item->quantity }}</span></span>
                            <span>{{ \App\Support\Format::rupiah((float) $item->product->price * $item->quantity) }}</span>
                        </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Subtotal Produk</span>
                        <span id="sum-subtotal" data-value="{{ $subtotal }}">{{ \App\Support\Format::rupiah($subtotal) }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Biaya Pengiriman</span>
                        <span id="sum-shipping">{{ \App\Support\Format::rupiah(25000) }}</span>
                    </div>
                    <hr>
                    {{-- Pilihan pengguna diringkas di sini supaya tidak perlu menggulir balik. --}}
                    <div class="co-ringkas-metode">
                        <div><span>Pengiriman</span><span id="sum-metode-kirim">Reguler (kurir)</span></div>
                        <div><span>Pembayaran</span><span id="sum-metode-bayar">Transfer Bank</span></div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-bold">Total Pembayaran</span>
                        <span class="price h5 mb-0" id="sum-total">{{ \App\Support\Format::rupiah($subtotal + 25000) }}</span>
                    </div>
                    <button type="submit" class="btn btn-cv w-100">Buat Pesanan</button>
                    <a href="{{ route('cart.index') }}" class="btn btn-link w-100 mt-1">Kembali ke Keranjang</a>
                </div>
            </div>
        </div>
    </form>
</div>
@push('scripts')
<script>
(function () {
    const subtotal = Number(document.getElementById('sum-subtotal').dataset.value);
    const fmt = (n) => 'Rp ' + n.toLocaleString('id-ID');
    function refresh() {
        const el = document.querySelector('input[name="shipping_method"]:checked');
        const cost = el ? Number(el.dataset.cost) : 0;
        document.getElementById('sum-shipping').textContent = cost > 0 ? fmt(cost) : 'Gratis';
        document.getElementById('sum-total').textContent = fmt(subtotal + cost);

        // Ringkas pilihan aktif agar terlihat tanpa menggulir balik.
        const lblKirim = el ? document.querySelector('label[for="' + el.id + '"] .co-opsi-nama') : null;
        const pay = document.querySelector('input[name="payment_method"]:checked');
        const lblBayar = pay ? document.querySelector('label[for="' + pay.id + '"] .co-opsi-nama') : null;
        if (lblKirim) document.getElementById('sum-metode-kirim').textContent = lblKirim.textContent.trim();
        if (lblBayar) document.getElementById('sum-metode-bayar').textContent = lblBayar.textContent.trim();
    }
    document.querySelectorAll('input[name="shipping_method"], input[name="payment_method"]')
        .forEach(r => r.addEventListener('change', refresh));
    refresh();
})();
</script>
@endpush
@endsection
