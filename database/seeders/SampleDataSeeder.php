<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\Order;
use App\Models\ReturnRequest;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SalesChannel;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $kasir = User::where('role', 'kasir')->first();
        $owner = User::where('role', 'owner')->first();
        $buyer = User::where('role', 'pelanggan')->first();
        $channelId = SalesChannel::pluck('id', 'code');
        $med = fn ($code) => Medicine::where('code', $code)->first();

        // Transaksi kasir hari ini (stok tidak dikurangi agar angka stok sama dengan desain)
        $sales = [
            ['TRX-0412', 'reguler', 'tunai', '09:12', [['OBT-007', 3]]],
            ['TRX-0413', 'grabmart', 'transfer_grabmart', '10:05', [['OBT-020', 1]]],
            ['TRX-0414', 'halodoc', 'transfer_halodoc', '10:41', [['OBT-010', 1], ['OBT-004', 1]]],
            ['TRX-0415', 'reguler', 'qris', '11:20', [['OBT-006', 1]]],
        ];
        foreach ($sales as [$code, $channel, $pay, $time, $lines]) {
            $pct = SalesChannel::where('code', $channel)->value('commission_percent');
            $total = 0;
            foreach ($lines as [$mc, $qty]) {
                $total += $med($mc)->price * $qty;
            }
            $commission = (int) round($total * $pct / 100);
            $sale = Sale::create([
                'code' => $code, 'sales_channel_id' => $channelId[$channel], 'cashier_id' => $kasir->id,
                'payment_method' => $pay, 'total' => $total, 'commission_amount' => $commission,
                'net_received' => $total - $commission, 'sold_at' => today()->setTimeFromTimeString($time),
            ]);
            foreach ($lines as [$mc, $qty]) {
                $m = $med($mc);
                $sale->items()->create([
                    'medicine_id' => $m->id, 'medicine_name' => $m->name, 'unit_price' => $m->price,
                    'qty' => $qty, 'subtotal' => $m->price * $qty,
                ]);
            }
        }

        // Pesanan web pelanggan. Harga pada baris adalah snapshot saat pesanan dibuat.
        $orders = [
            ['A0207', now()->subDays(56), 'selesai', [['OBT-001', 2, 5000], ['OBT-015', 1, 4000]]],
            ['A0218', now()->subDays(49), 'selesai', [['OBT-020', 1, 18000]]],
            ['A0229', now()->subDays(42), 'selesai', [['OBT-014', 1, 3000], ['OBT-013', 1, 28000]]],
            ['A0231', now(), 'disiapkan', [['OBT-013', 1, 28000], ['OBT-008', 1, 3000]]],
        ];
        foreach ($orders as [$code, $at, $status, $lines]) {
            $total = collect($lines)->sum(fn ($l) => $l[1] * $l[2]);
            $order = Order::unguarded(fn () => Order::create([
                'code' => $code, 'user_id' => $buyer->id, 'buyer_name' => $buyer->name,
                'buyer_phone' => $buyer->phone, 'nik_hash' => $buyer->nik_hash, 'nik_masked' => $buyer->nik_masked,
                'delivery_method' => 'ambil', 'status' => $status, 'total' => $total,
                'estimated_ready_at' => $status === 'disiapkan' ? now()->addMinutes(15) : null,
                'created_at' => $at, 'updated_at' => $at,
            ]));
            foreach ($lines as [$mc, $qty, $price]) {
                $m = $med($mc);
                $order->items()->create([
                    'medicine_id' => $m->id, 'medicine_name' => $m->name, 'packaging' => $m->packaging,
                    'unit_price' => $price, 'qty' => $qty, 'subtotal' => $price * $qty,
                ]);
            }
        }

        // Satu retur disetujui bulan ini dan satu pembatalan menunggu Owner
        $item = SaleItem::whereHas('sale', fn ($q) => $q->where('code', 'TRX-0412'))->first();
        ReturnRequest::create([
            'code' => 'RTN-001', 'type' => 'retur', 'sale_id' => $item->sale_id, 'sale_item_id' => $item->id,
            'qty' => 1, 'reason' => 'Kemasan rusak', 'status' => 'disetujui', 'requested_by' => $kasir->id,
            'reviewed_by' => $owner->id, 'reviewed_at' => now(), 'review_note' => 'Kemasan rusak, tidak dijual kembali',
            'restock' => false,
        ]);
        ReturnRequest::create([
            'code' => 'RTN-002', 'type' => 'pembatalan', 'sale_id' => Sale::where('code', 'TRX-0415')->value('id'),
            'reason' => 'Pelanggan salah ambil obat', 'status' => 'diajukan', 'requested_by' => $kasir->id,
        ]);
    }
}
