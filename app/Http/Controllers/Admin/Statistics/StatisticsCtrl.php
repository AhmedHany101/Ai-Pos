<?php

namespace App\Http\Controllers\Admin\Statistics;

use App\Http\Controllers\Controller;
use App\Models\AiAgentDrink;
use App\Models\AiConversation;
use Illuminate\Http\Request;

class StatisticsCtrl extends Controller
{
    //get drinks with coversation and messages
    public function drinksWithConversation()
    {
        try {
            $data = AiConversation::with('messages', 'drink.materials.material.measurmentUnit','user')->get();
            return response()->json([
                'message' => 'تم جلب البيانات بنجاح',
                'data' => $data,
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب البيانات',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
    //get the usage of each material in all drinks where used in orders and inside its data return the drink with the amount used
    public function materialUsage(Request $request)
    {
        try {
            $request->validate([
                'date' => 'nullable|date',
                'from_date' => 'nullable|date',
                'to_date' => 'nullable|date|after_or_equal:from_date',
            ]);

            $query = \App\Models\OrderItem::with(['drink.materials.material.measurmentUnit', 'order']);

            if ($request->filled('date')) {
                $query->whereHas('order', function ($q) use ($request) {
                    $q->whereDate('created_at', $request->input('date'));
                });
            } elseif ($request->filled('from_date') && $request->filled('to_date')) {
                $query->whereHas('order', function ($q) use ($request) {
                    $q->whereBetween('created_at', [
                        $request->input('from_date') . ' 00:00:00',
                        $request->input('to_date') . ' 23:59:59',
                    ]);
                });
            }

            $orderItems = $query->get();

            $materialUsage = [];
            $dailyUsage = [];

            foreach ($orderItems as $orderItem) {
                $order = $orderItem->order;
                $drink = $orderItem->drink;

                if (!$order || !$drink) {
                    continue;
                }

                $orderDate = $order->created_at ? $order->created_at->toDateString() : null;
                $orderItemQuantity = $orderItem->quantity ?? 0;

                foreach ($drink->materials as $drinkMaterial) {
                    $material = $drinkMaterial->material;
                    if (!$material) {
                        continue;
                    }

                    $usedQuantity = ($drinkMaterial->quantity ?? 0) * $orderItemQuantity;
                    if ($usedQuantity <= 0) {
                        continue;
                    }

                    $materialId = $material->id;

                    if (!isset($materialUsage[$materialId])) {
                        $materialUsage[$materialId] = [
                            'material_id' => $materialId,
                            'material_name' => $material->name,
                            'unit' => $material->measurmentUnit->name ?? null,
                            'total_used' => 0,
                            'drinks' => [],
                        ];
                    }

                    $materialUsage[$materialId]['total_used'] += $usedQuantity;

                    if (!isset($materialUsage[$materialId]['drinks'][$drink->id])) {
                        $materialUsage[$materialId]['drinks'][$drink->id] = [
                            'drink_id' => $drink->id,
                            'drink_name' => $drink->drink_name,
                            'amount_used' => 0,
                        ];
                    }

                    $materialUsage[$materialId]['drinks'][$drink->id]['amount_used'] += $usedQuantity;

                    if ($orderDate) {
                        if (!isset($dailyUsage[$orderDate][$materialId])) {
                            $dailyUsage[$orderDate][$materialId] = [
                                'material_id' => $materialId,
                                'material_name' => $material->name,
                                'unit' => $material->measurmentUnit->name ?? null,
                                'total_used' => 0,
                            ];
                        }
                        $dailyUsage[$orderDate][$materialId]['total_used'] += $usedQuantity;
                    }
                }
            }

            $result = array_values(array_map(function ($item) {
                $item['drinks'] = array_values($item['drinks']);
                return $item;
            }, $materialUsage));

            $dailyResult = [];
            foreach ($dailyUsage as $date => $materials) {
                $dailyResult[] = [
                    'date' => $date,
                    'materials' => array_values($materials),
                ];
            }

            return response()->json([
                'message' => 'تم جلب البيانات بنجاح',
                'data' => [
                    'total_usage' => $result,
                    'daily_usage' => $dailyResult,
                ],
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'خطأ في مدخلات التاريخ',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب البيانات',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
}
