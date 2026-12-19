<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with('order');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('metode')) {
            $query->where('method', $request->string('metode'));
        }

        return view('admin.transactions.index', [
            'payments' => $query->latest('id')->paginate(10)->withQueryString(),
            'counts' => [
                'all' => (int) Payment::count(),
                'berhasil' => (int) Payment::where('status', 'berhasil')->count(),
                'menunggu_konfirmasi' => (int) Payment::where('status', 'menunggu_konfirmasi')->count(),
                'gagal' => (int) Payment::where('status', 'gagal')->count(),
            ],
        ]);
    }

    public function verify(Payment $payment): RedirectResponse
    {
        $payment->update(['status' => 'berhasil', 'verified_at' => now()]);
        $payment->order?->update(['status' => 'diproses']);

        return back()->with('success', 'Pembayaran diverifikasi. Pesanan otomatis berstatus Diproses.');
    }

    public function reject(Payment $payment): RedirectResponse
    {
        $payment->update(['status' => 'gagal', 'verified_at' => now()]);

        return back()->with('success', 'Pembayaran ditandai gagal.');
    }
}
