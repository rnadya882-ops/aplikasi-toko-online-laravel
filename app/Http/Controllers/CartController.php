<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class CartController extends Controller
{
  public function index()
{
    $cart = session()->get('cart', []);

    $total = array_sum(array_map(
        fn($item) => $item['harga'] * $item['qty'],
        $cart
    ));

    return view('cart.index', compact('cart', 'total'));
}

    public function add(Request $request, $id)
{
    $produk = Produk::findOrFail($id);

    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {
        $cart[$id]['qty']++;
    } else {
        $cart[$id] = [
            'nama' => $produk->nama_produk,
            'harga' => $produk->harga,
            'qty' => 1,
        ];
    }

    session()->put('cart', $cart);

    return redirect()->back()->with(
        'sukses',
        'Produk ditambahkan ke keranjang!'
    );
}
public function remove($id)
{
    $cart = session()->get('cart', []);

    unset($cart[$id]);

    session()->put('cart', $cart);

    return redirect()->route('cart.index')
        ->with('sukses', 'Produk dihapus dari keranjang.');
}

public function clear()
{
    session()->forget('cart');

    return redirect()->route('cart.index')
        ->with('sukses', 'Keranjang dikosongkan.');
}
}
