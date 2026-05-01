<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up()
    {
        Schema::create('tb_keranjang', function (Blueprint $table) {

            $table->id();

            // kolom harus dibuat dulu
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('produk_id');

            $table->integer('jumlah')->default(1);
            $table->json('optional_ids')->nullable();
            $table->unsignedBigInteger('payment_id')->nullable();

            $table->timestamps();

            // baru foreign key
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('produk_id')
                ->references('id')
                ->on('tb_produk')
                ->onDelete('cascade');

        });
    }

    public function down()
    {
        Schema::dropIfExists('tb_keranjang');
    }
};
