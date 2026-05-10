<?php

namespace App\Http\Controllers\User\Requests;

use App\Http\Controllers\Controller;
use App\Models\AiAgentDrink;
use App\Models\NamedDrinkRequest;
use Illuminate\Http\Request;

class DrinkNamedRequstesCtrl extends Controller
{
    //request name my drink
    public function requestNameMyDrink(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'drink_name' => 'required|string|max:255|unique:named_drink_requests,drink_name',
                'drink_name_en' => 'required|string|max:255|unique:named_drink_requests,drink_name_en',
                'notes' => 'nullable|string',
                'drink_id' => 'nullable|exists:ai_agent_drinks,id',
            ]);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في إرسال طلبك',
                'error' => $exception->getMessage(),
            ], 400);
        }
        try {
            //check if there are pending request for the same drink
            $existingRequest = NamedDrinkRequest::where('drink_id', $validatedData['drink_id'])->where('status', 'pending')->first();
            if ($existingRequest) {
                return response()->json([
                    'message' => 'هناك طلب معلق مسبق لهذا المشروب',
                ], 400);
            }
            //check if there are ai_drink with the same name
            $existingAiDrink = AiAgentDrink::where('name', $validatedData['drink_name'])->orWhere('name_en', $validatedData['drink_name_en'])->first();
            $namedDrinkRequest = NamedDrinkRequest::create(array_merge($validatedData, ['user_id' => auth()->id()]));
            return response()->json([
                'message' => 'تم إرسال طلبك بنجاح',
                'data' => $namedDrinkRequest,
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في إرسال طلبك',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
    //get my requests 
    public function getMyRequests()
    {
        try {
            $data = NamedDrinkRequest::where('user_id', auth()->id())->with('drink')->get();
            return response()->json([
                'message' => 'تم جلب طلباتك بنجاح',
                'data' => $data,
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب طلباتك',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
}
