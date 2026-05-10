<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NamedDrinkRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'drink_name',
        'drink_name_en',
        'drink_id',
        'status',
        'notes',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function drink()
    {
        return $this->belongsTo(AiAgentDrink::class, 'drink_id', 'id');
    }
}
