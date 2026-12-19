<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Halaman statis sesuai proposal (Tentang Kami & Kontak)
Route::get('/tentang-kami', [\App\Http\Controllers\PageController::class, 'about'])->name('about');
Route::get('/kontak', [\App\Http\Controllers\PageController::class, 'contact'])->name('contact');
Route::get('/syarat', [\App\Http\Controllers\PageController::class, 'terms'])->name('terms');
Route::get('/privasi', [\App\Http\Controllers\PageController::class, 'privacy'])->name('privacy');
Route::post('/kontak', [\App\Http\Controllers\PageController::class, 'sendMessage'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| Autentikasi Pelanggan
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Area Pelanggan (wajib login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Profil
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/kata-sandi', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Keranjang belanja
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::get('/keranjang/tambah/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/keranjang/kosongkan', [CartController::class, 'clear'])->name('cart.clear');

    // Pemesanan / checkout
    Route::get('/pemesanan', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/pemesanan', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan/{order}/berhasil', [CheckoutController::class, 'success'])->name('orders.success');

    // Riwayat & detail pesanan
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/bukti', [OrderController::class, 'uploadProof'])->name('orders.proof');
});

/*
|--------------------------------------------------------------------------
| Rute Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/masuk', [\App\Http\Controllers\Admin\AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/masuk', [\App\Http\Controllers\Admin\AdminAuthController::class, 'login'])->name('login.store');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('/keluar', [\App\Http\Controllers\Admin\AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // Produk
        Route::get('/produk', [\App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.index');
        Route::get('/produk/tambah', [\App\Http\Controllers\Admin\ProductController::class, 'create'])->name('products.create');
        Route::post('/produk', [\App\Http\Controllers\Admin\ProductController::class, 'store'])->name('products.store');
        Route::get('/produk/{product}/ubah', [\App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('products.edit');
        Route::put('/produk/{product}', [\App\Http\Controllers\Admin\ProductController::class, 'update'])->name('products.update');
        Route::delete('/produk/{product}', [\App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('products.destroy');

        // Kategori
        Route::get('/kategori', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::get('/kategori/tambah', [\App\Http\Controllers\Admin\CategoryController::class, 'create'])->name('categories.create');
        Route::post('/kategori', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::get('/kategori/{category}/ubah', [\App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/kategori/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategori/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

        // Pesanan
        Route::get('/pesanan', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
        Route::patch('/pesanan/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.status');

        // Pelanggan
        Route::get('/pelanggan', [\App\Http\Controllers\Admin\CustomerController::class, 'index'])->name('customers.index');
        Route::patch('/pelanggan/{user}/status', [\App\Http\Controllers\Admin\CustomerController::class, 'toggle'])->name('customers.toggle');

        // Transaksi
        Route::get('/transaksi', [\App\Http\Controllers\Admin\TransactionController::class, 'index'])->name('transactions.index');
        Route::patch('/transaksi/{payment}/verifikasi', [\App\Http\Controllers\Admin\TransactionController::class, 'verify'])->name('transactions.verify');
        Route::patch('/transaksi/{payment}/tolak', [\App\Http\Controllers\Admin\TransactionController::class, 'reject'])->name('transactions.reject');

        // Laporan
        Route::get('/laporan', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/ekspor', [\App\Http\Controllers\Admin\ReportController::class, 'exportCsv'])->name('reports.export');

        // Pengaturan
        Route::get('/pengaturan', [\App\Http\Controllers\Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    });
});
