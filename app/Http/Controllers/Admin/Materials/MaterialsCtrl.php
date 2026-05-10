<?php

namespace App\Http\Controllers\Admin\Materials;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MeasurmentUnit;
use App\Traits\Response\genralResponse;

class MaterialsCtrl extends Controller
{
    use genralResponse;
    //create material in array
    public function createMaterials(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'materials' => 'required|array',
                'materials.*.name' => 'required|string|max:255',
                'materials.*.name_en' => 'nullable|string|max:255',
                'materials.*.measurment_unit_id' => 'nullable|exists:measurment_units,id',
                'materials.*.cost_price_per_unit' => 'required|numeric|min:0',
                'materials.*.status' => 'boolean',
                'materials.*.stock_quantity' => 'numeric|min:0',
                'materials.*.max_usage_per_product' => 'numeric|min:0',
                'materials.*.min_stock_threshold' => 'numeric|min:0',
                'materials.*.keywords' => 'nullable|array',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        try {
            $createdMaterials = [];
            foreach ($validatedData['materials'] as $materialData) {
                $createdMaterials[] = Material::create($materialData);
            }
            return $this->sendResponse($createdMaterials, 'تم إنشاء المواد بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في إنشاء المواد',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //get materials list
      public function getMaterialsList()
    {
        try {
            $materials = Material::with('measurmentUnit')->get();
            return $this->sendResponse($materials, 'تم جلب قائمة المواد بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب قائمة المواد',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //update material
      public function updateMaterial(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'name_en' => 'nullable|string|max:255',
                'measurment_unit_id' => 'nullable|exists:measurment_units,id',
                'cost_price_per_unit' => 'required|numeric|min:0',
                'status' => 'boolean',
                'stock_quantity' => 'numeric|min:0',
                'max_usage_per_product' => 'numeric|min:0',
                'min_stock_threshold' => 'numeric|min:0',
                'keywords' => 'nullable|array',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        try {
            $material = Material::findOrFail($id);
            $material->update($validatedData);
            return $this->sendResponse($material, 'تم تحديث المادة بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في تحديث المادة',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
}