<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelProduk extends Model
{
    use HasFactory;

    protected $table = 'tb_produk';

    protected $fillable = [

        'nama_produk',
        'kategori',
        'harga',
        'deskripsi',
        'fotoproduk',
        'stok',
        'penjualan',

    ];

    // Relasi dengan ModelPayment
    public function payment()
    {
        return $this->hasOne(ModelPayment::class, 'productId', 'id');
    }

    public function relasiKategori()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori', 'id');
    }

    public function optionalProduk()
    {
        return $this->hasMany(OptionalProduk::class, 'produk_id');
    }
}
