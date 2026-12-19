@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Masuk</li>
        </ol>
    </nav>

    <div class="ak-wadah">
        {{-- Panel kiri: alasan kenapa perlu akun (bukan hiasan) --}}
        <aside class="ak-sisi">
            <h1 class="ak-judul">Masuk ke akun Anda</h1>
            <p class="ak-teks">
                Akun dipakai untuk menyimpan alamat pengiriman dan memantau status pesanan.
            </p>
            <ul class="ak-manfaat">
                <li>Status pesanan bisa dipantau sendiri, tanpa menghubungi admin</li>
                <li>Alamat pengiriman tersimpan, tidak perlu mengetik ulang</li>
                <li>Riwayat pembelian tersimpan rapi</li>
            </ul>
            <p class="ak-catatan">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar di sini</a>
            </p>
        </aside>

        {{-- Panel kanan: formulir --}}
        <div class="ak-kartu">
            <form action="{{ route('login.store') }}" method="POST" novalidate>
                @csrf

                <div class="ak-baris">
                    <label for="email" class="form-label">Alamat email</label>
                    <input type="email" id="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" placeholder="nama@email.com"
                           autocomplete="email" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="ak-baris">
                    <label for="password" class="form-label">Kata sandi</label>
                    <div class="ak-sandi">
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                        <button class="btn btn-outline-secondary ak-lihat" type="button"
                                data-lihat="password" aria-label="Tampilkan kata sandi">Lihat</button>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-check ak-ingat">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1"
                           {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
                </div>

                <button type="submit" class="btn btn-cv ak-tombol">Masuk</button>
            </form>

            <p class="ak-kaki">
                Data akun Anda hanya dipakai untuk keperluan pemesanan dan tidak
                dibagikan ke pihak lain tanpa izin.
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
/* Tombol "Lihat" menampilkan/menyembunyikan kata sandi. */
(function () {
    document.querySelectorAll('[data-lihat]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var el = document.getElementById(btn.dataset.lihat);
            if (!el) return;
            var tampil = el.type === 'password';
            el.type = tampil ? 'text' : 'password';
            btn.textContent = tampil ? 'Sembunyikan' : 'Lihat';
            btn.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });
})();
</script>
@endpush
