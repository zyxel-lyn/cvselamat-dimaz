<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRevenue = Order::whereNotIn('status', ['dibatalkan'])
            ->whereHas('payment', fn ($q) => $q->where('status', 'berhasil'))
            ->sum('total');

        $ordersByStatus = Order::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($v) => (int) $v);

        // Penjualan 6 bulan terakhir
        $monthly = Order::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as bulan, sum(total) as omzet")
            ->whereNotIn('status', ['dibatalkan'])
            ->where('created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('omzet', 'bulan')
            ->map(fn ($v) => (float) $v);

        $topProducts = OrderDetail::selectRaw('product_name, sum(quantity) as terjual, sum(subtotal) as nilai')
            ->groupBy('product_name')
            ->orderByDesc('terjual')
            ->take(5)
            ->get()
            ->map(function ($row) {
                $row->terjual = (int) $row->terjual;
                $row->nilai = (float) $row->nilai;
                return $row;
            });

        return view('admin.dashboard', [
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'totalCustomers' => User::count(),
            'totalRevenue' => (float) $totalRevenue,
            'ordersByStatus' => $ordersByStatus,
            'monthly' => $monthly,
            'recentOrders' => Order::with('user')->latest('id')->take(5)->get(),
            'topProducts' => $topProducts,
        ]);
    }
}
