<?php

use App\Models\User;
use App\Models\Kategori;

test('admin dapat melihat halaman produk', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $this->actingAs($admin)
         ->get('/produk')
         ->assertStatus(200);
});

test('admin dapat membuka halaman tambah produk', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $this->actingAs($admin)
        ->get('/produk/create')
        ->assertStatus(200);
});

test('pengguna biasa tidak dapat membuka halaman tambah produk', function () {
    $user = User::factory()->create([
        'role' => 'user',
    ]);

    $this->actingAs($user)
        ->get('/produk/create')
        ->assertRedirect();
    });
        test('admin dapat menambahkan produk', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $kategori = Kategori::create([
        'nama' => 'Elektronik',
        'deskripsi' => 'Kategori elektronik',
    ]);

    $this->actingAs($admin)
        ->post('/produk', [
            'nama_produk' => 'Laptop Asus',
            'harga' => 5000000,
            'stok' => 10,
            'kategori_id' => $kategori->id,
            'deskripsi' => 'Laptop untuk bekerja',
        ])
        ->assertRedirect('/produk');

    $this->assertDatabaseHas('produks', [
        'nama_produk' => 'Laptop Asus',
    ]);
});