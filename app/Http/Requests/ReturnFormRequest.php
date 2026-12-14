<?php

namespace App\Http\Requests;

use App\Models\ReturnRequest;
use App\Models\SaleItem;
use Illuminate\Validation\Rule;

class ReturnFormRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'type' => ['required', 'in:pembatalan,retur'],
            'sale_id' => ['required', Rule::exists('sales', 'id')->where('status', 'selesai')],
            'sale_item_id' => ['required_if:type,retur', 'nullable',
                Rule::exists('sale_items', 'id')->where('sale_id', $this->sale_id)],
            'qty' => ['required_if:type,retur', 'nullable', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:200'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function after(): array
    {
        return [function ($validator) {
            if ($this->type === 'retur' && $this->sale_item_id && $this->qty) {
                $item = SaleItem::find($this->sale_item_id);
                if ($item && $this->qty > $item->qty) {
                    $validator->errors()->add('qty', 'Jumlah melebihi jumlah pada transaksi (' . $item->qty . ').');
                }
            }

            $pending = ReturnRequest::where('sale_id', $this->sale_id)->where('status', 'diajukan')
                ->when($this->route('returnRequest'), fn ($q, $r) => $q->where('id', '!=', $r->id))->exists();
            if ($pending) {
                $validator->errors()->add('sale_id', 'Transaksi ini masih punya pengajuan yang menunggu keputusan Owner.');
            }
        }];
    }
}
