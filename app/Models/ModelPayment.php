<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelPayment extends Model
{
    use HasFactory;

    protected $table = 'tb_payment';

    protected $fillable = [
        'user_id',
        'order_id',
        'payment_method',
        'payment_status',
        'status',
        'payment_date',
        'total_paid',
        'snap_token',

    ];

    protected $casts = [
    'payment_date' => 'datetime',
];

    /**
     * Relasi ke tabel users
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke payment detail
     */
    public function details()
    {
        return $this->hasMany(PaymentDetail::class, 'payment_id');
    }
}
