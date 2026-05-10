<?php

namespace App\Http\Controllers\Admin\OrderProcessingScreens;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Traits\Response\genralResponse;

class PublicOrderScreenCtrl extends Controller
{
    use genralResponse;
    //retrun order items in prepeations    groupued by order
    public function orders()
    {
        try {

            $orders = Order::whereNotIn('status', ['finished', 'canceled', 'delivered', 'under_review'])
                ->with([
                    'orderItems.product',
                    'orderItems.drinks.materials.material.measurmentUnit',
                    'delivery',
                    'user',
                    'captainOrder',
                    'customer',
                    'table'
                ])
                ->orderBy('created_at')
                ->get();

            return (['data'=>$orders,'message'=>'تم جلب العناصر بنجاح', 200]);
        } catch (\Throwable $e) {

            return response()->json([
                'error' => 'Failed to fetch order items',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
