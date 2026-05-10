<?php


namespace App\Services\Order;

use App\Models\AiAgentDrink;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MakeOrder
{

    public function handle(array $data)
    {
        return DB::transaction(function () use ($data) {

            // CUSTOMER
            if (empty($data['customer_id'])) {

                if (empty($data['phone'])) {
                    throw new \Exception('رقم الهاتف مطلوب');
                }

                $customer = $this->createCustomer($data);
                $data['customer_id'] = $customer->id;

            } else {
                $this->updateCustomerIfNeeded($data);
            }

            // TABLE
            if (($data['order_type'] ?? null) === 'tables') {

                if (empty($data['table_id'])) {
                    throw new \Exception('اختار الطاولة');
                }

                $table = Table::find($data['table_id']);
                $table->update(['available' => 0]);
            }

            // INCREMENTS
            $data['general_increment'] = max((Order::max('general_increment') ?? 0) + 1, 10);

            $data['daily_increment'] = max(
                (Order::whereDate('created_at', now())->max('daily_increment') ?? 0) + 1,
                10
            );

            $data['monthly_increment'] = max(
                (Order::whereMonth('created_at', now()->month)->max('monthly_increment') ?? 0) + 1,
                10
            );

            $data['open_time'] = now();

           
            $data['date'] ??= now()->format('Y-m-d');

            // CREATE ORDER
            if ($data['type'] == 'client') {
                $data['status'] = 'under_review';
                $data['type'] = 'client';
                $data['is_client'] = true;
                 $data['user_id'] = auth()->id() ?? null;
            } elseif ($data['type'] == 'local') {
                $data['type'] = 'local';
                $data['status'] = 'pending';
                 $data['user_id'] = auth()->id();
            }elseif($data['type'] == 'screen'){
                $data['status'] = 'under_review';
                $data['type'] = 'screen';
            }

            $order = Order::create($data);

            $this->attachItems($order->id, $data['items']);

            return $order;
        });
    }

    // ----------------------

    private function createCustomer($data)
    {
        $email = $data['email'] ?? $data['phone'].'@guest.local';

        return User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $data['name'] ?? 'Guest',
                'phone' => $data['phone'],
                'password' => Hash::make($data['phone'])
            ]
        );
    }

    private function updateCustomerIfNeeded($data)
    {
        $customer = User::find($data['customer_id']);

        if (!$customer) return;

        foreach (['name','email','phone','phone2','phone3','address1','address2','address3'] as $field) {

            if (!empty($data[$field]) && $customer->$field !== $data[$field]) {
                $customer->$field = $data[$field];
            }
        }

        $customer->save();
    }

    private function attachItems($orderId, $items)
    {
        foreach ($items as $item) {

            $product = Product::find($item['product_id']);
            $drink=AiAgentDrink::find($item['drink_id']);

            $price = $item['price'] ?? $product->price;

            OrderItem::create([
                'order_id' => $orderId,
                'product_id' => $product->id ?? null,
                'drink_id' => $drink->id ?? null,
                'quantity' => $item['quantity'],
                'price' => $price,
                'total' => $price * $item['quantity'],
                'note' => $item['note'] ?? null,
                'status' => $item['status'] ?? 'in_prepration',
                'open_time' => $item['status'] === 'in_prepration' ? now() : null,
                'close_time' => $item['status'] === 'finished' ? now() : null,
            ]);
        }
    }
}
