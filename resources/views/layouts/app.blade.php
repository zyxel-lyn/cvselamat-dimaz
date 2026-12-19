<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CV. Selamat') | {{ $storeSettings->store_name }}</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/navbar-cv.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
</head>
<body>
    <a href="#main" class="skip-link">Lewati ke konten utama</a>
    @include('partials.navbar')
    <main id="main" class="py-4">
        {{-- Pesan hasil aksi (simpan, unggah, keluar, dan sebagainya).
             Tanpa ini, 26 pesan sukses dari controller tidak pernah terlihat pengguna. --}}
        @if (session('success'))
            <div class="container">
                <div class="alert alert-success alert-dismissible fade show ps-sukses" role="status">
                    <span class="ps-sukses-ikon" aria-hidden="true">&#10003;</span>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pesan"></button>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="container">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Gagal.</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pesan"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>
    @include('partials.footer')
    <script src="{{ asset('assets/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
