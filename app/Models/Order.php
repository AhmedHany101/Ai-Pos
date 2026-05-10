<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_type',
        'customer_id',
        'table_id',
        'captain_order_id',
        'user_id',
        'delivery_id',
        'total',
        'status',
        'daily_increment',
        'monthly_increment',
        'general_increment',
        'is_client_order',
        'open_time',
        'close_time',
        'date',
        'type',

    ];
    public function table()
    {
        return $this->belongsTo(Table::class, 'table_id', 'id');
    }
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id', 'id');
    }
    public function captainOrder()
    {
        return $this->belongsTo(User::class, 'captain_order_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function delivery()
    {
        return $this->belongsTo(User::class, 'delivery_id', 'id');
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }
    public function invoice()
    {
        return $this->hasOne(Invoice::class, 'order_id', 'id');
    }
}
