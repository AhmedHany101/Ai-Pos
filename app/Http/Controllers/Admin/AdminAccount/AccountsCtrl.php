<?php

namespace App\Http\Controllers\Admin\AdminAccount;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Traits\Response\genralResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;

class AccountsCtrl extends Controller
{
    use genralResponse;
    //get admin accounts list
    public function getAdminAccountsList()
    {
        try {
            $users=User::with('permissions')->where('type','admin')->get();
            return $this->sendResponse($users, 'تم جلب  حسابات المسؤولين بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب قائمة حسابات المسؤول',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //add admin account
    public function addAdminAccount(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users,username',
                'password' => 'required|string|min:6',
                'role' => 'required|string|in:admin,user,captain_order,delivery,cashier,kitchen,manager,head_manager',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:255',
                'phone2' => 'nullable|string|max:20',
                'address2' => 'nullable|string|max:255',
                'phone3' => 'nullable|string|max:20',
                'address3' => 'nullable|string|max:255',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        try {
            $validatedData['password'] = Hash::make($validatedData['password']);
            $validatedData['type'] = 'admin';
            $user = User::create($validatedData);
            // Create default permissions for the new admin user
            $user->permissions()->create();
            return $this->sendResponse($user->load('permissions'), 'تم إضافة حساب المسؤول بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في إضافة حساب المسؤول',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //update admin account
    public function updateAdminAccount(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'username' => 'sometimes|required|string|max:255|unique:users,username,'.$id,
                'password' => 'sometimes|required|string|min:6',
                'role' => 'sometimes|required|string|in:admin,user,captain_order,delivery,cashier,kitchen,manager,head_manager',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:255',
                  'phone2' => 'nullable|string|max:20',     
                'address2' => 'nullable|string|max:255',
                  'phone3' => 'nullable|string|max:20',
                'address3' => 'nullable|string|max:255',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        try {
            $user = User::find($id);
            if (!$user) {
                return $this->sendResponse(null, 'حساب المسؤول غير موجود', 404);
            }
            if (isset($validatedData['password'])) {
                $validatedData['password'] = Hash::make($validatedData['password']);
            }
            $user->update($validatedData);
            return $this->sendResponse($user, 'تم تحديث حساب المسؤول بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في تحديث حساب المسؤول',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //change admin account status
    public function changeAdminAccountStatus($id)
    {
        try {
            $user = User::find($id);
            if (!$user) {
                return $this->sendResponse(null, 'حساب المسؤول غير موجود', 404);
            }
            if ($user->is_active) {
                $user->is_active = 0;
            } else {
                $user->is_active = 1;
            }
            $user->save();
            return $this->sendResponse($user, 'تم تغيير حالة حساب المسؤول بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في تغيير حالة حساب المسؤول',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //get admin account details
    public function getAdminAccountDetails($id)
    {
        try {
            $user = User::with('permissions')->find($id);
            if (!$user) {
                return $this->sendResponse(null, 'حساب المسؤول غير موجود', 404);
            }
            return $this->sendResponse($user, 'تم جلب تفاصيل حساب المسؤول بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب تفاصيل حساب المسؤول',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
       //get admin account details
    public function getUsersAccountDetails()
    {
         try {
            $users=User::where('type','user')->get();
            return $this->sendResponse($users, 'تم جلب  حسابات المستخدمين بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب قائمة حسابات المستخدمين',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
     public function activeUsersAccountStatus($id)
    {
        try {
            $user = User::find($id);
            if (!$user) {
                return $this->sendResponse(null, 'حساب المسؤول غير موجود', 404);
            }
            if ($user->is_active) {
                $user->is_active = 0;
            } else {
                $user->is_active = 1;
            }
            $user->save();
            return $this->sendResponse($user, 'تم تغيير حالة حساب المسؤول بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في تغيير حالة حساب المسؤول',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
}