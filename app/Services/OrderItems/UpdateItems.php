<?php

namespace App\Services\OrderItems;

use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class UpdateItems
{
    public function handle(OrderItem $item, array $data): void
    {
        DB::transaction(function () use ($item, $data) {

            $product = Product::find($item->product_id);

            if (!$product) {
                throw new \Exception('الصنف غير موجود');
            }

            // لو العميل مبعتش كمية استخدم القديمة
            $quantity = $data['quantity'] ?? $item->quantity;

            // لو مبعتش سعر استخدم سعر المنتج
            $price = $data['price'] ?? $product->price;

            $item->update([
                'quantity' => $quantity,
                'price' => $price,
                'note' => $data['note'] ?? $item->note,
                'status' => $data['status'] ?? $item->status,
                'total' => $quantity * $price,
            ]);
        });
    }
}
