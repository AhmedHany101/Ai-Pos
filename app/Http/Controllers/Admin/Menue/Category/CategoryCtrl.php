<?php

namespace App\Http\Controllers\Admin\Menue\Category;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Traits\Response\genralResponse;
use App\Traits\FileUpload\UploadFileTrait;

class CategoryCtrl extends Controller
{
    use genralResponse, UploadFileTrait;
    //create category
    public function createCategory(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'name_en' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'description_en' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'status' => 'required|boolean',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        try {
            // Handle image upload if provided
            if ($request->hasFile('image')) {
                $uploadedImagePath = $this->uploadFile($request->file('image'), 'Category');
                $validatedData['image'] = $uploadedImagePath;
            }
            $category = Category::create($validatedData);
            return $this->sendResponse($category, 'تم إنشاء التصنيف بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في إنشاء التصنيف',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //update category
    public function updateCategory(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'name_en' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'description_en' => 'nullable|string',      
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'status' => 'required|boolean',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        try {
            $category = Category::find($id);
            if (!$category) {
                return response()->json(['message' => 'التصنيف غير موجود'], 404);
            }
            // Handle image upload if provided
            if ($request->hasFile('image')) {
                
                $uploadedImagePath = $this->uploadFile($request->file('image'), 'Category');
                $validatedData['image'] = $uploadedImagePath;
                //delete old image
                if ($category->image)
                {
                    File::delete(public_path($category->image));
                }
            }
            $category->update($validatedData);
            return $this->sendResponse($category, 'تم تحديث التصنيف بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في تحديث التصنيف',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //get categories list
    public function getCategoriesList()
    {
        try {
            $categories = Category::all();
            return $this->sendResponse($categories, 'تم جلب قائمة التصنيفات بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب قائمة التصنيفات',
                'error' => $exception->getMessage(),
            ], 400);    
        }
    }
    //get category details
    public function getCategoryDetails($id)
    {
        try {
            $category = Category::with('products')->find($id);
            if (!$category) {
                return response()->json(['message' => 'التصنيف غير موجود'], 404);
            }
            return $this->sendResponse($category, 'تم جلب تفاصيل التصنيف بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب تفاصيل التصنيف',
                'error' => $exception->getMessage(),        
            ], 400);    
        }
    }
}
