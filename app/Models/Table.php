<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Table extends Model
{
    use HasFactory;
    protected $fillable = [
        'qr_code',
        'name',
        'status',
        'available',
    ];
       public static function generateQrCode()
      {
          do {
              $qrCode = Str::random(10); // Generate a 10-character unique string
          } while (self::where('qr_code', $qrCode)->exists()); // Ensure uniqueness
  
          return $qrCode;
      }
      public function activeOrder()
      {
          return $this->hasOne(Order::class, 'table_id', 'id')->with('orderItems.drinks.materials.material','user','customer','captainOrder')->whereIn('status',['pending','underway','out_of_preparation','delivered','under_review']);
      }
}
