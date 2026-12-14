<?php

namespace App\Http\Requests;

class SaleRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'channel' => ['required', 'in:reguler,grabmart,halodoc'],
            'payment_method' => ['required_if:channel,reguler', 'nullable', 'in:tunai,qris,debit'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_id' => ['required', 'exists:medicines,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:999'],
            'rx_checked' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + ['items.required' => 'Pilih minimal satu obat.', 'items.min' => 'Pilih minimal satu obat.'];
    }
}
