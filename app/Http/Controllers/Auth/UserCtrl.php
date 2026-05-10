<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Controllers\Controller;
use App\Traits\Response\genralResponse;

class UserCtrl extends Controller
{
    use genralResponse;
    //login 
      public function login(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'phone' => 'required',
                'password' => 'required',
            ], [
                'phone.required' => 'حقل الهاتف مطلوب.',
                'password.required' => 'حقل كلمة المرور مطلوب.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        try {
            $credentials = [
                'phone' => $validatedData['phone'],
                'password' => $validatedData['password'],
            ];

            $user = User::where('phone', $validatedData['phone'])->first();

            if (!$user) {
                return $this->sendResponse(null, 'رقم الهاتف غير صالح', 401);
            }

            if ($user->is_active == 0) {
                return $this->sendResponse([
                    'id' => $user->id,
                    'phone' => $user->phone
                ], 'الحساب غير مفعل. يرجى تفعيل الحساب أولاً.', 403);
            }
         
            $token = JWTAuth::attempt($credentials);

            if (!$token) {
                return $this->sendResponse(null, 'كلمة المرور غير صالحة', 401);
            }

            return $this->sendResponse(['user' => $user, 'token' => $token], 'تم تسجيل الدخول بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في تسجيل الدخول',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }

}
