<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'featured' => Product::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->take(8)
                ->get(),
            'latest' => Product::query()
                ->where('is_active', true)
                ->latest('id')
                ->take(4)
                ->get(),
        ]);
    }
}
