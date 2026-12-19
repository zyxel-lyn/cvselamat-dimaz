<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | {{ \App\Models\Setting::current()->store_name }}</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
</head>
<body class="admin-body">
<a href="#main" class="skip-link">Lewati ke konten utama</a>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="side-brand" href="{{ route('admin.dashboard') }}">
            {{ \App\Models\Setting::current()->store_name }}
            <small>Panel Admin</small>
        </a>
        <nav class="admin-nav">
            @php
                $menu = [
                    ['admin.dashboard', 'Dashboard', 'dashboard*'],
                    ['admin.products.index', 'Produk', 'admin.products.*'],
                    ['admin.categories.index', 'Kategori', 'admin.categories.*'],
                    ['admin.orders.index', 'Pesanan', 'admin.orders.*'],
                    ['admin.customers.index', 'Pelanggan', 'admin.customers.*'],
                    ['admin.transactions.index', 'Transaksi', 'admin.transactions.*'],
                    ['admin.reports.index', 'Laporan Penjualan', 'admin.reports.*'],
                    ['admin.settings.edit', 'Pengaturan Toko', 'admin.settings.*'],
                ];
            @endphp
            @foreach ($menu as [$route, $label, $pattern])
                <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
            <form action="{{ route('admin.logout') }}" method="POST" class="mt-2">
                @csrf
                <button class="btn btn-sm btn-outline-danger w-100">Keluar</button>
            </form>
        </nav>
    </aside>

    <div class="admin-main">
        <div class="admin-topbar">
            {{-- Judul halaman memakai h1 agar dikenali pembaca layar dan navigasi heading. --}}
            <h1 class="admin-judul">@yield('heading', 'Dashboard')</h1>
            <div class="d-flex align-items-center gap-2">
                <span class="small text-muted">Masuk sebagai</span>
                <span class="badge bg-dark">{{ auth('admin')->user()->name ?? 'Admin' }}</span>
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">Lihat Toko</a>
            </div>
        </div>

        <main id="main" class="admin-content">
            @if (session('success'))
                <div class="alert alert-success py-2 small">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('assets/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
</body>
</html>
