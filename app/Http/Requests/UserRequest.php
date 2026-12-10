<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UserRequest extends BaseRequest
{
    public function rules(): array
    {
        $id = $this->route('user')?->id;

        return [
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($id)],
            'username' => ['nullable', 'alpha_dash', 'max:40', Rule::unique('users', 'username')->ignore($id)],
            'role' => ['required', 'in:pelanggan,kasir,owner'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'phone' => ['nullable', 'regex:/^[0-9+]{9,16}$/'],
            'sipa_number' => ['required_if:role,owner', 'nullable', 'string', 'max:40'],
            'password' => [$id ? 'nullable' : 'required', 'min:6'],
        ];
    }
}
