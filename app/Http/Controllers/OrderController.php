<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with('details', 'payment')
            ->where('user_id', auth()->id());

        $status = $request->query('status');
        if ($status && array_key_exists($status, Order::STATUSES)) {
            $query->where('status', $status);
        }

        return view('orders.index', [
            'orders' => $query->latest('id')->paginate(10)->withQueryString(),
            'counts' => Order::where('user_id', auth()->id())
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')->map(fn ($v) => (int) $v),
            'totalAll' => Order::where('user_id', auth()->id())->count(),
        ]);
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403);

        return view('orders.show', [
            'order' => $order->load('details', 'payment'),
        ]);
    }

    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [], ['proof' => 'bukti pembayaran']);

        $path = $request->file('proof')->store('bukti-pembayaran', 'public');

        $order->payment()->updateOrCreate(
            ['order_id' => $order->id],
            [
                'method' => $order->payment->method ?? 'transfer_bank',
                'amount' => $order->total,
                'proof_path' => $path,
                'status' => 'menunggu_konfirmasi',
            ]
        );

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }
}
