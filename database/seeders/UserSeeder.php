<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\NikQuota;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $nik = '3171041508900001';

        $users = [
            ['name' => 'Bu Rahayu', 'email' => 'owner@suryapharma.com', 'username' => 'owner',
             'role' => 'owner', 'sipa_number' => '503/SIPA-3171/2026/041'],
            ['name' => 'Siti Kasir', 'email' => 'kasir@suryapharma.com', 'username' => 'kasir', 'role' => 'kasir'],
            ['name' => 'Budi Santoso', 'email' => 'pasien@suryapharma.com', 'role' => 'pelanggan',
             'phone' => '081234567890', 'password' => '123456',
             'nik_hash' => NikQuota::hash($nik), 'nik_masked' => NikQuota::mask($nik)],
        ];

        foreach ($users as $u) {
            User::create($u + ['password' => 'rahasia123']);
        }
    }
}