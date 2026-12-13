<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class BatchRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'medicine_id' => ['required', 'exists:medicines,id'],
            'batch_number' => [
                'required',
                'string',
                'max:40',
                Rule::unique('batches', 'batch_number')->where('medicine_id', $this->medicine_id),
            ],
            'expiry_date' => ['required', 'date', 'after:today'],
            'qty' => ['required', 'integer', 'min:1', 'max:100000'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'expiry_date.after' => 'Tanggal kedaluwarsa harus setelah hari ini.',
        ];
    }
}