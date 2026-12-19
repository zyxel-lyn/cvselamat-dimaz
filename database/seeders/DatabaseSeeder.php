<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Setting::create([
            'store_name' => 'CV. Selamat',
            'tagline' => 'Komputer & Teknologi',
            'description' => 'Toko penjualan perangkat komputer, laptop, komponen PC, aksesori, printer, dan perangkat jaringan.',
            'email' => 'halo@cvselamat.test',
            'phone' => '0651-00000',
            'whatsapp' => '0812-0000-0000',
            'address' => 'Jl. Pocut Baren No. 92C, Keuramat, Kecamatan Kuta Alam',
            'city' => 'Banda Aceh',
            'province' => 'Aceh',
            'postal_code' => '23121',
            'open_time' => '09:00',
            'close_time' => '18:00',
            'is_open' => true,
        ]);

        Admin::create([
            'name' => 'Admin CV. Selamat',
            'email' => 'admin@cvselamat.test',
            'password' => 'password',
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'phone' => '0812-3456-7890',
            'address' => 'Jl. T. Nyak Arief No. 10, Lampineung',
            'password' => 'password',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Sinta Dewi',
            'email' => 'sinta@example.test',
            'phone' => '0813-9876-5432',
            'address' => 'Jl. Panglima Nyak Makam No. 5, Ulee Lheue',
            'password' => 'password',
            'is_active' => true,
        ]);

        $categoryData = [
            ['Laptop', 'Laptop kerja, gaming, dan kreasi konten.'],
            ['PC & Desktop', 'PC rakitan dan desktop siap pakai.'],
            ['Monitor', 'Monitor kerja, desain, dan gaming.'],
            ['Komponen PC', 'Processor, VGA, RAM, storage, dan lainnya.'],
            ['Aksesoris', 'Keyboard, mouse, headset, dan aksesori lainnya.'],
            ['Printer', 'Printer inkjet dan laser untuk kantor dan rumah.'],
            ['Networking', 'Router, access point, dan perangkat jaringan.'],
        ];
        foreach ($categoryData as [$name, $desc]) {
            Category::create(['name' => $name, 'slug' => Str::slug($name), 'description' => $desc]);
        }
        $catId = Category::pluck('id', 'name');

        // [kategori, nama, harga, stok, deskripsi]
        $products = [
            ['Laptop', 'ASUS Zenbook 14 OLED', 18499000, 12, 'Laptop ultralight 14 inci layar OLED, Core Ultra 7, RAM 16GB, SSD 1TB.'],
            ['Laptop', 'Lenovo ThinkPad X1 Carbon Gen 11', 22790000, 8, 'Laptop bisnis ringan dengan keyboard legendaris, i7 Gen 13, RAM 16GB, SSD 512GB.'],
            ['Laptop', 'Acer Aspire 5 Core i5', 9750000, 15, 'Laptop sehari-hari Core i5, RAM 8GB, SSD 512GB, layar 15,6 inci FHD.'],
            ['Laptop', 'ASUS Vivobook 15', 8299000, 18, 'Laptop multimedia terjangkau, Ryzen 5, RAM 8GB, SSD 512GB.'],
            ['PC & Desktop', 'PC Desktop Pro Creator i7', 24750000, 6, 'PC rakitan untuk kreator: i7, RTX 4060, RAM 32GB, SSD 1TB.'],
            ['PC & Desktop', 'PC Workstation Pro i9', 32750000, 4, 'Workstation rendering: i9, RTX 4070, RAM 64GB, SSD 2TB.'],
            ['PC & Desktop', 'PC Rakitan Office i3', 6500000, 10, 'PC hemat untuk kantor: i3, RAM 8GB, SSD 256GB, siap pakai.'],
            ['Monitor', 'LG UltraWide 34 QHD', 8299000, 7, 'Monitor ultrawide 34 inci QHD untuk produktivitas dan desain.'],
            ['Monitor', 'Dell UltraSharp 27 4K', 9450000, 9, 'Monitor 27 inci 4K IPS, warna akurat untuk desain dan foto.'],
            ['Monitor', 'Samsung Odyssey G5 27', 4850000, 11, 'Monitor gaming 27 inci 144Hz lengkung, responsif dan tajam.'],
            ['Komponen PC', 'ASUS RTX 4070 Super 12GB', 10530000, 5, 'VGA kelas menengah atas untuk gaming dan rendering.'],
            ['Komponen PC', 'Samsung 990 PRO 2TB', 2975000, 20, 'SSD NVMe PCIe 4.0 kecepatan tinggi dengan heatsink.'],
            ['Komponen PC', 'Corsair Vengeance DDR5 32GB', 1850000, 25, 'RAM DDR5 32GB (2x16GB) 5600MHz untuk PC modern.'],
            ['Komponen PC', 'AMD Ryzen 7 7800X3D', 5400000, 0, 'Processor gaming 8 core dengan teknologi 3D V-Cache.'],
            ['Aksesoris', 'Keychron Q1 Pro 75', 2899000, 8, 'Keyboard mechanical wireless, bodi alumunium CNC, hot-swap.'],
            ['Aksesoris', 'Logitech MX Combo', 3199000, 10, 'Paket keyboard dan mouse wireless ergonomis untuk kerja.'],
            ['Aksesoris', 'Rexus Headset Gaming F22', 350000, 30, 'Headset gaming ringan dengan mikrofon jelas.'],
            ['Printer', 'Epson EcoTank L3250 Wi-Fi', 2849000, 12, 'Printer tinta infus hemat, print-scan-copy, Wi-Fi.'],
            ['Printer', 'Brother HL-L2375DW Laser', 2650000, 9, 'Printer laser mono cepat dengan duplex dan Wi-Fi.'],
            ['Networking', 'TP-Link Deco XE75 Mesh', 4139000, 7, 'Wi-Fi 6E mesh whole-home untuk seluruh lantai rumah.'],
            ['Networking', 'Mikrotik hEX RB750Gr3', 900000, 15, 'Router 5 port gigabit untuk jaringan rumah dan kantor.'],
        ];

        foreach ($products as [$catName, $name, $price, $stock, $desc]) {
            Product::create([
                'category_id' => $catId[$catName],
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => $desc,
                'price' => $price,
                'stock' => $stock,
                'is_active' => true,
            ]);
        }

        // Pesanan demo agar dashboard admin tidak kosong
        $demoOrders = [
            ['Budi Santoso', 'budi@example.test', 'diproses', [['ASUS Zenbook 14 OLED', 1]]],
            ['Sinta Dewi', 'sinta@example.test', 'selesai', [['Dell UltraSharp 27 4K', 1], ['Rexus Headset Gaming F22', 2]]],
            ['Budi Santoso', 'budi@example.test', 'menunggu_pembayaran', [['Keychron Q1 Pro 75', 1]]],
            ['Sinta Dewi', 'sinta@example.test', 'dikirim', [['Samsung 990 PRO 2TB', 2]]],
            ['Budi Santoso', 'budi@example.test', 'selesai', [['Epson EcoTank L3250 Wi-Fi', 1], ['Corsair Vengeance DDR5 32GB', 1]]],
        ];

        $seq = 1;
        foreach ($demoOrders as [$name, $email, $status, $items]) {
            $subtotal = 0;
            $lines = [];
            foreach ($items as [$productName, $qty]) {
                $product = Product::where('name', $productName)->firstOrFail();
                $lineSub = (float) $product->price * $qty;
                $subtotal += $lineSub;
                $lines[] = [$product, $qty, $lineSub];
            }

            $order = Order::create([
                'order_number' => 'CVS-'.now()->format('Ymd').'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT),
                'user_id' => User::where('email', $email)->value('id'),
                'shipping_name' => $name,
                'shipping_phone' => '0812-0000-000'.$seq,
                'shipping_address' => 'Jl. Contoh Alamat No. '.$seq,
                'shipping_city' => 'Banda Aceh',
                'shipping_postal_code' => '23121',
                'shipping_method' => 'reguler',
                'shipping_cost' => 0,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'status' => $status,
            ]);
            $seq++;

            foreach ($lines as [$product, $qty, $lineSub]) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $qty,
                    'subtotal' => $lineSub,
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => 'transfer_bank',
                'amount' => $order->total,
                'status' => $status === 'menunggu_pembayaran' ? 'menunggu_konfirmasi' : 'berhasil',
                'verified_at' => $status === 'menunggu_pembayaran' ? null : now(),
            ]);
        }
    }
}
