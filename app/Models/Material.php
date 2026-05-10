<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'name_en',
        'measurment_unit_id',
        'cost_price_per_unit',
        'status',
        'stock_quantity',
        'max_usage_per_product',
        'min_stock_threshold',
        'keywords',
    ];
    public function measurmentUnit()
    {
        return $this->belongsTo(MeasurmentUnit::class, 'measurment_unit_id', 'id');
    }
    protected $casts = [
    'keywords' => 'array',
];
}
