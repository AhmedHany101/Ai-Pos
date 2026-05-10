<?php

namespace App\Http\Controllers\Admin\SalesScreen;

use App\Models\Table;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Traits\Response\genralResponse;

class TablesCtrl extends Controller
{
    use genralResponse;
     //tables with orders
    public function tablesWithOrders()
    {
        try{
            $data =Table::where('status',1)->with('activeOrder')->get();
            return $this->sendResponse($data,'تم جلب القائمة بنجاح',200);
        }
        catch(\Exception $exception){
            return response()->json([
                'message' => 'فشل في جلب القائمة',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
}
