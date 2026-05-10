<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
class CreateOrder extends FormRequest
{


    public function rules(): array
    {
        return [
            'order_type' => 'required|in:delivery,takeaway,tables',
            'type'=>'required|in:local,client,screen',
            'customer_id' => 'nullable|exists:users,id',
            'name' => 'required_without:customer_id|string|max:255',
            'phone' => 'required_without:customer_id|string|max:20',
            'phone2' => 'nullable|string|max:20',
            'phone3' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'address2' => 'nullable|string|max:500',
            'address3' => 'nullable|string|max:500',
            'table_id' => 'nullable|exists:tables,id',
            'captain_order_id' => 'nullable|exists:users,id',
            'delivery_id' => 'nullable|exists:users,id',
            'date' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.drink_id' => 'nullable|exists:ai_agent_drinks,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.note' => 'nullable|string|max:1000',
            'items.*.status' => 'required|in:pending,finished,under_review,in_prepration,pickup',
        ];
    }
}
