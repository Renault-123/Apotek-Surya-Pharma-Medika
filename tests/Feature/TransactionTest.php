<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\Order;
use App\Models\User;
use App\Services\NikQuota;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function med(string $code): Medicine { return Medicine::where('code', $code)->first(); }
    private function role(string $r): User { return User::where('role', $r)->first(); }

    public function test_keranjang_dibatasi_kuota_nik(): void
    {
        $ctm = $this->med('OBT-014');
        $this->actingAs($this->role('pelanggan'))->post(route('cart.add'), ['medicine_id' => $ctm->id, 'qty' => 5])
            ->assertSessionHas('warning')->assertSessionHas('cart', [$ctm->id => 2]);
    }

    public function test_obat_terbatas_tanpa_nik_meminta_data_diri(): void
    {
        $ctm = $this->med('OBT-014');
        $u = User::create(['name' => 'Baru', 'email' => 'baru@contoh.com', 'password' => 'abcdef']);

       $this->actingAs($u->fresh())->post(route('cart.add'), ['medicine_id' => $ctm->id, 'qty' => 1])
            ->assertRedirect(route('cart.index'))->assertSessionHas('need_buyer');
        $this->post(route('cart.buyer'), ['name' => 'Baru', 'nik' => '123', 'phone' => '0812'])
            ->assertSessionHasErrors(['nik', 'phone']);
        $this->post(route('cart.buyer'), ['name' => 'Baru', 'nik' => '3173010101010001', 'phone' => '081234567890'])
            ->assertRedirect(route('cart.index'))->assertSessionHas('cart', [$ctm->id => 1]);
        $this->assertNotNull($u->fresh()->nik_hash);
    }

    public function test_pesanan_mengurangi_stok_dan_kuota_lalu_batal_mengembalikan(): void
    {
        $buyer = $this->role('pelanggan');
        $ctm = $this->med('OBT-014');
        $before = $ctm->stockNow();

        $this->actingAs($buyer)->post(route('cart.add'), ['medicine_id' => $ctm->id, 'qty' => 2]);
        $this->post(route('orders.store'), ['delivery_method' => 'ambil'])->assertRedirect(route('orders.index'));

        $order = Order::where('code', 'A0232')->first();
        $this->assertNotNull($order);
        $this->assertSame($before - 2, $ctm->stockNow());
        $this->assertSame(0, app(NikQuota::class)->remaining($ctm, $buyer->nik_hash));
        $this->post(route('cart.add'), ['medicine_id' => $ctm->id, 'qty' => 1])->assertSessionHas('error');

        $this->actingAs($this->role('kasir'))->patch(route('staff.orders.cancel', $order))->assertSessionHas('success');
        $this->assertSame($before, $ctm->stockNow());
        $this->assertSame('dibatalkan', $order->fresh()->status);
    }

    public function test_antar_wajib_alamat(): void
    {
        $buyer = $this->role('pelanggan');
        $this->actingAs($buyer)->post(route('cart.add'), ['medicine_id' => $this->med('OBT-001')->id, 'qty' => 1]);
        $this->post(route('orders.store'), ['delivery_method' => 'antar'])->assertSessionHasErrors('address');
    }

    public function test_kasir_reguler_dan_grabmart_menghitung_komisi(): void
    {
        $kasir = $this->role('kasir');
        $bodrex = $this->med('OBT-007');

        $this->actingAs($kasir)->post(route('cashier.store'), [
            'channel' => 'reguler', 'payment_method' => 'tunai', 'items' => [['medicine_id' => $bodrex->id, 'qty' => 2]],
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('sales', ['code' => 'TRX-0416', 'total' => 7000, 'commission_amount' => 0]);
        $this->assertSame(43, $bodrex->stockNow());

        $this->post(route('cashier.store'), ['channel' => 'grabmart', 'items' => [
            ['medicine_id' => $this->med('OBT-001')->id, 'qty' => 1], ['medicine_id' => $this->med('OBT-003')->id, 'qty' => 1],
        ]])->assertSessionHas('success');
        $this->assertDatabaseHas('sales', ['code' => 'TRX-0417', 'total' => 13500, 'commission_amount' => 2430,
            'net_received' => 11070, 'payment_method' => 'transfer_grabmart']);
    }

    public function test_obat_keras_wajib_resep_dan_stok_kosong_ditolak(): void
    {
        $kasir = $this->role('kasir');
        $kimoxil = $this->med('OBT-006');
        $row = fn ($id) => ['channel' => 'reguler', 'payment_method' => 'qris', 'items' => [['medicine_id' => $id, 'qty' => 1]]];

        $this->actingAs($kasir)->post(route('cashier.store'), $row($kimoxil->id))->assertSessionHas('error');
        $this->post(route('cashier.store'), $row($kimoxil->id) + ['rx_checked' => 1])->assertSessionHas('success');
        $this->post(route('cashier.store'), $row($this->med('OBT-002')->id))->assertSessionHas('error');   // Sanmol stok 0
    }
}
