<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Menambah riwayat pesanan demo lintas bulan agar dashboard dan laporan
 * penjualan menampilkan tren, bukan satu batang.
 */
class DemoOrderHistorySeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        if ($users->isEmpty()) {
            return;
        }

        $products = Product::where('is_active', true)->get();
        if ($products->isEmpty()) {
            return;
        }

        $customers = [
            ['Budi Santoso', 'Jl. T. Nyak Arief No. 10, Lampineung'],
            ['Sinta Dewi', 'Jl. Panglima Nyak Makam No. 5, Ulee Lheue'],
        ];

        // Sebar pesanan pada 6 bulan terakhir
        $plans = [
            ['months_ago' => 5, 'count' => 2, 'status' => 'selesai'],
            ['months_ago' => 4, 'count' => 3, 'status' => 'selesai'],
            ['months_ago' => 3, 'count' => 2, 'status' => 'selesai'],
            ['months_ago' => 2, 'count' => 4, 'status' => 'selesai'],
            ['months_ago' => 1, 'count' => 3, 'status' => 'selesai'],
            ['months_ago' => 0, 'count' => 2, 'status' => 'diproses'],
        ];

        $seq = 100;
        foreach ($plans as $plan) {
            for ($i = 0; $i < $plan['count']; $i++) {
                $date = Carbon::now()->subMonths($plan['months_ago'])->startOfMonth()->addDays(random_int(1, 20))->setTime(random_int(9, 17), random_int(0, 59));
                [$name, $address] = $customers[array_rand($customers)];
                $user = $users->firstWhere('name', $name) ?? $users->first();

                // 1-2 produk acak
                $picked = $products->random(random_int(1, 2));
                $subtotal = 0.0;
                $lines = [];
                foreach ($picked as $product) {
                    $qty = random_int(1, 2);
                    $lineSub = (float) $product->price * $qty;
                    $subtotal += $lineSub;
                    $lines[] = [$product, $qty, $lineSub];
                }

                $shipping = [0, 25000, 75000][array_rand([0, 25000, 75000])];
                $method = [0 => 'reguler', 25000 => 'reguler', 75000 => 'ekspres'][$shipping];
                $seq++;

                $order = Order::create([
                    'order_number' => 'CVS-'.$date->format('Ymd').'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT),
                    'user_id' => $user->id,
                    'shipping_name' => $name,
                    'shipping_phone' => '0812-0000-00'.$seq,
                    'shipping_address' => $address,
                    'shipping_city' => 'Banda Aceh',
                    'shipping_postal_code' => '23121',
                    'shipping_method' => $method,
                    'shipping_cost' => $shipping,
                    'subtotal' => $subtotal,
                    'total' => $subtotal + $shipping,
                    'status' => $plan['status'],
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                foreach ($lines as [$product, $qty, $lineSub]) {
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $qty,
                        'subtotal' => $lineSub,
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]);
                }

                Payment::create([
                    'order_id' => $order->id,
                    'method' => 'transfer_bank',
                    'amount' => $order->total,
                    'status' => 'berhasil',
                    'verified_at' => $date,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
            }
        }
    }
}
