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

        Schema::create('optional_produk', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produk_id')
                ->constrained('tb_produk')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('nama_optional');

            $table->bigInteger('harga');

            $table->integer('stok')->default(0);

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('optional_produk');
    }
};
