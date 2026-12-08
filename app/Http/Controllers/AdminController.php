<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Menghitung semua produk
        $totalProduk = Produk::count();

        // Menghitung semua kategori
        $totalKategori = Kategori::count();

        // Menghitung seluruh stok
        $totalStok = Produk::sum('stok');

        // Menghitung nilai inventaris
        $nilaiInventaris = Produk::selectRaw(
            'SUM(harga * stok) as total'
        )->value('total') ?? 0;

        // Mengambil 5 produk terbaru
        $produkTerbaru = Produk::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalStok',
            'nilaiInventaris',
            'produkTerbaru'
        ));
    }
}