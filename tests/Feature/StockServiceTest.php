<?php

namespace Tests\Feature;

use App\Exceptions\InsufficientStock;
use App\Models\Batch;
use App\Models\Medicine;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_fefo_mengambil_batch_terdekat_lalu_dikembalikan(): void
    {
        $this->seed();
        $m = Medicine::where('code', 'OBT-001')->first();
        Batch::create(['medicine_id' => $m->id, 'batch_number' => 'EARLY', 'expiry_date' => today()->addDays(10),
            'initial_qty' => 5, 'qty' => 5, 'received_at' => today(), 'status' => 'tersedia']);
        $svc = app(StockService::class);

        $svc->deduct($m, 8, 'test', 1);
        $this->assertSame(0, (int) Batch::where('batch_number', 'EARLY')->value('qty'));
        $this->assertSame(117, (int) Batch::where('batch_number', 'PCT-2601')->value('qty'));

        $svc->restore('test', 1);
        $this->assertSame(5, (int) Batch::where('batch_number', 'EARLY')->value('qty'));
        $this->assertSame(120, (int) Batch::where('batch_number', 'PCT-2601')->value('qty'));
    }

    public function test_stok_tidak_cukup_dan_batch_lewat_tidak_dijual(): void
    {
        $this->seed();
        $svc = app(StockService::class);
        $decolgen = Medicine::where('code', 'OBT-008')->first();

        $this->assertSame(7, $decolgen->stockNow());   // batch lewat 7 hari tidak dihitung
        $this->expectException(InsufficientStock::class);
        $svc->deduct($decolgen, 8, 'test', 2);
    }
}
