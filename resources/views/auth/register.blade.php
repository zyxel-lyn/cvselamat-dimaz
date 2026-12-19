@extends('layouts.app')
@section('title', 'Daftar Akun')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Daftar</li>
        </ol>
    </nav>

    <div class="ak-wadah">
        <aside class="ak-sisi">
            <h1 class="ak-judul">Buat akun {{ $storeSettings->store_name }}</h1>
            <p class="ak-teks">
                Dibutuhkan satu kali saja. Setelah itu pemesanan berikutnya lebih cepat.
            </p>
            <ul class="ak-manfaat">
                <li>Alamat tersimpan untuk pemesanan berikutnya</li>
                <li>Status pesanan dapat dipantau dari akun</li>
                <li>Riwayat pembelian tersusun rapi</li>
            </ul>
            <p class="ak-catatan">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk di sini</a>
            </p>
        </aside>

        <div class="ak-kartu">
            <form action="{{ route('register.store') }}" method="POST" novalidate>
                @csrf

                <div class="ak-baris">
                    <label for="name" class="form-label">Nama lengkap</label>
                    <input type="text" id="name" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" placeholder="Contoh: Budi Santoso"
                           autocomplete="name" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="ak-baris">
                    <label for="email" class="form-label">Alamat email</label>
                    <input type="email" id="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" placeholder="nama@email.com"
                           autocomplete="email" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="ak-baris">
                    <label for="phone" class="form-label">Nomor telepon / WhatsApp</label>
                    <input type="tel" id="phone" name="phone"
                           class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone') }}" placeholder="0812-3456-7890"
                           autocomplete="tel" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="ak-baris">
                    <label for="password" class="form-label">Kata sandi</label>
                    <div class="ak-sandi">
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                        <button class="btn btn-outline-secondary ak-lihat" type="button"
                                data-lihat="password" aria-label="Tampilkan kata sandi">Lihat</button>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <p class="ak-petunjuk">Minimal 8 karakter. Gunakan kombinasi huruf dan angka.</p>
                </div>

                <div class="ak-baris">
                    <label for="password_confirmation" class="form-label">Ulangi kata sandi</label>
                    <div class="ak-sandi">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-control" placeholder="Ketik ulang kata sandi"
                               autocomplete="new-password" required>
                        <button class="btn btn-outline-secondary ak-lihat" type="button"
                                data-lihat="password_confirmation" aria-label="Tampilkan kata sandi">Lihat</button>
                    </div>
                </div>

                <button type="submit" class="btn btn-cv ak-tombol">Daftar</button>
            </form>

            <p class="ak-kaki">
                Data yang Anda isi hanya dipakai untuk memproses pesanan
                dan tidak dibagikan ke pihak lain tanpa izin.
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
