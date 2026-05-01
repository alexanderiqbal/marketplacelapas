<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OptionalProduk extends Model
{
    use HasFactory;
    protected $table = 'optional_produk';

    public $fillable = [
        'produk_id',
        'nama_optional',
        'harga',
        'stok'
    ];

    public function produk()
    {
        return $this->belongsTo(ModelProduk::class, 'produk_id');
    }
}
