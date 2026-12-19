<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with('user', 'payment');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('cari')) {
            $term = $request->string('cari');
            $query->where(fn ($q) => $q
                ->where('order_number', 'like', "%{$term}%")
                ->orWhere('shipping_name', 'like', "%{$term}%"));
        }

        return view('admin.orders.index', [
            'orders' => $query->latest('id')->paginate(10)->withQueryString(),
            'counts' => Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status')->map(fn ($v) => (int) $v),
            'totalAll' => Order::count(),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load('details', 'payment', 'user')]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(Order::STATUSES))],
        ], [], ['status' => 'status pesanan']);

        $old = $order->status;
        $order->update(['status' => $data['status']]);

        // Bila dibatalkan, kembalikan stok
        if ($data['status'] === 'dibatalkan' && $old !== 'dibatalkan') {
            foreach ($order->details as $detail) {
                $detail->product?->increment('stock', $detail->quantity);
            }
        }

        return back()->with('success', 'Status pesanan diperbarui menjadi '.Order::STATUSES[$data['status']].'.');
    }
}
