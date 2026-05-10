<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitchenLog extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'order_item_id',
        'user_id',
        'received_at',
        'finished_at',
        'duration_minutes',
        'quantity',
        'date',
    ];
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class, 'order_item_id');
    }
    public function chef()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
