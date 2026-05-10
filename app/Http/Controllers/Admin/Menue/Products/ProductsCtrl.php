<?php

namespace App\Http\Controllers\Admin\Menue\Products;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Traits\Response\genralResponse;
use App\Traits\FileUpload\UploadFileTrait;

class ProductsCtrl extends Controller
{
    use genralResponse , UploadFileTrait;
    //add products in array
    public function addProducts(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'products' => 'required|array',
                'products.*.name' => 'required|string|max:255',
                'products.*.name_en' => 'nullable|string|max:255',
                'products.*.description' => 'nullable|string',
                'products.*.description_en' => 'nullable|string',
                'products.*.price' => 'required|numeric',
                'products.*.category_id' => 'required|integer|exists:categories,id',
                'products.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'products.*.prepare_time' => 'nullable|integer',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        try {
            $productsData = [];
            foreach ($validatedData['products'] as $product) {
                // Handle image upload if provided
                if (isset($product['image'])) {
                    $uploadedImagePath = $this->uploadFile($product['image'], 'Products');
                    $product['image'] = $uploadedImagePath;
                }
                $product['code'] = 'P' . str_pad(Product::max('id') + 1, 6, '0', STR_PAD_LEFT);
                $productsData[] = $product;
                // Here you can save each product to the database
                Product::create($product);
            }

            
            return $this->sendResponse($productsData, 'تم إضافة المنتجات بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في إضافة المنتجات',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //update product 
    public function updateProduct(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'name_en' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'description_en' => 'nullable|string',
                'price' => 'required|numeric',
                'category_id' => 'required|integer|exists:categories,id',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'status' => 'required|boolean',
                'prepare_time' => 'nullable|integer',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        try {
            $product=Product::find($id);
            if (!$product) {
                return $this->sendResponse(null, 'المنتج غير موجود', 404);
            }
            // Handle image upload if provided
            if ($request->hasFile('image')) {
                if ($product->image) {
                    File::delete(public_path($product->image));
                }
                $uploadedImagePath = $this->uploadFile($request->file('image'), 'Products');
                $validatedData['image'] = $uploadedImagePath;
            }
            // Here you can update the product in the database using $id and $validatedData
            Product::where('id', $id)->update($validatedData);
            return $this->sendResponse($validatedData, 'تم تحديث المنتج بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في تحديث المنتج',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //get products list
    public function getProductsList()
    {
        try {
            $product = Product::with('category')->get();
            return $this->sendResponse($product, 'تم جلب قائمة المنتجات بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب قائمة المنتجات',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //get product details
    public function getProductDetails($id)
    {
        try {
            $product = Product::with('category')->find($id);
            if (!$product) {
                return $this->sendResponse(null, 'المنتج غير موجود', 404);
            }
            return $this->sendResponse($product, 'تم جلب تفاصيل المنتج بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب تفاصيل المنتج',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }

}
