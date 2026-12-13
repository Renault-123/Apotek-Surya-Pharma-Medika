<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_pelanggan_bisa_masuk(): void
    {
        $this->post('/masuk', ['email' => 'pasien@suryapharma.com', 'password' => '123456'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticated();
    }

    public function test_pelanggan_ditolak_di_pintu_staf(): void
    {
        $this->post('/staf/masuk', ['role' => 'kasir', 'login' => 'pasien@suryapharma.com', 'password' => '123456'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_owner_wajib_sipa(): void
    {
        $this->post('/staf/masuk', ['role' => 'owner', 'login' => 'owner', 'password' => 'rahasia123'])
            ->assertSessionHasErrors('sipa_number');
    }

    public function test_owner_masuk_dengan_sipa(): void
    {
        $this->post('/staf/masuk', [
            'role' => 'owner', 'login' => 'owner', 'password' => 'rahasia123',
            'sipa_number' => '503/SIPA-3171/2026/041',
        ])->assertRedirect(route('dashboard'));
    }

    public function test_registrasi_membuat_pelanggan(): void
    {
        $this->post('/daftar', [
            'email' => 'baru@contoh.com', 'password' => 'abcdef', 'password_confirmation' => 'abcdef', 'terms' => 1,
        ])->assertRedirect(route('home'));
        $this->assertDatabaseHas('users', ['email' => 'baru@contoh.com', 'role' => 'pelanggan']);
    }

    public function test_registrasi_divalidasi(): void
    {
        $this->post('/daftar', ['email' => 'salah', 'password' => '123'])
            ->assertSessionHasErrors(['email', 'password', 'terms']);
    }
}
