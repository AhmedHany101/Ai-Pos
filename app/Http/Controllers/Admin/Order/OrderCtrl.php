<?php

namespace App\Http\Controllers\Admin\Order;

use App\Events\OrderCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Order\CreateOrder;
use App\Http\Requests\Order\UpdateCustomerOrder;
use App\Http\Requests\Order\UpdateOrder;
use App\Http\Requests\OrderItems\AddItems;
use App\Http\Requests\OrderItems\UpdateItems as UpdateOrderItemRequest;
use App\Models\Log;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Table;
use App\Models\User;
use App\Services\Order\MakeOrder;
use App\Services\OrderItems\AddItems as OrderItemsService;
use App\Services\OrderItems\UpdateItems as UpdateOrderItemsService;
use App\Traits\Response\genralResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class OrderCtrl extends Controller
{
    use genralResponse;
    //=====================================================create order====================================================================
        public function createOrder(CreateOrder $request, MakeOrder $service)
        {
            try {

                $order = $service->handle($request->validated());
                $userId =2;
                broadcast(new OrderCreated($order, $userId))->toOthers();

                return response()->json([
                    'order_id' => $order->id,
                    'status' => 'open'
                ], 201);
            } catch (\Throwable $e) {

                return response()->json([
                    'message' => 'فشل في العملية',
                    'error' => $e->getMessage()
                ], 500);
            }
        }
    //=============================================================================================================================
    //====================================================Update Order=============================================================================
       public function updateOrder(UpdateOrder $request, $id)
{
    try {
        $validatedData = $request->validated();

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['errors' => $e->errors()], 422);
    }

    try {

        $order = Order::find($id);

        if (!$order) {
            return $this->sendResponse(null, 'الطلب غير موجود', 404);
        }

        // 🟡 old order state
        $oldOrder = $order->getOriginal();

        // 🟢 update order
        $order->update($validatedData);

        // 🔵 new order changes
        $orderChanges = $order->getChanges();

        $changes = [];

        foreach ($orderChanges as $key => $newValue) {
            $changes[$key] = [
                'old' => $oldOrder[$key] ?? null,
                'new' => $newValue
            ];
        }

        // ===================================
        // 🔥 Update order items based on status
        // ===================================

        if (isset($validatedData['status'])) {

            $statusMap = [
                'canceled' => 'canceled',
                'finished' => 'finished',
                'out_of_preparation' => 'finished',
                'pickup' => 'pickup',
                'under_review' => 'under_review',
                'in_prepration' => 'in_prepration',
            ];

            $newStatus = $statusMap[$validatedData['status']] ?? null;

            if ($newStatus) {
                $order->orderItems()->update(['status' => $newStatus]);
            }
        }

        // ===================================
        // 🔥 Log
        // ===================================

        Log::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'action' => 'updated',
            'model_type' => 'order',
            'changes' => json_encode($changes),
        ]);

        return $this->sendResponse($order, 'تم تحديث الطلب بنجاح', 200);

    } catch (\Exception $exception) {

        return response()->json([
            'message' => 'فشل في تحديث الطلب',
            'error' => $exception->getMessage(),
        ], 400);
    }
}
       public function updateOrderCustomer(UpdateCustomerOrder $request, $customerId)
{
    try {
        $validatedData = $request->validated();

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['errors' => $e->errors()], 422);
    }

    try {

        $customer = User::find($customerId);

        if (!$customer) {
            return $this->sendResponse(null, 'العميل غير موجود', 404);
        }

        // 🟡 old values
        $oldValues = $customer->getOriginal();

        $changes = [];

        // ===================================
        // 🔥 handle phone + password logic
        // ===================================

        if (isset($validatedData['phone']) && $customer->phone !== $validatedData['phone']) {

            $changes['phone'] = [
                'old' => $customer->phone,
                'new' => $validatedData['phone']
            ];

            $changes['password'] = [
                'old' => '********',
                'new' => 'hashed_from_phone'
            ];

            $customer->phone = $validatedData['phone'];
            $customer->password = Hash::make($validatedData['phone']);
        }

        // ===================================
        // 🔥 update rest of fields
        // ===================================

        $customer->update($validatedData);

        // capture other changes
        $newChanges = $customer->getChanges();

        foreach ($newChanges as $key => $newValue) {

            if ($key === 'password') continue; // already handled

            $changes[$key] = [
                'old' => $oldValues[$key] ?? null,
                'new' => $newValue
            ];
        }

        // ===================================
        // 🔥 LOG
        // ===================================

        Log::create([
            'user_id' => auth()->id(),
            'model_type' => 'user',
            'action' => 'updated',
            'order_id' => null,
            'order_item_id' => null,
            'changes' => json_encode($changes),
        ]);

        return $this->sendResponse($customer, 'تم تحديث عميل الطلب بنجاح', 200);

    } catch (\Exception $exception) {

        return response()->json([
            'message' => 'فشل في تحديث عميل الطلب',
            'error' => $exception->getMessage(),
        ], 400);
    }
}
    //=============================================================================================================================
    //===================================================Delete Order=======================================================================
       public function deleteOrder($id)
{
    try {

        $order = Order::find($id);

        if (!$order) {
            return $this->sendResponse(null, 'الطلب غير موجود', 404);
        }

        // 🟡 حفظ كل الداتا قبل الحذف (FULL SNAPSHOT)
        $oldValues = $order->load(['orderItems', 'table'])->toArray();

        // ===================================
        // 🔥 LOG قبل الحذف
        // ===================================

        Log::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'model_type' => 'order',
            'changes' => json_encode([
                'old' => $oldValues,
                'new' => null
            ]),
        ]);

        // ===================================
        // 🔥 free table if needed
        // ===================================

        if ($order->type === 'table') {
            $order->table()->update([
                'available' => true
            ]);
        }

        // ===================================
        // 🔥 delete order
        // ===================================

        $order->delete();

        return $this->sendResponse(null, 'تم حذف الطلب بنجاح', 200);

    } catch (\Exception $exception) {

        return response()->json([
            'message' => 'فشل في حذف الطلب',
            'error' => $exception->getMessage(),
        ], 400);
    }
}
    //=============================================================================================================================
    //====================================================Order Items Management=============================================================
    //add new item to order
public function addNewItem(AddItems $request, OrderItemsService $service)
{
    try {

        $data = $request->validated();

        $order = Order::with('orderItems')->find($data['order_id']);

        if (!$order) {
            return response()->json([
                'message' => 'الطلب غير موجود'
            ], 404);
        }

        // 🟡 قبل الإضافة (IDs فقط)
        $oldIds = $order->orderItems->pluck('id')->toArray();

        // 🔥 تنفيذ الإضافة
        $service->handle($order, $data['items']);

        // 🔵 بعد الإضافة
        $order->refresh()->load('orderItems');

        $newIds = $order->orderItems->pluck('id')->toArray();

        // 🟢 الفرق الحقيقي
        $addedIds = array_values(array_diff($newIds, $oldIds));

        // لو مفيش إضافة فعلية
        if (empty($addedIds)) {
            return $this->sendResponse(null, 'لا يوجد عناصر جديدة', 200);
        }

        $addedItems = $order->orderItems
            ->whereIn('id', $addedIds)
            ->values()
            ->toArray();

        Log::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'action' => 'added_items',
            'model_type' => 'order_items',
            'changes' => json_encode([
                'added' => $addedItems,
                'before_count' => count($oldIds),
                'after_count' => count($newIds),
            ]),
        ]);

        return $this->sendResponse(null, 'تم إضافة العناصر للطلب بنجاح', 201);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => '❌ فشل في إضافة العناصر',
            'error' => $e->getMessage()
        ], 500);
    }
}

    //update irder item close time
    public function updateItemCloseTime($id)
    {
        try {
            $item = OrderItem::find($id);

            if (!$item) {
                return $this->sendResponse(null, 'العنصر غير موجود', 404);
            }

            // 🟡 القيم القديمة
            $oldValues = $item->getOriginal();

            // 🟢 التحديث
            $item->update([
                'close_time' => now(),
                'status' => 'finished',
            ]);

            // 🔵 القيم الجديدة
            $newValues = $item->getChanges();

            $changes = $this->formatChanges($oldValues, $newValues);

            $order = Order::find($item->order_id);

            Log::create([
                'order_id' => $order->id,
                'order_item_id' => $item->id,
                'user_id' => auth()->id(),
                'action' => 'updated',
                'model_type' => 'order_item',
                'changes' => json_encode($changes),
            ]);

            return $this->sendResponse([], '✅ تم تعديل العنصر بنجاح');
        } catch (\Throwable $e) {
            return response()->json([
                'message' => '❌ فشل في تعديل العنصر.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    //delete order item
    public function deleteOrderItem($id)
    {
        try {
        $item = OrderItem::find($id);

        if (!$item) {
            return $this->sendResponse(null, 'العنصر غير موجود', 404);
        }

        $order = Order::find($item->order_id);

        // 🔥 كل البيانات قبل الحذف
        $oldValues = $item->toArray();

        Log::create([
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'model_type' => 'order_item',
            'changes' => json_encode([
                'old' => $oldValues,
                'new' => null
            ]),
        ]);

        $item->delete();

        return $this->sendResponse([], '✅ تم حذف العنصر بنجاح');

    } catch (\Throwable $e) {
        return response()->json([
            'message' => '❌ فشل في حذف العنصر.',
            'error' => $e->getMessage(),
        ], 500);
    }
}
        //update order item
       public function updateOrderItem(UpdateOrderItemRequest $request, UpdateOrderItemsService $service)
{
    try {

        $data = $request->validated();

        $item = OrderItem::find($data['id']);

        if (!$item) {
            return response()->json([
                'message' => 'العنصر غير موجود'
            ], 404);
        }

        // 🟡 القديم
        $oldValues = $item->getOriginal();

        // 🟢 التحديث
        $service->handle($item, $data);

        // 🔵 الجديد
        $newValues = $item->getChanges();

        $changes = $this->formatChanges($oldValues, $newValues);

        $order = Order::find($item->order_id);

        Log::create([
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'user_id' => auth()->id(),
            'action' => 'updated',
            'model_type' => 'order_item',
            'changes' => json_encode($changes),
        ]);

        return $this->sendResponse(null, 'تم تعديل بيانات العنصر بنجاح', 200);

    } catch (\Throwable $e) {
        return response()->json([
            'message' => '❌ فشل في تعديل العنصر',
            'error' => $e->getMessage()
        ], 500);
    }
}
        private function formatChanges($oldValues, $newValues)
{
    $changes = [];

    foreach ($newValues as $key => $newValue) {
        $changes[$key] = [
            'old' => $oldValues[$key] ?? null,
            'new' => $newValue
        ];
    }

    return $changes;
}
    //=============================================================================================================================
    //===================================================Get Order==========================================================================
        public function getorders()
        {
            try {
                $orders = Order::whereIn('status', ['pending','underway','out_of_preparation','delivered','under_review'])->with('customer', 'table', 'captainOrder', 'delivery', 'orderItems.product','orderItems.drinks.materials.material','user')->get();
                return $this->sendResponse($orders, 'تم جلب قائمة الطلبات بنجاح', 200);
            } catch (\Exception $exception) {
                return response()->json([
                    'message' => 'فشل في جلب قائمة الطلبات',
                    'error' => $exception->getMessage(),
                ], 400);
            }
        }
        //get closed orders
        public function getClosedOrders()
        {
            try {
                $orders = Order::whereIn('status', ['finished','canceled'])->with('customer', 'table', 'captainOrder', 'delivery', 'orderItems.product','orderItems.drinks.materials.material','user')->get();
                return $this->sendResponse($orders, 'تم جلب قائمة الطلبات المغلقة بنجاح', 200);
            } catch (\Exception $exception) {
                return response()->json([
                    'message' => 'فشل في جلب قائمة الطلبات المغلقة',
                    'error' => $exception->getMessage(),
                ], 400);
            }
        }
        //get order details
        public function getOrderDetails($id)
        {
            try {
                $order = Order::with('customer', 'table', 'captainOrder', 'delivery', 'orderItems.product','orderItems.drinks.materials.material','user')->find($id);
                if (!$order) {
                    return $this->sendResponse(null, 'الطلب غير موجود', 404);
                }
                return $this->sendResponse($order, 'تم جلب تفاصيل الطلب بنجاح', 200);
            } catch (\Exception $exception) {
                return response()->json([
                    'message' => 'فشل في جلب تفاصيل الطلب',
                    'error' => $exception->getMessage(),
                ], 400);
            }
        }
    //=============================================================================================================================
}
