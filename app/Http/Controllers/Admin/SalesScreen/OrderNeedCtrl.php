<?php

namespace App\Http\Controllers\Admin\SalesScreen;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Traits\Response\genralResponse;

class OrderNeedCtrl extends Controller
{
    use genralResponse;
    //get captains user
    public function getCaptains()
    {
        try {  
            $data = User::where('role','captain_order')->where('is_active',1)->get(); 
            return response()->json([
                'data' => $data,
                'message' => 'تم جلب المناديب بنجاح',
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب المناديب',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
    //get delivery users
    public function getDeliveryUsers()
    {
        try {  
            $data = User::where('role','delivery')->where('is_active',1)->get(); 
            return response()->json([
                'data' => $data,
                'message' => 'تم جلب مناديب التوصيل بنجاح',
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب مناديب التوصيل',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
}
