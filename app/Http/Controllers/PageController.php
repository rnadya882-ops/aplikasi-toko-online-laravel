<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class PageController extends Controller
{
    public function tentang()
    {
        $nama = 'Toko Kita';
        return view('tentang', compact('nama'));
    }

    public function produk()
    {
        $produks = Produk::all();
        return view('produk', compact('produks'));
    }
}