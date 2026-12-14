<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderService
{
    public function __construct(private CartService $cart, private StockService $stock, private NikQuota $quota) {}

    // Data diri harus lengkap: nomor HP selalu, NIK bila ada obat terbatas
    public function needsBuyerData(User $u): bool
    {
        $lines = $this->cart->lines($u->nik_hash);
        $limited = $lines->contains(fn ($l) => (bool) $l['medicine']->weekly_limit);

        return empty($u->phone) || ($limited && ! $u->hasNik());
    }

    public function place(User $u, string $delivery, ?string $address): Order
    {
        $lines = $this->cart->lines($u->nik_hash);
        if ($lines->isEmpty()) {
            throw new RuntimeException('Keranjang masih kosong.');
        }

        $order = DB::transaction(function () use ($u, $delivery, $address, $lines) {
            $next = (int) substr((string) Order::max('code'), 1) + 1;
            $order = Order::create([
                'code' => 'A' . str_pad((string) $next, 4, '0', STR_PAD_LEFT),
                'user_id' => $u->id, 'buyer_name' => $u->name, 'buyer_phone' => $u->phone,
                'nik_hash' => $u->nik_hash, 'nik_masked' => $u->nik_masked,
                'delivery_method' => $delivery, 'address' => $delivery === 'antar' ? $address : null,
                'status' => 'diterima', 'total' => $lines->sum('subtotal'),
                'estimated_ready_at' => now()->addMinutes(15),
            ]);

            foreach ($lines as $l) {
                $m = $l['medicine'];
                $remaining = $this->quota->remaining($m, $u->nik_hash);
                if ($remaining !== null && $l['qty'] > $remaining) {
                    throw new RuntimeException('Kuota NIK untuk ' . $m->name . ' tersisa ' . $remaining . ' ' . $m->unit . '.');
                }

                $item = $order->items()->create([
                    'medicine_id' => $m->id, 'medicine_name' => $m->name, 'packaging' => $m->packaging,
                    'unit_price' => $m->price, 'qty' => $l['qty'], 'subtotal' => $l['subtotal'],
                ]);
                $this->stock->deduct($m, $l['qty'], 'order_item', $item->id, $u->id);   // melempar InsufficientStock
            }

            return $order;
        });

        $this->cart->clear();

        return $order;
    }
}
