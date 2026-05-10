<?php

namespace App\Http\Requests\OrderItems;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class UpdateItems extends FormRequest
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
            'id' => 'required|exists:order_items,id',
            'quantity' => 'sometimes|integer|min:1',
            'note' => 'nullable|string|max:255',
            'status' => 'nullable|in:pending,in_prepration,finished,under_review,pickup',
            'open_time' => 'nullable|date_format:H:i:s',
            'close_time' => 'nullable|date_format:H:i:s',
            'price' => 'nullable|numeric|min:0',

        ];
    }
}

