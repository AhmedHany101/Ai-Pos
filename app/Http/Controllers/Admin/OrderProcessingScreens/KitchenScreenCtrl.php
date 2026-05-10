<?php

namespace App\Http\Controllers\Admin\OrderProcessingScreens;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Traits\Response\genralResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\KitchenLog;

class KitchenScreenCtrl extends Controller
{
    use genralResponse;
    //retrun order items in prepeations    groupued by order
    public function orderItems()
    {
        try {

            $items = Order::with([
                'orderItems.product',
                'orderItems.drinks.materials.material.measurmentUnit',
            ])
                ->whereNotIn('status', ['finished', 'canceled', 'delivered', 'under_review', 'pickup'])
                ->orderBy('created_at')
                ->get();

            return $this->sendResponse($items, 'تم جلب العناصر بنجاح', 200);
        } catch (\Throwable $e) {

            return response()->json([
                'error' => 'Failed to fetch order items',
                'message' => $e->getMessage()
            ], 500);
        }
    }


   public function changeStatus(Request $request)
{
    try {

        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:order_items,id',
            'status' => 'required|in:pending,in_prepration,finished,under_review,pickup'
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['errors' => $e->errors()], 422);
    }

    $ids = $validated['ids'];
    $status = $validated['status'];

    try {

        return DB::transaction(function () use ($ids, $status) {

            $items = OrderItem::whereIn('id', $ids)->get();

            // ✅ تحديث الحالة
            OrderItem::whereIn('id', $ids)->update([
                'status' => $status,
                'close_time' => $status === 'pickup' ? now() : null
            ]);

            foreach ($items as $item) {

                // =========================
                // 🔥 عند بدء التحضير
                // =========================
                if ($status === 'in_prepration') {

                    KitchenLog::create([
                        'order_id' => $item->order_id,
                        'order_item_id' => $item->id,
                        'user_id' => auth()->id(),

                        'received_at' => now(),
                        'finished_at' => null,
                        'duration_minutes' => null,

                        'quantity' => $item->quantity,
                        'date' => now()->toDateString(),
                    ]);
                }

                // =========================
                // 🔥 عند التسليم (pickup)
                // =========================
                if ($status === 'pickup') {

                    $log = KitchenLog::where('order_item_id', $item->id)
                        ->latest()
                        ->first();

                    if ($log && $log->received_at) {

                        $duration = now()->diffInMinutes($log->received_at);

                        $log->update([
                            'finished_at' => now(),
                            'duration_minutes' => $duration,
                            'user_id' => auth()->id(), // آخر واحد سلّم
                        ]);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => '✅ Order items updated successfully'
            ]);
        });

    } catch (\Throwable $e) {

        return response()->json([
            'error' => 'Failed to update order items',
            'message' => $e->getMessage()
        ], 500);
    }
}
}
