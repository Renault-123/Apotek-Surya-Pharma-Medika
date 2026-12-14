<?php

namespace App\Http\Requests;

class CheckoutRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'delivery_method' => ['required', 'in:ambil,antar'],
            'address' => ['required_if:delivery_method,antar', 'nullable', 'string', 'max:300'],
        ];
    }
}
