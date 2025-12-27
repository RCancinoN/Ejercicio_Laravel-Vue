<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->decimal('shipping', 10, 2);
            $table->decimal('tax_total', 10, 2);
            $table->decimal('products_subtotal', 10, 2);
            $table->decimal('total', 10, 2);
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('adress_id')->constrained('addresses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
