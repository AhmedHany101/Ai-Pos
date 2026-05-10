<?php

namespace App\Http\Controllers\Admin\Invoice;

use App\Models\Order;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Traits\Response\genralResponse;

class InvoiceCtrl extends Controller
{
    use genralResponse;
    //create invocie
    public function createInvoice(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'order_id' => 'required|exists:orders,id',
                'service' => 'nullable|numeric|min:0',
                'delivery_service' => 'nullable|numeric|min:0',
                'tax' => 'nullable|numeric|min:0',
                'discount' => 'nullable|numeric|min:0',
                'service_ratio' => 'nullable|numeric|min:0|max:100',
                'delivery_service_ratio' => 'nullable|numeric|min:0|max:100',
                'tax_ratio' => 'nullable|numeric|min:0|max:100',
                'discount_ratio' => 'nullable|numeric|min:0|max:100',
                'sub_total' => 'required|numeric|min:0',
                'total_amount' => 'required|numeric|min:0',
                'date' => 'nullable|date',

            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        }
        DB::beginTransaction();
        try {
            // Create invoice
            $validatedData['user_id'] = auth()->id();
            $invoice = Invoice::create($validatedData);
            $order = Order::findOrFail($validatedData['order_id']);
            $order->status = 'finished';
            $order->save();
            // Update all order items
            $order->orderItems()->update([
                'status' => 'finished'
            ]);
            if($order->type == 'table')
                {
                    $order->table()->update([
                        'available' =>true
                    ]);
                }
            DB::commit();
            return $this->sendResponse($invoice, '✅ تم إنشاء الفاتورة بنجاح', 201);
        } catch (\Throwable $exception) {

            DB::rollBack();

            return response()->json([
                'message' => 'فشل في إنشاء الفاتورة',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
    
    //update invoice
    public function updateInvoice(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'service' => 'nullable|numeric|min:0',
                'delivery_service' => 'nullable|numeric|min:0',
                'tax' => 'nullable|numeric|min:0',
                'discount' => 'nullable|numeric|min:0',
                'service_ratio' => 'nullable|numeric|min:0|max:100',
                'delivery_service_ratio' => 'nullable|numeric|min:0|max:100',
                'tax_ratio' => 'nullable|numeric|min:0|max:100',
                'discount_ratio' => 'nullable|numeric|min:0|max:100',
                'sub_total' => 'required|numeric|min:0',
                'total_amount' => 'required|numeric|min:0',
                'date' => 'nullable|date',

            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        }
        DB::beginTransaction();
        try {
            $invoice = Invoice::find($id);
            if (!$invoice) {
                return response()->json(['error' => 'البيانات غير موجود!'], 404);
            }
            $invoice->update($validatedData);
            DB::commit();
            return $this->sendResponse($invoice, '✅ تم تحديث الفاتورة بنجاح', 201);
        } catch (\Throwable $exception) {

            DB::rollBack();

            return response()->json([
                'message' => 'فشل في إنشاء الفاتورة',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
    //delete invoice
    public function deleteInvoice($id)
    {
        try {
            $invoice = Invoice::find($id);
            if (!$invoice) {
                return response()->json(['error' => 'البيانات غير موجود!'], 404);
            }
            $invoice->delete();
            return $this->sendResponse($invoice, '✅ تم حذف الفاتورة بنجاح', 200);
        } catch (\Throwable $exception) {

            DB::rollBack();

            return response()->json([
                'message' => 'فشل في إنشاء الفاتورة',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
    //get invoices
    public function getInvocies()
    {
        try {
            $invoice = Invoice::with('order.customer', 'user')->get();
            return $this->sendResponse($invoice, '✅ تم جلب الفاتورة بنجاح', 200);
        } catch (\Throwable $exception) {

            DB::rollBack();

            return response()->json([
                'message' => 'فشل في إنشاء الفاتورة',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
    
    //get invocie info
    public function getInvocieInfo($id)
    {
        try {
            $invoice = Invoice::with('order.orderItems.product','order.orderItems.drinks','order.table','order.customer','order.captainOrder','order.user', 'order.delivery', 'user')->find($id);
            if (!$invoice) {
                return response()->json(['error' => 'البيانات غير موجود!'], 404);
            }
            return $this->sendResponse($invoice, '✅ تم جلب الفاتورة بنجاح', 200);
        } catch (\Throwable $exception) {

            DB::rollBack();

            return response()->json([
                'message' => 'فشل في إنشاء الفاتورة',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
}
