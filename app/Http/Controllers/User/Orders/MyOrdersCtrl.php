<?php

namespace App\Http\Controllers\User\Orders;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Traits\Response\genralResponse;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class MyOrdersCtrl extends Controller
{
    use genralResponse;
    //get my order
    public function myOrder()
    {
        try {

            $user = JWTAuth::parseToken()->authenticate();
            $userId = $user->id;
            $order = Order::with('orderItems.product', 'orderItems.drinks', 'invoice')->where('customer_id', $user->id)->get();
            return $this->sendResponse(['order' => $order], 'تم جلب البيانات بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في إنشاء الطاولات',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
}
