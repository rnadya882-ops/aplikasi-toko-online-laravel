@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Edit Produk</h2>

    <form action="{{ route('produk.update', $produk->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text"
                   name="nama_produk"
                   class="form-control"
                   value="{{ old('nama_produk', $produk->nama_produk) }}">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi"
                      class="form-control">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number"
                   name="harga"
                   class="form-control"
                   value="{{ old('harga', $produk->harga) }}">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number"
                   name="stok"
                   class="form-control"
                   value="{{ old('stok', $produk->stok) }}">
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control">
                @foreach($kategori as $k)
                    <option value="{{ $k->id }}"
                        {{ $produk->kategori_id == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a href="{{ route('produk.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>

@endsection