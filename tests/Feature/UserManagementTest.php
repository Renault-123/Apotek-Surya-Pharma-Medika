<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_owner_bisa_menambah_pengguna(): void
    {
        $owner = User::where('role', 'owner')->first();
        $this->actingAs($owner)->post(route('users.store'), [
            'name' => 'Kasir Baru', 'email' => 'kasir2@suryapharma.com', 'username' => 'kasir2',
            'role' => 'kasir', 'status' => 'aktif', 'password' => 'rahasia123',
        ])->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['email' => 'kasir2@suryapharma.com', 'role' => 'kasir']);
    }

    public function test_kasir_tidak_boleh_mengelola_pengguna(): void
    {
        $kasir = User::where('role', 'kasir')->first();
        $this->actingAs($kasir)->get(route('users.index'))->assertForbidden();
    }

    public function test_tidak_bisa_hapus_diri_sendiri_dan_kasir_berriwayat_dinonaktifkan(): void
    {
        $owner = User::where('role', 'owner')->first();
        $kasir = User::where('role', 'kasir')->first();
        $this->actingAs($owner)->delete(route('users.destroy', $owner))->assertSessionHas('error');
        $this->actingAs($owner)->delete(route('users.destroy', $kasir))->assertSessionHas('warning');
        $this->assertDatabaseHas('users', ['id' => $kasir->id, 'status' => 'nonaktif']);
    }

    public function test_api_pengguna(): void
    {
        $owner = User::where('role', 'owner')->first();
        $kasir = User::where('role', 'kasir')->first();
        $this->getJson('/api/pengguna')->assertUnauthorized();
        $this->actingAs($owner)->getJson('/api/pengguna/' . $kasir->id)
            ->assertOk()->assertJsonPath('data.role', 'kasir');
        $this->actingAs($owner)->getJson('/api/pengguna?role=pelanggan')->assertOk()->assertJsonCount(1, 'data');
    }
}
