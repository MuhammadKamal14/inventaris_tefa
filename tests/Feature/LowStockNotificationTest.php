<?php

use App\Models\Barang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows low stock warning on dashboard for items with stock below 3', function () {
    $user = User::factory()->create([
        'role' => 'admin',
    ]);

    Barang::create([
        'nama_barang' => 'Laptop Uji',
        'kategori_barang' => 'Elektronik',
        'stok' => 2,
        'kondisi_barang' => 'baik',
    ]);

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertStatus(200);
    $response->assertSee('Stok menipis');
    $response->assertSee('Laptop Uji');
});

it('shows export buttons only for admin on dashboard', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $peminjam = User::factory()->create(['role' => 'peminjam']);

    $adminResponse = $this->actingAs($admin)->get('/dashboard');
    $adminResponse->assertStatus(200);
    $adminResponse->assertSee('Export Excel');
    $adminResponse->assertSee('Export PDF');

    $peminjamResponse = $this->actingAs($peminjam)->get('/dashboard');
    $peminjamResponse->assertStatus(200);
    $peminjamResponse->assertDontSee('Export Excel');
    $peminjamResponse->assertDontSee('Export PDF');
});
