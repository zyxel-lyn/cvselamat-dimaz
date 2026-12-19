<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(): View
    {
        $items = Cart::with('product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $subtotal = $items->sum(fn ($item) => (float) $item->product->price * $item->quantity);

        // Rekomendasi untuk keranjang kosong: produk stok terbanyak.
        // Hanya diambil bila keranjang kosong agar tidak menambah query di kasus umum.
        $rekomendasi = $items->isEmpty()
            ? Product::with('category')->where('is_active', true)->where('stock', '>', 0)
                ->orderByDesc('stock')->limit(4)->get()
            : collect();

        return view('cart.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'rekomendasi' => $rekomendasi,
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        // Produk yang tidak ada / sudah dihapus => 404 yang rapi, bukan error 500.
        $product = Product::findOrFail($product->id);

        $request->validate(['quantity' => ['nullable', 'integer', 'min:1']]);
        $qty = (int) $request->input('quantity', 1);

        if (! $product->is_active) {
            return back()->with('error', 'Produk tidak tersedia.');
        }

        $cart = Cart::firstOrNew([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
        ]);

        $newQty = ($cart->exists ? $cart->quantity : 0) + $qty;

        if ($newQty > $product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia ('.$product->stock.' unit).');
        }

        $cart->quantity = $newQty;
        $cart->save();

        if ($request->boolean('beli_sekarang')) {
            return redirect()->route('checkout.create');
        }

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === auth()->id(), 403);

        $request->validate(['quantity' => ['required', 'integer', 'min:1']]);
        $qty = (int) $request->input('quantity');

        if ($qty > $cart->product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia ('.$cart->product->stock.' unit).');
        }

        $cart->update(['quantity' => $qty]);

        return back()->with('success', 'Jumlah produk diperbarui.');
    }

    public function remove(Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === auth()->id(), 403);
        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        Cart::where('user_id', auth()->id())->delete();

        return back()->with('success', 'Keranjang dikosongkan.');
    }
}
