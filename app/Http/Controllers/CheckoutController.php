<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /** Biaya pengiriman per metode (sesuai kebutuhan proposal: metode + biaya pengiriman) */
    public const SHIPPING = [
        'reguler' => ['label' => 'Reguler (kurir)', 'cost' => 25000],
        'ekspres' => ['label' => 'Ekspres (1 hari kerja)', 'cost' => 75000],
        'ambil_toko' => ['label' => 'Ambil di toko', 'cost' => 0],
    ];

    public const PAYMENT_METHODS = [
        'transfer_bank' => 'Transfer Bank',
        'bayar_di_toko' => 'Bayar di Toko',
    ];

    public function create(): View|RedirectResponse
    {
        $items = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $subtotal = $items->sum(fn ($i) => (float) $i->product->price * $i->quantity);

        return view('checkout.create', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => self::SHIPPING,
            'paymentMethods' => self::PAYMENT_METHODS,
            'user' => auth()->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $items = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $data = $request->validate([
            'shipping_name' => ['required', 'string', 'max:100'],
            'shipping_phone' => ['required', 'string', 'max:25'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'string', 'max:10'],
            'shipping_note' => ['nullable', 'string', 'max:255'],
            'shipping_method' => ['required', 'in:'.implode(',', array_keys(self::SHIPPING))],
            'payment_method' => ['required', 'in:'.implode(',', array_keys(self::PAYMENT_METHODS))],
        ], [], [
            'shipping_name' => 'nama penerima',
            'shipping_phone' => 'nomor telepon',
            'shipping_address' => 'alamat pengiriman',
            'shipping_city' => 'kota',
            'shipping_postal_code' => 'kode pos',
            'shipping_method' => 'metode pengiriman',
            'payment_method' => 'metode pembayaran',
        ]);

        $shippingCost = (float) self::SHIPPING[$data['shipping_method']]['cost'];

        // Stok diperiksa DI DALAM transaksi dengan lockForUpdate.
        // Bila diperiksa di luar, dua pembeli bersamaan bisa sama-sama lolos
        // validasi lalu membeli stok yang sama.
        try {
            $order = DB::transaction(function () use ($items, $data, $shippingCost) {
                $subtotal = 0;

                // Kunci baris produk lebih dulu, baru periksa stoknya.
                foreach ($items as $item) {
                    $produk = Product::whereKey($item->product_id)->lockForUpdate()->first();

                    if (! $produk || ! $produk->is_active) {
                        throw new \RuntimeException('Produk "'.$item->product->name.'" sudah tidak tersedia.');
                    }
                    if ($item->quantity > $produk->stock) {
                        throw new \RuntimeException('Stok "'.$produk->name.'" tinggal '.$produk->stock.' unit.');
                    }

                    $subtotal += (float) $produk->price * $item->quantity;
                }

                $order = Order::create([
                'order_number' => $this->nextOrderNumber(),
                'user_id' => auth()->id(),
                'shipping_name' => $data['shipping_name'],
                'shipping_phone' => $data['shipping_phone'],
                'shipping_address' => $data['shipping_address'],
                'shipping_city' => $data['shipping_city'],
                'shipping_postal_code' => $data['shipping_postal_code'],
                'shipping_note' => $data['shipping_note'] ?? null,
                'shipping_method' => $data['shipping_method'],
                    'shipping_cost' => $shippingCost,
                    'subtotal' => $subtotal,
                    'total' => $subtotal + $shippingCost,
                    'status' => 'menunggu_pembayaran',
                ]);

                foreach ($items as $item) {
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'product_name' => $item->product->name,
                        'price' => $item->product->price,
                        'quantity' => $item->quantity,
                        'subtotal' => (float) $item->product->price * $item->quantity,
                    ]);

                    // Kurangi stok pada baris yang sudah dikunci di atas.
                    Product::whereKey($item->product_id)->decrement('stock', $item->quantity);
                }

                Payment::create([
                    'order_id' => $order->id,
                    'method' => $data['payment_method'],
                    'amount' => $order->total,
                    'status' => 'menunggu_konfirmasi',
                ]);

                Cart::where('user_id', auth()->id())->delete();

                return $order;
            });
        } catch (\RuntimeException $e) {
            // Stok habis atau produk dinonaktifkan: pesanan tidak dibuat,
            // perubahan stok dibatalkan oleh transaksi.
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()->route('orders.success', $order)->with('success', 'Pesanan berhasil dibuat.');
    }

    public function success(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403);

        return view('checkout.success', [
            'order' => $order->load('details', 'payment'),
        ]);
    }

    protected function nextOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $count = Order::whereDate('created_at', now()->toDateString())->count() + 1;

        return 'CVS-'.$date.'-'.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
    }
}
