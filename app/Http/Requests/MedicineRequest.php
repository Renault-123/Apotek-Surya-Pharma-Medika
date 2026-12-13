<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class MedicineRequest extends BaseRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        $id = $this->route('medicine')?->id;
        $text = ['nullable', 'string', 'max:2000'];

        return [
            'code' => ['required', 'string', 'max:20', Rule::unique('medicines', 'code')->ignore($id)],
            'name' => ['required', 'string', 'max:120'],
            'category_id' => ['required', 'exists:categories,id'],
            'active_ingredient' => ['required', 'string', 'max:150'],
            'class' => ['required', 'in:bebas,bebas_terbatas,keras,psikotropika'],
            'packaging' => ['required', 'string', 'max:80'],
            'unit' => ['required', 'string', 'max:20'],
            'manufacturer' => ['nullable', 'string', 'max:100'],
            'bpom_number' => ['nullable', 'string', 'max:40'],
            'price' => ['required', 'integer', 'min:100', 'max:100000000'],
            'min_stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'weekly_limit' => ['nullable', 'integer', 'min:1', 'max:50', 'prohibited_unless:class,bebas_terbatas'],
            'indication' => $text,
            'dosage' => $text,
            'contraindication' => $text,
            'special_warning' => $text,
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'weekly_limit.prohibited_unless' => 'Batas mingguan hanya boleh diisi untuk obat Bebas terbatas.',
            'price.min' => 'Harga minimal Rp100.',
        ];
    }
}