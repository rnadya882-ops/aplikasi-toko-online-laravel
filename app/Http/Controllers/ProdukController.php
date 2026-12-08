<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
    $query = Produk::with('kategori');

    if ($request->filled('q')) {
        $query->where('nama_produk', 'like', '%' . $request->q . '%');
    }

    $produks = $query->latest()->paginate(8);

    return view('produk.index', compact('produks'));
    }

    public function create()
    {
        $kategoris = Kategori::all();

        return view('produk.create', compact('kategoris'));
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'nama_produk' => 'required|min:3|max:100',
        'harga' => 'required|numeric|min:1000',
        'stok' => 'required|integer|min:0',
        'kategori_id' => 'required|exists:kategoris,id',
        'deskripsi' => 'nullable|max:500',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')
            ->store('produk', 'public');
    }

    Produk::create($data);

    return redirect()->route('produk.index')
        ->with('sukses', 'Produk berhasil ditambahkan!');
}

public function edit($id)
{
    $produk = Produk::findOrFail($id);

    $kategori = Kategori::all();
    return view('produk.edit',
        compact('produk', 'kategori'));
    }

    public function update(Request $request, $id)
    {
    $request->validate([
        'nama_produk' => 'required',
        'deskripsi' => 'required',
        'harga' => 'required|numeric',
        'stok' => 'required|integer',
    ]);

    $produk = Produk::findOrFail($id);

    $produk->update($request->all());

    return redirect('/produk')
        ->with('sukses', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
    $produk = Produk::findOrFail($id);

    $produk->delete();

    return redirect('/produk')
        ->with('sukses', 'Produk berhasil dihapus!');
    }
}