<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | {{ \App\Models\Setting::current()->store_name }}</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
</head>
<body class="admin-body d-flex align-items-center" style="min-height:100vh">
<div class="container" style="max-width:420px">
    <div class="text-center mb-4">
        <div class="fw-bold h5 mb-1" style="color:#16305c">{{ \App\Models\Setting::current()->store_name }}</div>
        <div class="small text-muted">Panel Admin</div>
    </div>
    <div class="side-card p-4">
        <h1 class="h6 fw-bold text-dark mb-3">Masuk ke Panel Admin</h1>
        <form action="{{ route('admin.login.store') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label" for="email">Email Admin</label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                <label class="form-check-label small" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-cv w-100" type="submit">Masuk</button>
        </form>
    </div>
    <p class="text-center small mt-3 mb-0"><a href="{{ route('home') }}">&larr; Kembali ke Toko</a></p>
</div>
</body>
</html>
