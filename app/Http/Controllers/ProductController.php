<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()
            ->with('category')
            ->where('is_active', true);

        if ($request->filled('kategori')) {
            $query->whereHas('category', fn ($c) => $c->where('slug', $request->string('kategori')));
        }

        if ($request->filled('cari')) {
            $term = $request->string('cari');
            $query->where(fn ($w) => $w
                ->where('name', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%"));
        }

        $products = $query->latest()->paginate(12)->withQueryString();

        // Kategori aktif dipakai untuk judul halaman dan breadcrumb.
        $kategoriAktif = $request->filled('kategori')
            ? Category::where('slug', $request->string('kategori'))->first()
            : null;

        return view('products.index', [
            'products' => $products,
            'kategoriAktif' => $kategoriAktif,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('products.show', ['product' => $product->load('category')]);
    }
}
