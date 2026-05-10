<?php

namespace App\Http\Controllers\Admin\Requests;

use App\Http\Controllers\Controller;
use App\Models\AiAgentDrink;
use App\Models\NamedDrinkRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DrinkNamedRequstesCtrl extends Controller
{
    //get all requests
    public function getAllRequests()
    {
        try {
            $data = NamedDrinkRequest::with('drink', 'user')->get();
            return response()->json([
                'message' => 'تم جلب الطلبات بنجاح',
                'data' => $data,
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب الطلبات',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
    //get pending requests
    public function getPendingRequests()
    {
        try {
            $data = NamedDrinkRequest::where('status', 'pending')->with('drink', 'user')->get();
            return response()->json([
                'message' => 'تم جلب الطلبات المعلقة بنجاح',
                'data' => $data,
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب الطلبات المعلقة',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
    //update request status
    public function updateRequestStatus(Request $request, $requestId)
    {
        $validatedData = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        try {

            DB::beginTransaction();

            $namedDrinkRequest = NamedDrinkRequest::findOrFail($requestId);

            $namedDrinkRequest->update([
                'status' => $validatedData['status'],
            ]);

            if ($validatedData['status'] === 'approved') {
                $this->setNameForDrink($namedDrinkRequest);
            }

            DB::commit();

            return response()->json([
                'message' => 'تم تحديث حالة الطلب بنجاح',
            ], 200);
        } catch (\Exception $exception) {

            DB::rollBack();

            return response()->json([
                'message' => 'فشل في تحديث حالة الطلب',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    // set name for the drink
    private function setNameForDrink($namedDrinkRequest)
    {
        $drink = AiAgentDrink::findOrFail($namedDrinkRequest->drink_id);

        $drink->update([
            'name' => $namedDrinkRequest->drink_name,
            'name_en' => $namedDrinkRequest->drink_name_en,
        ]);
    }
    //delete request
    public function deleteRequest(Request $request)
    {
        try{
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:named_drink_requests,id'
        ]);
        }
        catch(\Exception $exception){
            return response()->json([
                'message' => 'فشل في حذف الطلبات',
                'error' => $exception->getMessage(),
            ], 400);
        }

        try {
            NamedDrinkRequest::whereIn('id', $validated['ids'])->delete();

            return response()->json([
                'message' => 'تم حذف الطلبات بنجاح',
            ], 200);
        } catch (\Exception $exception) {

            return response()->json([
                'message' => 'فشل في حذف الطلبات',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
    //get request details
    public function getRequestDetails($requestId)
    {
        try {
            $data = NamedDrinkRequest::where('id', $requestId)->with('drink', 'user')->first();
            if (!$data) {
                return response()->json([
                    'message' => 'الطلب غير موجود',
                ], 404);
            }
            return response()->json([
                'message' => 'تم جلب تفاصيل الطلب بنجاح',
                'data' => $data,
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب تفاصيل الطلب',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
}
