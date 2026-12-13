<?php

namespace App\Http\Requests;

class LoginRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ];
    }
}

class StaffLoginRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'role' => ['required', 'in:kasir,owner'],
            'login' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string'],
            'sipa_number' => ['required_if:role,owner', 'nullable', 'string', 'max:40'],
        ];
    }
}

class RegisterRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
            'terms' => ['accepted'],
        ];
    }
}

class ProfileRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'phone' => ['nullable', 'regex:/^[0-9+]{9,16}$/'],
        ];
    }
}
