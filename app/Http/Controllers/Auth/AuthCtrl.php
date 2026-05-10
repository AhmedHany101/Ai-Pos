<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Controllers\Controller;
use App\Traits\Response\genralResponse;

class AuthCtrl extends Controller
{
    use genralResponse;
    //logout
      public function logout()
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
            return $this->sendResponse([], 'تم تسجيل الخروج', 200);
        } catch (\Exception $exception) {
            // Return the error message if an exception occurs
            return response()->json([
                'message' => 'فشل في العملية',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
}
