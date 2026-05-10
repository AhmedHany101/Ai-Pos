<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'order_item_id',
        'user_id',
        'action',
        'model_type',
        'changes',
    ];
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class, 'order_item_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
