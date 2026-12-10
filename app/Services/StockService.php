<?php

namespace App\Services;

use App\Exceptions\InsufficientStock;
use App\Models\Batch;
use App\Models\Medicine;
use App\Models\StockMovement;

// Dipanggil di dalam DB::transaction() milik pemanggil agar lockForUpdate berlaku.
class StockService
{
    public function deduct(Medicine $m, int $qty, string $refType, int $refId, ?int $userId = null): void
    {
        $batches = Batch::where('medicine_id', $m->id)->sellable()->where('qty', '>', 0)
            ->orderBy('expiry_date')->orderBy('id')->lockForUpdate()->get();

        if ($batches->sum('qty') < $qty) {
            throw new InsufficientStock($m->name);
        }

        $left = $qty;
        foreach ($batches as $b) {
            if ($left <= 0) {
                break;
            }
            $take = min($left, $b->qty);
            $b->decrement('qty', $take);
            $this->log($m->id, $b->id, 'keluar', $take, $refType, $refId, $userId);
            $left -= $take;
        }
    }

    // Mengembalikan stok ke batch asal. $qty null berarti semua yang pernah keluar.
    public function restore(string $refType, int $refId, ?int $qty = null, ?int $userId = null): void
    {
        $where = ['ref_type' => $refType, 'ref_id' => $refId];
        $out = StockMovement::where($where)->where('type', 'keluar')->orderByDesc('id')->get();
        $back = (int) StockMovement::where($where)->where('type', 'kembali')->sum('qty');
        $left = min($qty ?? PHP_INT_MAX, (int) $out->sum('qty') - $back);

        foreach ($out as $mv) {
            if ($left <= 0) {
                break;
            }
            $give = min($left, $mv->qty);
            Batch::whereKey($mv->batch_id)->increment('qty', $give);
            $this->log($mv->medicine_id, $mv->batch_id, 'kembali', $give, $refType, $refId, $userId);
            $left -= $give;
        }
    }

    public function receive(Medicine $m, string $batchNumber, $expiry, int $qty, ?int $userId = null): Batch
    {
        $b = Batch::create([
            'medicine_id' => $m->id, 'batch_number' => $batchNumber, 'expiry_date' => $expiry,
            'initial_qty' => $qty, 'qty' => $qty, 'received_at' => today(), 'status' => 'tersedia',
        ]);
        $this->log($m->id, $b->id, 'masuk', $qty, 'batch', $b->id, $userId);

        return $b;
    }

    public function quarantine(Batch $b, ?int $userId = null): void
    {
        $b->update(['status' => 'karantina']);
        $this->log($b->medicine_id, $b->id, 'karantina', $b->qty, 'batch', $b->id, $userId);
    }

    private function log($medicineId, $batchId, $type, $qty, $refType, $refId, $userId): void
    {
        StockMovement::create([
            'medicine_id' => $medicineId, 'batch_id' => $batchId, 'type' => $type, 'qty' => $qty,
            'ref_type' => $refType, 'ref_id' => $refId, 'user_id' => $userId,
        ]);
    }
}
