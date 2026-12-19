<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('shipping_name');
            $table->string('shipping_phone', 25);
            $table->text('shipping_address');
            $table->string('shipping_city');
            $table->string('shipping_postal_code', 10);
            $table->text('shipping_note')->nullable();
            $table->string('shipping_method')->default('reguler');
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('subtotal', 14, 2);
            $table->decimal('total', 14, 2);
            $table->string('status')->default('menunggu_pembayaran');
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
