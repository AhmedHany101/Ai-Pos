<?php

namespace App\Http\Controllers\Admin\Materials;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MeasurmentUnit;
use App\Traits\Response\genralResponse;

class MeasurementUnitCtrl extends Controller
{
    use genralResponse;
    //create measurement unit
    public function createMeasurementUnit(Request $request)
{
    try {
        // نتأكد أن ال-request يحتوي على مصفوفة "units"
        $validatedData = $request->validate([
            'units' => 'required|array',
            'units.*.name' => 'required|string|max:255|unique:measurment_units,name',
            'units.*.abbreviation' => 'required|string|max:50|unique:measurment_units,abbreviation',
            'units.*.name_en' => 'nullable|string|max:255|unique:measurment_units,name_en',
        ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['errors' => $e->errors()], 422);
    }

    try {
        $createdUnits = [];

        foreach ($validatedData['units'] as $unitData) {
            $createdUnits[] = MeasurmentUnit::create($unitData);
        }

        return $this->sendResponse($createdUnits, 'تم إنشاء وحدات القياس بنجاح', 200);
    } catch (\Exception $exception) {
        return response()->json([
            'message' => 'فشل في إنشاء وحدات القياس',
            'error' => $exception->getMessage(),
        ], 400);
    }
}

    //get measurement units list
      public function getMeasurementUnitsList()
    {
        try {
            $measurementUnits = MeasurmentUnit::all();
            return $this->sendResponse($measurementUnits, 'تم جلب قائمة وحدات القياس بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب قائمة وحدات القياس',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //update measurement unit
      public function updateMeasurementUnit(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255|unique:measurment_units,name,'.$id,
                'abbreviation' => 'required|string|max:50|unique:measurment_units,abbreviation,'.$id,
                'name_en' => 'nullable|string|max:255|unique:measurment_units,name_en,'.$id,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        try {
            if (!MeasurmentUnit::find($id)) {
                return $this->sendResponse(null, 'وحدة القياس غير موجودة', 404);
            }
            MeasurmentUnit::where('id', $id)->update($validatedData);
            return $this->sendResponse($validatedData, 'تم تحديث وحدة القياس بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في تحديث وحدة القياس',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
}
