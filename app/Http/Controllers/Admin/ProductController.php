<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with('category');

        if ($request->filled('cari')) {
            $term = $request->string('cari');
            $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('description', 'like', "%{$term}%"));
        }
        if ($request->filled('kategori')) {
            $query->where('category_id', $request->integer('kategori'));
        }
        if ($request->filled('status')) {
            $status = $request->string('status');
            $query->where('is_active', $status === 'aktif');
        }

        return view('admin.products.index', [
            'products' => $query->latest('id')->paginate(10)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(4));
        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);
        if ($data['name'] !== $product->name) {
            $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(4));
        }
        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->orderDetails()->exists()) {
            $product->update(['is_active' => false]);

            return back()->with('success', 'Produk memiliki riwayat pesanan, jadi dinonaktifkan (tidak dihapus).');
        }

        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'specification' => ['nullable', 'string'],
            // Harga tidak boleh nol: toko ini menjual barang berharga.
            // Tanpa aturan ini, produk bisa tersimpan seharga Rp 0 dan merusak total pesanan.
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'price.min' => 'Harga produk harus lebih dari nol.',
        ], [
            'category_id' => 'kategori',
            'name' => 'nama produk',
            'price' => 'harga',
            'stock' => 'stok',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
