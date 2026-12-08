<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class ProdukApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Produk::with('kategori')->get(),
        ]);
    }
}
