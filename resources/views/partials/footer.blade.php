@php
    // Tandai data kontak yang masih placeholder agar jelas harus diganti pemilik
    // sebelum website dipakai publik. Deteksi dari pola: domain .test atau nomor berulang nol.
    $kontakPlaceholder = str_contains((string) $storeSettings->email, '.test')
        || str_contains(str_replace(['-', ' '], '', (string) $storeSettings->phone), '00000');
@endphp
<footer class="footer-cv mt-5 pt-4 pb-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="footer-title">{{ $storeSettings->store_name }}</h5>
                <p class="small">{{ $storeSettings->description }}</p>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="footer-title">Jelajahi</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('products.index') }}">Produk</a></li>
                    <li><a href="{{ url('/tentang-kami') }}">Tentang Kami</a></li>
                    <li><a href="{{ url('/kontak') }}">Kontak</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="footer-title">Kategori</h6>
                <ul class="list-unstyled small">
                    @foreach ($navCategories->take(5) as $cat)
                        <li><a href="{{ route('products.index', ['kategori' => $cat->slug]) }}">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="footer-title">Hubungi Kami</h6>
                <ul class="list-unstyled small">
                    <li>{{ $storeSettings->address }}, {{ $storeSettings->city }} {{ $storeSettings->postal_code }}</li>
                    <li>Telepon: {{ $storeSettings->phone }}</li>
                    <li>Email: {{ $storeSettings->email }}</li>
                    <li>Senin-Sabtu, {{ $storeSettings->open_time }}-{{ $storeSettings->close_time }} WIB</li>
                </ul>
                @if ($kontakPlaceholder)
                    <p class="catatan-placeholder">
                        [ISI DATA ASLI] Telepon dan email di atas masih contoh.
                        Ganti di menu Pengaturan pada panel admin sebelum website dipakai publik.
                    </p>
                @endif
            </div>
        </div>
        <hr class="border-secondary">
        <div class="d-flex flex-wrap justify-content-between small gap-2">
            <span>&copy; {{ date('Y') }} {{ $storeSettings->store_name }}. Seluruh hak cipta dilindungi.</span>
            <span>
                <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a> &bull;
                <a href="{{ route('privacy') }}">Kebijakan Privasi</a>
            </span>
        </div>
    </div>
</footer>
