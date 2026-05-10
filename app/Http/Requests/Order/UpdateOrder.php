<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class UpdateOrder extends FormRequest
{
    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Validation failed.',
            'errors' => $validator->errors(),
        ], 422));
    }
    public function rules(): array
    {
        return [
            'status' => 'sometimes|in:pending,finished,canceled,underway,out_of_preparation,delivered,under_review,pickup,in_prepration',
            'table_id' => 'sometimes|nullable|exists:tables,id',
            'captain_order_id' => 'sometimes|nullable|exists:users,id',
            'delivery_id' => 'sometimes|nullable|exists:users,id',
            'date' => 'sometimes|nullable|date',
            'order_type' => 'sometimes|in:delivery,takeaway,tables',

        ];
    }
}
