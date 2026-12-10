<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'min' => ':attribute minimal :min karakter.',
            'max' => ':attribute maksimal :max karakter.',
            'unique' => ':attribute sudah terdaftar.',
            'confirmed' => 'Konfirmasi :attribute tidak sama.',
            'accepted' => 'Anda harus menyetujui :attribute.',
            'in' => ':attribute tidak valid.',
            'digits' => ':attribute harus :digits digit.',
            'numeric' => ':attribute harus berupa angka.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'regex' => 'Format :attribute tidak valid.',
            'exists' => ':attribute tidak ditemukan.',
        ];
    }

    public function attributes(): array
    {
        return [
            'email' => 'Email', 'password' => 'Kata sandi', 'login' => 'Email atau ID pengguna',
            'sipa_number' => 'Nomor SIPA', 'name' => 'Nama', 'phone' => 'Nomor HP', 'role' => 'Peran',
            'terms' => 'ketentuan layanan', 'nik' => 'NIK', 'price' => 'Harga', 'qty' => 'Jumlah',
            'weekly_limit' => 'Batas mingguan', 'reason' => 'Alasan', 'address' => 'Alamat',
            'code' => 'Kode', 'expiry_date' => 'Tanggal kedaluwarsa', 'batch_number' => 'Nomor batch',
        ];
    }
}
