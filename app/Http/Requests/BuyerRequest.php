<?php

namespace App\Http\Requests;

class BuyerRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'nik' => ['required', 'digits:16'],
            'phone' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + ['phone.regex' => 'Nomor HP harus berformat Indonesia, misalnya 081234567890.'];
    }
}
