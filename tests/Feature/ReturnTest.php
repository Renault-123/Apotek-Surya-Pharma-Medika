<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\ReturnRequest;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReturnTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function role(string $r): User { return User::where('role', $r)->first(); }

    private function sell(): Sale
    {
        $bodrex = Medicine::where('code', 'OBT-007')->first();
        $this->actingAs($this->role('kasir'))->post(route('cashier.store'), [
            'channel' => 'reguler', 'payment_method' => 'tunai', 'items' => [['medicine_id' => $bodrex->id, 'qty' => 2]],
        ]);

        return Sale::where('code', 'TRX-0416')->first();
    }

    public function test_pembatalan_diajukan_kasir_dan_disetujui_owner(): void
    {
        $sale = $this->sell();
        $bodrex = Medicine::where('code', 'OBT-007')->first();
        $payload = ['type' => 'pembatalan', 'sale_id' => $sale->id, 'reason' => 'Salah input'];

        $this->post(route('returns.store'), $payload)->assertRedirect(route('returns.index'));
        $req = ReturnRequest::where('sale_id', $sale->id)->first();
        $this->assertSame('diajukan', $req->status);

        $this->post(route('returns.store'), $payload)->assertSessionHasErrors('sale_id');   // duplikat
        $this->patch(route('returns.approve', $req))->assertForbidden();                   // kasir tidak boleh

        $this->actingAs($this->role('owner'))->patch(route('returns.approve', $req), ['restock' => 1])->assertSessionHas('success');
        $this->assertSame('dibatalkan', $sale->fresh()->status);
        $this->assertSame(45, $bodrex->stockNow());
    }

    public function test_retur_item_validasi_jumlah_dan_penolakan_wajib_catatan(): void
    {
        $sale = $this->sell();
        $item = $sale->items()->first();
        $base = ['type' => 'retur', 'sale_id' => $sale->id, 'sale_item_id' => $item->id, 'reason' => 'Kemasan rusak'];

        $this->post(route('returns.store'), $base + ['qty' => 3])->assertSessionHasErrors('qty');
        $this->post(route('returns.store'), $base + ['qty' => 1])->assertRedirect(route('returns.index'));

        $req = ReturnRequest::where('sale_id', $sale->id)->first();
        $this->put(route('returns.update', $req), $base + ['qty' => 2])->assertRedirect(route('returns.index'));
        $this->assertSame(2, $req->fresh()->qty);

        $this->actingAs($this->role('owner'))->patch(route('returns.reject', $req), [])->assertSessionHasErrors('review_note');
        $this->patch(route('returns.reject', $req), ['review_note' => 'Kemasan tidak rusak'])->assertSessionHas('success');
        $this->assertSame('ditolak', $req->fresh()->status);

        $this->actingAs($this->role('kasir'))->delete(route('returns.destroy', $req))->assertSessionHas('error');   // sudah diputuskan
    }

    public function test_api_pesanan_transaksi_retur(): void
    {
        $kasir = $this->role('kasir');
        $sale = Sale::where('code', 'TRX-0413')->first();

        $this->actingAs($kasir)->getJson('/api/pesanan')->assertOk()->assertJsonPath('data.0.code', 'A0231');
        $this->getJson('/api/transaksi/' . $sale->id)->assertOk()->assertJsonPath('data.code', 'TRX-0413')
            ->assertJsonPath('data.commission_amount', 3240);
        $this->getJson('/api/retur?status=diajukan')->assertOk()->assertJsonPath('data.0.code', 'RTN-002');
        $this->actingAs($this->role('pelanggan'))->getJson('/api/pesanan')->assertForbidden();
    }
}
