<?php

namespace App\Services\OrderItems;

use App\Models\AiAgentDrink;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class AddItems
{
    public function handle(Order $order, array $items): void
    {
        DB::transaction(function () use ($order, $items) {

           
            foreach ($items as $item) {
                $product = null;
                if ($item['product_id']) {
                    $product = Product::find($item['product_id']);
                }else if ($item['drink_id']) {
                    // Handle drink logic if needed
                    $drink = AiAgentDrink::find($item['drink_id']);
                }

                $price = $item['price'] ?? ($product?->price);

                $order->orderItems()->create([
                    'product_id' => $product?->id ?? null,
                    'drink_id' => $item['drink_id'] ?? null,
                    'product' => $product?->name ?? $drink?->drink_name ?? 'مشروب مخصص',
                    'quantity' => $item['quantity'],
                    'note' => $item['note'] ?? null,
                    'status' => $item['status'] ?? 'pending',
                    'price' => $price,
                    'total' => $item['quantity'] * $price,
                    'open_time' => now(),
                    'close_time' => null,
                ]);
            }
        });
    }
}
