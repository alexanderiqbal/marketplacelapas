<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up()
    {
        Schema::create('tb_payment', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('order_id')->unique();

            $table->string('snap_token')->nullable();

            $table->string('payment_method')->nullable();

            $table->enum('payment_status', [
                'pending',
                'paid',
                'failed',
                'expired',
                'cancel'
            ])->default('pending');

            $table->string('status')->nullable();

            $table->decimal('total_paid', 12, 2);

            $table->timestamp('payment_date')->nullable();



            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tb_payment');
    }
};
