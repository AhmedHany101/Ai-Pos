<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiAgentDrinkMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'drink_id',
        'material_id',
        'quantity',
    ];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function drink()
    {
        return $this->belongsTo(AiAgentDrink::class,'drink_id');
    }
}
