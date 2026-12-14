<?php

namespace App\Services;

use App\Models\Medicine;
use Illuminate\Support\Collection;

class CartService
{
    public function __construct(private NikQuota $quota) {}

    public function raw(): array { return session('cart', []); }
    public function count(): int { return array_sum($this->raw()); }
    public function qty(int $id): int { return (int) ($this->raw()[$id] ?? 0); }
    public function clear(): void { session()->forget('cart'); }

    public function put(int $id, int $qty): void
    {
        $cart = $this->raw();
        if ($qty <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id] = $qty;
        }
        session(['cart' => $cart]);
    }

    // Batas atas jumlah di keranjang: stok yang bisa dijual dan sisa kuota NIK
    public function maxAllowed(Medicine $m, ?string $nikHash): int
    {
        $max = $m->stockNow();
        $rem = $this->quota->remaining($m, $nikHash);

        return $rem === null ? $max : min($max, $rem);
    }

    public function lines(?string $nikHash): Collection
    {
        $cart = $this->raw();

        return Medicine::withStock()->with('category')->whereIn('id', array_keys($cart))->get()
            ->map(fn (Medicine $m) => [
                'medicine' => $m,
                'qty' => $cart[$m->id],
                'subtotal' => $m->price * $cart[$m->id],
                'remaining' => $this->quota->remaining($m, $nikHash),
                'stock' => (int) $m->stock,
            ])->values();
    }
}
