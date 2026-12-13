<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Category;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_tamu_melihat_katalog_tanpa_obat_keras(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Cek stok obat sebelum Anda datang.');

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('CTM 4 mg')
            ->assertDontSee('Losec 20 mg');

        $this->get('/obat/losec-20-mg')
            ->assertNotFound();
    }

    public function test_pencarian_dan_filter(): void
    {
        $this->get(route('catalog.index', ['q' => 'vitamin']))
            ->assertOk()
            ->assertSee('Vitamin D3 1000 IU');

        $this->get(route('catalog.index', ['filter' => 'terbatas']))
            ->assertOk()
            ->assertSee('CTM 4 mg')
            ->assertDontSee('Vitamin D3 1000 IU');
    }

    public function test_owner_crud_obat_dan_validasi(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $category = Category::firstOrFail();

        $payload = [
            'code' => 'OBT-099',
            'name' => 'Obat Uji Baru',
            'category_id' => $category->id,
            'active_ingredient' => 'Zat Uji 100 mg',
            'class' => 'bebas',
            'packaging' => 'Strip 10 Tablet',
            'unit' => 'strip',
            'manufacturer' => 'PT Uji Farma',
            'bpom_number' => 'DBL9900011122A1',
            'price' => 50,
            'min_stock' => 5,
            'weekly_limit' => 2,
            'is_active' => 1,
        ];

        $this->actingAs($owner)
            ->post(route('medicines.store'), $payload)
            ->assertSessionHasErrors(['price', 'weekly_limit']);

        $payload['price'] = 15000;
        $payload['weekly_limit'] = null;

        $this->actingAs($owner)
            ->post(route('medicines.store'), $payload)
            ->assertRedirect(route('medicines.index'));

        $medicine = Medicine::where('code', 'OBT-099')->firstOrFail();

        $this->actingAs($owner)
            ->put(route('medicines.update', $medicine), array_merge($payload, [
                'name' => 'Obat Uji Revisi',
            ]))
            ->assertRedirect(route('medicines.index'));

        $this->assertDatabaseHas('medicines', [
            'id' => $medicine->id,
            'name' => 'Obat Uji Revisi',
        ]);

        $this->actingAs($owner)
            ->delete(route('medicines.destroy', $medicine))
            ->assertRedirect(route('medicines.index'));

        $this->assertDatabaseMissing('medicines', [
            'id' => $medicine->id,
        ]);
    }

    public function test_kasir_tidak_boleh_mengubah_obat(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();

        $this->actingAs($kasir)
            ->get(route('medicines.index'))
            ->assertOk();

        $this->actingAs($kasir)
            ->get(route('medicines.create'))
            ->assertForbidden();
    }

    public function test_batch_baru_menambah_stok_dan_karantina_menguranginya(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $sanmol = Medicine::where('code', 'OBT-002')->firstOrFail();

        $this->assertSame(0, $sanmol->stockNow());

        $this->actingAs($owner)
            ->post(route('expiry.batch.store'), [
                'medicine_id' => $sanmol->id,
                'batch_number' => 'SNM-TEST-01',
                'expiry_date' => now()->addYear()->toDateString(),
                'qty' => 30,
            ])
            ->assertRedirect(route('expiry.index'));

        $this->assertSame(30, $sanmol->fresh()->stockNow());

        $batch = Batch::where('batch_number', 'SNM-TEST-01')->firstOrFail();

        $this->actingAs($owner)
            ->patch(route('expiry.quarantine', $batch))
            ->assertRedirect(route('expiry.index'));

        $this->assertSame(0, $sanmol->fresh()->stockNow());
    }

    public function test_pengganti_dan_api(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $customer = User::where('role', 'pelanggan')->firstOrFail();
        $sanmol = Medicine::where('code', 'OBT-002')->firstOrFail();

        $this->assertTrue($sanmol->substitutes()->pluck('name')->contains('Panadol Biru'));

        $this->actingAs($kasir)
            ->get(route('substitutes.index'))
            ->assertOk()
            ->assertSee('Sanmol 500 mg')
            ->assertSee('Panadol Biru');

        $this->actingAs($kasir)
            ->getJson(route('api.medicines.index', ['class' => 'keras']))
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'code', 'name', 'class', 'stock']]]);

        $this->actingAs($kasir)
            ->getJson(route('api.medicines.show', $sanmol))
            ->assertOk()
            ->assertJsonStructure(['data' => ['id', 'code', 'name', 'batches']]);

        $this->actingAs($kasir)
            ->getJson(route('api.expiry.index', ['hari' => 90]))
            ->assertOk()
            ->assertJsonStructure(['horizon_days', 'data']);

        $this->actingAs($customer)
            ->getJson(route('api.medicines.index'))
            ->assertForbidden();
    }
}