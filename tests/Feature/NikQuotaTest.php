<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\Order;
use App\Models\User;
use App\Services\NikQuota;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NikQuotaTest extends TestCase
{
    use RefreshDatabase;

    public function test_sisa_kuota_berkurang_setelah_pesanan(): void
    {
        $this->seed();
        $buyer = User::where('role', 'pelanggan')->first();
        $ctm = Medicine::where('code', 'OBT-014')->first();
        $quota = app(NikQuota::class);

        $this->assertSame(2, $quota->remaining($ctm, $buyer->nik_hash));
        $this->assertNull($quota->remaining(Medicine::where('code', 'OBT-001')->first(), $buyer->nik_hash));

        $order = Order::create(['code' => 'A9999', 'user_id' => $buyer->id, 'buyer_name' => 'Uji', 'buyer_phone' => '0812',
            'nik_hash' => $buyer->nik_hash, 'total' => 3000]);
        $order->items()->create(['medicine_id' => $ctm->id, 'medicine_name' => $ctm->name, 'packaging' => 'x',
            'unit_price' => 3000, 'qty' => 1, 'subtotal' => 3000]);

        $this->assertSame(1, $quota->remaining($ctm, $buyer->nik_hash));
    }
}
