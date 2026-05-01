<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    use HasFactory;

    protected $table = 'tb_payment_detail';

    protected $fillable = [
        'payment_id',
        'product_id',
        'quantity',
        'price',
        'subtotal'
    ];

    /**
     * Relasi ke tabel payment
     */
    public function payment()
    {
        return $this->belongsTo(ModelPayment::class, 'payment_id');
    }

    /**
     * Relasi ke tabel produk
     */
    public function product()
    {
        return $this->belongsTo(ModelProduk::class, 'product_id');
    }

    public function optionalDetails()
    {
        return $this->hasMany(PaymentOptionalDetail::class, 'payment_detail_id');
    }
}
