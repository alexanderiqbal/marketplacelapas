<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up()
    {
        Schema::create('tb_produk', function (Blueprint $table) {
            $table->id();

            $table->string('nama_produk');
            $table->foreignId('kategori')->constrained('kategori_produk')->cascadeOnDelete()->cascadeOnUpdate();
            $table->bigInteger('harga');
            $table->text('deskripsi');
            $table->string('fotoproduk');
            $table->integer('stok');
            $table->integer('penjualan')->default(0);  // Menambahkan kolom sales untuk mencatat jumlah penjualan
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tb_produk');
    }
};
