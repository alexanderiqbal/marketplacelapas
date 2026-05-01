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

        Schema::create('payment_optional_detail', function (Blueprint $table) {
            $table->id();

            $table->foreignId('payment_detail_id')
                ->constrained('tb_payment_detail')
                ->cascadeOnDelete();

            $table->foreignId('optional_id')
                ->constrained('optional_produk')
                ->cascadeOnDelete();

            $table->integer('qty')->default(1);

            $table->bigInteger('harga');

            $table->bigInteger('subtotal');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_optional_detail');
    }
};
