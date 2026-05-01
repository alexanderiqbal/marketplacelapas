<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {


        Schema::create('tb_payment_detail', function (Blueprint $table) {

            $table->id();

            $table->foreignId('payment_id')
                ->constrained('tb_payment')
                ->onDelete('cascade');

            $table->foreignId('product_id')
                ->constrained('tb_produk')
                ->onDelete('cascade');

            $table->unsignedInteger('quantity');

            $table->decimal('price', 12, 2);

            $table->decimal('subtotal', 12, 2);

            $table->timestamps();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_payment_detail');
    }
};
