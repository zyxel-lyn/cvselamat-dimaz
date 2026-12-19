<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$start, $end] = $this->range($request);
        $orders = $this->query($start, $end);

        $daily = Order::selectRaw('DATE(created_at) as tanggal, sum(total) as omzet, count(*) as jumlah')
            ->whereBetween('created_at', [$start, $end])
            ->whereNotIn('status', ['dibatalkan'])
            ->groupBy('tanggal')->orderBy('tanggal')->get();

        return view('admin.reports.index', [
            'start' => $start,
            'end' => $end,
            'totalRevenue' => (float) (clone $orders)->sum('total'),
            'totalTransactions' => (int) (clone $orders)->count(),
            'totalItems' => (int) OrderDetail::whereIn('order_id', (clone $orders)->pluck('id'))->sum('quantity'),
            'averageOrder' => (float) (clone $orders)->avg('total'),
            'daily' => $daily,
            'byPayment' => (clone $orders)->join('payments', 'payments.order_id', '=', 'orders.id')
                ->selectRaw('payments.method, count(*) as jumlah, sum(payments.amount) as nilai')
                ->groupBy('payments.method')->get(),
            'topProducts' => OrderDetail::whereIn('order_id', (clone $orders)->pluck('id'))
                ->selectRaw('product_name, sum(quantity) as terjual, sum(subtotal) as nilai')
                ->groupBy('product_name')->orderByDesc('terjual')->take(10)->get(),
            'recent' => (clone $orders)->with('user')->latest('id')->paginate(10)->withQueryString(),
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        [$start, $end] = $this->range($request);
        $orders = $this->query($start, $end)->with('user')->latest('id')->get();

        $filename = 'laporan-penjualan-'.$start->format('Ymd').'-'.$end->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Nomor Pesanan', 'Tanggal', 'Pelanggan', 'Status', 'Subtotal', 'Biaya Kirim', 'Total']);
            foreach ($orders as $o) {
                fputcsv($out, [
                    $o->order_number,
                    $o->created_at->format('Y-m-d H:i'),
                    $o->shipping_name,
                    $o->statusLabel(),
                    $o->subtotal,
                    $o->shipping_cost,
                    $o->total,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    protected function query($start, $end)
    {
        return Order::whereBetween('orders.created_at', [$start, $end])
            ->whereNotIn('orders.status', ['dibatalkan']);
    }

    /** @return array{0: \Illuminate\Support\Carbon, 1: \Illuminate\Support\Carbon} */
    protected function range(Request $request): array
    {
        $period = $request->string('periode', 'bulan');
        $start = match ($period->toString()) {
            'hari' => now()->startOfDay(),
            'minggu' => now()->startOfWeek(),
            'tahun' => now()->startOfYear(),
            default => now()->startOfMonth(),
        };
        $end = match ($period->toString()) {
            'hari' => now()->endOfDay(),
            'minggu' => now()->endOfWeek(),
            'tahun' => now()->endOfYear(),
            default => now()->endOfMonth(),
        };

        if ($request->filled('dari') && $request->filled('sampai')) {
            $start = \Illuminate\Support\Carbon::parse($request->string('dari'))->startOfDay();
            $end = \Illuminate\Support\Carbon::parse($request->string('sampai'))->endOfDay();
        }

        return [$start, $end];
    }
}
