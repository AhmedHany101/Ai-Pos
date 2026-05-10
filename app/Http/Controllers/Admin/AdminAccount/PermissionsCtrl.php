<?php

namespace App\Http\Controllers\Admin\AdminAccount;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Permations;
use App\Traits\Response\genralResponse;

class PermissionsCtrl extends Controller
{
    use genralResponse;
    //add or update permissions
      public function addOrUpdatePermissions(Request $request, $userId)
    {
        try {
            $validatedData = $request->validate([
                'add' => 'required|boolean',
                'edit' => 'required|boolean',
                'delete' => 'required|boolean',
                'view' => 'required|boolean',
                'print' => 'required|boolean',
                'export' => 'required|boolean',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        try {
            $permissions = Permations::updateOrCreate(
                ['user_id' => $userId],
                $validatedData
            );
            return $this->sendResponse($permissions, 'تم إضافة أو تحديث الصلاحيات بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في إضافة أو تحديث الصلاحيات',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
}