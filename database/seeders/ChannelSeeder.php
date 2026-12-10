<?php

namespace Database\Seeders;

use App\Models\SalesChannel;
use Illuminate\Database\Seeder;

class ChannelSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['code' => 'reguler', 'name' => 'Reguler (kasir)', 'commission_percent' => 0,
             'settlement_label' => 'Kas toko / EDC', 'is_online' => false],
            ['code' => 'grabmart', 'name' => 'GrabMart', 'commission_percent' => 18,
             'settlement_label' => 'Rekening bank (settlement GrabMart)', 'is_online' => true],
            ['code' => 'halodoc', 'name' => 'Halodoc', 'commission_percent' => 15,
             'settlement_label' => 'Rekening bank (settlement Halodoc)', 'is_online' => true],
        ];

        foreach ($rows as $r) {
            SalesChannel::create($r);
        }
    }
}
