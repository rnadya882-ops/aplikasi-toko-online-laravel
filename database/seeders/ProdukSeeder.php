<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Isi kategori terlebih dahulu
        DB::table('kategoris')->insert([
            ['nama' => 'Pakaian', 'deskripsi' => 'Kaos, kemeja, jaket'],
            ['nama' => 'Aksesoris', 'deskripsi' => 'Topi, tumbler, gelang'],
            ['nama' => 'Tas', 'deskripsi' => 'Tote bag, ransel, sling bag'],
        ]);

        // 2. Isi produk setelah kategori
        DB::table('produks')->insert([
            [
                'nama_produk' => 'Kaos Polos',
                'deskripsi' => 'Kaos polos berkualitas',
                'harga' => 75000,
                'stok' => 50,
                'kategori_id' => 1,
            ],
            [
                'nama_produk' => 'Topi Baseball',
                'deskripsi' => 'Topi baseball keren',
                'harga' => 45000,
                'stok' => 30,
                'kategori_id' => 2,
            ],
            [
                'nama_produk' => 'Tumbler',
                'deskripsi' => 'Tumbler berkualitas',
                'harga' => 90000,
                'stok' => 20,
                'kategori_id' => 2,
            ],
            [
                'nama_produk' => 'Tote Bag',
                'deskripsi' => 'Tote bag simpel',
                'harga' => 60000,
                'stok' => 40,
                'kategori_id' => 3,
            ],
        ]);
    }
}