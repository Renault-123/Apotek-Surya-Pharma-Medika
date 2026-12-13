<?php

namespace App\Services;

use App\Models\Medicine;
use App\Models\OrderItem;

class NikQuota
{
    public static function hash(string $nik): string
    {
        return hash_hmac('sha256', $nik, (string) config('app.key'));
    }

    // 3171041508900001 menjadi 3171xxxxxxxx0001
    public static function mask(string $nik): string
    {
        return substr($nik, 0, 4) . 'xxxxxxxx' . substr($nik, -4);
    }

    public function used(?string $hash, Medicine $m): int
    {
        if (! $hash) {
            return 0;
        }

        return (int) OrderItem::where('medicine_id', $m->id)
            ->whereHas('order', fn ($o) => $o->where('nik_hash', $hash)
                ->where('status', '!=', 'dibatalkan')
                ->where('created_at', '>=', now()->startOfWeek()))
            ->sum('qty');
    }

    // null berarti obat ini tidak dibatasi
    public function remaining(Medicine $m, ?string $hash): ?int
    {
        if (! $m->weekly_limit) {
            return null;
        }

        return max(0, $m->weekly_limit - $this->used($hash, $m));
    }
}
