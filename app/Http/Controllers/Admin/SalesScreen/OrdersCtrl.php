<?php

namespace App\Http\Controllers\Admin\SalesScreen;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrdersCtrl extends Controller
{
    //get delivery orders
    public function deliveryOrder()
    {
        try {
            $data = Order::where('order_type', 'delivery')->whereIn('status', ['pending', 'underway', 'out_of_preparation', 'delivered', 'under_review'])->with(['customer', 'table', 'captainOrder', 'delivery', 'orderItems.product','orderItems.drinks.materials.material', 'user'])->get();
            return response()->json([
                'data' => $data,
                'message' => 'تم جلب الطلبات بنجاح',
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب الطلبات',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
    //get takeaway orders
    public function takeawayOrders()
    {
        try {
            $data = Order::where('order_type', 'takeaway')->whereIn('status', ['pending', 'underway', 'out_of_preparation', 'delivered', 'under_review'])->with(['customer', 'table', 'captainOrder', 'delivery', 'orderItems.product','orderItems.drinks.materials.material', 'user'])->get();
            return response()->json([
                'data' => $data,
                'message' => 'تم جلب الطلبات بنجاح',
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب الطلبات',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
   
}
