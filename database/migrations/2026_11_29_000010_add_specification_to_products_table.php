<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Disebut pada Halaman Detail Produk di proposal: "...gambar, nama, harga, deskripsi, spesifikasi, ketersediaan stok"
            $table->text('specification')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('specification');
        });
    }
};
