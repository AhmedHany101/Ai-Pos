<?php

namespace App\Http\Controllers\Admin\SalesScreen;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Table;
use Illuminate\Http\Request;
use App\Traits\Response\genralResponse;

class MenueCtrl extends Controller
{
    use genralResponse;
    // menue
    public function menu()
    {
        try{
            $data =Category::where('status',1)->with(['products'=>function($q){
                $q->where('status',1);
            }])->get();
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
