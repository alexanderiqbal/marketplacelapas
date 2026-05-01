<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelKeranjang extends Model
{
    use HasFactory;

    protected $table = 'tb_keranjang';
    protected $fillable = [
        'user_id',
        'produk_id',
        'jumlah',
        'optional_ids',
        'payment_id',
    ];

    protected $casts = [
        'optional_ids' => 'array',
    ];

    public function produk()
    {
        return $this->belongsTo(ModelProduk::class, 'produk_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
