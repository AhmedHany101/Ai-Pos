<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'user_id',
        'service',
        'delivery_service',
        'tax',
        'discount',
        'service_ratio',
        'delivery_service_ratio',
        'tax_ratio',
        'discount_ratio',
        'sub_total',
        'total_amount',
        'date',
    ];
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
