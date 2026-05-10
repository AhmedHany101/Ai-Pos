<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DrinkRete extends Model
{
    use HasFactory;
    protected $fillable = [
        'drink_id',
        'user_id',
        'rate',
        'comment'
    ];
    public function drink()
    {
        return $this->belongsTo(AiAgentDrink::class, 'drink_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
