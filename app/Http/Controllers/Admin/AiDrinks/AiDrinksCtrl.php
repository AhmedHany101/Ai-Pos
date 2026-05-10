<?php

namespace App\Http\Controllers\Admin\AiDrinks;

use App\Models\AiAgentDrink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Traits\Response\genralResponse;

class AiDrinksCtrl extends Controller
{
    use genralResponse;
    //get ai drinks
    public function getAiDrinks()
    {
        try {

            $data = AiAgentDrink::with([
                'category',
                'creator',
                'materials.material.measurmentUnit',
                'ratings.user'
                
            ])->get();

            return $this->sendResponse($data, 'تم جلب المشروبات مع الخامات بنجاح', 200);
        } catch (\Throwable $e) {

            return response()->json([
                'error' => 'Failed to fetch drinks',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function updateAiDrink(Request $request, $drinkId)
    {
        try {
            $drink = AiAgentDrink::findOrFail($drinkId);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'المشروب غير موجود',
                'error' => $e->getMessage()
            ], 404);
        }

        try {
            $validatedData = $request->validate([
                'drink_name' => 'sometimes|string|max:255',
                'name_en'=>'nullable|string',
                'name'=>'nullable|string',
                'description' => 'nullable|string',
                'description_en' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'status' => 'nullable|boolean',
                'temperature' => 'nullable|string|max:50',
                'category_id' => 'nullable|exists:categories,id',
                'taste' => 'nullable|string|max:50',
                'price' => 'nullable|numeric|min:0',
                'prepare_time'=>'nullable|numeric|min:0',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        DB::beginTransaction();
        try {
            if ($request->hasFile('image')) {
                $uploadedImagePath = $this->uploadFile($request->file('image'), 'Products');
                $validatedData['image'] = $uploadedImagePath;
                   if ($drink->image)
                {
                    File::delete(public_path($drink->image));
                }
            }
            $drink->update($validatedData);


            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث المشروب بنجاح',
                'data' => $drink
            ], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'فشل في تحديث المشروب',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
