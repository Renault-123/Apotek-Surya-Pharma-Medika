<?php

namespace App\Services;

use App\Models\Medicine;
use App\Models\Sale;
use App\Models\SalesChannel;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SaleService
{
    public function __construct(private StockService $stock) {}

    public function create(User $cashier, string $channelCode, ?string $payment, array $items, bool $rxChecked): Sale
    {
        return DB::transaction(function () use ($cashier, $channelCode, $payment, $items, $rxChecked) {
            $channel = SalesChannel::where('code', $channelCode)->firstOrFail();
            $payment = match ($channelCode) {
                'grabmart' => 'transfer_grabmart',
                'halodoc' => 'transfer_halodoc',
                default => $payment,
            };

            $lines = [];
            $total = 0;
            foreach (collect($items)->groupBy('medicine_id') as $id => $rows) {
                $m = Medicine::active()->findOrFail($id);
                if (in_array($m->class, ['keras', 'psikotropika'], true) && ! $rxChecked) {
                    throw new RuntimeException('Centang pemeriksaan resep dokter untuk ' . $m->name . ' (' . $m->classLabel() . ').');
                }
                $qty = (int) $rows->sum('qty');
                $lines[] = [$m, $qty];
                $total += $m->price * $qty;
            }

            $commission = (int) round($total * $channel->commission_percent / 100);
            $next = (int) substr((string) Sale::max('code'), 4) + 1;

            $sale = Sale::create([
                'code' => 'TRX-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT),
                'sales_channel_id' => $channel->id, 'cashier_id' => $cashier->id, 'payment_method' => $payment,
                'total' => $total, 'commission_amount' => $commission, 'net_received' => $total - $commission,
                'status' => 'selesai', 'sold_at' => now(),
            ]);

            foreach ($lines as [$m, $qty]) {
                $item = $sale->items()->create([
                    'medicine_id' => $m->id, 'medicine_name' => $m->name, 'unit_price' => $m->price,
                    'qty' => $qty, 'subtotal' => $m->price * $qty,
                ]);
                $this->stock->deduct($m, $qty, 'sale_item', $item->id, $cashier->id);
            }

            return $sale;
        });
    }
}
