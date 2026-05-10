<?php

namespace App\Http\Controllers\User\Menu;

use App\Http\Controllers\Controller;
use App\Models\AiAgentDrink;
use App\Models\Product;
use App\Traits\Response\genralResponse;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class MenuCtrl extends Controller
{
    use genralResponse;
    //get my drinks
    public function myDrinks()
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            $userId = $user->id;
            $drinks = AiAgentDrink::with('category', 'materials.material.measurmentUnit', 'ratings.user')->where('is_approved', true)->where('created_by', $userId)->get();
            return $this->sendResponse(['order' => $drinks], 'تم جلب البيانات بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في إنشاء الطاولات',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //get menus
       public function getProductsList()
    {
        try {
            $products = Product::where('status',1)->with('category')->get();
                $drinks = AiAgentDrink::with([
                'category',
                'materials.material.measurmentUnit',
                'ratings.user'
            ])->where('is_approved', true)->get();

            return $this->sendResponse(['products'=>$products,'drinks'=>$drinks], 'تم جلب قائمة المنتجات بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب قائمة المنتجات',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
        //make my drink in public menu
        public function makeDrinkPublic($drinkId)
        {
            try {
                $drink = AiAgentDrink::find($drinkId);
                if (!$drink) {
                    return response()->json([
                        'message' => 'المشروب غير موجود',
                    ], 403);
                }
                $drink->is_public = true;
                $drink->save();
                return $this->sendResponse(null, 'تم نشر المشروب بنجاح', 200);
            } catch (\Exception $exception) {
                return response()->json([
                    'message' => 'فشل في نشر المشروب',
                    'error' => $exception->getMessage(),
                ], 400);
            }
        }
    }
