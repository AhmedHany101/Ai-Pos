<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class UpdateCustomerOrder extends FormRequest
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
        $customerId = $this->route('customerId');

        return [
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20|unique:users,phone,' . $customerId,
            'email' => 'nullable|email|max:255|unique:users,email,' . $customerId,
            'address1' => 'nullable|string|max:500',
            'address2' => 'nullable|string|max:500',
            'address3' => 'nullable|string|max:500',
            'phone2' => 'nullable|string|max:20',
            'phone3' => 'nullable|string|max:20',
        ];
    }
}
