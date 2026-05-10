<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiAgentDrink extends Model
{
    use HasFactory;
    protected $fillable = [
        'drink_name',
        'description',
        'ingredients',
        'image',
        'status',
        'description_en',
        'name_en',
        'name',
        'created_by',
        'temperature',
        'taste',
        'is_approved',
        'approval_notes',
        'prepare_time',
        'category_id',
        'price',
        'code',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
 public function materials()
    {
        return $this->hasMany(AiAgentDrinkMaterial::class,'drink_id');
    }
      protected $casts = [
        'ingredients' => 'array'
    ];
    public function ratings()
    {
        return $this->hasMany(DrinkRete::class, 'drink_id');
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'drink_id', 'id');
    }
}

