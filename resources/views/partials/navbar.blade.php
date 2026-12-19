@php
    /* Ikon garis 24x24. Dipakai lewat helper agar konsisten. */
    $ikon = function (string $nama, int $ukuran = 19): string {
        $jalur = [
            'cari'      => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
            'grid'      => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/>'
                           .'<rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
            'pesanan'   => '<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 21V11"/>',
            'hati'      => '<path d="M12 20s-7-4.3-7-9a4 4 0 0 1 7-2.6A4 4 0 0 1 19 11c0 4.7-7 9-7 9z"/>',
            'keranjang' => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/>'
                           .'<path d="M2 3h3l2.6 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 7H6"/>',
            'akun'      => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
            'lokasi'    => '<path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        ];

        return '<svg width="'.$ukuran.'" height="'.$ukuran.'" viewBox="0 0 24 24" fill="none" stroke="currentColor"'
            .' stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            .($jalur[$nama] ?? '').'</svg>';
    };

    $menuUtama = [
        ['label' => 'Beranda',      'url' => route('home'),           'pola' => 'home'],
        ['label' => 'Produk',       'url' => route('products.index'), 'pola' => 'products.index'],
        ['label' => 'Tentang Kami', 'url' => route('about'),          'pola' => 'about'],
        ['label' => 'Kontak',       'url' => route('contact'),        'pola' => 'contact'],
    ];
    $halamanProduk = request()->routeIs('products.*');
@endphp

{{-- ============================================================
     Navbar Opsi A — referensi Dribbble "Header variants" (Varian 4)
     Baris atas : logo + tombol Kategori + kolom cari + ikon berlabel
     Baris bawah: menu utama
     Ikon berlabel (ikon garis di atas, label kecil di bawah) memakai
     pola Varian 4: Pesanan, Disimpan, Keranjang, Masuk.
     ============================================================ --}}
<div class="nav-cv" id="navCv">
    <div class="nav-cv-wrap">
        <div class="nav-cv-bilah">

            {{-- Baris 1: identitas, kategori, pencarian, aksi --}}
            <div class="nav-cv-atas">
                <a href="{{ route('home') }}" class="nav-brand">
                    <img src="{{ asset('assets/logo.png') }}" alt="" width="38" height="38">
                    <span class="nav-brand-teks">
                        <strong>{{ $storeSettings->store_name }}</strong>
                        <small>{{ $storeSettings->tagline }}</small>
                    </span>
                </a>

                {{-- Tombol kategori membuka panel mega menu --}}
                <button type="button" class="nav-kategori" data-nav-kategori
                        aria-expanded="false" aria-controls="navKategoriPanel">
                    {!! $ikon('grid', 18) !!}<span>Kategori</span>
                </button>

                <form action="{{ route('products.index') }}" method="GET" role="search" class="nav-cari-form">
                    <label for="navCari" class="visually-hidden">Cari produk</label>
                    <input type="search" id="navCari" name="cari" class="nav-cari-input"
                           placeholder="Cari laptop, komponen, printer..." value="{{ request('cari') }}">
                    <button type="submit" class="nav-cari-tombol" aria-label="Cari produk">
                        {!! $ikon('cari', 18) !!}
                    </button>
                </form>

                <div class="nav-ikon">
                    <a href="{{ route('orders.index') }}" class="nav-ib">
                        <span class="nav-ib-gambar">{!! $ikon('pesanan') !!}</span>
                        <span class="nav-ib-label">Pesanan</span>
                    </a>
                    <a href="{{ route('cart.index') }}" class="nav-ib">
                        <span class="nav-ib-gambar">{!! $ikon('hati') !!}</span>
                        <span class="nav-ib-label">Disimpan</span>
                    </a>
                    <a href="{{ route('cart.index') }}" class="nav-ib {{ request()->routeIs('cart.*') ? 'aktif' : '' }}"
                       aria-label="Keranjang belanja{{ $cartCount > 0 ? ', '.$cartCount.' barang' : ', kosong' }}">
                        <span class="nav-ib-gambar">
                            {!! $ikon('keranjang') !!}
                            @if ($cartCount > 0)
                                <span class="nav-lencana">{{ $cartCount }}</span>
                            @endif
                        </span>
                        <span class="nav-ib-label">Keranjang</span>
                    </a>
                    @auth
                        <a href="{{ route('profile.edit') }}" class="nav-ib"
                           aria-label="Akun saya, {{ auth()->user()->name }}">
                            <span class="nav-ib-gambar">{!! $ikon('akun') !!}</span>
                            <span class="nav-ib-label">Akun</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="nav-ib">
                            <span class="nav-ib-gambar">{!! $ikon('akun') !!}</span>
                            <span class="nav-ib-label">Masuk</span>
                        </a>
                    @endauth
                </div>

                <button type="button" class="nav-hamburger" aria-label="Buka menu"
                        aria-expanded="false" aria-controls="navPonsel" data-nav-hamburger>
                    <span></span><span></span><span></span>
                </button>
            </div>

            {{-- Baris 2: menu utama --}}
            <nav class="nav-cv-bawah" aria-label="Navigasi utama">
                @foreach ($menuUtama as $m)
                    <a href="{{ $m['url'] }}" class="nav-menu {{ request()->routeIs($m['pola']) ? 'aktif' : '' }}"
                       @if(request()->routeIs($m['pola'])) aria-current="page" @endif>{{ $m['label'] }}</a>
                @endforeach
                <span class="nav-pisah" aria-hidden="true"></span>
                <a href="{{ route('contact') }}" class="nav-menu nav-menu-redup">Cara Pesan</a>
            </nav>
        </div>

        {{-- Panel kategori (mega menu sederhana) --}}
        <div class="nav-kategori-panel" id="navKategoriPanel" hidden>
            <div class="nav-kategori-dalam">
                <div class="nav-kategori-utama">
                    <p class="nav-kategori-judul">Semua Kategori</p>
                    <div class="nav-kategori-daftar">
                        @foreach ($navCategories as $cat)
                            <a href="{{ route('products.index', ['kategori' => $cat->slug]) }}">
                                {{ $cat->name }}
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="nav-kategori-sisi">
                    <p class="nav-kategori-judul">Cepat</p>
                    <a href="{{ route('products.index') }}" class="nav-kategori-tautan">Semua produk</a>
                    <a href="{{ route('orders.index') }}" class="nav-kategori-tautan">Lacak pesanan</a>
                    <a href="{{ route('contact') }}" class="nav-kategori-tautan">Tanya stok</a>
                    <div class="nav-kategori-promo">
                        <p class="nav-kategori-promo-judul">Butuh rakit PC?</p>
                        <p class="nav-kategori-promo-teks">Konsultasi dulu, kami bantu pilih komponen yang cocok.</p>
                        <a href="{{ route('contact') }}" class="nav-kategori-promo-tombol">Hubungi kami</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Menu untuk layar sempit --}}
        <div class="nav-ponsel" id="navPonsel" hidden>
            @foreach ($menuUtama as $m)
                <a href="{{ $m['url'] }}" class="nav-ponsel-item {{ request()->routeIs($m['pola']) ? 'aktif' : '' }}">
                    {{ $m['label'] }}
                </a>
            @endforeach

            <p class="nav-ponsel-judul">Kategori</p>
            @foreach ($navCategories as $cat)
                <a href="{{ route('products.index', ['kategori' => $cat->slug]) }}" class="nav-ponsel-sub">
                    {{ $cat->name }}
                </a>
            @endforeach

            <div class="nav-ponsel-aksi">
                @auth
                    <a href="{{ route('profile.edit') }}" class="nav-ponsel-tombol">Akun Saya</a>
                @else
                    <a href="{{ route('login') }}" class="nav-ponsel-tombol">Masuk</a>
                    <a href="{{ route('register') }}" class="nav-ponsel-tombol nav-ponsel-tombol-isi">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
/*
 * Navbar Opsi A.
 *
 * 1. Keadaan digulir: kelas .is-scrolled lewat requestAnimationFrame
 *    (listener passive) agar tidak memicu layout thrash.
 * 2. Panel kategori: buka/tutup, klik di luar menutup, Escape menutup.
 * 3. Menu ponsel: aria-expanded diperbarui, ikon berubah jadi silang.
 * 4. Escape mengembalikan fokus ke tombol pemicu.
 */
(function () {
    'use strict';

    var nav = document.getElementById('navCv');
    if (!nav) return;

    /* ---- 1. digulir ---- */
    var ticking = false;
    function gulir() {
        nav.classList.toggle('is-scrolled', window.scrollY > 24);
        ticking = false;
    }
    window.addEventListener('scroll', function () {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(gulir);
    }, { passive: true });
    gulir();

    /* ---- 2. panel kategori ---- */
    var tombolKat = nav.querySelector('[data-nav-kategori]');
    var panelKat = nav.querySelector('#navKategoriPanel');

    function tutupKategori() {
        if (!tombolKat || !panelKat) return;
        tombolKat.setAttribute('aria-expanded', 'false');
        panelKat.hidden = true;
    }

    if (tombolKat && panelKat) {
        tombolKat.addEventListener('click', function (e) {
            e.stopPropagation();
            var buka = tombolKat.getAttribute('aria-expanded') === 'true';
            tombolKat.setAttribute('aria-expanded', String(!buka));
            panelKat.hidden = buka;
        });

        document.addEventListener('click', function (e) {
            if (!panelKat.hidden && !panelKat.contains(e.target) && !tombolKat.contains(e.target)) {
                tutupKategori();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && tombolKat.getAttribute('aria-expanded') === 'true') {
                tutupKategori();
                tombolKat.focus();
            }
        });
    }

    /* ---- 3. menu ponsel ---- */
    var ham = nav.querySelector('[data-nav-hamburger]');
    var ponsel = nav.querySelector('#navPonsel');

    if (ham && ponsel) {
        ham.addEventListener('click', function () {
            var buka = ham.getAttribute('aria-expanded') === 'true';
            ham.setAttribute('aria-expanded', String(!buka));
            ham.setAttribute('aria-label', buka ? 'Buka menu' : 'Tutup menu');
            ponsel.hidden = buka;
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !ponsel.hidden) {
                ham.setAttribute('aria-expanded', 'false');
                ham.setAttribute('aria-label', 'Buka menu');
                ponsel.hidden = true;
                ham.focus();
            }
        });
    }
})();
</script>
@endpush
