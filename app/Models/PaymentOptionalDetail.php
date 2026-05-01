<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentOptionalDetail extends Model
{
    use HasFactory;
    protected $table = 'payment_optional_detail';

    protected $fillable = [
        'payment_detail_id',
        'optional_id',
        'qty',
        'harga',
        'subtotal'
    ];

    public function optional()
    {
        return $this->belongsTo(OptionalProduk::class, 'optional_id');
    }
}
