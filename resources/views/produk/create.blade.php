@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<h1>Tambah Produk</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </div>
@endif

<form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
<div class="mb-3">
    <label for="gambar">Gambar Produk</label>
    <input type="file" name="gambar" id="gambar"
           class="form-control" accept="image/jpeg,image/png">
</div>

    <div>
        <label>Nama Produk</label>
        <input type="text" name="nama_produk"
               value="{{ old('nama_produk') }}">
    </div>

    <div>
        <label>Kategori</label>
        <select name="kategori_id">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoris as $k)
                <option value="{{ $k->id }}">
                    {{ $k->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Harga</label>
        <input type="number" name="harga"
               value="{{ old('harga') }}">
    </div>

    <div>
        <label>Stok</label>
        <input type="number" name="stok"
               value="{{ old('stok') }}">
    </div>

    <button type="submit">Simpan Produk</button>

    <a href="{{ route('produk.index') }}">Kembali</a>
</form>

@endsection